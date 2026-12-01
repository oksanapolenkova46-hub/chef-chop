<?php
session_start();
require_once '../config/db.php';

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Получаем статистику
$stats = [];

// Количество товаров
$result = mysqli_query($link, "SELECT COUNT(*) as count FROM products");
$stats['products'] = mysqli_fetch_assoc($result)['count'];

// Количество категорий
$result = mysqli_query($link, "SELECT COUNT(*) as count FROM categories");
$stats['categories'] = mysqli_fetch_assoc($result)['count'];

// Количество заказов
$result = mysqli_query($link, "SELECT COUNT(*) as count FROM orders");
$stats['orders'] = mysqli_fetch_assoc($result)['count'];

// Количество непрочитанных сообщений
$result = mysqli_query($link, "SELECT COUNT(*) as count FROM messages WHERE is_read = 0");
$stats['unread_messages'] = mysqli_fetch_assoc($result)['count'];

// Общая выручка
$result = mysqli_query($link, "SELECT SUM(total) as total FROM orders");
$stats['total_sales'] = mysqli_fetch_assoc($result)['total'] ?? 0;

// Количество пользователей
$result = mysqli_query($link, "SELECT COUNT(*) as count FROM users");
$stats['users'] = mysqli_fetch_assoc($result)['count'];

