document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('orderForm');
    const orderTypeInputs = document.querySelectorAll('input[name="order_type"]');
    const clothingOptions = document.getElementById('clothingOptions');
    const filmOptions = document.getElementById('filmOptions');
    const uploadArea = document.getElementById('uploadArea');
    const designFile = document.getElementById('designFile');
    const uploadPreview = document.getElementById('uploadPreview');
    const uploadContent = uploadArea.querySelector('.upload-content');
    const previewImage = document.getElementById('previewImage');
    const previewName = document.getElementById('previewName');
    const removeFile = document.getElementById('removeFile');
    const summaryPrice = document.getElementById('summaryPrice');
    const submitBtn = document.getElementById('submitBtn');
    const orderSuccess = document.getElementById('orderSuccess');
    const orderNumber = document.getElementById('orderNumber');

    const params = new URLSearchParams(window.location.search);
    const reorderData = params.get('reorder_data');

    if (reorderData) {
        try {
            const data = JSON.parse(decodeURIComponent(reorderData));
            if (data.order_type) {
                const radio = document.querySelector('input[name="order_type"][value="' + data.order_type + '"]');
                if (radio) { radio.checked = true; radio.dispatchEvent(new Event('change')); }
            }
            if (data.product_name) {
                const sel = document.getElementById('product_name');
                if (sel) sel.value = data.product_name;
            }
            if (data.garment_size) {
                const sel = document.getElementById('garment_size');
                if (sel) sel.value = data.garment_size;
            }
            if (data.garment_color) {
                const sel = document.getElementById('garment_color');
                if (sel) sel.value = data.garment_color;
            }
            if (data.print_size) {
                const sel1 = document.getElementById('print_size_clothing');
                const sel2 = document.getElementById('print_size_film');
                if (sel1) sel1.value = data.print_size;
                if (sel2) sel2.value = data.print_size;
            }
            if (data.print_location) {
                // print_location auto-detected from constructor mockups
            }
            if (data.quantity) {
                const inp1 = document.getElementById('quantity_clothing');
                const inp2 = document.getElementById('quantity_film');
                if (inp1) inp1.value = data.quantity;
                if (inp2) inp2.value = data.quantity;
            }
            if (data.customer_name) {
                const inp = document.getElementById('customer_name');
                if (inp) inp.value = data.customer_name;
            }
            if (data.customer_phone) {
                const inp = document.getElementById('customer_phone');
                if (inp) inp.value = data.customer_phone;
            }
            if (data.customer_telegram) {
                const inp = document.getElementById('customer_telegram');
                if (inp) inp.value = data.customer_telegram;
            }
            if (data.customer_email) {
                const inp = document.getElementById('customer_email');
                if (inp) inp.value = data.customer_email;
            }
            updatePrice();
        } catch(e) {}
    }

    const prices = {
        clothing: {
            'Футболка': { 'A4': 500, 'A3': 800, 'A2': 1200 },
            'Худи': { 'A4': 800, 'A3': 1200, 'A2': 1800 },
            'Майка': { 'A4': 400, 'A3': 600, 'A2': 900 },
            'Поло': { 'A4': 600, 'A3': 900, 'A2': 1400 }
        },
        film: {
            'DTF плёнка': { 'A4': 300, 'A3': 500, 'A2': 800 }
        }
    };

    function updatePrice() {
        const type = document.querySelector('input[name="order_type"]:checked').value;
        let price = 0;

        if (type === 'clothing') {
            const product = document.getElementById('product_name').value;
            const size = document.getElementById('print_size_clothing').value;
            const qty = parseInt(document.getElementById('quantity_clothing').value) || 1;
            price = (prices.clothing[product]?.[size] || 0) * qty;
        } else {
            const size = document.getElementById('print_size_film').value;
            const qty = parseInt(document.getElementById('quantity_film').value) || 1;
            price = (prices.film['DTF плёнка']?.[size] || 0) * qty;
        }

        summaryPrice.textContent = price > 0 ? price.toLocaleString('ru-RU') + ' ₽' : '—';
    }

    orderTypeInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            if (this.value === 'clothing') {
                clothingOptions.style.display = '';
                filmOptions.style.display = 'none';
            } else {
                clothingOptions.style.display = 'none';
                filmOptions.style.display = '';
            }
            updatePrice();
        });
    });

    document.getElementById('product_name').addEventListener('change', updatePrice);
    document.getElementById('print_size_clothing').addEventListener('change', updatePrice);
    document.getElementById('quantity_clothing').addEventListener('input', updatePrice);
    document.getElementById('print_size_film').addEventListener('change', updatePrice);
    document.getElementById('quantity_film').addEventListener('input', updatePrice);

    uploadArea.addEventListener('click', function(e) {
        if (e.target !== removeFile) {
            designFile.click();
        }
    });

    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = '#6c5ce7';
    });

    uploadArea.addEventListener('dragleave', function() {
        this.style.borderColor = '';
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = '';
        if (e.dataTransfer.files.length) {
            designFile.files = e.dataTransfer.files;
            handleFileSelect(e.dataTransfer.files[0]);
        }
    });

    designFile.addEventListener('change', function() {
        if (this.files.length) {
            handleFileSelect(this.files[0]);
        }
    });

    function handleFileSelect(file) {
        previewName.textContent = file.name;
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            previewImage.style.display = 'none';
        }
        uploadContent.style.display = 'none';
        uploadPreview.style.display = 'flex';
    }

    removeFile.addEventListener('click', function(e) {
        e.stopPropagation();
        designFile.value = '';
        uploadContent.style.display = '';
        uploadPreview.style.display = 'none';
    });

    // ===== T-SHIRT MOCKUP HANDLING =====
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('mockup') === '1') {
        loadMockupFromStorage();
    }

    function loadMockupFromStorage() {
        try {
            const mockupData = localStorage.getItem('tshirt_mockup');
            if (!mockupData) return;
            const data = JSON.parse(mockupData);

            const banner = document.getElementById('mockupBanner');
            const colorLabel = document.getElementById('mockupColorLabel');
            if (banner) {
                banner.style.display = 'flex';
                colorLabel.textContent = 'Цвет: ' + (data.color_name || 'Чёрный');
            }

            const mockups = JSON.parse(localStorage.getItem('tshirt_mockups') || '{}');
            if (mockups.front) {
                const img = document.getElementById('mockupPreviewFront');
                if (img) { img.src = mockups.front; img.style.display = 'block'; }
            }
            if (mockups.back) {
                const img = document.getElementById('mockupPreviewBack');
                if (img) { img.src = mockups.back; img.style.display = 'block'; }
            }

            const link = document.getElementById('constructorLink');
            if (link) link.style.display = 'none';
        } catch(e) {}
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        const type = document.querySelector('input[name="order_type"]:checked').value;
        formData.set('order_type', type);

        if (type === 'film') {
            formData.set('product_name', 'DTF плёнка');
            formData.set('print_size', document.getElementById('print_size_film').value);
            formData.set('quantity', document.getElementById('quantity_film').value);
        } else {
            formData.set('print_size', document.getElementById('print_size_clothing').value);
            formData.set('quantity', document.getElementById('quantity_clothing').value);
        }

        // Include mockup data and images if available
        try {
            const mockupData = localStorage.getItem('tshirt_mockup');
            if (mockupData) {
                formData.set('mockup_data', mockupData);
            }
            const mockups = JSON.parse(localStorage.getItem('tshirt_mockups') || '{}');
            ['front', 'back'].forEach(side => {
                if (mockups[side]) {
                    const bin = atob(mockups[side].split(',')[1]);
                    const arr = new Uint8Array(bin.length);
                    for (let i = 0; i < bin.length; i++) arr[i] = bin.charCodeAt(i);
                    const blob = new Blob([arr], {type: 'image/png'});
                    formData.set('mockup_' + side, blob, 'mockup_' + side + '.png');
                }
            });
        } catch(e) {}

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Отправка...';

        fetch('/api/create_order.php', {
            method: 'POST',
            body: formData
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                form.style.display = 'none';
                orderSuccess.style.display = '';
                orderNumber.textContent = data.order_number;
                localStorage.removeItem('tshirt_mockup');
                localStorage.removeItem('tshirt_mockups');
            } else {
                alert(data.error || 'Ошибка при создании заказа');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Отправить заказ';
            }
        })
        .catch(function() {
            alert('Ошибка сети. Попробуйте ещё раз.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Отправить заказ';
        });
    });

    updatePrice();
});
