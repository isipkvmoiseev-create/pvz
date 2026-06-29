<?php 

ob_start(); 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php'; 
require_once 'header.php';

if (!isset($_SESSION['client_id'])) {
    header("Location: login.php");
    exit;
}

$clientId = $_SESSION['client_id'];
$show_admin_panel = false;
$admin_error = '';

if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    $show_admin_panel = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    $input_password = trim($_POST['admin_password']);
    if ($input_password === '67') {
        $show_admin_panel = true;
        $_SESSION['user_role'] = 'admin';
    } else {
        $admin_error = "Неверный секретный пароль сотрудника ПВЗ!";
    }
}


if ($show_admin_panel && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'add_order') {
            $c_id = intval($_POST['new_client_id']);
            $i_name = trim($_POST['new_item_name']);
            $brand = trim($_POST['new_brand']);
            $cell = trim($_POST['new_cell_number']);
            $arr_date = $_POST['new_arrival_date'];
            
            $stmt = $db->prepare("INSERT INTO orders (client_id, item_name, brand, cell_number, arrival_date, status) VALUES (?, ?, ?, ?, ?, 'Прибыло')");
            $stmt->execute([$c_id, $i_name, $brand, $cell, $arr_date]);
        }
        elseif ($_POST['action'] === 'status_delivered') {
            $orderId = intval($_POST['order_id']);
            $stmt = $db->prepare("UPDATE orders SET status = 'Выдано' WHERE id = ?");
            $stmt->execute([$orderId]);
        } 
        elseif ($_POST['action'] === 'delete_order') {
            $orderId = intval($_POST['order_id']);
            $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
            $stmt->execute([$orderId]);
        }
        elseif ($_POST['action'] === 'add_client') {
            $name = trim($_POST['client_name']);
            $email = trim($_POST['client_email']);
            $password = trim($_POST['client_password']); 
            $stmt = $db->prepare("INSERT INTO clients (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $password]);
        }
        elseif ($_POST['action'] === 'delete_client') {
            $c_id = intval($_POST['client_id']);
            $stmt = $db->prepare("DELETE FROM clients WHERE id = ?");
            $stmt->execute([$c_id]);
        }
        elseif ($_POST['action'] === 'add_review') {
            $name = trim($_POST['review_name']);
            $text = trim($_POST['review_text']);
            $stars = intval($_POST['review_stars']);
            
            $stmt = $db->prepare("INSERT INTO reviews (name, text, stars, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $text, $stars]);
        }
        elseif ($_POST['action'] === 'delete_review') {
            $r_id = intval($_POST['review_id']);
            $stmt = $db->prepare("DELETE FROM reviews WHERE id = ?");
            $stmt->execute([$r_id]);
        }
        
        header("Location: profile.php");
        exit;
    } catch (PDOException $e) {
        echo "<div class='bg-rose-500/20 text-rose-400 p-4 rounded-xl'>Ошибка БД: " . $e->getMessage() . "</div>";
    }
}

try {
    $stmt = $db->prepare("SELECT * FROM orders WHERE client_id = ? AND status != 'Выдано' ORDER BY id DESC");
    $stmt->execute([$clientId]);
    $clientOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $db->prepare("SELECT * FROM orders WHERE client_id = ? AND status = 'Выдано' ORDER BY id DESC");
    $stmt->execute([$clientId]);
    $clientHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Ошибка загрузки посылок: " . $e->getMessage();
}

$all_stock_orders = [];
$clients_list = [];
$all_reviews = [];

