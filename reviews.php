<?php 
require_once 'db.php';
require_once 'header.php'; 


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name']) && !empty($_POST['text'])) {
    $name = trim($_POST['name']);
    $text = trim($_POST['text']);
    $stars = isset($_POST['stars']) ? intval($_POST['stars']) : 5;

    try {
       
        $stmt = $db->prepare("INSERT INTO reviews (name, text, stars) VALUES (?, ?, ?)");
        $stmt->execute([$name, $text, $stars]);
        
        
        header("Location: reviews.php");
        exit;
    } catch (PDOException $e) {
        echo "<div class='bg-rose-500/20 text-rose-400 p-4 rounded-xl mb-4'>Ошибка сохранения: " . $e->getMessage() . "</div>";
    }
}


try {
    $query = $db->query("SELECT * FROM reviews ORDER BY id DESC");
    $reviews = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка загрузки отзывов: " . $e->getMessage());
}
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-6xl mx-auto">
    
    <div class="lg:col-span-4 bg-slate-950 border border-slate-800 p-6 rounded-2xl h-fit space-y-4">
        <div>
            <h2 class="text-xl font-bold text-white">Рейтинг нашего ПВЗ</h2>
            <div class="flex items-center gap-2 mt-1">
                <span class="text-3xl font-black text-orange-400">5.0</span>
                <span class="text-amber-400 tracking-widest text-sm">★★★★★</span>
               
            </div>
        </div>

        <form action="reviews.php" method="POST" class="space-y-3 pt-4 border-t border-slate-900">
            <h3 class="text-xs uppercase font-bold text-slate-400">Написать отзыв</h3>
            
            <input type="text" name="name" placeholder="Ваше имя" required 
                   class="w-full bg-slate-900 border border-slate-800 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-orange-500">
            
            <select name="stars" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-3 text-xs text-slate-400 focus:outline-none focus:border-orange-500">
                <option value="5">5 Звезд — Отлично</option>
                <option value="4">4 Звезды — Хорошо</option>
                <option value="3">3 Звезды — Удовлетворительно</option>
                <option value="2">2 Звезды — Плохо</option>
                <option value="1">1 Звезда — Ужасно</option>
            </select>

            <textarea name="text" placeholder="Поделитесь впечатлениями от сервиса или работы консультантов..." rows="4" required 
                      class="w-full bg-slate-900 border border-slate-800 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-orange-500"></textarea>
            
            <button type="submit" class="w-full bg-orange-500 text-slate-950 font-black py-3 rounded-xl text-xs transition hover:bg-orange-600">
                Отправить
            </button>
        </form>
    </div>
    
    <div class="lg:col-span-8 space-y-4">
        <h2 class="text-xl font-bold text-white flex items-center gap-2">
            💬 Мнения наших посетителей 
        </h2>
        
        <?php if (empty($reviews)): ?>
            <div class="p-8 bg-slate-950 border border-slate-800 rounded-2xl text-center text-slate-500 text-sm">
                Отзывов пока нет. Будьте первым, кто оставит свое мнение!
            </div>
        <?php else: ?>
            <?php foreach($reviews as $rev): 
              
                $stars_visual = str_repeat('★', $rev['stars']);
            ?>
                <div class="bg-slate-950 border border-slate-800 p-5 rounded-2xl space-y-2">
                    <div class="flex justify-between items-center">
                        <strong class="text-sm text-white"><?php echo htmlspecialchars($rev['name']); ?></strong>
                        <span class="text-amber-400 text-xs tracking-wider"><?php echo $stars_visual; ?></span>
                    </div>
                    <p class="text-slate-400 text-xs md:text-sm leading-relaxed">
                        <?php echo htmlspecialchars($rev['text']); ?>
                    </p>
                    <div class="text-[10px] text-slate-600 text-right font-mono">
                        Добавлено: <?php echo $rev['created_at']; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>