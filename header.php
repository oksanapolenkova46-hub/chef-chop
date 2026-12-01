<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';
$categories = getCategories($link);
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Chop - Профессиональные ножи</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=flatware" />
</head>
<body>
    <header class="header">
        <div class="container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><span class="material-symbols-outlined">flatware</span></div>
                <div class="logo-text">
                    <h1>Chef Chop</h1>
                    <p>Профессиональные ножи</p>
                </div>
            </a>
            
            <nav class="nav-menu">
                <a href="index.php" class="nav-link">Главная</a>
                <a href="catalog.php" class="nav-link">Каталог</a>
                <a href="about.php" class="nav-link">О нас</a>
                <a href="contacts.php" class="nav-link">Контакты</a>
                <a href="cart.php" class="nav-link cart-link">Корзина
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-count"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
                
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="profile.php" class="nav-link"><?= htmlspecialchars($_SESSION['user']) ?></a>
                    <a href="logout.php" class="nav-link"> Выйти</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link">Войти</a>
                    <a href="register.php" class="nav-link">Регистрация</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>