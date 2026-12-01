<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'shef_chop';

$link = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$link) {
    die("Ошибка подключения к базе данных: " . mysqli_connect_error());
}

mysqli_set_charset($link, "utf8mb4");

// Функции для работы с БД
function getCategories($link) {
    $result = mysqli_query($link, "SELECT * FROM categories ORDER BY name");
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
    return $categories;
}

function getProducts($link, $category_id = null, $sort = null, $min_price = null, $max_price = null) {
    $query = "SELECT p.*, c.name as category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE 1=1";
    
    if ($category_id && $category_id != 'all') {
        $query .= " AND p.category_id = " . (int)$category_id;
    }
    
    if ($min_price !== null && $min_price !== '') {
        $query .= " AND p.price >= " . (float)$min_price;
    }
    
    if ($max_price !== null && $max_price !== '') {
        $query .= " AND p.price <= " . (float)$max_price;
    }
    
    if ($sort == 'price_asc') {
        $query .= " ORDER BY p.price ASC";
    } elseif ($sort == 'price_desc') {
        $query .= " ORDER BY p.price DESC";
    } else {
        $query .= " ORDER BY p.id DESC";
    }
    
    $result = mysqli_query($link, $query);
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    return $products;
}

function getProductById($link, $id) {
    $id = (int)$id;
    $query = "SELECT p.*, c.name as category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.id = $id";
    $result = mysqli_query($link, $query);
    return mysqli_fetch_assoc($result);
}
?>