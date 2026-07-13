<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - DTF печать на заказ</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-inner">
                <a href="/" class="logo">🎨 <?= SITE_NAME ?></a>
                <nav>
                    <a href="/order.php" class="btn btn-primary">Сделать заказ</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h1>DTF печать на заказ</h1>
                <p>Футболки, худи, DTF плёнки — загрузите макет, выберите параметры, мы напечатаем</p>
                <a href="/order.php" class="btn btn-primary btn-lg">Заказать печать</a>
            </div>
        </section>

        <section class="services">
            <div class="container">
                <h2>Наши услуги</h2>
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">👕</div>
                        <h3>Одежда с принтом</h3>
                        <p>Футболки, худи, майки с DTF принтом. Выберите размер, цвет и место печати.</p>
                        <a href="/order.php?type=clothing" class="btn btn-outline">Заказать</a>
                    </div>
                    <div class="service-card">
                        <div class="service-icon">🎞️</div>
                        <h3>DTF плёнка (Transfer)</h3>
                        <p>DTF переносы на плёнке. Загрузите макет — мы напечатаем плёнку для самостоятельной прессовки.</p>
                        <a href="/order.php?type=film" class="btn btn-outline">Заказать</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="how-it-works">
            <div class="container">
                <h2>Как это работает</h2>
                <div class="steps">
                    <div class="step">
                        <div class="step-num">1</div>
                        <h3>Загрузите макет</h3>
                        <p>Отправьте нам свой дизайн в PNG, JPG или другом формате</p>
                    </div>
                    <div class="step">
                        <div class="step-num">2</div>
                        <h3>Выберите параметры</h3>
                        <p>Тип изделия, размер, цвет, место печати и количество</p>
                    </div>
                    <div class="step">
                        <div class="step-num">3</div>
                        <h3>Мы напечатаем</h3>
                        <p>Быстрая DTF печать высокого качества</p>
                    </div>
                    <div class="step">
                        <div class="step-num">4</div>
                        <h3>Получите заказ</h3>
                        <p>Самовывоз или доставка</p>
                    </div>
                </div>
            </div>
        </section>

        <?php
        try {
            $stmt = db()->query("SELECT * FROM price_list WHERE active = 1 ORDER BY category, product_name, print_size");
            $prices = $stmt->fetchAll();
        } catch (Exception $e) {
            $prices = [];
        }
        if ($prices): ?>
        <section class="prices">
            <div class="container">
                <h2>Прайс-лист</h2>
                <div class="price-grid">
                    <?php
                    $currentCategory = '';
                    foreach ($prices as $p) {
                        $catLabel = $p['category'] === 'clothing' ? 'Одежда с принтом' : 'DTF плёнка (Transfer)';
                        if ($currentCategory !== $p['category']) {
                            if ($currentCategory !== '') echo '</div>';
                            $currentCategory = $p['category'];
                            echo '<h3 class="price-category">' . htmlspecialchars($catLabel) . '</h3><div class="price-items">';
                        }
                    ?>
                    <div class="price-item">
                        <span class="price-name"><?= htmlspecialchars($p['product_name']) ?> <?= htmlspecialchars($p['print_size']) ?></span>
                        <span class="price-desc"><?= htmlspecialchars($p['description']) ?></span>
                        <span class="price-value"><?= number_format($p['price'], 0, '', ' ') ?> ₽</span>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <section class="cta">
            <div class="container">
                <h2>Готовы сделать заказ?</h2>
                <p>Загрузите макет и получите результат уже завтра</p>
                <a href="/order.php" class="btn btn-primary btn-lg">Перейти к заказу</a>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. DTF печать на заказ.</p>
        </div>
    </footer>
</body>
</html>
