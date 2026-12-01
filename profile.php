<?php
session_start();
require_once 'config/db.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Получаем данные пользователя
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($link, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Обработка обновления профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($link, trim($_POST['name']));
    $phone = mysqli_real_escape_string($link, trim($_POST['phone']));
    $address = mysqli_real_escape_string($link, trim($_POST['address']));
    
    if (empty($name)) {
        $error_message = "Имя не может быть пустым!";
    } else {
        $update_query = "UPDATE users SET name = '$name', phone = '$phone', address = '$address' WHERE id = $user_id";
        if (mysqli_query($link, $update_query)) {
            $_SESSION['user'] = $name;
            $success_message = "✅ Профиль успешно обновлен!";
            // Обновляем данные в переменной
            $user['name'] = $name;
            $user['phone'] = $phone;
            $user['address'] = $address;
        } else {
            $error_message = "Ошибка при обновлении профиля!";
        }
    }
}

// Обработка смены пароля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Проверка текущего пароля
    if (!password_verify($current_password, $user['password'])) {
        $error_message = "Неверный текущий пароль!";
    } elseif (strlen($new_password) < 6) {
        $error_message = "Новый пароль должен содержать не менее 6 символов!";
    } elseif ($new_password !== $confirm_password) {
        $error_message = "Пароли не совпадают!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $update_query = "UPDATE users SET password = '$hashed_password' WHERE id = $user_id";
        if (mysqli_query($link, $update_query)) {
            $success_message = "✅ Пароль успешно изменен!";
        } else {
            $error_message = "❌ Ошибка при смене пароля!";
        }
    }
}

