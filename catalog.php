<?php
session_start();
require_once 'config/db.php';

$category_id = isset($_GET['category']) ? $_GET['category'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : null;
$min_price = isset($_GET['min_price']) ? $_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : null;

$products = getProducts($link, $category_id, $sort, $min_price, $max_price);
$categories = getCategories($link);

// Поиск
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search) {
    $search_escaped = mysqli_real_escape_string($link, $search);
    $query = "SELECT p.*, c.name as category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.title LIKE '%$search_escaped%' 
              OR p.description LIKE '%$search_escaped%'";
    $result = mysqli_query($link, $query);
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог ножей - Chef Chop</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1 class="section-title">Каталог ножей</h1>
            
            <!-- Поиск -->
            <form method="GET" class="search-form" style="margin-bottom: 30px;">
                <div class="filter-group" style="justify-content: center;">
                    <input type="text" name="search" placeholder="Поиск ножей..." value="<?= htmlspecialchars($search) ?>" style="padding: 12px 20px; width: 300px; border-radius: 30px; border: 1px solid #ddd;">
                    <button type="submit" class="filter-btn">🔍 Найти</button>
                    <?php if ($search): ?>
                        <a href="catalog.php" class="filter-btn" style="background: #c4bcb0;">Сбросить</a>
                    <?php endif; ?>
                </div>
            </form>
            
            <!-- Фильтры -->
            <div class="filters-bar">
                <div class="filter-group">
                    <span>Категория:</span>
                    <a href="catalog.php?category=all" class="filter-select" style="text-decoration: none; <?= $category_id == 'all' ? 'background:#2c365a; color:white;' : '' ?>">Все</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="catalog.php?category=<?= $cat['id'] ?>&sort=<?= $sort ?>&min_price=<?= $min_price ?>&max_price=<?= $max_price ?>" 
                           class="filter-select" 
                           style="text-decoration: none; <?= $category_id == $cat['id'] ? 'background:#2c365a; color:white;' : '' ?>">
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <div class="filter-group">
                    <span>Сортировка:</span>
                    <a href="catalog.php?category=<?= $category_id ?>&sort=price_asc&min_price=<?= $min_price ?>&max_price=<?= $max_price ?>" class="filter-select">Цена ↑</a>
                    <a href="catalog.php?category=<?= $category_id ?>&sort=price_desc&min_price=<?= $min_price ?>&max_price=<?= $max_price ?>" class="filter-select">Цена ↓</a>
                </div>
                
                <div class="price-range">
                    <span>Цена от:</span>
                    <input type="number" id="minPrice" placeholder="от" class="price-input" value="<?= $min_price ?>">
                    <span>до:</span>
                    <input type="number" id="maxPrice" placeholder="до" class="price-input" value="<?= $max_price ?>">
                    <button onclick="applyPriceFilter()" class="filter-btn">Применить</button>
                </div></div>
            
            <?php if (empty($products)): ?>
                <div style="text-align: center; padding: 60px;">
                    <p>Товары не найдены</p>
                    <a href="catalog.php" class="slide-btn" style="display: inline-block; margin-top: 20px;">Сбросить фильтры</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <a href="product.php?id=<?= $product['id'] ?>" class="product-card">
                            <img src="<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="product-img">
                            <div class="product-info">
                                <h3 class="product-title"><?= htmlspecialchars($product['title']) ?></h3>
                                <div class="product-price">
                                    <?= number_format($product['price'], 0, '', ' ') ?> ₽
                                    <?php if ($product['old_price']): ?>
                                        <span class="product-old-price"><?= number_format($product['old_price'], 0, '', ' ') ?> ₽</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        function applyPriceFilter() {
            const minPrice = document.getElementById('minPrice').value;
            const maxPrice = document.getElementById('maxPrice').value;
            let url = 'catalog.php?category=<?= $category_id ?>&sort=<?= $sort ?>';
            if (minPrice) url += '&min_price=' + minPrice;
            if (maxPrice) url += '&max_price=' + maxPrice;
            window.location.href = url;
        }
    </script>
</body>
</html>