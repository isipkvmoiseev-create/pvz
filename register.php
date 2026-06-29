<?php

ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (!empty($name) && !empty($email) && !empty($password)) {
        try {
            
            $checkStmt = $db->prepare("SELECT id FROM clients WHERE email = ? LIMIT 1");
            $checkStmt->execute([$email]);
            
            if ($checkStmt->fetch()) {
                $error = "Пользователь с таким Email уже зарегистрирован!";
            } else {
                
                $insertStmt = $db->prepare("INSERT INTO clients (name, email, password) VALUES (?, ?, ?)");
                $insertStmt->execute([$name, $email, $password]);
                
              
                $newClientId = $db->lastInsertId();

               
                $_SESSION['client_id'] = $newClientId;
                $_SESSION['client_name'] = $name;
                $_SESSION['client_email'] = $email;
                
               
                unset($_SESSION['user_role']);

                header("Location: profile.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Ошибка базы данных: " . $e->getMessage();
        }
    } else {
        $error = "Пожалуйста, заполните все поля формы!";
    }
}


require_once 'header.php';
?>

<div class="max-w-md mx-auto my-12 bg-slate-950 border border-slate-800 p-8 rounded-3xl shadow-2xl">
    <h2 class="text-2xl font-black text-white text-center mb-2">Регистрация</h2>
    <p class="text-xs text-slate-500 text-center mb-6">Создайте аккаунт для отслеживания ваших посылок</p>

    <?php if (!empty($error)): ?>
        <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 p-3 rounded-xl text-xs text-center mb-4 font-medium">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="POST" class="space-y-4">
        <div>
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Ваше ФИО</label>
            <input type="text" name="name" required placeholder="Иванов Иван Иванович" 
                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                   class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition">
        </div>

        <div>
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Email (Логин)</label>
            <input type="email" name="email" required placeholder="example@mail.ru" 
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                   class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition">
        </div>

        <div>
            <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Пароль</label>
            <input type="password" name="password" required placeholder="Придумайте пароль" 
                   class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-orange-500 transition">
        </div>

        <button type="submit" 
                class="w-full bg-orange-500 hover:bg-orange-600 text-slate-950 font-black py-3 rounded-xl text-sm transition shadow-lg shadow-orange-500/10">
            Зарегистрироваться
        </button>
    </form>
    
    <div class="mt-6 text-center text-xs text-slate-500">
        Уже есть аккаунт? <a href="login.php" class="text-orange-400 hover:underline">Войти в профиль</a>
    </div>
</div>

<?php 

require_once 'footer.php'; 
ob_end_flush();
?>