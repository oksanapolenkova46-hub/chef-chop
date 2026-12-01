<?php
// register.php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($link, trim($_POST['name']));
    $email = mysqli_real_escape_string($link, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Заполните все поля!";
    } elseif ($password !== $confirm_password) {
        $error = "Пароли не совпадают!";
    } elseif (strlen($password) < 6) {
        $error = "Пароль должен быть не менее 6 символов!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введите корректный Email!";
    } else {
        $check = mysqli_query($link, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Пользователь с таким Email уже существует!";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $insert = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed')";
            if (mysqli_query($link, $insert)) {
                $success = "Регистрация успешна! Теперь вы можете войти.";
            } else {
                $error = "Ошибка регистрации!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация - Chef Chop</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <div class="form-container">
            <h2 style="text-align: center; margin-bottom: 30px;">Регистрация</h2>
            <?php if ($error): ?>
                <div style="color: #e11d48; background: #ffe0e0; padding: 12px; border-radius: 10px; margin-bottom: 20px;"><?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div style="color: green; background: #e0ffe0; padding: 12px; border-radius: 10px; margin-bottom: 20px;"><?= $success ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Подтвердите пароль</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn">Зарегистрироваться</button>
            </form>
            <p style="text-align: center; margin-top: 20px;">Уже есть аккаунт? <a href="login.php" style="color: #2c365a;">Войти</a></p>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>