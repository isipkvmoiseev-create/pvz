<?php 
require_once 'header.php'; 
require_once 'db.php'; 

if (!isset($_SESSION['client_id'])) {
    $client_id = null;
} else {
    $client_id = $_SESSION['client_id'];
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_brand'])) {
    if (!$client_id) {
        $error = "Для совершения покупок необходимо <a href='login.php' class='text-orange-400 underline'>войти в аккаунт</a>!";
    } else {
        $item_name = trim($_POST['item_name']);
        $brand_name = trim($_POST['buy_brand']); 
        $category = trim($_POST['category']);

        $is_large = 0; 
        if (in_array($brand_name, ['Xiaomi', 'Dyson', 'Apple', 'Sony']) || strpos(strtolower($category), 'electronics') !== false) {
            $is_large = 1; 
        }

        $random_letter = $is_large ? 'X' : chr(rand(65, 68)); 
        $cell_number = $random_letter . '-' . sprintf('%02d', rand(1, 50));
        $arrival_date = date('Y-m-d', strtotime('+2 days'));

        try {
            $order_stmt = $db->prepare("INSERT INTO orders (client_id, item_name, brand, status, is_large, cell_number, arrival_date) VALUES (?, ?, ?, 'В пути', ?, ?, ?)");
            $order_stmt->execute([$client_id, $item_name, $brand_name, $is_large, $cell_number, $arrival_date]);
            
            $message = "Успешно! Ваш заказ на <strong>{$item_name}</strong> от бренда <strong>{$brand_name}</strong> оформлен. Заберите в ячейке: {$cell_number}.";
        } catch (PDOException $e) {
            $error = "Ошибка при оформлении заказа: " . $e->getMessage();
        }
    }
}

$my_local_brands = [
    ['name' => 'Zara', 'category' => 'Fashion & Lifestyle', 'image' => 'img/img4.avif', 'tag' => 'Быстрая мода', 'storage' => '14 дней', 'desc' => 'Флагман мировой индустрии моды. Приоритетная доставка новых коллекций.'],
    ['name' => 'Nike', 'category' => 'Спортивные товары', 'image' => 'img/img5.avif', 'tag' => 'Спорт и Инновации', 'storage' => '10 дней', 'desc' => 'Легендарный спортивный бренд. Полы в кабинках застелены мягким ковровым покрытием.'],
    ['name' => 'Apple', 'category' => 'Электроника', 'image' => 'img/img6.avif', 'tag' => 'Премиум девайсы', 'storage' => '7 дней', 'desc' => 'Высокие технологии. Все отправления хранятся в сверхзащищенных ячейках под видеонаблюдением.'],
    ['name' => 'Sony', 'category' => 'Аудиоаппаратура', 'image' => 'img/img7.avif', 'tag' => 'Премиум звук', 'storage' => '7 дней', 'desc' => 'Погружение в звук. Наушники и акустические системы транспортируются в антистатической упаковке.'],
    ['name' => 'ASOS', 'category' => 'Fashion & Lifestyle', 'image' => 'img/img8.avif', 'tag' => 'Онлайн-ритейл', 'storage' => '14 дней', 'desc' => 'Главный трендсеттер интернета. Частичный или полный возврат за 60 секунд без бумажной волокиты.'],
    ['name' => 'Xiaomi', 'category' => 'Умный дом', 'image' => 'img/img10.jpg', 'tag' => 'Экосистема', 'storage' => '10 дней', 'desc' => 'Умные гаджеты и бытовая техника для дома бережно размещаются в специальной складской Зоне С.'],
    ['name' => 'Dyson', 'category' => 'Бытовая техника', 'image' => 'img/img9.jpg', 'tag' => 'Инженерия', 'storage' => '10 дней', 'desc' => 'Премиальный уход и климат. Мы предоставляем зеркала с профессиональным освещением.'],
    ['name' => 'Mango', 'category' => 'Fashion & Lifestyle', 'image' => 'img/img11.avif', 'tag' => 'Стиль', 'storage' => '14 дней', 'desc' => 'Изысканный европейский стиль. Вещие хранятся в расправленном виде на вешалках.']
];

$my_api_key = "PVZ_EXPRESS_KEY_2026_SECURE";
$api_url = "https://fakestoreapi.com/products?limit=20";

$api_items = [];
if (!empty($my_api_key)) {
    $options = [
        "http" => [
            "method" => "GET",
            "header" => "X-API-KEY: " . $my_api_key . "\r\n" . "User-Agent: PHP\r\n"
        ]
    ];
    $context = stream_context_create($options);
    $response = @file_get_contents($api_url, false, $context);
    if ($response !== false) {
        $api_items = json_decode($response, true);
    }
}
?>

