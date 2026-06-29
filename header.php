<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isset($_SESSION['client_id']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ПВЗ-Экспресс</title>
    
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex flex-col text-slate-100">

  <header class="bg-slate-950/80 backdrop-blur-md border-b border-slate-800/80 sticky top-0 z-50 h-28 flex items-center">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 w-full flex items-center justify-between">
        
        <a href="index.php" class="flex items-center transition active:scale-95 shrink-0 block">
            <img src="img/logo.png" alt="ПВЗ-Экспресс" class="h-20 sm:h-24 w-auto object-contain min-w-[150px] block">
        </a>

        <nav class="hidden lg:flex items-center gap-6 text-xs font-bold uppercase tracking-wider text-slate-400">
            <a href="index.php" class="hover:text-white transition">Новые поступления</a>
            <a href="brands.php" class="hover:text-white transition">Бренды</a>
            <a href="returns.php" class="hover:text-white transition">Условия возврата</a>
            <a href="schedule.php" class="hover:text-white transition">График работы</a>
            <a href="reviews.php" class="hover:text-white transition">Отзывы</a>
            <a href="contacts.php" class="hover:text-white transition">Контакты</a>
        </nav>

        <div class="flex items-center gap-4 text-xs font-bold shrink-0">
            <?php if ($is_logged_in): ?>
                <a href="profile.php" class="bg-orange-500 text-slate-950 px-5 py-3 rounded-xl transition font-black shadow-lg shadow-orange-500/10">Профиль</a>
                <a href="logout.php" class="hidden sm:inline-block bg-slate-800 text-slate-300 font-bold px-4 py-3 rounded-xl hover:bg-rose-500 hover:text-slate-950 transition">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="bg-slate-800 text-slate-300 font-bold px-5 py-3 rounded-xl hover:bg-orange-500 hover:text-slate-950 transition">Войти</a>
                <a href="register.php" class="bg-orange-500 text-slate-950 px-5 py-3 rounded-xl transition font-black shadow-lg shadow-orange-500/10">Регистрация</a>
            <?php endif; ?>
            
            <button id="burgerBtn" class="lg:hidden text-slate-400 hover:text-white p-2 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobileMenu" class="hidden lg:hidden absolute top-28 left-0 w-full bg-slate-950 border-t border-slate-800 px-4 py-4 space-y-2 font-bold text-xs uppercase tracking-wider text-slate-400">
        <a href="index.php" class="block py-2.5 px-3 hover:bg-slate-900 rounded-xl hover:text-white transition">Новые поступления</a>
        <a href="brands.php" class="block py-2.5 px-3 hover:bg-slate-900 rounded-xl hover:text-white transition">Бренды</a>
        <a href="returns.php" class="block py-2.5 px-3 hover:bg-slate-900 rounded-xl hover:text-white transition">Условия возврата</a>
        <a href="schedule.php" class="block py-2.5 px-3 hover:bg-slate-900 rounded-xl hover:text-white transition">График работы</a>
        <a href="reviews.php" class="block py-2.5 px-3 hover:bg-slate-900 rounded-xl hover:text-white transition">Отзывы</a>
        <a href="contacts.php" class="block py-2.5 px-3 hover:bg-slate-900 rounded-xl hover:text-white transition">Контакты</a>
        
        <div class="border-t border-slate-900 my-2 pt-2 space-y-2">
            <?php if ($is_logged_in): ?>
                <a href="logout.php" class="block py-2.5 px-3 bg-slate-900 border border-slate-800 rounded-xl text-rose-400 text-center font-black">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="block py-2.5 px-3 bg-slate-900 border border-slate-800 rounded-xl text-center text-slate-200">Войти</a>
                <a href="register.php" class="block py-2.5 px-3 bg-orange-500 rounded-xl text-slate-950 text-center font-black">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<script>
    document.getElementById('burgerBtn').addEventListener('click', function() {
        var menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    });
</script>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 py-8">