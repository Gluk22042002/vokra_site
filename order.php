<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сделать заказ — <?= SITE_NAME ?></title>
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
                    <a href="/" class="nav-link"><i class="fa-solid fa-arrow-left"></i> На главную</a>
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
        <div class="container">
            <div class="order-page">
                <h1><i class="fa-solid fa-cart-shopping" style="color:var(--accent)"></i> Сделать заказ</h1>
                <p class="order-subtitle">Заполните форму и загрузите макет — мы всё напечатаем</p>

                <form id="orderForm" enctype="multipart/form-data">
                    <div class="form-section" style="--i:0">
                        <h2><i class="fa-solid fa-layer-group"></i> 1. Выберите тип</h2>
                        <div class="type-selector">
                            <label class="type-option">
                                <input type="radio" name="order_type" value="clothing" checked>
                                <div class="type-card">
                                    <i class="fa-solid fa-shirt"></i>
                                    <span class="type-label">Одежда с принтом</span>
                                    <span class="type-desc">Футболка, худи с DTF печатью</span>
                                </div>
                            </label>
                            <label class="type-option">
                                <input type="radio" name="order_type" value="film">
                                <div class="type-card">
                                    <i class="fa-solid fa-film"></i>
                                    <span class="type-label">DTF плёнка (transfer)</span>
                                    <span class="type-desc">DTF transfer плёнка для прессовки</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-section" id="clothingOptions" style="--i:1">
                        <h2><i class="fa-solid fa-sliders"></i> 2. Параметры одежды</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="product_name"><i class="fa-solid fa-tag"></i> Изделие</label>
                                <select name="product_name" id="product_name">
                                    <option value="Футболка">Футболка</option>
                                    <option value="Худи">Худи</option>
                                    <option value="Майка">Майка</option>
                                    <option value="Поло">Поло</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="garment_size"><i class="fa-solid fa-ruler"></i> Размер</label>
                                <select name="garment_size" id="garment_size">
                                    <option value="XS">XS</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L" selected>L</option>
                                    <option value="XL">XL</option>
                                    <option value="XXL">XXL</option>
                                    <option value="3XL">3XL</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="garment_color"><i class="fa-solid fa-palette"></i> Цвет</label>
                                <select name="garment_color" id="garment_color">
                                    <option value="Белый">Белый</option>
                                    <option value="Чёрный" selected>Чёрный</option>
                                    <option value="Серый">Серый</option>
                                    <option value="Синий">Синий</option>
                                    <option value="Красный">Красный</option>
                                    <option value="Зелёный">Зелёный</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="print_size_clothing"><i class="fa-solid fa-expand"></i> Размер принта</label>
                                <select name="print_size" id="print_size_clothing">
                                    <option value="A4">A4 (21×29.7 см)</option>
                                    <option value="A3">A3 (29.7×42 см)</option>
                                    <option value="A2">A2 (42×59.4 см)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="quantity_clothing"><i class="fa-solid fa-hashtag"></i> Количество (шт.)</label>
                                <input type="number" name="quantity" id="quantity_clothing" value="1" min="1" max="1000">
                            </div>
                        </div>
                    </div>

                    <div class="form-section" id="filmOptions" style="display:none;--i:1">
                        <h2><i class="fa-solid fa-film"></i> 2. Параметры плёнки</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="print_size_film"><i class="fa-solid fa-expand"></i> Размер принта</label>
                                <select name="print_size_film" id="print_size_film">
                                    <option value="A4">A4 (21×29.7 см)</option>
                                    <option value="A3">A3 (29.7×42 см)</option>
                                    <option value="A2">A2 (42×59.4 см)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="quantity_film"><i class="fa-solid fa-hashtag"></i> Количество (шт.)</label>
                                <input type="number" name="quantity_film" id="quantity_film" value="1" min="1" max="10000">
                            </div>
                        </div>
                    </div>

                    <div class="form-section" style="--i:2">
                        <h2><i class="fa-solid fa-shirt"></i> 3. Макет принта</h2>

                        <div id="mockupBanner" style="display:none; background:linear-gradient(135deg, rgba(230,126,34,0.12), rgba(230,126,34,0.03)); border:1px solid rgba(230,126,34,0.3); border-radius:12px; padding:16px 20px; margin-bottom:16px; align-items:center; gap:16px;">
                            <div style="display:flex; gap:12px; flex:1;">
                                <img id="mockupPreviewFront" src="" style="height:80px; border-radius:8px; display:none; background:#f0f0f0;">
                                <img id="mockupPreviewBack" src="" style="height:80px; border-radius:8px; display:none; background:#f0f0f0;">
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:13px; font-weight:600; color:var(--accent);"><i class="fa-solid fa-check-circle"></i> Макет готов!</div>
                                <div style="font-size:11px; color:var(--text2);" id="mockupColorLabel"></div>
                            </div>
                            <a href="/constructor.php" style="font-size:11px; color:var(--accent); text-decoration:underline;"><i class="fa-solid fa-pen"></i> Изменить</a>
                        </div>

                        <div id="constructorLink">
                            <a href="/constructor.php" class="btn" style="display:flex; align-items:center; gap:10px; background:linear-gradient(135deg, #1a1a1f, #222228); border:1px solid #333; color:#e0e0e0; padding:16px 24px; border-radius:12px; text-decoration:none; font-size:14px; font-weight:600; transition:0.2s; width:100%; box-sizing:border-box;">
                                <div style="width:42px; height:42px; border-radius:10px; background:var(--accent); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <i class="fa-solid fa-shirt" style="color:#fff; font-size:18px;"></i>
                                </div>
                                <div>
                                    <div>Открыть конструктор макета</div>
                                    <div style="font-size:11px; color:#888; font-weight:400; margin-top:2px;">Разместите принт на лицевой и обратной стороне</div>
                                </div>
                                <i class="fa-solid fa-arrow-right" style="margin-left:auto; color:#555;"></i>
                            </a>
                        </div>

                        <div style="margin-top:12px;">
                            <details style="color:var(--text3); font-size:11px;">
                                <summary style="cursor:pointer; color:var(--text3);">Или загрузите готовый файл</summary>
                                <div class="upload-area" id="uploadArea" style="margin-top:8px;">
                                    <input type="file" name="design_file" id="designFile" accept=".png,.jpg,.jpeg,.gif,.svg,.pdf,.ai,.psd,.tiff" hidden>
                                    <div class="upload-content">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <p>Перетащите файл / <span class="upload-link">нажмите для выбора</span></p>
                                        <small style="color:var(--text3);">PNG, JPG, PDF, AI, PSD, TIFF — до 10 МБ</small>
                                    </div>
                                    <div class="upload-preview" id="uploadPreview" style="display:none;">
                                        <img id="previewImage" src="" alt="Preview" style="max-height:80px; border-radius:8px;">
                                        <span id="previewName" class="preview-name"></span>
                                        <button type="button" class="btn-remove" id="removeFile"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </div>

                    <div class="form-section" style="--i:3">
                        <h2><i class="fa-solid fa-user"></i> 4. Контактные данные</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="customer_name"><i class="fa-solid fa-user"></i> Ваше имя *</label>
                                <input type="text" name="customer_name" id="customer_name" required placeholder="Иван Иванов">
                            </div>
                            <div class="form-group">
                                <label for="customer_phone"><i class="fa-solid fa-phone"></i> Телефон *</label>
                                <input type="tel" name="customer_phone" id="customer_phone" required placeholder="+7 (999) 123-45-67">
                            </div>
                            <div class="form-group">
                                <label for="customer_telegram"><i class="fa-brands fa-telegram"></i> Telegram</label>
                                <input type="text" name="customer_telegram" id="customer_telegram" placeholder="@username">
                            </div>
                            <div class="form-group">
                                <label for="customer_email"><i class="fa-solid fa-envelope"></i> Email</label>
                                <input type="email" name="customer_email" id="customer_email" placeholder="mail@example.com">
                            </div>
                        </div>
                        <div class="form-group full-width" style="margin-top:20px;">
                            <label for="comment"><i class="fa-solid fa-comment"></i> Комментарий</label>
                            <textarea name="comment" id="comment" rows="3" placeholder="Дополнительные пожелания..."></textarea>
                        </div>
                    </div>

                    <div class="form-submit">
                        <div class="order-summary" id="orderSummary">
                            <span class="summary-label">Итого:</span>
                            <span class="summary-price" id="summaryPrice">—</span>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                            <i class="fa-solid fa-paper-plane"></i> Отправить заказ
                        </button>
                    </div>
                </form>

                <div id="orderSuccess" class="success-message" style="display:none;">
                    <div class="success-check"><i class="fa-solid fa-check"></i></div>
                    <h2>Заказ оформлен!</h2>
                    <p>Ваш номер заказа: <strong id="orderNumber" style="color:var(--accent);"></strong></p>
                    <p style="color:var(--text2);">Мы свяжемся с вами в ближайшее время</p>
                    <a href="/" class="btn btn-primary" style="margin-top:24px;"><i class="fa-solid fa-house"></i> На главную</a>
                </div>
            </div>
        </div>
    </main>

    <script src="/assets/js/order.js"></script>
</body>
</html>
