<?php
session_start();
require_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$product = getProductById($link, $id);

if (!$product) {
    header("Location: catalog.php");
    exit;
}

// Добавление в корзину
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $qty = max(1, (int)$_POST['quantity']);
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][$id] = isset($_SESSION['cart'][$id]) ? $_SESSION['cart'][$id] + $qty : $qty;
    header("Location: cart.php");
    exit;
}

// Получаем характеристики
$characteristics = explode("\n", $product['characteristics'] ?? '');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['title']) ?> - Chef Chop</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        .product-page {
            padding: 40px 0;
        }
        .product-main {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: white;
            padding: 30px;
        }
        .product-gallery img {
            width: 100%;
            border-radius: 15px;
        }
        .product-price {
            font-size: 36px;
            font-weight: bold;
            color: #2c365a;
            margin: 20px 0;
        }
        .product-char {
            margin: 20px 0;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 15px;
        }
        .product-char h3 {
            margin-bottom: 15px;
        }
        .product-char ul {
            list-style: none;
            padding-left: 0;
        }
        .product-char li {
            padding: 5px 0;
        }
        .quantity-input {
            width: 80px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            text-align: center;
        }
        @media(max-width: 768px) {
            .product-main {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="product-page">
        <div class="container">
            <a href="catalog.php" style="color: #2c365a; text-decoration: none; margin-bottom: 20px; display: inline-block;">← Назад в каталог</a>
            
            <div class="product-main">
                <div class="product-gallery">
                    <img src="<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['title']) ?>">
                </div>
                
                <div class="product-info">
                    <h1 style="font-size: 32px;"><?= htmlspecialchars($product['title']) ?></h1>
                    <div class="product-price">
                        <?= number_format($product['price'], 0, '', ' ') ?> ₽
                        <?php if ($product['old_price']): ?>
                            <span style="font-size: 20px; color: #999; text-decoration: line-through; margin-left: 15px;">
                                <?= number_format($product['old_price'], 0, '', ' ') ?> ₽
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-description">
                        <h3>Описание</h3>
                        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    </div>
                    
                    <?php if (!empty($characteristics) && $characteristics[0]): ?>
                        <div class="product-char">
                            <h3>Характеристики</h3>
                            <ul>
                                <?php foreach ($characteristics as $char): ?>
                                    <?php if (trim($char)): ?>


<li><?= htmlspecialchars(trim($char)) ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <div class="product-stock" style="margin: 15px 0;">
                        <?php if ($product['in_stock'] > 0): ?>
                            <span style="color: green;">✅ В наличии (<?= $product['in_stock'] ?> шт.)</span>
                        <?php else: ?>
                            <span style="color: red;">❌ Нет в наличии</span>
                        <?php endif; ?>
                    </div>
                    
                    <form method="POST" style="display: flex; gap: 15px; align-items: center; margin-top: 20px;">
                        <input type="number" name="quantity" value="1" min="1" max="<?= $product['in_stock'] ?>" class="quantity-input">
                        <button type="submit" name="add_to_cart" class="btn" style="width: auto; padding: 12px 30px;">🛒 Добавить в корзину</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>