<div class="max-w-7xl mx-auto space-y-12 px-4 sm:px-6 lg:px-8 mt-6">
    
    <?php if(!empty($message)): ?><div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs sm:text-sm p-4 rounded-2xl font-medium">✓ <?php echo $message; ?></div><?php endif; ?>
    <?php if(!empty($error)): ?><div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs sm:text-sm p-4 rounded-2xl font-medium">⚠️ <?php echo $error; ?></div><?php endif; ?>

    <div class="text-center max-w-3xl mx-auto space-y-4">
        <span class="bg-orange-500/10 text-orange-400 text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-widest border border-orange-500/20">Каталог брендов</span>
        <h1 class="text-4xl md:text-6xl font-black tracking-tight text-white">Наши бренды</h1>
        <p class="text-slate-400 text-sm md:text-base leading-relaxed">
            Список брендов, с которыми мы сотрудничаем.
        </p>
    </div>

    <div class="space-y-4">
        <h2 class="text-xl font-bold text-white flex items-center gap-2 tracking-wide uppercase text-sm text-slate-400">
            <span class="w-2 h-2 bg-orange-500 rounded-full animate-ping"></span> Постоянные бренды нашего ПВЗ
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($my_local_brands as $brand): 
                $safeName = htmlspecialchars($brand['name'], ENT_QUOTES, 'UTF-8');
                $safeCategory = htmlspecialchars($brand['category'], ENT_QUOTES, 'UTF-8');
                $safeImage = htmlspecialchars($brand['image'], ENT_QUOTES, 'UTF-8');
                $safeTag = htmlspecialchars($brand['tag'], ENT_QUOTES, 'UTF-8');
                $safeStorage = htmlspecialchars($brand['storage'], ENT_QUOTES, 'UTF-8');
                $safeDesc = htmlspecialchars($brand['desc'], ENT_QUOTES, 'UTF-8');
                
                $defaultItemName = "Оригинальный товар " . $safeName;
                if (in_array($safeName, ['Zara', 'Mango', 'ASOS'])) $defaultItemName = "Пакет одежды " . $safeName;
                if (in_array($safeName, ['Apple', 'Sony'])) $defaultItemName = "Техника " . $safeName;
                if (in_array($safeName, ['Xiaomi', 'Dyson'])) $defaultItemName = "Умный гаджет " . $safeName;
            ?>
                <div class="bg-slate-950 border border-slate-800/80 rounded-3xl overflow-hidden flex flex-col justify-between group hover:border-orange-500/40 transition-all duration-300 shadow-xl">
                    <div>
                        <div class="h-48 w-full overflow-hidden relative bg-slate-900">
                            <img src="<?php echo $safeImage; ?>" alt="<?php echo $safeName; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-80 group-hover:opacity-100">
                            <span class="absolute top-3 left-3 bg-slate-950/80 backdrop-blur-sm text-[10px] font-bold text-slate-300 px-2.5 py-1 rounded-lg border border-slate-800">
                                <?php echo $safeCategory; ?>
                            </span>
                            <span class="absolute bottom-3 right-3 bg-orange-500 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded uppercase">
                                <?php echo $safeTag; ?>
                            </span>
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="flex justify-between items-baseline">
                                <h3 class="text-2xl font-black text-white group-hover:text-orange-400 transition-colors"><?php echo $safeName; ?></h3>
                                <span class="text-[11px] text-slate-500 font-medium font-mono">Хранение: <?php echo $safeStorage; ?></span>
                            </div>
                            <p class="text-xs text-slate-400 leading-relaxed min-h-[48px]">
                                <?php echo $safeDesc; ?>
                            </p>
                        </div>
                    </div>

                    <div class="p-5 pt-0">
                        <form action="" method="POST">
                            <input type="hidden" name="buy_brand" value="<?php echo $safeName; ?>">
                            <input type="hidden" name="item_name" value="<?php echo $defaultItemName; ?>">
                            <input type="hidden" name="category" value="<?php echo $safeCategory; ?>">
                            <button type="submit" class="w-full bg-slate-900 hover:bg-orange-500 border border-slate-800 hover:border-orange-500 text-slate-200 hover:text-slate-950 text-xs font-black py-3 rounded-xl uppercase tracking-wider transition active:scale-[0.98] cursor-pointer text-center block">
                                Заказать <?php echo $safeName; ?>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($api_items)): ?>
    <div class="space-y-4 pt-8 border-t border-slate-900">
        <h2 class="text-xl font-bold text-slate-400 flex items-center gap-2 tracking-wide uppercase text-sm text-emerald-500">
            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span> Поставки со складов импорта 
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($api_items as $item): 
                $apiTitle = htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8');
                $apiCat = htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8');
                $apiImage = htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8');
                $apiPrice = htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8');
                
                $lowerTitle = strtolower($apiTitle);
                $apiBrand = 'Импорт-Одежда';
                $displayCat = 'Одежда';
                
                if (strpos(strtolower($apiCat), 'electronics') !== false) {
                    $displayCat = 'Электроника';
                    if (strpos($lowerTitle, 'sandisk') !== false || strpos($lowerTitle, 'drive') !== false || strpos($lowerTitle, 'wd') !== false) {
                        $apiBrand = 'Xiaomi';
                    } else {
                        $apiBrand = 'Sony';
                    }
                } elseif (strpos(strtolower($apiCat), 'jewelery') !== false) {
                    $apiBrand = 'Mango';
                    $displayCat = 'Аксессуары';
                } else {
                    if (strpos($lowerTitle, 'jacket') !== false || strpos($lowerTitle, 'raincoat') !== false) {
                        $apiBrand = 'Nike';
                    } elseif (strpos($lowerTitle, 'slim fit') !== false || strpos($lowerTitle, 't-shirt') !== false) {
                        $apiBrand = 'Zara';
                    } else {
                        $apiBrand = 'ASOS';
                    }
                    $displayCat = 'Одежда и Обувь';
                }

                $desc = $item['description'];
                $shortDesc = mb_strlen($desc, 'UTF-8') > 90 ? mb_substr($desc, 0, 90, 'UTF-8') . '...' : $desc;
                $apiDesc = htmlspecialchars($shortDesc, ENT_QUOTES, 'UTF-8');
            ?>
                <div class="bg-slate-950/60 border border-slate-900 rounded-3xl overflow-hidden flex flex-col justify-between group hover:border-emerald-500/30 transition-all duration-300 shadow-xl">
                    <div>
                        <div class="h-48 w-full p-4 overflow-hidden relative bg-white flex items-center justify-center">
                            <img src="<?php echo $apiImage; ?>" alt="<?php echo $apiTitle; ?>" class="max-w-full max-h-full object-contain group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 bg-slate-950/90 text-[10px] font-bold text-slate-400 px-2.5 py-1 rounded-lg border border-slate-800">
                                <?php echo $displayCat; ?>
                            </span>
                            <span class="absolute bottom-3 right-3 bg-emerald-500 text-slate-950 text-xs font-black px-2 py-0.5 rounded">
                                $<?php echo $apiPrice; ?>
                            </span>
                        </div>

                        <div class="p-5 space-y-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400"><?php echo $apiBrand; ?></span>
                            <h3 class="text-sm font-bold text-white group-hover:text-emerald-400 transition-colors line-clamp-2 h-10"><?php echo $apiTitle; ?></h3>
                            <p class="text-xs text-slate-400 leading-relaxed min-h-[48px]">
                                <?php echo $apiDesc; ?>
                            </p>
                        </div>
                    </div>

                    <div class="p-5 pt-0 space-y-4">
                        <form action="" method="POST">
                            <input type="hidden" name="buy_brand" value="<?php echo $apiBrand; ?>">
                            <input type="hidden" name="item_name" value="<?php echo $apiTitle; ?>">
                            <input type="hidden" name="category" value="<?php echo $apiCat; ?>">
                            <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-500 border border-slate-800 hover:border-emerald-500 text-slate-200 hover:text-slate-950 text-xs font-black py-3 rounded-xl uppercase tracking-wider transition active:scale-[0.98] cursor-pointer text-center block">
                                Заказать со склада импорта
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="pt-8 border-t border-slate-900 space-y-4">
        <div class="flex items-center gap-2">
            <span class="text-orange-500 text-lg">|</span>
            <h2 class="text-lg md:text-xl font-bold text-white tracking-tight">
                Сводная таблица регламентов логистики
            </h2>
        </div>
        
        <div class="overflow-x-auto bg-slate-950 border border-slate-900 rounded-2xl shadow-2xl">
            <table class="w-full text-left border-collapse text-xs md:text-sm">
                <thead>
                    <tr class="bg-slate-900/50 text-slate-400 border-b border-slate-900">
                        <th class="p-4 font-semibold">Категория партнера</th>
                        <th class="p-4 font-semibold">Срок бесплатного хранения</th>
                        <th class="p-4 font-semibold">Оформление возврата</th>
                        <th class="p-4 font-semibold">Сервисные услуги в ПВЗ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900 text-slate-300 font-medium">
                    <tr class="hover:bg-slate-900/10 transition-colors">
                        <td class="p-4 font-bold text-white">Fashion (Zara, Mango, ASOS)</td>
                        <td class="p-4 text-orange-400/90">14 calendarных дней</td>
                        <td class="p-4 text-emerald-400">Мгновенно (на карту)</td>
                        <td class="p-4 text-slate-400">Изолированные примерочные кабины, ложки, зеркала</td>
                    </tr>
                    <tr class="hover:bg-slate-900/10 transition-colors">
                        <td class="p-4 font-bold text-white">Electronics (Apple, Sony, Xiaomi)</td>
                        <td class="p-4 text-orange-400/90">7 calendarных дней</td>
                        <td class="p-4 text-slate-300">По акту осмотра/экспертизы</td>
                        <td class="p-4 text-slate-400">Проверочные стенды, евро-розетки, Bluetooth-тесты</td>
                    </tr>
                    <tr class="hover:bg-slate-900/10 transition-colors">
                        <td class="p-4 font-bold text-white">Крупный габарит (Умный дом)</td>
                        <td class="p-4 text-orange-400/90">5 calendarных дней</td>
                        <td class="p-4 text-slate-300">Через складскую зону С</td>
                        <td class="p-4 text-slate-400">Помощь консультанта при переносе до автомобиля</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once 'footer.php'; ?>