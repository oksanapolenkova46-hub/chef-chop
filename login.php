<?php
session_start();

// Если уже авторизован, перенаправляем
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Логин и пароль для входа в админку
    if ($login === 'admin' && $password === 'chef123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = 'Администратор';
        header("Location: index.php");
        exit;
    } else {
        $error = "❌ Неверный логин или пароль!";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель | Chef Chop</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #2c365a 0%, #1a2340 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            max-width: 450px;
            width: 100%;
            margin: 20px;
        }
        .login-card {
            background: white;
            border-radius: 30px;
            padding: 45px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }
        .login-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2c365a, #1a2340);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
        }
        .login-card h2 {
            color: #2c365a;
            margin-bottom: 10px;
        }
        .login-card p {
            color: #666;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c365a;
        }
        .form-group input {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #ddd;
            border-radius: 15px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .form-group input:focus {
            border-color: #c4bcb0;
            outline: none;
            box-shadow: 0 0 0 3px rgba(196, 188, 176, 0.2);
        }
        .login-btn {
            background: #2c365a;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 40px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        .error-message {
            background: rgba(225, 29, 72, 0.1);
            color: #e11d48;
            padding: 12px;
            border-radius: 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo"><svg xmlns="http://www.w3.org/2000/svg" height="50px" viewBox="0 -960 960 960" width="50px" fill="#c4bcb0"><path d="M200-120v-400q-33 0-56.5-23.5T120-600v-212q0-12 8-20t20-8q12 0 20 8t8 20v132h36v-132q0-12 8-20t20-8q12 0 20 8t8 20v132h36v-132q0-12 8-20t20-8q12 0 20 8t8 20v212q0 33-23.5 56.5T280-520v400h-80Zm280 0v-404q-42-20-61-62.5T400-676q0-63 31.5-113.5T520-840q57 0 88.5 50.5T640-676q0 47-19 89.5T560-524v404h-80Zm200 0v-720q66 0 113 47t47 113v240h-80v320h-80Z"/></svg></div>
            <h2>Chef Chop Admin</h2>
            <p>Войдите в панель управления</p>
            
            <?php if ($error): ?>
                <div class="error-message"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Логин</label>
                    <input type="text" name="login">
                </div>
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password">
                </div>
                <button type="submit" name="admin_login" class="login-btn">Войти в админ-панель</button>
            </form>
        </div>
    </div>
</body>
</html>