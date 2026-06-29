<?php 
require_once 'db.php';
require_once 'header.php'; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_orders = [];

if (isset($_SESSION['client_id'])) {
    try {
        $stmt = $db->prepare("SELECT * FROM orders WHERE client_id = ? ORDER BY id DESC");
        $stmt->execute([$_SESSION['client_id']]);
        $user_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='bg-rose-500/10 text-rose-400 p-4 rounded-xl'>Ошибка: " . $e->getMessage() . "</div>";
    }
}
?>

<div class="space-y-16 max-w-7xl mx-auto">
    <div class="text-center py-12 bg-gradient-to-b from-slate-950/50 to-transparent rounded-3xl border border-slate-800/40 p-6">
        <span class="bg-orange-500/10 text-orange-400 text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-widest border border-orange-500/20">Добро пожаловать в ПВЗ-Экспресс</span>
        <h1 class="text-4xl md:text-6xl font-black text-white mt-4">Ваши заказы в надёжных руках</h1>
        <p class="text-slate-400 text-xs md:text-sm max-w-2xl mx-auto mt-2 leading-relaxed">
            Современное пространство выдачи интернет-заказов. Быстро, комфортно и всегда рядом с вами.
        </p>
    </div>

    <div class="bg-slate-950 border border-slate-800 p-6 rounded-3xl shadow-xl">
        <h2 class="text-xl font-black text-white mb-2 flex items-center gap-2">
            <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span> 
            🔔 Статус моих текущих поступлений
        </h2>
        
        <?php if (!isset($_SESSION['client_id'])): ?>
            <div class="p-6 bg-slate-900/50 border border-slate-800/60 rounded-xl text-center text-xs text-slate-400">
                Чтобы увидеть поступления ваших посылок в ПВЗ, пожалуйста, 
                <a href="login.php" class="text-orange-400 font-bold hover:underline">войдите в аккаунт</a> или 
                <a href="register.php" class="text-orange-400 font-bold hover:underline">зарегистрируйтесь</a>.
            </div>
        <?php else: ?>
            <?php if (empty($user_orders)): ?>
                <div class="p-6 bg-slate-900/50 border border-slate-800/60 rounded-xl text-center text-xs text-slate-500">
                    На ваше имя пока нет прибывших отправлений. Вы можете оформить их в разделе 
                    <a href="brands.php" class="text-orange-400 font-bold hover:underline">Бренды</a>.
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <?php foreach ($user_orders as $order): ?>
                        <div class="bg-slate-900/60 border border-slate-800 p-4 rounded-xl flex justify-between items-center text-xs">
                            <div>
                                <span class="bg-slate-950 text-orange-400 font-mono text-[10px] px-2 py-0.5 rounded border border-slate-800">Ячейка: <?php echo $order['cell_number']; ?></span>
                                <h4 class="font-bold text-white text-sm mt-2"><?php echo htmlspecialchars($order['item_name']); ?></h4>
                                <p class="text-slate-400 text-[11px]">Бренд: <?php echo htmlspecialchars($order['brand']); ?> | Дата прихода: <?php echo $order['arrival_date']; ?></p>
                            </div>
                            <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-3 py-1 rounded-full font-bold uppercase text-[9px] tracking-wider">
                                <?php echo $order['status']; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-slate-950/40 p-6 md:p-8 rounded-3xl border border-slate-800/40">
        <div class="lg:col-span-7 space-y-4">
            <span class="text-[10px] bg-slate-900 border border-slate-800 text-slate-400 px-3 py-1 rounded-md uppercase font-mono tracking-wider">О компании</span>
            <h2 class="text-2xl md:text-3xl font-black text-white">История создания ПВЗ-Экспресс</h2>
            <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                Наша история началась в 2022 году с небольшой идеи: превратить унылое ожидание в очередях в высокотехнологичный и приятный процесс. Мы отказались от тесных помещений и классических стоек, сделав упор на автоматизацию склада и премиальный комфорт для клиентов.
            </p>
            <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                Сегодня ПВЗ-Экспресс обслуживает более 5 000 отправлений ежедневно, сотрудничает напрямую с мировыми гигантами моды и электроники, предоставляя умные примерочные с регулируемым светом и специализированные стенды для проверки техники.
            </p>
        </div>
        <div class="lg:col-span-5 grid grid-cols-2 gap-2 text-center text-xs font-mono">
            <div class="bg-slate-950 border border-slate-800 p-4 rounded-2xl">
                <strong class="text-2xl text-orange-400 block font-black">4 года</strong>
                <span class="text-slate-500 text-[10px]">развития сети</span>
            </div>
            <div class="bg-slate-950 border border-slate-800 p-4 rounded-2xl">
                <strong class="text-2xl text-white block font-black">20 мин</strong>
                <span class="text-slate-500 text-[10px]">приемка фуры</span>
            </div>
            <div class="bg-slate-950 border border-slate-800 p-4 rounded-2xl">
                <strong class="text-2xl text-white block font-black">15 000+</strong>
                <span class="text-slate-500 text-[10px]">довольных клиентов</span>
            </div>
            <div class="bg-slate-950 border border-slate-800 p-4 rounded-2xl">
                <strong class="text-2xl text-orange-400 block font-black">100%</strong>
                <span class="text-slate-500 text-[10px]">выдача без брака</span>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <div>
            <h2 class="text-xl font-black text-white">📸 Атмосфера нашего пункта</h2>
            <p class="text-slate-500 text-xs">Посмотрите, как обустроены наши просторные залы и зоны примерки.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-md group">
                <div class="h-48 overflow-hidden bg-slate-900">
                    <img src="img/img2.avif" alt="Зона выдачи" class="w-full h-full object-cover opacity-75 group-hover:scale-105 group-hover:opacity-100 transition duration-300">
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-white text-sm">Стойка выдачи и зона проверки</h4>
                    <p class="text-slate-500 text-[11px] mt-1">Просторная зона, где нет очередей. Здесь установлены розетки для проверки ваших новых гаджетов.</p>
                </div>
            </div>
            <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-md group">
                <div class="h-48 overflow-hidden bg-slate-900">
                    <img src="img/img3.avif" alt="Примерочные" class="w-full h-full object-cover opacity-75 group-hover:scale-105 group-hover:opacity-100 transition duration-300">
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-white text-sm">Премиальные примерочные</h4>
                    <p class="text-slate-500 text-[11px] mt-1">Огромные зеркала в полный рост, мягкие пуфики, ложки для обуви и коврики для максимального комфорта.</p>
                </div>
            </div>
            <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-md group">
                <div class="h-48 overflow-hidden bg-slate-900">
                    <img src="img/img1.avif" alt="Склад ПВЗ" class="w-full h-full object-cover opacity-75 group-hover:scale-105 group-hover:opacity-100 transition duration-300">
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-white text-sm">Умное адресное хранение</h4>
                    <p class="text-slate-500 text-[11px] mt-1">Наш склад разделен на сектора. Каждая посылка получает свою защищенную ячейку, исключая потерю груза.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>