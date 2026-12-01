/* Media Kreasi — interaksi ringan tanpa dependensi. */
(function () {
    'use strict';
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    // Menu mobile (situs) & sidebar (admin)
    var navToggle = $('[data-nav-toggle]');
    if (navToggle) {
        navToggle.addEventListener('click', function () {
            var open = $('#main-nav').classList.toggle('open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }
    var sbToggle = $('[data-sidebar-toggle]');
    if (sbToggle) {
        sbToggle.addEventListener('click', function () { $('#sidebar').classList.toggle('open'); });
    }

    // Tutup notifikasi
    $$('[data-dismiss]').forEach(function (b) {
        b.addEventListener('click', function () { b.closest('.alert').remove(); });
    });
    $$('[data-autohide]').forEach(function (a) {
        setTimeout(function () { if (a.parentNode) a.remove(); }, 6000);
    });

    // Tutup dropdown akun saat klik di luar
    document.addEventListener('click', function (e) {
        $$('details.user-menu[open]').forEach(function (d) { if (!d.contains(e.target)) d.removeAttribute('open'); });
    });

    // Jumlah, ukuran custom & estimasi subtotal di halaman produk
    var form = $('.order-form[data-price]');
    if (form) {
        var input = $('input[name=quantity]', form);
        var est = $('[data-estimate]', form);
        var price = parseInt(form.dataset.price, 10) || 0;
        var min = parseInt(form.dataset.min, 10) || 1;
        var custom = form.dataset.custom === '1';
        var minSize = parseFloat(form.dataset.minSize) || 0.1;
        var maxSize = parseFloat(form.dataset.maxSize) || 10;
        var fmt = function (n) { return 'Rp ' + n.toLocaleString('id-ID'); };
        var fmtNum = function (n) {
            return (Math.round(n * 10000) / 10000).toLocaleString('id-ID', { maximumFractionDigits: 4 });
        };
        var clamp = function () {
            var v = parseInt(input.value, 10);
            if (isNaN(v) || v < min) v = min;
            if (v > 100000) v = 100000;
            return v;
        };
        // "1,5" atau "1.5" -> sentimeter bulat (sama dengan perhitungan di server); null bila tidak valid
        var toCm = function (el) {
            var raw = String(el.value).trim().replace(',', '.');
            if (!/^\d+(\.\d{1,2})?$/.test(raw)) return null;
            var cm = Math.round(parseFloat(raw) * 100);
            return (cm < Math.round(minSize * 100) || cm > Math.round(maxSize * 100)) ? null : cm;
        };
        var unitPrice = function () {
            if (!custom) return price;
            var w = toCm($('#width', form)), h = toCm($('#height', form));
            if (w === null || h === null) return null;
            return Math.floor((price * w * h + 5000) / 10000);
        };
        var refresh = function () {
            var u = unitPrice();
            if (custom) {
                var w = toCm($('#width', form)), h = toCm($('#height', form));
                $('[data-area]', form).textContent = (w && h) ? fmtNum(w * h / 10000) + ' m²' : '—';
                $('[data-unit-price]', form).textContent = u === null ? '—' : fmt(u);
                $('[data-size-error]', form).classList.toggle('hidden', u !== null);
            }
            est.textContent = u === null ? '—' : fmt(clamp() * u);
        };
        var step = (!custom && min >= 100) ? min : 1;
        $('[data-qty-minus]', form).addEventListener('click', function () { input.value = Math.max(min, clamp() - step); refresh(); });
        $('[data-qty-plus]', form).addEventListener('click', function () { input.value = Math.min(100000, clamp() + step); refresh(); });
        input.addEventListener('input', refresh);
        input.addEventListener('blur', function () { input.value = clamp(); refresh(); });
        $$('[data-size-input]', form).forEach(function (el) { el.addEventListener('input', refresh); });
        $$('[data-size-preset]', form).forEach(function (b) {
            b.addEventListener('click', function () {
                var parts = b.dataset.sizePreset.split('x');
                $('#width', form).value = parts[0];
                $('#height', form).value = parts[1];
                refresh();
            });
        });
        refresh();
    }

    // Admin produk: tombol on/off ukuran custom
    var toggle = $('[data-custom-toggle]');
    if (toggle) {
        var fields = $('[data-custom-fields]');
        var state = $('[data-custom-state]');
        var priceLabel = $('[data-price-label]');
        var priceInput = $('#price');
        var example = $('[data-custom-example]');
        var rp = function (n) { return 'Rp ' + n.toLocaleString('id-ID'); };
        var syncCustom = function () {
            var on = toggle.checked;
            fields.classList.toggle('hidden', !on);
            state.textContent = on ? 'ON' : 'OFF';
            priceLabel.textContent = on ? 'Harga per m² (Rp)' : 'Harga (Rp)';
            $$('input', fields).forEach(function (i) { i.required = on; });
            var p = parseInt(priceInput.value, 10) || 25000;
            example.textContent = 'Harga per m² ' + rp(p) + ' → 1 × 1 m = ' + rp(p) + ', 2 × 1 m = ' + rp(p * 2) + ', 1,5 × 2 m = ' + rp(p * 3) + '.';
        };
        toggle.addEventListener('change', syncCustom);
        priceInput.addEventListener('input', syncCustom);
        syncCustom();
    }

    // Checkout: alamat kirim vs lokasi ambil di toko
    var radios = $$('input[data-delivery]');
    var addr = $('[data-address-group]');
    var pickup = $('[data-pickup-group]');
    if (radios.length && (addr || pickup)) {
        var toggleAddr = function () {
            var sel = radios.filter(function (r) { return r.checked; })[0];
            var isDelivery = sel && sel.value === 'delivery';
            if (addr) addr.classList.toggle('hidden', !isDelivery);
            if (pickup) pickup.classList.toggle('hidden', isDelivery || !sel);
        };
        radios.forEach(function (r) { r.addEventListener('change', toggleAddr); });
        toggleAddr();
    }

    // Profil: pratinjau langsung foto yang dipilih dari perangkat
    var avatarInput = $('[data-avatar-input]');
    var avatarPreview = $('[data-avatar-preview]');
    if (avatarInput && avatarPreview) {
        var avatarName = $('[data-avatar-filename]');
        var avatarHint = $('[data-avatar-hint]');
        avatarInput.addEventListener('change', function () {
            var file = avatarInput.files && avatarInput.files[0];
            if (!file || !file.type || file.type.indexOf('image/') !== 0) return;

            if (avatarName) avatarName.textContent = file.name;
            if (avatarHint) {
                avatarHint.textContent = 'Pratinjau foto baru — klik Simpan Perubahan untuk menyimpan.';
                avatarHint.classList.remove('hidden');
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                var img = $('img', avatarPreview);
                if (!img) {
                    img = document.createElement('img');
                    img.alt = 'Pratinjau foto profil';
                    avatarPreview.textContent = '';
                    avatarPreview.appendChild(img);
                }
                img.src = e.target.result;
                avatarPreview.classList.add('has-photo');
            };
            reader.readAsDataURL(file);
        });
    }

    // Admin video: pilih sumber YouTube / file
    var vform = $('[data-video-form]');
    if (vform) {
        var sources = $$('input[data-source]', vform);
        var yt = $('[data-source-youtube]', vform);
        var fl = $('[data-source-file]', vform);
        var sync = function () {
            var sel = sources.filter(function (r) { return r.checked; })[0];
            var isYt = !sel || sel.value === 'youtube';
            yt.classList.toggle('hidden', !isYt);
            fl.classList.toggle('hidden', isYt);
        };
        sources.forEach(function (r) { r.addEventListener('change', sync); });
        sync();
    }

    // Lightbox galeri (teks diset via textContent, bukan innerHTML)
    var items = $$('[data-lightbox]');
    if (items.length) {
        var box = document.createElement('div');
        box.className = 'lightbox';
        box.setAttribute('role', 'dialog');
        box.setAttribute('aria-modal', 'true');
        var close = document.createElement('button');
        close.type = 'button'; close.setAttribute('aria-label', 'Tutup'); close.textContent = '×';
        var img = document.createElement('img'); img.alt = '';
        var cap = document.createElement('p');
        box.appendChild(close); box.appendChild(img); box.appendChild(cap);
        document.body.appendChild(box);
        var last = null;
        var open = function (el) {
            last = el; img.src = el.dataset.full; img.alt = el.dataset.caption || '';
            cap.textContent = el.dataset.caption || ''; box.classList.add('open'); close.focus();
        };
        var shut = function () { box.classList.remove('open'); img.removeAttribute('src'); if (last) last.focus(); };
        items.forEach(function (el) {
            el.addEventListener('click', function () { open(el); });
            el.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(el); } });
        });
        close.addEventListener('click', shut);
        box.addEventListener('click', function (e) { if (e.target === box) shut(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && box.classList.contains('open')) shut(); });
    }
})();
