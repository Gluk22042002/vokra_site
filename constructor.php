<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Конструктор макета — <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #08080a; color: #e0e0e0; font-family: 'Inter', sans-serif; }
        .constructor-page { max-width: 1200px; margin: 0 auto; padding: 100px 20px 40px; }
        .constructor-page h1 { font-size: 28px; font-weight: 800; margin-bottom: 6px; }
        .constructor-page .subtitle { color: #888; margin-bottom: 30px; font-size: 14px; }

        .constructor-grid {
            display: grid;
            grid-template-columns: 220px 1fr 240px;
            gap: 16px;
            align-items: start;
        }

        .panel {
            background: #111114;
            border: 1px solid #1e1e24;
            border-radius: 12px;
            overflow: hidden;
        }
        .panel-head {
            padding: 14px 16px;
            border-bottom: 1px solid #1e1e24;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #aaa;
        }
        .panel-body { padding: 16px; }

        /* Colors */
        .color-list { display: flex; flex-direction: column; gap: 6px; }
        .color-item {
            display: flex; align-items: center; gap: 10px; cursor: pointer;
            padding: 7px 10px; border-radius: 8px; transition: 0.2s; border: 1px solid transparent;
        }
        .color-item:hover { background: #1a1a1f; }
        .color-item.active { background: #1a1a1f; border-color: #333; }
        .color-dot { width: 20px; height: 20px; border-radius: 50%; border: 2px solid transparent; }
        .color-item.active .color-dot { border-color: #e67e22; }
        .color-name { font-size: 12px; color: #999; }
        .color-item.active .color-name { color: #fff; }

        /* Viewer */
        .viewer-panel { min-height: 500px; display: flex; flex-direction: column; align-items: center; }
        .view-tabs { display: flex; gap: 20px; padding: 16px 0 8px; }
        .view-tab {
            font-size: 12px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase;
            color: #555; cursor: pointer; padding: 6px 0; background: none; border: none;
            position: relative; transition: 0.2s;
        }
        .view-tab.active { color: #fff; }
        .view-tab.active::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 2px; background: #e67e22; }

        .mockup-wrap {
            position: relative;
            width: 360px; height: 420px;
            display: flex; align-items: center; justify-content: center;
            cursor: default;
        }
        .mockup-wrap svg { width: 100%; height: 100%; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.6)); }

        /* Right panel */
        .upload-zone {
            border: 2px dashed #333; border-radius: 10px;
            padding: 24px 16px; text-align: center; cursor: pointer; transition: 0.2s; margin-bottom: 14px;
        }
        .upload-zone:hover { border-color: #e67e22; background: rgba(230,126,34,0.05); }
        .upload-zone i { font-size: 24px; color: #666; margin-bottom: 8px; display: block; }
        .upload-zone p { font-size: 12px; color: #888; }
        .upload-zone small { font-size: 10px; color: #555; }
        .upload-zone input { display: none; }

        .ctrl-group { margin-bottom: 14px; }
        .ctrl-label { font-size: 10px; color: #777; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; display: flex; justify-content: space-between; }
        .ctrl-label span:last-child { color: #555; }

        .slider-wrap { display: flex; align-items: center; gap: 8px; }
        .slider-wrap span { font-size: 11px; color: #555; min-width: 14px; }
        input[type=range] {
            flex: 1; -webkit-appearance: none; height: 3px; background: #333;
            border-radius: 2px; outline: none;
        }
        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none; width: 14px; height: 14px;
            background: #e67e22; border-radius: 50%; cursor: pointer;
        }

        .dpad { display: grid; grid-template-columns: repeat(3, 32px); gap: 4px; justify-content: center; margin-bottom: 12px; }
        .dpad-btn {
            width: 32px; height: 32px; background: #1a1a1f; border: 1px solid #333;
            border-radius: 6px; color: #888; display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: 0.2s; font-size: 12px;
        }
        .dpad-btn:hover { background: #222; color: #fff; }
        .dpad-btn:nth-child(1) { grid-column: 2; }
        .dpad-btn:nth-child(2) { grid-column: 1; grid-row: 2; }
        .dpad-btn:nth-child(3) { grid-column: 3; grid-row: 2; }
        .dpad-btn:nth-child(4) { grid-column: 2; grid-row: 3; }

        .side-indicator {
            display: flex; gap: 8px; margin-bottom: 14px;
        }
        .side-badge {
            flex: 1; padding: 8px; text-align: center; border-radius: 8px;
            font-size: 11px; font-weight: 600; border: 1px solid #333; color: #666; cursor: pointer;
            transition: 0.2s;
        }
        .side-badge.has-design { border-color: #e67e22; color: #e67e22; background: rgba(230,126,34,0.08); }
        .side-badge.active { background: #e67e22; color: #000; border-color: #e67e22; }

        .btn-reset {
            width: 100%; padding: 10px; background: #1a1a1f; border: 1px solid #333;
            border-radius: 8px; color: #888; font-size: 11px; font-weight: 600;
            cursor: pointer; transition: 0.2s; text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-reset:hover { background: #222; color: #fff; }

        .btn-apply {
            width: 100%; padding: 12px; background: #e67e22; border: none;
            border-radius: 8px; color: #000; font-size: 12px; font-weight: 700;
            cursor: pointer; transition: 0.2s; text-transform: uppercase; letter-spacing: 1px;
            margin-top: 12px;
        }
        .btn-apply:hover { background: #f39c12; }

        .hint { font-size: 10px; color: #555; margin-top: 10px; text-align: center; }

        @media (max-width: 900px) {
            .constructor-grid { grid-template-columns: 1fr; }
            .mockup-wrap { width: 300px; height: 360px; margin: 0 auto; }
        }
    </style>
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
                    <a href="/order.php" class="nav-link"><i class="fa-solid fa-arrow-left"></i> К заказу</a>
                    <?php if (isCustomerLoggedIn()): ?>
                        <a href="/cabinet/" class="nav-link"><i class="fa-solid fa-user"></i> Кабинет</a>
                    <?php else: ?>
                        <a href="/cabinet/login.php" class="nav-link"><i class="fa-solid fa-right-to-bracket"></i> Войти</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="constructor-page">
            <h1><i class="fa-solid fa-shirt" style="color:var(--accent)"></i> Конструктор макета</h1>
            <p class="subtitle">Загрузите принт, разместите на футболке — мы используем макет для печати</p>

            <div class="constructor-grid">
                <!-- LEFT: Colors -->
                <div>
                    <div class="panel">
                        <div class="panel-head">Цвет футболки</div>
                        <div class="panel-body">
                            <div class="color-list">
                                <div class="color-item active" data-color="black" onclick="setColor('black')">
                                    <div class="color-dot" style="background:#1a1a1a"></div><span class="color-name">Чёрный</span>
                                </div>
                                <div class="color-item" data-color="white" onclick="setColor('white')">
                                    <div class="color-dot" style="background:#f0f0f0"></div><span class="color-name">Белый</span>
                                </div>
                                <div class="color-item" data-color="gray" onclick="setColor('gray')">
                                    <div class="color-dot" style="background:#555"></div><span class="color-name">Серый</span>
                                </div>
                                <div class="color-item" data-color="navy" onclick="setColor('navy')">
                                    <div class="color-dot" style="background:#1a237e"></div><span class="color-name">Синий</span>
                                </div>
                                <div class="color-item" data-color="red" onclick="setColor('red')">
                                    <div class="color-dot" style="background:#b71c1c"></div><span class="color-name">Красный</span>
                                </div>
                                <div class="color-item" data-color="olive" onclick="setColor('olive')">
                                    <div class="color-dot" style="background:#4a5d23"></div><span class="color-name">Хаки</span>
                                </div>
                                <div class="color-item" data-color="beige" onclick="setColor('beige')">
                                    <div class="color-dot" style="background:#c4b896"></div><span class="color-name">Бежевый</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CENTER: Viewer -->
                <div class="panel viewer-panel">
                    <div class="view-tabs">
                        <button class="view-tab active" onclick="setView('front', this)">Перед</button>
                        <span style="color:#333">|</span>
                        <button class="view-tab" onclick="setView('back', this)">Зад</button>
                    </div>
                    <div class="mockup-wrap" id="mockupWrap"></div>
                    <div class="hint"><i class="fa-solid fa-arrows-up-down-left-right"></i> Перетаскивайте принт мышью</div>
                </div>

                <!-- RIGHT: Controls -->
                <div>
                    <div class="panel">
                        <div class="panel-head">Загрузить принт</div>
                        <div class="panel-body">
                            <div class="side-indicator">
                                <div class="side-badge active" id="badgeFront" onclick="setView('front',null)">Перед</div>
                                <div class="side-badge" id="badgeBack" onclick="setView('back',null)">Зад</div>
                            </div>
                            <div class="upload-zone" id="uploadFront" onclick="document.getElementById('fileFront').click()">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <p>Принт для переда</p>
                                <input type="file" id="fileFront" accept="image/*" onchange="handleUpload(event,'front')">
                            </div>
                            <div class="upload-zone" id="uploadBack" onclick="document.getElementById('fileBack').click()" style="border-color:#222;">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <p>Принт для зада</p>
                                <input type="file" id="fileBack" accept="image/*" onchange="handleUpload(event,'back')">
                            </div>
                        </div>
                    </div>

                    <div class="panel" style="margin-top:12px;">
                        <div class="panel-head">Настройка</div>
                        <div class="panel-body">
                            <div class="ctrl-group">
                                <div class="ctrl-label"><span>Размер</span><span id="sizeVal">100%</span></div>
                                <input type="range" min="20" max="200" value="100" oninput="setDesignSize(this.value)">
                            </div>
                            <div class="ctrl-group">
                                <div class="ctrl-label"><span>Позиция</span></div>
                                <div class="dpad">
                                    <button class="dpad-btn" onclick="moveDesign(0,-8)"><i class="fa-solid fa-arrow-up"></i></button>
                                    <button class="dpad-btn" onclick="moveDesign(-8,0)"><i class="fa-solid fa-arrow-left"></i></button>
                                    <button class="dpad-btn" onclick="moveDesign(8,0)"><i class="fa-solid fa-arrow-right"></i></button>
                                    <button class="dpad-btn" onclick="moveDesign(0,8)"><i class="fa-solid fa-arrow-down"></i></button>
                                </div>
                            </div>
                            <div class="ctrl-group">
                                <div class="ctrl-label"><span>Поворот</span><span id="rotVal">0°</span></div>
                                <input type="range" min="-180" max="180" value="0" oninput="setDesignRot(this.value)">
                            </div>
                            <button class="btn-reset" onclick="resetDesign()"><i class="fa-solid fa-undo"></i> Сбросить</button>
                            <button class="btn-apply" onclick="applyToOrder()"><i class="fa-solid fa-check"></i> Применить к заказу</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
    const C = {
        black:  { base:'#1a1a1a', mid:'#2a2a2a', light:'#3d3d3d', dark:'#0d0d0d', shadow:'#050505' },
        white:  { base:'#e8e8e8', mid:'#f0f0f0', light:'#ffffff', dark:'#d0d0d0', shadow:'#b0b0b0' },
        gray:   { base:'#555555', mid:'#666666', light:'#777777', dark:'#444444', shadow:'#333333' },
        navy:   { base:'#1a237e', mid:'#252fa8', light:'#303fc9', dark:'#111860', shadow:'#0a0f40' },
        red:    { base:'#a02020', mid:'#b83030', light:'#c84040', dark:'#801818', shadow:'#601010' },
        olive:  { base:'#556b2f', mid:'#6b8e3a', light:'#7a9e45', dark:'#405020', shadow:'#304018' },
        beige:  { base:'#d4c4a8', mid:'#e0d4bc', light:'#e8e0cc', dark:'#c0b090', shadow:'#a09070' }
    };

    const COLOR_NAMES = {
        black:'Чёрный', white:'Белый', gray:'Серый', navy:'Синий',
        red:'Красный', olive:'Хаки', beige:'Бежевый'
    };

    const state = {
        color: 'black',
        view: 'front',
        design: {
            front: { img: null, x: 0, y: 0, scale: 1, rotation: 0 },
            back:  { img: null, x: 0, y: 0, scale: 1, rotation: 0 },
            get current() { return state.view === 'front' ? this.front : this.back; }
        }
    };

    function genSVG(color, view, w, h, dp) {
        const c = C[color];
        const isBack = view === 'back';
        const d = dp || state.design[view] || state.design.current;
        w = w || 360; h = h || 420;

        const shirt = `M95 35C120 20 160 15 190 18C220 15 260 20 285 35L330 65C340 72 338 80 330 88L300 115C292 122 285 118 280 112L275 108L275 340C275 355 265 365 250 365L130 365C115 365 105 355 105 340L105 108L100 112C95 118 88 122 80 115L50 88C42 80 40 72 50 65Z`;
        const collar = `M125 35C150 50 180 55 190 55C200 55 230 50 255 35C230 28 200 25 190 25C180 25 150 28 125 35Z`;
        const innerCollar = `M135 36C155 45 180 48 190 48C200 48 225 45 245 36C225 32 200 30 190 30C180 30 155 32 135 36Z`;
        const lSleeve = `M50 65L80 115L105 108L95 35Z`;
        const rSleeve = `M330 65L300 115L275 108L285 35Z`;

        const tagSVG = isBack ? `<g transform="translate(175,58)"><rect width="30" height="15" fill="#ddd" rx="2"/><text x="15" y="11" text-anchor="middle" font-size="7" fill="#666">VOKRA</text></g>` : '';

        const designSVG = d.img ? `<g transform="translate(${190+d.x},${180+d.y}) rotate(${d.rotation}) scale(${d.scale})"><image href="${d.img}" x="-60" y="-60" width="120" height="120" preserveAspectRatio="xMidYMid meet" opacity="0.95"/></g>` : '';

        return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 380 420" width="${w}" height="${h}">
            <defs>
                <radialGradient id="bg" cx="30%" cy="20%" r="75%"><stop offset="0%" stop-color="${c.light}" stop-opacity="0.9"/><stop offset="30%" stop-color="${c.mid}"/><stop offset="70%" stop-color="${c.base}"/><stop offset="100%" stop-color="${c.dark}"/></radialGradient>
                <linearGradient id="sgL" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="${c.dark}"/><stop offset="100%" stop-color="${c.mid}"/></linearGradient>
                <linearGradient id="sgR" x1="100%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="${c.dark}"/><stop offset="100%" stop-color="${c.mid}"/></linearGradient>
                <linearGradient id="cg" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="${c.light}"/><stop offset="100%" stop-color="${c.dark}"/></linearGradient>
                <filter id="ds"><feDropShadow dx="0" dy="15" stdDeviation="20" flood-color="#000" flood-opacity="0.5"/></filter>
            </defs>
            <ellipse cx="190" cy="385" rx="140" ry="20" fill="#000" opacity="0.3" filter="url(#ds)"/>
            <path d="${shirt}" fill="url(#bg)" stroke="${c.dark}" stroke-width="1"/>
            <path d="${lSleeve}" fill="url(#sgL)"/><path d="${rSleeve}" fill="url(#sgR)"/>
            <g stroke="${c.dark}" stroke-width="1.5" fill="none" opacity="0.4">
                <line x1="105" y1="108" x2="105" y2="340"/><line x1="275" y1="108" x2="275" y2="340"/>
                <line x1="105" y1="108" x2="95" y2="35"/><line x1="275" y1="108" x2="285" y2="35"/>
            </g>
            <g stroke="${c.light}" stroke-width="0.5" fill="none" opacity="0.2">
                <path d="M140 140Q145 200 140 260"/><path d="M190 130Q195 200 190 270"/><path d="M240 140Q235 200 240 260"/>
            </g>
            <path d="${collar}" fill="url(#cg)" stroke="${c.dark}" stroke-width="1"/>
            <path d="${innerCollar}" fill="${c.shadow}" opacity="0.5"/>
            ${tagSVG}
            ${designSVG}
        </svg>`;
    }

    function render() {
        const wrap = document.getElementById('mockupWrap');
        wrap.innerHTML = genSVG(state.color, state.view);
    }

    function setColor(color) {
        state.color = color;
        document.querySelectorAll('.color-item').forEach(e => e.classList.remove('active'));
        document.querySelector(`[data-color="${color}"]`).classList.add('active');
        render();
    }

    function setView(view, el) {
        state.view = view;
        document.querySelectorAll('.view-tab').forEach(t => t.classList.remove('active'));
        if (el) el.classList.add('active');
        document.getElementById('badgeFront').classList.toggle('active', view === 'front');
        document.getElementById('badgeBack').classList.toggle('active', view === 'back');
        updateControls();
        render();
    }

    function handleUpload(e, side) {
        const file = e.target.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            state.design[side].img = ev.target.result;
            document.getElementById('badge' + (side === 'front' ? 'Front' : 'Back')).classList.add('has-design');
            render();
        };
        reader.readAsDataURL(file);
    }

    function setDesignSize(val) {
        state.design.current.scale = val / 100;
        document.getElementById('sizeVal').textContent = val + '%';
        render();
    }

    function moveDesign(dx, dy) {
        state.design.current.x += dx;
        state.design.current.y += dy;
        render();
    }

    function setDesignRot(val) {
        state.design.current.rotation = parseInt(val);
        document.getElementById('rotVal').textContent = val + '°';
        render();
    }

    function resetDesign() {
        const d = state.design.current;
        d.x = 0; d.y = 0; d.scale = 1; d.rotation = 0;
        document.getElementById('sizeVal').textContent = '100%';
        document.getElementById('rotVal').textContent = '0°';
        document.querySelectorAll('input[type=range]')[0].value = 100;
        document.querySelectorAll('input[type=range]')[1].value = 0;
        render();
    }

    function updateControls() {
        const d = state.design.current;
        document.getElementById('sizeVal').textContent = Math.round(d.scale * 100) + '%';
        document.getElementById('rotVal').textContent = d.rotation + '°';
        document.querySelectorAll('input[type=range]')[0].value = Math.round(d.scale * 100);
        document.querySelectorAll('input[type=range]')[1].value = d.rotation;
    }

    // Drag on mockup
    (function() {
        const wrap = document.getElementById('mockupWrap');
        let dragging = false, lastX = 0, lastY = 0;
        wrap.addEventListener('mousedown', e => { dragging = true; lastX = e.clientX; lastY = e.clientY; wrap.style.cursor = 'grabbing'; });
        document.addEventListener('mousemove', e => {
            if (!dragging) return;
            state.design.current.x += (e.clientX - lastX) * 0.8;
            state.design.current.y += (e.clientY - lastY) * 0.8;
            lastX = e.clientX; lastY = e.clientY;
            render();
        });
        document.addEventListener('mouseup', () => { dragging = false; wrap.style.cursor = 'default'; });
        wrap.addEventListener('touchstart', e => { dragging = true; lastX = e.touches[0].clientX; lastY = e.touches[0].clientY; });
        wrap.addEventListener('touchmove', e => {
            if (!dragging) return;
            e.preventDefault();
            state.design.current.x += (e.touches[0].clientX - lastX) * 0.8;
            state.design.current.y += (e.touches[0].clientY - lastY) * 0.8;
            lastX = e.touches[0].clientX; lastY = e.touches[0].clientY;
            render();
        });
        wrap.addEventListener('touchend', () => { dragging = false; });
    })();

    function applyToOrder() {
        const data = {
            color: state.color,
            color_name: COLOR_NAMES[state.color],
            front: state.design.front.img ? { x: state.design.front.x, y: state.design.front.y, scale: state.design.front.scale, rotation: state.design.front.rotation } : null,
            back: state.design.back.img ? { x: state.design.back.x, y: state.design.back.y, scale: state.design.back.scale, rotation: state.design.back.rotation } : null
        };
        localStorage.setItem('tshirt_mockup', JSON.stringify(data));

        // Generate mockup PNGs for the gang sheet
        const mockups = {};
        let sidesDone = 0;
        const sides = ['front','back'].filter(s => state.design[s].img);

        if (sides.length === 0) {
            window.location.href = '/order.php?mockup=1';
            return;
        }

        sides.forEach(side => {
            const svgStr = genSVG(state.color, side, 600, 700, state.design[side]);
            const blob = new Blob([svgStr], {type:'image/svg+xml'});
            const url = URL.createObjectURL(blob);
            const img = new Image();
            img.onload = () => {
                const cv = document.createElement('canvas');
                cv.width = 600; cv.height = 700;
                const ctx = cv.getContext('2d');
                ctx.fillStyle = '#f0f0f0';
                ctx.fillRect(0,0,600,700);
                ctx.drawImage(img, 0, 0, 600, 700);
                mockups[side] = cv.toDataURL('image/png');
                URL.revokeObjectURL(url);
                sidesDone++;
                if (sidesDone === sides.length) {
                    localStorage.setItem('tshirt_mockups', JSON.stringify(mockups));
                    window.location.href = '/order.php?mockup=1';
                }
            };
            img.src = url;
        });
    }

    // Init
    render();
    </script>
</body>
</html>
