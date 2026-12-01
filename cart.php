<?php
session_start();
require_once 'config/db.php';

// Обновление количества
if (isset($_POST['update_qty'])) {
    $id = $_POST['product_id'];
    $qty = max(1, (int)$_POST['quantity']);
    $_SESSION['cart'][$id] = $qty;
    header("Location: cart.php");
    exit;
}

// Удаление товара
if (isset($_POST['remove'])) {
    unset($_SESSION['cart'][$_POST['remove']]);
    header("Location: cart.php");
    exit;
}

// Получаем товары в корзине
$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', array_map('intval', $ids));
    $query = "SELECT * FROM products WHERE id IN ($ids_string)";
    $result = mysqli_query($link, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $qty = $_SESSION['cart'][$row['id']];
        $subtotal = $row['price'] * $qty;
        $cart_items[] = [
            'product' => $row,
            'quantity' => $qty,
            'subtotal' => $subtotal
        ];
        $total += $subtotal;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина - Chef Chop</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1 class="section-title"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#1f1f1f"><path d="M200-80q-33 0-56.5-23.5T120-160v-480q0-33 23.5-56.5T200-720h80q0-83 58.5-141.5T480-920q83 0 141.5 58.5T680-720h80q33 0 56.5 23.5T840-640v480q0 33-23.5 56.5T760-80H200Zm0-80h560v-480H200v480Zm421.5-298.5Q680-517 680-600h-80q0 50-35 85t-85 35q-50 0-85-35t-35-85h-80q0 83 58.5 141.5T480-400q83 0 141.5-58.5ZM360-720h240q0-50-35-85t-85-35q-50 0-85 35t-35 85ZM200-160v-480 480Z"/></svg>Корзина</h1>
            
            <?php if (empty($cart_items)): ?>
                <div style="text-align: center; padding: 60px; background: white; border-radius: 20px;">
                    <p style="font-size: 18px;">Ваша корзина пуста</p>
                    <a href="catalog.php" class="slide-btn" style="display: inline-block; margin-top: 20px;">Перейти в каталог</a>
                </div>
            <?php else: ?>
                <div class="cart-table">
                    <div class="cart-header">
                        <span>Товар</span>
                        <span>Цена</span>
                        <span>Количество</span>
                        <span>Сумма</span>
                    </div>
                    
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <img src="<?= $item['product']['img'] ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                <div>
                                    <strong><?= htmlspecialchars($item['product']['title']) ?></strong>
                                </div>
                            </div>
                            <span><?= number_format($item['product']['price'], 0, '', ' ') ?> ₽</span>
                            <form method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" style="width: 60px; padding: 8px; border-radius: 10px; border: 1px solid #ddd;">
                                <button type="submit" name="update_qty" style="background: #c4bcb0; border: none; padding: 8px 12px; border-radius: 10px; cursor: pointer;">Опа</button>
                            </form>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <span style="font-weight: bold; font-size: 18px;"><?= number_format($item['subtotal'], 0, '', ' ') ?> ₽</span>
                                <form method="POST">
                                    <button type="submit" name="remove" value="<?= $item['product']['id'] ?>" style="background: #e11d48; color: white; border: none; padding: 8px 15px; border-radius: 10px; cursor: pointer;">Удалить</button>
                                </form>


</div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-total">
                    Итого: <span style="color: #2c365a;"><?= number_format($total, 0, '', ' ') ?> ₽</span>
                </div>
                
                <div style="text-align: center; margin-top: 30px;">
                    <a href="checkout.php" class="btn" style="width: auto; padding: 15px 40px;">Оформить заказ →</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>