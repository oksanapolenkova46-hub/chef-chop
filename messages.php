<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Отметить как прочитанное
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    mysqli_query($link, "UPDATE messages SET is_read = 1 WHERE id = $id");
    header("Location: messages.php");
    exit;
}

// Удалить сообщение
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($link, "DELETE FROM messages WHERE id = $id");
    header("Location: messages.php");
    exit;
}

$messages = [];
$result = mysqli_query($link, "SELECT * FROM messages ORDER BY created_at DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сообщения | Chef Chop</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #eee8df; font-family: 'Poppins', sans-serif; }
        .admin-container { display: flex; min-height: 100vh; }
        .admin-sidebar {
            width: 280px;
            background: #2c365a;
            color: white;
            padding: 30px 0;
            position: fixed;
            height: 100vh;
        }
        .sidebar-logo { text-align: center; padding: 0 20px 30px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 30px; }
        .sidebar-logo h2 { color: #c4bcb0; margin-top: 10px; }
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
        .logout-btn {
            background: #e11d48;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
        }
        .message-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #c4bcb0;
        }
        .message-card.unread { border-left-color: #e11d48; background: #fff5f5; }
        .message-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .message-from { font-weight: bold; color: #2c365a; }
        .message-date { color: #888; font-size: 12px; }
        .message-subject { font-weight: bold; margin: 10px 0; color: #2c365a; }
        .message-text { color: #555; line-height: 1.5; }
        .message-actions { margin-top: 15px; display: flex; gap: 10px; }
        .btn-read { background: #2c365a; color: white; padding: 5px 15px; border-radius: 20px; text-decoration: none; font-size: 12px; }
        .btn-delete { background: #e11d48; color: white; padding: 5px 15px; border-radius: 20px; text-decoration: none; font-size: 12px; }
        @media(max-width: 768px) {
            .admin-sidebar { width: 80px; }
            .sidebar-logo h2, .sidebar-menu a span:last-child { display: none; }
            .admin-content { margin-left: 80px; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="sidebar-logo">
                <div style="font-size: 50px;"><svg xmlns="http://www.w3.org/2000/svg" height="50px" viewBox="0 -960 960 960" width="50px" fill="#c4bcb0"><path d="M200-120v-400q-33 0-56.5-23.5T120-600v-212q0-12 8-20t20-8q12 0 20 8t8 20v132h36v-132q0-12 8-20t20-8q12 0 20 8t8 20v132h36v-132q0-12 8-20t20-8q12 0 20 8t8 20v212q0 33-23.5 56.5T280-520v400h-80Zm280 0v-404q-42-20-61-62.5T400-676q0-63 31.5-113.5T520-840q57 0 88.5 50.5T640-676q0 47-19 89.5T560-524v404h-80Zm200 0v-720q66 0 113 47t47 113v240h-80v320h-80Z"/></svg></div>
                <h2>Chef Chop</h2>
            </div>
             <ul class="sidebar-menu">
                <li><a href="index.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M640-160v-280h160v280H640Zm-240 0v-640h160v640H400Zm-240 0v-440h160v440H160Z"/></svg><span>Главная</span></a></li>
                <li><a href="products.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M200-640v440h560v-440H640v320l-160-80-160 80v-320H200Zm0 520q-33 0-56.5-23.5T120-200v-499q0-14 4.5-27t13.5-24l50-61q11-14 27.5-21.5T250-840h460q18 0 34.5 7.5T772-811l50 61q9 11 13.5 24t4.5 27v499q0 33-23.5 56.5T760-120H200Zm16-600h528l-34-40H250l-34 40Zm184 80v190l80-40 80 40v-190H400Zm-200 0h560-560Z"/></svg><span>Товары</span></a></li>
                <li><a href="categories.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h240l80 80h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm0 0v-480 480Z"/></svg><span>Категории</span></a></li>
                <li><a href="orders.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h440l200 200v440q0 33-23.5 56.5T760-120H200Zm0-80h560v-400H600v-160H200v560Zm80-80h400v-80H280v80Zm0-320h200v-80H280v80Zm0 160h400v-80H280v80Zm-80-320v160-160 560-560Z"/></svg><span>Заказы</span></a></li>
                <li><a href="messages.php"class="active"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M240-400h320v-80H240v80Zm0-120h480v-80H240v80Zm0-120h480v-80H240v80ZM80-80v-720q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H240L80-80Zm126-240h594v-480H160v525l46-45Zm-46 0v-480 480Z"/></svg><span>Сообщения</span></a></li>
                <li><a href="logout.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M120-120v-80h80v-560q0-33 23.5-56.5T280-840h400q33 0 56.5 23.5T760-760v560h80v80H120Zm160-80h400v-560H280v560Zm120-240q17 0 28.5-11.5T440-480q0-17-11.5-28.5T400-520q-17 0-28.5 11.5T360-480q0 17 11.5 28.5T400-440ZM280-760v560-560Z"/></svg><span>Выход</span></a></li>
            </ul>
        </aside>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Сообщения от клиентов</h1>
            </div>
            
            <?php if (empty($messages)): ?>
                <div style="text-align: center; padding: 60px; background: white; border-radius: 20px;">
                    <p>Нет ни одного сообщения</p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="message-card <?= $msg['is_read'] == 0 ? 'unread' : '' ?>">
                        <div class="message-header">
                            <div>
                                <span class="message-from"><?= htmlspecialchars($msg['name']) ?></span>
                                <span style="margin: 0 10px">•</span>
                                <span><?= htmlspecialchars($msg['email']) ?></span>
                            </div>
                            <div class="message-date"><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></div>
                        </div>
                        <?php if ($msg['subject']): ?>
                            <div class="message-subject">Тема: <?= htmlspecialchars($msg['subject']) ?></div>
                        <?php endif; ?>
                        <div class="message-text">Содержание сообщения:<br><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                        <div class="message-actions">
                            <?php if ($msg['is_read'] == 0): ?>
                                <a href="?read=<?= $msg['id'] ?>" class="btn-read">✓ Отметить прочитанным</a>
                            <?php endif; ?>
                            <a href="?delete=<?= $msg['id'] ?>" class="btn-delete" onclick="return confirm('Удалить сообщение?')">🗑 Удалить</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>