if ($show_admin_panel) {
    try {
        $all_stock_orders = $db->query("SELECT orders.*, clients.name as client_name FROM orders LEFT JOIN clients ON orders.client_id = clients.id ORDER BY orders.id DESC")->fetchAll(PDO::FETCH_ASSOC);
        $clients_list = $db->query("SELECT id, name, email, password FROM clients ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        $all_reviews = $db->query("SELECT * FROM reviews ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Ошибка склада: " . $e->getMessage();
    }
}
?>

<div class="space-y-8 max-w-6xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center bg-slate-950 border border-slate-800 p-6 rounded-3xl">
        <div class="lg:col-span-8 flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
            <div class="w-16 h-16 bg-gradient-to-tr from-orange-500 to-amber-500 text-slate-950 rounded-2xl font-black text-xl flex items-center justify-center shadow-lg">
                <?php echo mb_substr($_SESSION['client_name'] ?? 'U', 0, 1); ?>
            </div>
            <div>
                <h3 class="font-bold text-xl text-white"><?php echo htmlspecialchars($_SESSION['client_name'] ?? 'Пользователь'); ?></h3>
                <p class="text-xs text-slate-500 font-mono"><?php echo htmlspecialchars($_SESSION['client_email'] ?? ''); ?></p>
            </div>
        </div>
        
        <div class="lg:col-span-4 bg-slate-900 p-4 rounded-2xl border border-slate-800/80 space-y-2">
            <span class="text-[9px] font-bold text-slate-500 uppercase block tracking-wider">Панель управления сотрудника</span>
            <?php if (!$show_admin_panel): ?>
                <form action="profile.php" method="POST" class="flex gap-2">
                    <input type="password" name="admin_password" placeholder="Пароль сотрудника ПВЗ" required class="flex-grow bg-slate-950 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-orange-500">
                    <button type="submit" class="bg-slate-800 text-slate-300 font-bold px-3 py-1.5 rounded-xl text-xs hover:bg-orange-500 hover:text-slate-950 transition">Войти</button>
                </form>
                <?php if($admin_error): ?>
                    <p class="text-[10px] text-rose-400 font-mono"><?php echo $admin_error; ?></p>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-emerald-400 text-xs font-bold flex items-center gap-2">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-ping"></span> Режим editing базы данных
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($show_admin_panel): ?>
        <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl pt-2">
            <div class="p-5 border-b border-slate-900 bg-slate-900/40 flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h3 class="text-sm font-black text-orange-400 uppercase tracking-wider">📦 Таблица 1: Заказы (`orders`)</h3>
                    <p class="text-[11px] text-slate-500">Любую ячейку можно менять вручную. Изменение имени клиента обновит его данные в базе.</p>
                </div>
                <span class="text-xs font-mono text-slate-400">Всего: <strong><?php echo count($all_stock_orders); ?> шт.</strong></span>
            </div>

            <div class="p-4 bg-slate-900/10 border-b border-slate-900">
                <form action="profile.php" method="POST" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 items-end">
                    <input type="hidden" name="action" value="add_order">
                    <div>
                        <label class="text-[10px] text-slate-400 block mb-1">Привязать к клиенту</label>
                        <select name="new_client_id" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-2 py-1.5 text-xs text-white">
                            <?php foreach($clients_list as $cl): ?>
                                <option value="<?php echo $cl['id']; ?>"><?php echo htmlspecialchars($cl['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-400 block mb-1">Товар</label>
                        <input type="text" name="new_item_name" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-2 py-1.5 text-xs text-white">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-400 block mb-1">Бренд</label>
                        <input type="text" name="new_brand" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-2 py-1.5 text-xs text-white">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-400 block mb-1">Ячейка</label>
                        <input type="text" name="new_cell_number" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-2 py-1.5 text-xs text-white font-mono">
                    </div>
                    <div>
                        <label class="text-[10px] text-slate-400 block mb-1">Дата прибытия</label>
                        <input type="date" name="new_arrival_date" value="<?php echo date('Y-m-d'); ?>" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-2 py-1.5 text-xs text-white font-mono">
                    </div>
                    <div class="md:col-span-5 flex justify-end mt-2">
                        <button type="submit" class="bg-orange-500 text-slate-950 font-bold px-4 py-1.5 rounded-xl text-xs">Добавить заказ</button>
                    </div>
                </form>
            </div>

            <div class="p-4 bg-slate-900/30 border-b border-slate-900 space-y-3">
                <div class="flex flex-wrap gap-2 text-[11px] font-bold">
                    <button onclick="filterReset()" class="bg-orange-500 text-slate-950 px-2.5 py-1.5 rounded-lg transition">Все записи</button>
                    <button onclick="filterByStatus('Прибыло')" class="bg-slate-800 text-slate-300 px-2.5 py-1.5 rounded-lg border border-slate-700 transition">⏳ Ожидают выдачи</button>
                    <button onclick="filterByStatus('Просрочен')" class="bg-slate-800 text-rose-400 px-2.5 py-1.5 rounded-lg border border-slate-700 transition">🚨 Просроченные</button>
                    <button onclick="filterByStatus('Выдано')" class="bg-slate-800 text-slate-500 px-2.5 py-1.5 rounded-lg border border-slate-700 transition">✅ Выданные</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <input type="text" id="searchClient" onkeyup="searchTable()" placeholder="🔍 Поиск по имени клиента..." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-orange-500">
                    <input type="text" id="searchCell" onkeyup="searchTable()" placeholder="🔍 Поиск по номеру ячейки..." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-orange-500">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="adminTable" class="w-full text-left text-xs text-slate-400">
                    <thead>
                        <tr class="border-b border-slate-900 text-slate-300 bg-slate-900/40 font-bold">
                            <th class="p-4">ID</th>
                            <th class="p-4">Клиент</th>
                            <th class="p-4">Товар</th>
                            <th class="p-4">Бренд</th>
                            <th class="p-4">Ячейка</th>
                            <th class="p-4">Дата прибытия</th>
                            <th class="p-4">Статус</th>
                            <th class="p-4 text-center">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900 font-medium">
                        <?php foreach($all_stock_orders as $stock_item): ?>
                            <tr class="admin-row hover:bg-slate-900/20"
                                data-status="<?php echo htmlspecialchars($stock_item['status']); ?>"
                                data-client="<?php echo mb_strtolower(htmlspecialchars($stock_item['client_name'] ?? '')); ?>"
                                data-cell="<?php echo mb_strtolower(htmlspecialchars($stock_item['cell_number'])); ?>">
                                <td class="p-4 text-slate-600 font-mono">#<?php echo $stock_item['id']; ?></td>
                                
                                <td class="p-4 text-orange-400 font-bold cursor-pointer border-b border-transparent hover:border-orange-500" 
                                    contenteditable="true" 
                                    onblur="updateClientNameFromOrder(this, <?php echo intval($stock_item['client_id']); ?>, <?php echo $stock_item['id']; ?>)">
                                    <?php echo htmlspecialchars($stock_item['client_name'] ?? 'Не привязан'); ?>
                                </td>

                                <td class="p-4 text-white cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'orders', <?php echo $stock_item['id']; ?>, 'item_name')"><?php echo htmlspecialchars($stock_item['item_name']); ?></td>
                                <td class="p-4 text-slate-300 cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'orders', <?php echo $stock_item['id']; ?>, 'brand')"><?php echo htmlspecialchars($stock_item['brand']); ?></td>
                                <td class="p-4 text-amber-500 font-mono font-bold cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'orders', <?php echo $stock_item['id']; ?>, 'cell_number')"><?php echo htmlspecialchars($stock_item['cell_number']); ?></td>
                                <td class="p-4 text-slate-300 font-mono cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'orders', <?php echo $stock_item['id']; ?>, 'arrival_date')"><?php echo htmlspecialchars($stock_item['arrival_date']); ?></td>
                                <td class="p-4 text-emerald-400 font-bold cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'orders', <?php echo $stock_item['id']; ?>, 'status')"><?php echo htmlspecialchars($stock_item['status']); ?></td>
                                <td class="p-4 text-center">
                                    <form action="profile.php" method="POST" class="inline-flex gap-1">
                                        <input type="hidden" name="order_id" value="<?php echo $stock_item['id']; ?>">
                                        <?php if ($stock_item['status'] !== 'Выдано'): ?>
                                            <button type="submit" name="action" value="status_delivered" class="bg-emerald-600 text-white px-2 py-0.5 rounded text-[10px]">Выдать</button>
                                        <?php endif; ?>
                                        <button type="submit" name="action" value="delete_order" onclick="return confirm('Удалить запись заказа?')" class="text-slate-600 hover:text-rose-500 ml-2">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
            <div class="p-5 border-b border-slate-900 bg-slate-900/40 flex justify-between items-center">
                <div>
                    <h3 class="text-sm font-black text-slate-300 uppercase tracking-wider">👥 Таблица 2: Пользователи (`clients`)</h3>
                    <p class="text-[11px] text-slate-500">Столбец **Пароль** выведен физически в саму таблицу и доступен для полного редактирования.</p>
                </div>
                <span class="text-xs font-mono text-slate-500">Всего: <?php echo count($clients_list); ?></span>
            </div>
            
            <div class="p-4 bg-slate-900/10 border-b border-slate-900">
                <form action="profile.php" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <input type="hidden" name="action" value="add_client">
                    <input type="text" name="client_name" placeholder="ФИО нового клиента" required class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white">
                    <input type="email" name="client_email" placeholder="Email (Логин)" required class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white">
                    <input type="text" name="client_password" placeholder="Пароль пользователя" required class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white">
                    <button type="submit" class="bg-slate-800 hover:bg-orange-500 text-slate-300 hover:text-slate-950 text-xs py-2 rounded-xl font-bold transition">Создать</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-400">
                    <thead>
                        <tr class="bg-slate-900/20 text-slate-400 border-b border-slate-900 font-bold">
                            <th class="p-3">ID</th>
                            <th class="p-3">ФИО Клиента</th>
                            <th class="p-3">Email (Логин)</th>
                            <th class="p-3">Пароль</th>
                            <th class="p-3 text-center">Действие</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900">
                        <?php foreach($clients_list as $client_item): ?>
                            <tr class="hover:bg-slate-900/10">
                                <td class="p-3 font-mono text-slate-600">#<?php echo $client_item['id']; ?></td>
                                <td class="p-3 text-white font-bold cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'clients', <?php echo $client_item['id']; ?>, 'name')">
                                    <?php echo htmlspecialchars($client_item['name']); ?>
                                </td>
                                <td class="p-3 font-mono text-slate-300 cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'clients', <?php echo $client_item['id']; ?>, 'email')">
                                    <?php echo htmlspecialchars($client_item['email']); ?>
                                </td>
                                <td class="p-3 font-mono text-rose-400 cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'clients', <?php echo $client_item['id']; ?>, 'password')">
                                    <?php echo htmlspecialchars($client_item['password'] ?? ''); ?>
                                </td>
                                <td class="p-3 text-center">
                                    <form action="profile.php" method="POST" onsubmit="return confirm('Удалить пользователя?')">
                                        <input type="hidden" name="action" value="delete_client">
                                        <input type="hidden" name="client_id" value="<?php echo $client_item['id']; ?>">
                                        <button type="submit" class="text-rose-500 hover:text-rose-400">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-slate-950 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
            <div class="p-5 border-b border-slate-900 bg-slate-900/40 flex justify-between items-center">
                <div>
                    <h3 class="text-sm font-black text-slate-300 uppercase tracking-wider">💬 Таблица 3: Отзывы (`reviews`)</h3>
                    <p class="text-[11px] text-slate-500">Кликните на Автора, Текст или Количество звезд для перезаписи информации.</p>
                </div>
                <span class="text-xs font-mono text-slate-500">Всего: <?php echo count($all_reviews); ?></span>
            </div>

            <div class="p-4 bg-slate-900/10 border-b border-slate-900">
                <form action="profile.php" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <input type="hidden" name="action" value="add_review">
                    <input type="text" name="review_name" placeholder="Имя автора" required class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white">
                    <input type="text" name="review_text" placeholder="Текст отзыва" required class="sm:col-span-2 bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white">
                    <div>
                        <select name="review_stars" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-xs text-white">
                            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                            <option value="2">⭐⭐ (2)</option>
                            <option value="1">⭐ (1)</option>
                        </select>
                    </div>
                    <div class="sm:col-span-4 flex justify-end">
                        <button type="submit" class="bg-slate-800 hover:bg-orange-500 text-slate-300 hover:text-slate-950 text-xs px-4 py-1.5 rounded-xl font-bold transition">Опубликовать</button>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-400">
                    <thead>
                        <tr class="bg-slate-900/20 text-slate-400 border-b border-slate-900 font-bold">
                            <th class="p-3">ID</th>
                            <th class="p-3">Автор</th>
                            <th class="p-3">Текст отзыва</th>
                            <th class="p-3">Звезд</th>
                            <th class="p-3 text-center">Удалить</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900">
                        <?php foreach($all_reviews as $rev): ?>
                            <tr class="hover:bg-slate-900/10">
                                <td class="p-3 font-mono text-slate-600">#<?php echo $rev['id']; ?></td>
                                <td class="p-3 text-white font-bold cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'reviews', <?php echo $rev['id']; ?>, 'name')">
                                    <?php echo htmlspecialchars($rev['name']); ?>
                                </td>
                                <td class="p-3 text-slate-300 cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'reviews', <?php echo $rev['id']; ?>, 'text')">
                                    <?php echo htmlspecialchars($rev['text']); ?>
                                </td>
                                <td class="p-3 font-bold text-amber-400 cursor-pointer border-b border-transparent hover:border-orange-500" contenteditable="true" onblur="updateDatabase(this, 'reviews', <?php echo $rev['id']; ?>, 'stars')">
                                    <?php echo intval($rev['stars']); ?>
                                </td>
                                <td class="p-3 text-center">
                                    <form action="profile.php" method="POST" onsubmit="return confirm('Удалить отзыв?')">
                                        <input type="hidden" name="action" value="delete_review">
                                        <input type="hidden" name="review_id" value="<?php echo $rev['id']; ?>">
                                        <button type="submit" class="text-rose-500 hover:text-rose-400">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <div class="space-y-4">
        <h2 class="text-lg font-black text-white">📦 Мои посылки, готовые к выдаче</h2>
        <div class="space-y-3">
            <?php if (empty($clientOrders)): ?>
                <div class="p-8 bg-slate-950 border border-slate-800 rounded-2xl text-center text-slate-500 text-xs">У вас нет активных посылок к получению.</div>
            <?php else: ?>
                <?php foreach ($clientOrders as $order): ?>
                    <div class="bg-slate-950 border border-slate-800 p-5 rounded-2xl flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                        <div>
                            <span class="text-[10px] font-mono bg-slate-900 px-2 py-0.5 rounded text-orange-400 font-bold">Ячейка: <?php echo $order['cell_number']; ?></span>
                            <h4 class="font-bold text-sm text-white mt-2"><?php echo htmlspecialchars($order['item_name']); ?></h4>
                            <p class="text-xs text-slate-400">Бренд: <?php echo $order['brand']; ?> • Доставлен: <?php echo $order['arrival_date']; ?></p>
                        </div>
                        <div class="bg-white p-2 rounded-xl flex flex-col items-center shadow-inner min-w-[150px]">
                            <?php $barcode = "79" . str_pad($order['id'], 8, "0", STR_PAD_LEFT); ?>
                            <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?php echo $barcode; ?>&scale=2&height=10" alt="Штрихкод" class="max-w-full">
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="space-y-4 pt-4">
        <h2 class="text-lg font-black text-slate-400">📜 История полученных заказов (Выдано)</h2>
        <div class="overflow-hidden bg-slate-950 border border-slate-900 rounded-2xl">
            <?php if (empty($clientHistory)): ?>
                <div class="p-6 text-center text-slate-600 text-xs">История пуста. Вы еще не забирали товары на нашем ПВЗ.</div>
            <?php else: ?>
                <div class="divide-y divide-slate-900 text-xs">
                    <?php foreach ($clientHistory as $hist): ?>
                        <div class="p-4 flex justify-between items-center hover:bg-slate-900/10">
                            <div>
                                <h5 class="font-bold text-slate-300"><?php echo htmlspecialchars($hist['item_name']); ?></h5>
                                <p class="text-[11px] text-slate-500"><?php echo htmlspecialchars($hist['brand']); ?> • Хранился в ячейке <?php echo htmlspecialchars($hist['cell_number']); ?></p>
                            </div>
                            <span class="bg-slate-900 text-slate-500 font-bold px-2 py-1 rounded-lg text-[10px] uppercase">Выдано в ПВЗ</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function updateDatabase(element, tableName, rowId, fieldName) {
        let newValue = element.innerText.trim();
        let formData = new FormData();
        formData.append('table', tableName);
        formData.append('id', rowId);
        formData.append('field', fieldName);
        formData.append('value', newValue);

        fetch('update_db.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                element.classList.add('text-emerald-400');
                setTimeout(() => element.classList.remove('text-emerald-400'), 800);
            } else { alert('Ошибка: ' + data.error); }
        }).catch(err => console.error(err));
    }

    function updateClientNameFromOrder(element, clientId, orderId) {
        let newName = element.innerText.trim();
        if(!clientId) {
            alert('Данный заказ не привязан к конкретному ID клиента. Пожалуйста, отредактируйте ФИО в таблице 2.');
            return;
        }
        
        let formData = new FormData();
        formData.append('table', 'clients');
        formData.append('id', clientId);
        formData.append('field', 'name');
        formData.append('value', newName);

        fetch('update_db.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                element.classList.add('text-emerald-400');
                setTimeout(() => element.classList.remove('text-emerald-400'), 800);
            } else { alert('Ошибка перезаписи ФИО: ' + data.error); }
        }).catch(err => console.error(err));
    }

    function filterByStatus(statusKey) {
        document.querySelectorAll('.admin-row').forEach(row => {
            let s = (row.getAttribute('data-status') || '').toLowerCase();
            (s === statusKey.toLowerCase()) ? row.classList.remove('hidden') : row.classList.add('hidden');
        });
    }
    function filterReset() {
        document.querySelectorAll('.admin-row').forEach(row => row.classList.remove('hidden'));
        document.getElementById('searchClient').value = '';
        document.getElementById('searchCell').value = '';
    }
    function searchTable() {
        let cQuery = document.getElementById('searchClient').value.toLowerCase().trim();
        let cellQuery = document.getElementById('searchCell').value.toLowerCase().trim();
        document.querySelectorAll('.admin-row').forEach(row => {
            let mClient = row.getAttribute('data-client').includes(cQuery);
            let mCell = row.getAttribute('data-cell').includes(cellQuery);
            (mClient && mCell) ? row.classList.remove('hidden') : row.classList.add('hidden');
        });
    }

    document.querySelectorAll('[contenteditable="true"]').forEach(el => {
        el.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') { e.preventDefault(); this.blur(); }
        });
    });
</script>

<?php 
require_once 'footer.php'; 

ob_end_flush(); 
?>