// Получаем заказы пользователя
$orders = [];
$query = "SELECT * FROM orders WHERE user_id = $user_id OR user_email = '{$user['email']}' ORDER BY id DESC";
$result = mysqli_query($link, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | Chef Chop</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        .profile-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .profile-header {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #2c365a, #1a2340);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
        }
        
        .profile-info h2 {
            color: #2c365a;
            margin-bottom: 5px;
        }
        
        .profile-info p {
            color: #666;
        }
        
        .profile-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            flex-wrap: wrap;
        }
        
        .tab-btn {
            padding: 12px 28px;
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 30px 30px 0 0;
            transition: all 0.3s ease;
            color: #666;
        }
        
        .tab-btn.active {
            background: #2c365a;
            color: white;
        }
        
        .tab-btn:hover:not(.active) {
            background: #c4bcb0;
            color: #2c365a;
        }
        
        .tab-content {
            display: none;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .info-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-label {
            width: 150px;
            font-weight: 600;
            color: #2c365a;
        }
        
        .info-value {
            flex: 1;
            color: #555;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c365a;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            max-width: 400px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #c4bcb0;
            outline: none;
            box-shadow: 0 0 0 3px rgba(196, 188, 176, 0.2);
        }
        
        .btn-save {
            background: #2c365a;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .btn-save:hover {
            background: #c4bcb0;
            color: #2c365a;
            transform: translateY(-2px);
        }
        
        .orders-table {
            width: 100%;
            overflow-x: auto;
        }
        
        .orders-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .orders-table th,
        .orders-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .orders-table th {
            background: #f5f5f5;
            color: #2c365a;
            font-weight: 600;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-new { background: #ffe0e0; color: #e11d48; }
        .status-processing { background: #fff0e0; color: #ff9800; }
        .status-shipped { background: #e0e8ff; color: #2196f3; }
        .status-delivered { background: #e0ffe0; color: #4caf50; }
        .status-cancelled { background: #e0e0e0; color: #666; }
        
        .order-details {
            cursor: pointer;
            color: #2c365a;
            text-decoration: underline;
        }
        
        .order-details:hover {
            color: #c4bcb0;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }
        
        .success-message {
            background: rgba(76, 175, 80, 0.1);
            color: #4caf50;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .error-message {
            background: rgba(225, 29, 72, 0.1);
            color: #e11d48;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .empty-orders {
            text-align: center;
            padding: 50px;
            color: #666;
        }
        
        .empty-orders a {
            color: #2c365a;
            text-decoration: underline;
        }
        
        @media(max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
            
            .tab-btn {
                padding: 8px 16px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="profile-container">
        <!-- Шапка профиля -->
        <div class="profile-header">
            <div class="profile-avatar">
                <svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#e0e0e0"><path d="M80-40v-80h800v80H80Zm80-120v-240q-33-54-51-114.5T91-638q0-61 15.5-120T143-874q8-21 26-33.5t40-12.5q31 0 53 21t18 50l-11 91q-6 48 8.5 91t43.5 75.5q29 32.5 70 52t89 19.5q60 0 120.5 12.5T706-472q45 23 69.5 58.5T800-326v166H160Zm80-80h480v-86q0-24-12-42.5T674-398q-41-20-95-31t-99-11q-66 0-122.5-27t-96-72.5Q222-585 202-644.5T190-768q-10 30-14.5 64t-4.5 66q0 58 20.5 111.5T240-422v182Zm127-367q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47Zm169.5-56.5Q560-687 560-720t-23.5-56.5Q513-800 480-800t-56.5 23.5Q400-753 400-720t23.5 56.5Q447-640 480-640t56.5-23.5ZM320-160v-37q0-67 46.5-115T480-360h160v80H480q-34 0-57 24.5T400-197v37h-80Zm160-80Zm0-480Z"/></svg>
            </div>
            <div class="profile-info">
                <h2><?= htmlspecialchars($user['name']) ?></h2>
                <p><?= htmlspecialchars($user['email']) ?></p>
                <p>Дата регистрации: <?= date('d.m.Y', strtotime($user['created_at'])) ?></p>
            </div>
        </div>
        
        <!-- Вкладки -->
        <div class="profile-tabs">
            <button class="tab-btn active" data-tab="info">Личные данные</button>
            <button class="tab-btn" data-tab="orders">Мои заказы</button>
            <button class="tab-btn" data-tab="password">Сменить пароль</button>
        </div>
        
        <!-- Вкладка: Личные данные -->
        <div class="tab-content active" id="tab-info">
            <?php if ($success_message): ?>
                <div class="success-message"><?= $success_message ?></div>
            <?php endif; ?>
            <?php if ($error_message): ?>
                <div class="error-message"><?= $error_message ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email (изменение недоступно)</label>
                    <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background: #f5f5f5;">
                    <small style="color: #666;">Email нельзя изменить для безопасности аккаунта</small>
                </div>
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+7 (999) 123-45-67">
                </div>
                <div class="form-group">
                    <label>Адрес доставки</label>
                    <textarea name="address" rows="3" placeholder="Город, улица, дом, квартира"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                </div>
                <button type="submit" name="update_profile" class="btn-save">Сохранить изменения</button>
            </form>
        </div>
        
        <!-- Вкладка: Мои заказы -->
        <div class="tab-content" id="tab-orders">
            <h3 style="margin-bottom: 20px;">История заказов</h3>
            
            <?php if (empty($orders)): ?>
                <div class="empty-orders">
                    <p>У вас пока нет заказов</p>
                    <p><a href="catalog.php">Перейти в каталог и сделать первый заказ</a></p>
                </div>
            <?php else: ?>
                <div class="orders-table">
                    <table>
                        <thead>
                            <tr>
                                <th>№ заказа</th>
                                <th>Дата</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                                <th>Детали</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                                <td><?= number_format($order['total'], 0, '', ' ') ?> ₽</td>
                                <td>
                                    <span class="status-badge <?= $status_labels[$order['status']]['class'] ?? 'status-new' ?>">
                                        <?= $status_labels[$order['status']]['text'] ?? 'Новый' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="#" class="order-details" onclick="showOrderDetails(<?= htmlspecialchars(json_encode($order)) ?>); return false;">Подробнее</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Вкладка: Сменить пароль -->
        <div class="tab-content" id="tab-password">
            <form method="POST">
                <div class="form-group">
                    <label>Текущий пароль</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>Новый пароль</label>
                    <input type="password" name="new_password" required>
                    <small>Минимум 6 символов</small>
                </div>
                <div class="form-group">
                    <label>Подтвердите новый пароль</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" name="change_password" class="btn-save">Сменить пароль</button>
            </form>
        </div>
    </div>
    
    <!-- Модальное окно с деталями заказа -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Детали заказа #<span id="modalOrderId"></span></h3>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalContent"></div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Переключение вкладок
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const tabId = btn.getAttribute('data-tab');
                
                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));
                
                btn.classList.add('active');
                document.getElementById(`tab-${tabId}`).classList.add('active');
            });
        });
        
        // Показ деталей заказа
        function showOrderDetails(order) {
            document.getElementById('modalOrderId').textContent = order.id;
            
            const items = order.items.split(', ');
            let itemsHtml = '<div style="margin: 15px 0;"><strong>Состав заказа:</strong></div><ul style="margin: 10px 0 20px 20px;">';
            items.forEach(item => {
                itemsHtml += `<li>${item}</li>`;
            });
            itemsHtml += '</ul>';
            
            const statusLabels = {
                'new': 'Новый',
                'processing': 'В обработке',
                'shipped': ' Отправлен',
                'delivered': 'Доставлен',
                'cancelled': ' Отменен'
            };
            
            const modalContent = `
                <div style="line-height: 1.8;">
                    <p><strong>Дата заказа:</strong> ${new Date(order.created_at).toLocaleDateString('ru-RU')}</p>
                    <p><strong> Получатель:</strong> ${order.user_name}</p>
                    <p><strong> Телефон:</strong> ${order.phone}</p>
                    <p><strong> Адрес доставки:</strong> ${order.address}</p>
                    <p><strong> Способ доставки:</strong> ${order.delivery_method === 'courier' ? 'Курьером' : (order.delivery_method === 'pickup' ? 'Самовывоз' : 'Почта России')}</p>
                    <p><strong> Способ оплаты:</strong> ${order.payment_method === 'card' ? 'Банковская карта' : (order.payment_method === 'cash' ? 'Наличные' : 'СБП')}</p>
                    ${itemsHtml}
                    <p style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
                        <strong>Итого к оплате:</strong> ${new Intl.NumberFormat().format(order.total)} ₽
                    </p>
                    <p><strong> Статус заказа:</strong> <span class="status-badge ${order.status === 'new' ? 'status-new' : (order.status === 'processing' ? 'status-processing' : (order.status === 'shipped' ? 'status-shipped' : (order.status === 'delivered' ? 'status-delivered' : 'status-cancelled')))}">${statusLabels[order.status] || '🆕 Новый'}</span></p>
                </div>
            `;
            
            document.getElementById('modalContent').innerHTML = modalContent;
            document.getElementById('orderModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }
        
        // Закрытие модального окна при клике вне его
        window.onclick = function(event) {
            const modal = document.getElementById


('orderModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>