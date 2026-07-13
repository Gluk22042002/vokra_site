<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> — DTF печать на заказ</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-inner">
                <a href="/" class="logo">
                    <img src="/assets/img/logo.svg" alt="<?= SITE_NAME ?>">
                    <span class="logo-text"><?= SITE_NAME ?></span>
                </a>
                <nav>
                    <a href="/#services" class="nav-link">Услуги</a>
                    <a href="/#prices" class="nav-link">Прайс</a>
                    <a href="/#how" class="nav-link">Как заказать</a>
                    <?php if (isCustomerLoggedIn()): ?>
                        <a href="/cabinet/" class="nav-link"><i class="fa-solid fa-user"></i> Кабинет</a>
                    <?php else: ?>
                        <a href="/cabinet/login.php" class="nav-link"><i class="fa-solid fa-right-to-bracket"></i> Войти</a>
                    <?php endif; ?>
                    <a href="/order.php" class="btn btn-primary"><i class="fa-solid fa-bag-shopping"></i> Заказать</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <div>
                        <div class="hero-badge"><i class="fa-solid fa-bolt"></i> DTF печать под ключ</div>
                        <h1>Печать, которая <span>выделяет</span> твой бренд</h1>
                        <p class="hero-desc">Футболки, худи и DTF плёнки с вашим дизайном. Премиальное качество, быстрые сроки, любые тиражи — от 1 штуки.</p>
                        <div class="hero-buttons">
                            <a href="/order.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-arrow-right"></i> Сделать заказ</a>
                            <a href="#prices" class="btn btn-outline btn-lg"><i class="fa-solid fa-tag"></i> Смотреть прайс</a>
                        </div>
                    </div>
                    <div class="hero-visual">
                        <div class="hero-card">
                            <img src="/assets/img/tshirt.svg" alt="DTF печать">
                        </div>
                        <div class="hero-glow"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                        <div class="stat-value">Премиум качество</div>
                        <div class="stat-label">Яркие цвета и высокая стойкость принтов</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-bolt"></i></div>
                        <div class="stat-value">Быстрые сроки</div>
                        <div class="stat-label">От 1 дня на выполнение заказов</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                        <div class="stat-value">Любые тиражи</div>
                        <div class="stat-label">От 1 штуки до крупных оптовых заказов</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <div class="stat-value">Gang Sheet</div>
                        <div class="stat-label">Автоматические листы подбора макетов</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="services" id="services">
            <div class="container">
                <div class="section-header">
                    <div class="section-tag"><i class="fa-solid fa-star"></i> Услуги</div>
                    <h2>Что мы предлагаем</h2>
                    <p>Полный цикл DTF печати — от дизайна до готового продукта</p>
                </div>
                <div class="services-grid">
                    <div class="service-card">
                        <img src="/assets/img/tshirt.svg" alt="Футболки с принтом" class="service-img">
                        <div class="service-badge"><i class="fa-solid fa-fire"></i> Хит</div>
                        <h3>Футболки с принтом</h3>
                        <p>Печать на премиальных футболках из хлопка. Устойчивость до 50+ стирок без потери качества.</p>
                        <div class="service-price">от 850 ₽</div>
                        <a href="/order.php?type=clothing" class="btn btn-outline"><i class="fa-solid fa-arrow-right"></i> Заказать</a>
                    </div>
                    <div class="service-card">
                        <img src="/assets/img/hoodie.svg" alt="Худи с принтом" class="service-img">
                        <div class="service-badge"><i class="fa-solid fa-crown"></i> Премиум</div>
                        <h3>Худи с принтом</h3>
                        <p>Качественная DTF печать на тёплых худи. Идеально для капсульных коллекций и мерча.</p>
                        <div class="service-price">от 1 450 ₽</div>
                        <a href="/order.php?type=clothing" class="btn btn-outline"><i class="fa-solid fa-arrow-right"></i> Заказать</a>
                    </div>
                    <div class="service-card">
                        <img src="/assets/img/film.svg" alt="DTF плёнка" class="service-img">
                        <div class="service-badge"><i class="fa-solid fa-bolt"></i> Быстро</div>
                        <h3>DTF плёнка (transfer)</h3>
                        <p>Печать на DTF плёнке для переноса на вашу одежду. Прессуйте самостоятельно в любом количестве.</p>
                        <div class="service-price">от 350 ₽ <small>/ лист</small></div>
                        <a href="/order.php?type=film" class="btn btn-outline"><i class="fa-solid fa-arrow-right"></i> Заказать</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="how" id="how">
            <div class="container">
                <div class="section-header">
                    <div class="section-tag"><i class="fa-solid fa-list-check"></i> Процесс</div>
                    <h2>Как заказать</h2>
                    <p>Четыре простых шага до вашего уникального принта</p>
                </div>
                <div class="steps">
                    <div class="step" style="--i:0">
                        <div class="step-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <div class="step-num">Шаг 1</div>
                        <h3>Загрузите макет</h3>
                        <p>Отправьте дизайн в PNG, JPG или другом формате</p>
                    </div>
                    <div class="step" style="--i:1">
                        <div class="step-icon"><i class="fa-solid fa-sliders"></i></div>
                        <div class="step-num">Шаг 2</div>
                        <h3>Выберите параметры</h3>
                        <p>Тип изделия, размер, цвет, место печати</p>
                    </div>
                    <div class="step" style="--i:2">
                        <div class="step-icon"><i class="fa-solid fa-print"></i></div>
                        <div class="step-num">Шаг 3</div>
                        <h3>Мы напечатаем</h3>
                        <p>Быстрая DTF печать высокого качества</p>
                    </div>
                    <div class="step" style="--i:3">
                        <div class="step-icon"><i class="fa-solid fa-truck-fast"></i></div>
                        <div class="step-num">Шаг 4</div>
                        <h3>Получите заказ</h3>
                        <p>Самовывоз или доставка по городу</p>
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
        <section class="prices" id="prices">
            <div class="container">
                <div class="section-header">
                    <div class="section-tag"><i class="fa-solid fa-ruble-sign"></i> Прайс</div>
                    <h2>Прайс-лист</h2>
                    <p>Прозрачные цены без скрытых платежей</p>
                </div>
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
        </section>
        <?php endif; ?>

        <section class="cta">
            <div class="container">
                <div class="cta-content">
                    <div class="section-tag"><i class="fa-solid fa-rocket"></i> Старт</div>
                    <h2>Готовы сделать заказ?</h2>
                    <p>Загрузите макет и получите результат уже завтра</p>
                    <a href="/order.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-arrow-right"></i> Перейти к заказу</a>
                </div>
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
