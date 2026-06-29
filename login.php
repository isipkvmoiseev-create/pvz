<?php

ob_start();


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once 'db.php';

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (!empty($email) && !empty($password)) {
        try {
            $stmt = $db->prepare("SELECT * FROM clients WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $client = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($client && $client['password'] === $password) {
                $_SESSION['client_id'] = $client['id'];
                $_SESSION['client_name'] = $client['name'];
                $_SESSION['client_email'] = $client['email'];
                
       
                unset($_SESSION['user_role']); 

             
                header("Location: profile.php");
                exit;
            } else {
                $error = "Неверный Email или Пароль!";
            }
        } catch (PDOException $e) {
            $error = "Ошибка базы данных: " . $e->getMessage();
        }
    } else {
        $error = "Пожалуйста, заполните все поля!";
    }
}


require_once 'header.php';
?>

<div class="max-w-md mx-auto my-12 bg-slate-950 border border-slate-800 p-8 rounded-3xl shadow-2xl">
    <h2 class="text-2xl font-black text-white text-center mb-2">Вход в личный кабинет</h2>
    <p class="text-xs text-slate-500 text-center mb-6">Введите ваши данные для доступа к посылкам</p>

    <?php if (!empty($error)): ?>
        <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 p-3 rounded-xl text-xs text-center mb-4 font-medium">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="space-y-4">
        <div>
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Email (Логин)</label>
            <input type="email" name="email" required placeholder="example@mail.ru" 
                   class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition">
        </div>

        <div>
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Пароль</label>
            <input type="password" name="password" required placeholder="••••••••" 
                   class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition">
        </div>

        <button type="submit" 
                class="w-full bg-orange-500 hover:bg-orange-600 text-slate-950 font-black py-3 rounded-xl text-sm transition shadow-lg shadow-orange-500/10">
            Войти в профиль
        </button>
    </form>
    
    <div class="mt-6 text-center text-xs text-slate-500">
        Нет аккаунта? <a href="register.php" class="text-orange-400 hover:underline">Зарегистрироваться</a>
    </div>
</div>

<?php 

require_once 'footer.php'; 
ob_end_flush();
?>