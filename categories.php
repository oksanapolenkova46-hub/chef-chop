<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Добавление категории
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($link, $_POST['name']);
    $slug = mysqli_real_escape_string($link, strtolower(str_replace(' ', '-', $_POST['name'])));
    $description = mysqli_real_escape_string($link, $_POST['description']);
    
    mysqli_query($link, "INSERT INTO categories (name, slug, description) VALUES ('$name', '$slug', '$description')");
}

// Удаление категории
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($link, "DELETE FROM categories WHERE id = $id");
    header("Location: categories.php");
    exit;
}

$categories = [];
$result = mysqli_query($link, "SELECT * FROM categories ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление категориями | Chef Chop</title>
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
        .admin-header h1 { color: #2c365a; }
        .logout-btn {
            background: #e11d48;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
        }
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c365a;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 12px;
        }
        .btn-submit {
            background: #2c365a;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            cursor: pointer;
        }
        .categories-table {
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
        }
        .categories-table th,
        .categories-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .categories-table th { background: #2c365a; color: white; }
        .btn-delete {
            background: #e11d48;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            text-decoration: none;
            font-size: 12px;
        }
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
                <li><a href="categories.php" class="active"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h240l80 80h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm0 0v-480 480Z"/></svg><span>Категории</span></a></li>
                <li><a href="orders.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h440l200 200v440q0 33-23.5 56.5T760-120H200Zm0-80h560v-400H600v-160H200v560Zm80-80h400v-80H280v80Zm0-320h200v-80H280v80Zm0 160h400v-80H280v80Zm-80-320v160-160 560-560Z"/></svg><span>Заказы</span></a></li>
                <li><a href="messages.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M240-400h320v-80H240v80Zm0-120h480v-80H240v80Zm0-120h480v-80H240v80ZM80-80v-720q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H240L80-80Zm126-240h594v-480H160v525l46-45Zm-46 0v-480 480Z"/></svg><span>Сообщения</span></a></li>
                <li><a href="logout.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M120-120v-80h80v-560q0-33 23.5-56.5T280-840h400q33 0 56.5 23.5T760-760v560h80v80H120Zm160-80h400v-560H280v560Zm120-240q17 0 28.5-11.5T440-480q0-17-11.5-28.5T400-520q-17 0-28.5 11.5T360-480q0 17 11.5 28.5T400-440ZM280-760v560-560Z"/></svg><span>Выход</span></a></li>
            </ul>
        </aside>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Управление категориями</h1>
            </div>
            
            <div class="form-container">
                <h2 style="margin-bottom: 20px;">Добавить новую категорию</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Название категории</label>
                        <input type="text" name="name" required placeholder="Например: Шеф-ножи">
                    </div>
                    <div class="form-group">
                        <label>Описание (необязательно)</label>
                        <textarea name="description" rows="3" placeholder="Краткое описание категории"></textarea>
                    </div>
                    <button type="submit" name="add_category" class="btn-submit">Добавить категорию</button>
                </form>
            </div>
            
            <h2 style="margin-bottom: 20px;">Существующие категории</h2>
            <table class="categories-table">
                <thead>
                    <tr><th>ID</th><th>Название</th><th>Slug</th><th>Описание</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><?= htmlspecialchars($cat['name']) ?></td>
                        <td><?= $cat['slug'] ?></td>
                        <td><?= htmlspecialchars($cat['description']) ?></td>
                        <td><a href="?delete=<?= $cat['id'] ?>" class="btn-delete" onclick="return confirm('Удалить категорию?')">🗑 Удалить</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
             </table>
        </main>
    </div>
</body>
</html>