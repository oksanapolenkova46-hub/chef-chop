<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Добавление товара
$add_success = '';
$add_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $title = mysqli_real_escape_string($link, $_POST['title']);
    $price = floatval($_POST['price']);
    $old_price = !empty($_POST['old_price']) ? floatval($_POST['old_price']) : 'NULL';
    $description = mysqli_real_escape_string($link, $_POST['description']);
    $characteristics = mysqli_real_escape_string($link, $_POST['characteristics']);
    $category_id = (int)$_POST['category_id'];
    $in_stock = (int)$_POST['in_stock'];
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    
    // Обработка изображения
    $img_path = 'img/products/default.jpg';
    
    if (isset($_FILES['img']) && $_FILES['img']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['img']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = time() . '_' . rand(1000, 9999) . '.' . $ext;
            $upload_dir = '../img/products/';
            
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['img']['tmp_name'], $upload_dir . $new_filename)) {
                $img_path = 'img/products/' . $new_filename;
            } else {
                $add_error = "❌ Ошибка при загрузке файла!";
            }
        } else {
            $add_error = "❌ Разрешены только: " . implode(', ', $allowed);
        }
    }
    
    $old_price_str = ($old_price === 'NULL') ? 'NULL' : $old_price;
    $query = "INSERT INTO products (title, price, old_price, description, characteristics, img, category_id, in_stock, is_new, is_popular) 
              VALUES ('$title', $price, $old_price_str, '$description', '$characteristics', '$img_path', $category_id, $in_stock, $is_new, $is_popular)";
    
    if (mysqli_query($link, $query)) {
        $add_success = "✅ Товар успешно добавлен!";
    } else {
        $add_error = "❌ Ошибка базы данных: " . mysqli_error($link);
    }
}

// Редактирование товара
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_product = mysqli_fetch_assoc(mysqli_query($link, "SELECT * FROM products WHERE id = $edit_id"));
}

// Обновление товара
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $id = (int)$_POST['product_id'];
    $title = mysqli_real_escape_string($link, $_POST['title']);
    $price = floatval($_POST['price']);
    $old_price = !empty($_POST['old_price']) ? floatval($_POST['old_price']) : 'NULL';
    $description = mysqli_real_escape_string($link, $_POST['description']);
    $characteristics = mysqli_real_escape_string($link, $_POST['characteristics']);
    $category_id = (int)$_POST['category_id'];
    $in_stock = (int)$_POST['in_stock'];
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    
    $query = "UPDATE products SET 
              title = '$title',
              price = $price,
              old_price = " . ($old_price === 'NULL' ? 'NULL' : $old_price) . ",
              description = '$description',
              characteristics = '$characteristics',
              category_id = $category_id,
              in_stock = $in_stock,
              is_new = $is_new,
              is_popular = $is_popular
              WHERE id = $id";
    
    if (mysqli_query($link, $query)) {
        $add_success = "✅ Товар обновлен!";
        unset($edit_product);
    }
}

// Удаление товара
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($link, "DELETE FROM products WHERE id


= $id");
    header("Location: products.php");
    exit;
}

// Получаем все товары
$products = [];
$result = mysqli_query($link, "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id ASC");
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