// Последние заказы
$recent_orders = [];
$result = mysqli_query($link, "SELECT * FROM orders ORDER BY id DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($result)) {
    $recent_orders[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | Chef Chop</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #eee8df; font-family: 'Poppins', sans-serif; }
        .admin-container { display: flex; min-height: 100vh; }
        
        /* Боковое меню */
        .admin-sidebar {
            width: 280px;
            background: #2c365a;
            color: white;
            padding: 30px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-logo {
            text-align: center;
            padding: 0 20px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 30px;
        }
        .sidebar-logo h2 {
            color: #c4bcb0;
            margin-top: 10px;
        }
        .sidebar-menu { list-style: none; padding: 0 20px; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: #eee8df;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(196, 188, 176, 0.2);
            color: #c4bcb0;
        }
        
        /* Основной контент */
        .admin-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #c4bcb0;
        }
        .admin-header h1 { color: #2c365a; }
        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logout-btn {
            background: #e11d48;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .logout-btn:hover { background: #c41e3a; transform: translateY(-2px); }
        
        /* Статистика */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon { font-size: 40px; }
        .stat-info h3 { font-size: 28px; color: #2c365a; }
        .stat-info p { color: #666; font-size: 14px; }
        
        /* Таблицы */
        .recent-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            width: 100%;
        }
        .recent-table th,
        .recent-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .recent-table th {
            background: #2c365a;
            color: white;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        .status-new { background: #ffe0e0; color: #e11d48; }
        .status-processing { background: #fff0e0; color: #ff9800; }
        .status-delivered { background: #e0ffe0; color: #4caf50; }
        
        @media(max-width: 768px) {
            .admin-sidebar { width: 80px; }
            .sidebar-logo h2, .sidebar-menu a span:last-child { display: none; }
            .admin-content { margin-left: 80px; }
            .sidebar-menu a { justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Боковое меню -->
        <aside class="admin-sidebar">
            <div class="sidebar-logo">
                <div style="font-size: 50px;"><svg xmlns="http://www.w3.org/2000/svg" height="50px" viewBox="0 -960 960 960" width="50px" fill="#c4bcb0"><path d="M200-120v-400q-33 0-56.5-23.5T120-600v-212q0-12 8-20t20-8q12 0 20 8t8 20v132h36v-132q0-12 8-20t20-8q12 0 20 8t8 20v132h36v-132q0-12 8-20t20-8q12 0 20 8t8 20v212q0 33-23.5 56.5T280-520v400h-80Zm280 0v-404q-42-20-61-62.5T400-676q0-63 31.5-113.5T520-840q57 0 88.5 50.5T640-676q0 47-19 89.5T560-524v404h-80Zm200 0v-720q66 0 113 47t47 113v240h-80v320h-80Z"/></svg></div>
                <h2>Chef Chop</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="index.php" class="active"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M640-160v-280h160v280H640Zm-240 0v-640h160v640H400Zm-240 0v-440h160v440H160Z"/></svg><span>Главная</span></a></li>
                <li><a href="products.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M200-640v440h560v-440H640v320l-160-80-160 80v-320H200Zm0 520q-33 0-56.5-23.5T120-200v-499q0-14 4.5-27t13.5-24l50-61q11-14 27.5-21.5T250-840h460q18 0 34.5 7.5T772-811l50 61q9 11 13.5 24t4.5 27v499q0 33-23.5 56.5T760-120H200Zm16-600h528l-34-40H250l-34 40Zm184 80v190l80-40 80 40v-190H400Zm-200 0h560-560Z"/></svg><span>Товары</span></a></li>
                <li><a href="categories.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h240l80 80h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm0 0v-480 480Z"/></svg><span>Категории</span></a></li>
                <li><a href="orders.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h440l200 200v440q0 33-23.5 56.5T760-120H200Zm0-80h560v-400H600v-160H200v560Zm80-80h400v-80H280v80Zm0-320h200v-80H280v80Zm0 160h400v-80H280v80Zm-80-320v160-160 560-560Z"/></svg><span>Заказы</span></a></li>
                <li><a href="messages.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M240-400h320v-80H240v80Zm0-120h480v-80H240v80Zm0-120h480v-80H240v80ZM80-80v-720q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H240L80-80Zm126-240h594v-480H160v525l46-45Zm-46 0v-480 480Z"/></svg><span>Сообщения</span></a></li>
                <li><a href="logout.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M120-120v-80h80v-560q0-33 23.5-56.5T280-840h400q33 0 56.5 23.5T760-760v560h80v80H120Zm160-80h400v-560H280v560Zm120-240q17 0 28.5-11.5T440-480q0-17-11.5-28.5T400-520q-17 0-28.5 11.5T360-480q0 17 11.5 28.5T400-440ZM280-760v560-560Z"/></svg><span>Выход</span></a></li>
            </ul>
        </aside>
        
        <!-- Основной контент -->
        <main class="admin-content">
            <div class="admin-header">
                <h1>Админ панель</h1>
                <div class="admin-user">
                    <span><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#1f1f1f"><path d="M200-120v-400q-33 0-56.5-23.5T120-600v-212q0-12 8-20t20-8q12 0 20 8t8 20v132h36v-132q0-12 8-20t20-8q12 0 20 8t8 20v132h36v-132q0-12 8-20t20-8q12 0 20 8t8 20v212q0 33-23.5 56.5T280-520v400h-80Zm280 0v-404q-42-20-61-62.5T400-676q0-63 31.5-113.5T520-840q57 0 88.5 50.5T640-676q0 47-19 89.5T560-524v404h-80Zm200 0v-720q66 0 113 47t47 113v240h-80v320h-80Z"/></svg></span>
                </div>
            </div>
            
            <!-- Статистика -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#1f1f1f"><path d="M200-640v440h560v-440H640v320l-160-80-160 80v-320H200Zm0 520q-33 0-56.5-23.5T120-200v-499q0-14 4.5-27t13.5-24l50-61q11-14 27.5-21.5T250-840h460q18 0 34.5 7.5T772-811l50 61q9 11 13.5 24t4.5 27v499q0 33-23.5 56.5T760-120H200Zm16-600h528l-34-40H250l-34 40Zm184 80v190l80-40 80 40v-190H400Zm-200 0h560-560Z"/></svg></div>
                    <div class="stat-info">
                        <h3><?= $stats['products'] ?></h3>
                        <p>Товаров</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#1f1f1f"><path d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h240l80 80h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm0 0v-480 480Z"/></svg></div>
                    <div class="stat-info">
                        <h3><?= $stats['categories'] ?></h3>
                        <p>Категорий</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#1f1f1f"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h440l200 200v440q0 33-23.5 56.5T760-120H200Zm0-80h560v-400H600v-160H200v560Zm80-80h400v-80H280v80Zm0-320h200v-80H280v80Zm0 160h400v-80H280v80Zm-80-320v160-160 560-560Z"/></svg></div>
                    <div class="stat-info">
                        <h3><?= $stats['orders'] ?></h3>
                        <p>Заказов</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#1f1f1f"><path d="M560-440q-50 0-85-35t-35-85q0-50 35-85t85-35q50 0 85 35t35 85q0 50-35 85t-85 35ZM280-320q-33 0-56.5-23.5T200-400v-320q0-33 23.5-56.5T280-800h560q33 0 56.5 23.5T920-720v320q0 33-23.5 56.5T840-320H280Zm80-80h400q0-33 23.5-56.5T840-480v-160q-33 0-56.5-23.5T760-720H360q0 33-23.5 56.5T280-640v160q33 0 56.5 23.5T360-400Zm440 240H120q-33 0-56.5-23.5T40-240v-440h80v440h680v80ZM280-400v-320 320Z"/></svg></div>
                    <div class="stat-info">
                        <h3><?= number_format($stats['total_sales'], 0, '', ' ') ?> ₽</h3>
                        <p>Выручка</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" height="40px" viewBox="0 -960 960 960" width="40px" fill="#1f1f1f"><path d="M367-527q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm296.5-343.5Q560-607 560-640t-23.5-56.5Q513-720 480-720t-56.5 23.5Q400-673 400-640t23.5 56.5Q447-560 480-560t56.5-23.5ZM480-640Zm0 400Z"/></svg></div>
                    <div class="stat-info">
                        <h3><?= $stats['users'] ?></h3>
                        <p>Пользователей</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💬</div>
                    <div class="stat-info">
                        <h3><?= $stats['unread_messages'] ?></h3>
                        <p>Новых сообщений</p>
                    </div>
                </div>
            </div>
            
            <!-- Последние заказы -->
            <h2 style="margin: 30px 0 20px;">Последние заказы</h2>
            <table class="recent-table">
                <thead>
                    <tr><th>ID заказа</th><th>Клиент</th><th>Сумма</th><th>Дата</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>№<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['user_name']) ?></td>
                        <td><?= number_format($order['total'], 0, '', ' ') ?> ₽</td>
                        <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_orders)): ?>
                    <tr><td colspan="5" style="text-align: center;">Нет заказов</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>