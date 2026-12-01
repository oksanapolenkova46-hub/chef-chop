<?php
session_start();
require_once 'config/db.php';

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$user_name = isset($_SESSION['user']) ? $_SESSION['user'] : '';
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

$order_placed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $name = mysqli_real_escape_string($link, trim($_POST['name']));
    $email = mysqli_real_escape_string($link, trim($_POST['email']));
    $phone = mysqli_real_escape_string($link, trim($_POST['phone']));
    $address = mysqli_real_escape_string($link, trim($_POST['address']));
    $delivery = mysqli_real_escape_string($link, $_POST['delivery']);
    $payment = mysqli_real_escape_string($link, $_POST['payment']);
    
    // Получаем товары
    $ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', array_map('intval', $ids));
    $query = "SELECT * FROM products WHERE id IN ($ids_string)";
    $result = mysqli_query($link, $query);
    
    $items_list = [];
    $total = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $qty = $_SESSION['cart'][$row['id']];
        $subtotal = $row['price'] * $qty;
        $total += $subtotal;
        $items_list[] = $row['title'] . ' x' . $qty . ' = ' . $subtotal . '₽';
    }
    
    $items_text = implode(', ', $items_list);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';
    
    $insert = "INSERT INTO orders (user_id, user_name, user_email, phone, address, delivery_method, payment_method, total, items) 
               VALUES ($user_id, '$name', '$email', '$phone', '$address', '$delivery', '$payment', '$total', '$items_text')";
    
    if (mysqli_query($link, $insert)) {
        unset($_SESSION['cart']);
        $order_placed = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформление заказа - Chef Chop</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1 class="section-title">Оформление заказа</h1>
            
            <?php if ($order_placed): ?>
                <div style="text-align: center; padding: 60px; background: white; border-radius: 20px;">
                    <h2>Заказ успешно оформлен!</h2>
                    <p>Наш менеджер свяжется с вами в ближайшее время.</p><br><br>
                    <a href="catalog.php" class="btn" style="width: auto; margin-top: 20px;">Продолжить покупки</a>
                </div>
            <?php else: ?>
                <div style="max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 20px;">
                    <form method="POST">
                        <div class="form-group">
                            <label>Ваше имя *</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($user_name) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user_email) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Телефон *</label>
                            <input type="tel" name="phone" required placeholder="+7 (999) 123-45-67">
                        </div>
                        <div class="form-group">
                            <label>Адрес доставки *</label>
                            <textarea name="address" rows="3" required placeholder="Город, улица, дом, квартира"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Способ доставки</label>
                            <select name="delivery">
                                <option value="courier">Курьером (300 ₽)</option>
                                <option value="pickup">Самовывоз (бесплатно)</option>
                                <option value="post">Почта России (500 ₽)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Способ оплаты</label>
                            <select name="payment">
                                <option value="card">Банковская карта онлайн</option>
                                <option value="cash">Наличные при получении</option>
                                <option value="sbp">СБП</option>
                            </select>
                        </div>
                        <button type="submit" name="place_order" class="btn">Подтвердить заказ</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>