$categories = [];
$result = mysqli_query($link, "SELECT * FROM categories ORDER BY name");
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление товарами | Chef Chop</title>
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
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c365a;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
        }
        .checkbox-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .btn-submit {
            background: #2c365a;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-submit:hover { background: #c4bcb0; color: #2c365a; transform: translateY(-2px); }
        .products-table {
            width: 100%;
            background: white;


border-radius: 20px;
            overflow: hidden;
        }
        .products-table th,
        .products-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .products-table th { background: #2c365a; color: white; }
        .btn-edit {
            background: #c4bcb0;
            color: #2c365a;
            padding: 5px 12px;
            border-radius: 15px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
        }
        .btn-delete {
            background: #e11d48;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            text-decoration: none;
            font-size: 12px;
        }
        .success-message {
            background: rgba(76, 175, 80, 0.1);
            color: #4caf50;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .error-message {
            background: rgba(225, 29, 72, 0.1);
            color: #e11d48;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        @media(max-width: 768px) {
            .admin-sidebar { width: 80px; }
            .sidebar-logo h2, .sidebar-menu a span:last-child { display: none; }
            .admin-content { margin-left: 80px; }
            .form-row { grid-template-columns: 1fr; }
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
                <li><a href="products.php" class="active"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M200-640v440h560v-440H640v320l-160-80-160 80v-320H200Zm0 520q-33 0-56.5-23.5T120-200v-499q0-14 4.5-27t13.5-24l50-61q11-14 27.5-21.5T250-840h460q18 0 34.5 7.5T772-811l50 61q9 11 13.5 24t4.5 27v499q0 33-23.5 56.5T760-120H200Zm16-600h528l-34-40H250l-34 40Zm184 80v190l80-40 80 40v-190H400Zm-200 0h560-560Z"/></svg><span>Товары</span></a></li>
                <li><a href="categories.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h240l80 80h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm0 0v-480 480Z"/></svg><span>Категории</span></a></li>
                <li><a href="orders.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h440l200 200v440q0 33-23.5 56.5T760-120H200Zm0-80h560v-400H600v-160H200v560Zm80-80h400v-80H280v80Zm0-320h200v-80H280v80Zm0 160h400v-80H280v80Zm-80-320v160-160 560-560Z"/></svg><span>Заказы</span></a></li>
                <li><a href="messages.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M240-400h320v-80H240v80Zm0-120h480v-80H240v80Zm0-120h480v-80H240v80ZM80-80v-720q0-33 23.5-56.5T160-880h640q33 0 56.5 23.5T880-800v480q0 33-23.5 56.5T800-240H240L80-80Zm126-240h594v-480H160v525l46-45Zm-46 0v-480 480Z"/></svg><span>Сообщения</span></a></li>
                <li><a href="logout.php"><svg xmlns="http://www.w3.org/2000/svg" height="30px" viewBox="0 -960 960 960" width="30px" fill="#c4bcb0"><path d="M120-120v-80h80v-560q0-33 23.5-56.5T280-840h400q33 0 56.5 23.5T760-760v560h80v80H120Zm160-80h400v-560H280v560Zm120-240q17 0 28.5-11.5T440-480q0-17-11.5-28.5T400-520q-17 0-28.5 11.5T360-480q0 17 11.5 28.5T400-440ZM280-760v560-560Z"/></svg><span>Выход</span></a></li>
            </ul>
        </aside>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Управление товарами</h1>
            </div>
            
            <?php if ($add_success): ?>
                <div class="success-message"><?= $add_success ?></div>
            <?php endif; ?>
            <?php if ($add_error): ?>
                <div class="error-message"><?= $add_error ?></div>
            <?php endif; ?>
            
            <!-- Форма добавления/редактирования товара -->
            <div class="form-container">
                <h2 style="margin-bottom: 20px;"><?= isset($edit_product) ? 'Редактировать товар' : 'Добавить новый товар' ?></h2>
                <form method="POST" enctype="multipart/form-data">
                    <?php if (isset($edit_product)): ?>
                        <input type="hidden" name="product_id" value="<?= $edit_product['id'] ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Название товара *</label>
                            <input type="text" name="title" required value="<?= htmlspecialchars($edit_product['title'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Категория *</label>
                            <select name="category_id" required>
                                <option value="">Выберите категорию</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= (isset($edit_product) && $edit_product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Цена (₽) *</label>
                            <input type="number" name="price" step="1" required value="<?= $edit_product['price'] ?? '' ?>">
                        </div>
                        <div class="form-group">
                            <label>Старая цена (₽) (для скидки)</label>
                            <input type="number" name="old_price" step="1" value="<?= $edit_product['old_price'] ?? '' ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Количество на складе</label>
                            <input type="number" name="in_stock" value="<?= $edit_product['in_stock'] ?? 10 ?>">
                        </div>
                        <div class="form-group">
                            <label>Изображение товара</label>
                            <input type="file" name="img" accept="image/*">
                            <?php if (isset($edit_product) && $edit_product['img']): ?>
                                <small style="display: block; margin-top: 5px;">Текущее: <?= basename($edit_product['img']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="checkbox-group" style="margin-bottom: 20px;">
                        <label> <input type="checkbox" name="is_new" <?= (isset($edit_product) && $edit_product['is_new']) ? 'checked' : '' ?>> Новинка</label>
                        <label> <input type="checkbox" name="is_popular" <?= (isset($edit_product) && $edit_product['is_popular']) ? 'checked' : '' ?>> Популярный</label>
                    </div>
                    
                    <div class="form-group">
                        <label>Описание товара</label>
                        <textarea name="description" rows="4" required><?= htmlspecialchars($edit_product['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Характеристики (каждая с новой строки)</label>
                        <textarea name="characteristics" rows="4"><?= htmlspecialchars($edit_product['characteristics'] ?? '') ?></textarea>
                    </div>
                    
                    <button type="submit" name="<?= isset($edit_product) ? 'update_product' : 'add_product' ?>" class="btn-submit">
                        <?= isset($edit_product) ? 'Сохранить изменения' : 'Добавить товар' ?>
                    </button>
                    
                    <?php if (isset($edit_product)): ?>
                        <a href="products.php" style="margin-left: 15px; color: #666;">Отмена</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Список товаров -->
            <h2 style="margin-bottom: 20px;">Все товары</h2>
            <table class="products-table">
                <thead>
                    <tr><th>ID</th><th>Изображение</th><th>Название</th><th>Цена</th><th>Категория</th><th>В наличии</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>


<td><?= $product['id'] ?></td>
                        <td>
                            <img src="../<?= $product['img'] ?>" width="50" height="50" style="object-fit: cover; border-radius: 8px;" onerror="this.src='../img/products/default.jpg'">
                        </td>
                        <td><?= htmlspecialchars($product['title']) ?></td>
                        <td><?= number_format($product['price'], 0, '', ' ') ?> ₽</td>
                        <td><?= $product['category_name'] ?? 'Без категории' ?></td>
                        <td><?= $product['in_stock'] ?> шт.</td>
                        <td>
                            <a href="?edit=<?= $product['id'] ?>" class="btn-edit">✏️ Ред.</a>
                            <a href="?delete=<?= $product['id'] ?>" class="btn-delete" onclick="return confirm('Удалить товар?')">🗑 Удалить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
             </table>
        </main>
    </div>
</body>
</html>