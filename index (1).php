<?php
session_start();
require_once 'config/db.php';

// Получаем новые товары
$new_products = [];
$result = mysqli_query($link, "SELECT * FROM products WHERE is_new = 1 LIMIT 6");
while ($row = mysqli_fetch_assoc($result)) {
    $new_products[] = $row;
}

// Получаем популярные товары
$popular_products = [];
$result = mysqli_query($link, "SELECT * FROM products WHERE is_popular = 1 LIMIT 6");
while ($row = mysqli_fetch_assoc($result)) {
    $popular_products[] = $row;
}

// Слайды для главной страницы
$slides = [
    ['img' => 'img/op.jpg', 'title' => 'Коллекция премиум-ножей', 'desc' => 'Профессиональные ножи ручной работы', 'btn' => 'Смотреть коллекцию'],
    ['img' => 'img/3.jpg', 'title' => 'Ножи из дамасской стали', 'desc' => 'Эксклюзивные модели с уникальным узором', 'btn' => 'Узнать больше'],
    ['img' => 'img/11.jpg', 'title' => 'Подарочные наборы', 'desc' => 'Идеальный подарок для настоящего шефа', 'btn' => 'Выбрать набор']
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Chop - Профессиональные ножи и аксессуары</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Слайдер -->
        <section class="slider-section">
            <div class="container">
                <div class="slider-container" id="slider">
                    <div class="slider-track" id="sliderTrack">
                        <?php foreach ($slides as $index => $slide): ?>
                            <div class="slide">
                                <img src="<?= $slide['img'] ?>" alt="<?= $slide['title'] ?>">
                                <div class="slide-content">
                                    <h2><?= $slide['title'] ?></h2>
                                    <p><?= $slide['desc'] ?></p>
                                    <a href="catalog.php" class="slide-btn"><?= $slide['btn'] ?> →</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="slider-btn prev" id="prevSlide">←</button>
                    <button class="slider-btn next" id="nextSlide">→</button>
                    <div class="slider-dots" id="sliderDots"></div>
                </div>
            </div>
        </section>
        
        <!-- Акции -->
        <section class="promo-section">
            <div class="container">
                <div class="promo-banner" style="background: linear-gradient(135deg, #2c365a, #1a2340); color: white; padding: 50px; border-radius: 20px; text-align: center; margin: 40px 0;">
                    <h2 style="font-size: 32px;">Скидка 20% на первый заказ!</h2>
                    <p style="margin: 15px 0;">Для новых клиентов при заказе от 5000₽</p>
                    <a href="catalog.php" class="slide-btn" style="background: #c4bcb0; color: #2c365a;">В каталог →</a>
                </div>
            </div>
        </section>
        
        <!-- Новинки -->
        <section class="products-section">
            <div class="container">
                <h2 class="section-title">Новинки</h2>
                <div class="products-grid">
                    <?php foreach ($new_products as $product): ?>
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
            </div>
        </section>
        
        <!-- Популярные товары -->
        <section class="products-section">
            <div class="container">
                <h2 class="section-title">Популярное</h2>
                <div class="products-grid">
                    <?php foreach ($popular_products as $product): ?>
                        <a href="product.php?id=<?= $product['id'] ?>" class="product-card">
                            <img src="<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="product-img">
                            <div class="product-info">
                                <h3 class="product-title"><?= htmlspecialchars($product['title']) ?></h3>
                                <div class="product-price">
                                    <?= number_format($product['price'], 0, '', ' ') ?> ₽
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Слайдер
        const track = document.getElementById('sliderTrack');
        const slides = document.querySelectorAll('.slide');
        const prevBtn = document.getElementById('prevSlide');
        const nextBtn = document.getElementById('nextSlide');
        const dotsContainer = document.getElementById('sliderDots');
        
        let currentIndex = 0;
        const slideCount = slides.length;
        
        function updateSlider() {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            const dots = document.querySelectorAll('.dot');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        }
        
        function goToSlide(index) {
            if (index < 0) index = slideCount - 1;
            if (index >= slideCount) index = 0;
            currentIndex = index;
            updateSlider();
        }
        
        // Создаём точки
        for (let i = 0; i < slideCount; i++) {
            const dot = document.createElement('div');
            dot.classList.add('dot');
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        }
        
        prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
        nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));

    </script>
</body>
</html>