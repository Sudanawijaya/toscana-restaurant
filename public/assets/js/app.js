// Dialog konfirmasi untuk aksi yang tidak bisa diurungkan.
const dialog = document.getElementById('confirm-dialog');
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.dataset.confirmed) return;
        event.preventDefault();
        dialog.querySelector('#confirm-text').textContent = form.dataset.confirm;
        dialog.querySelector('[data-confirm-yes]').textContent = form.dataset.confirmLabel ?? 'Ya, lanjutkan';
        dialog.returnValue = 'no';
        dialog.showModal();
        dialog.addEventListener('close', () => {
            if (dialog.returnValue === 'yes') {
                form.dataset.confirmed = '1';
                form.requestSubmit();
            }
        }, { once: true });
    });
});

// Cegah reservasi atau data terkirim dua kali karena tombol diklik ganda.
document.querySelectorAll('form[method="post"]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
        form.querySelectorAll('button').forEach((button) => { button.disabled = true; });
    });
});
window.addEventListener('pageshow', (event) => {
    if (event.persisted) document.querySelectorAll('button[disabled]').forEach((button) => { button.disabled = false; });
});

// Select yang langsung mengirim form, misalnya status reservasi di admin.
document.querySelectorAll('select[data-autosubmit]').forEach((select) => {
    select.addEventListener('change', () => select.form.requestSubmit());
});

// Pratinjau foto menu sebelum disimpan.
document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
    input.addEventListener('change', () => {
        const image = document.getElementById(input.dataset.preview);
        if (!input.files[0]) return;
        image.src = URL.createObjectURL(input.files[0]);
        image.hidden = false;
    });
});

// Navigasi di layar kecil.
const toggle = document.querySelector('.nav-toggle');
toggle?.addEventListener('click', () => toggle.setAttribute('aria-expanded', toggle.getAttribute('aria-expanded') !== 'true'));

// Menu akun menutup sendiri saat mengklik di luar atau menekan Escape.
const accountMenu = document.querySelector('.account-menu');
document.addEventListener('click', (event) => { if (accountMenu?.open && !accountMenu.contains(event.target)) accountMenu.open = false; });
document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && accountMenu?.open) { accountMenu.open = false; accountMenu.querySelector('summary').focus(); } });

// Jam yang sudah lewat hari ini tidak bisa dipilih.
document.querySelectorAll('form.ask').forEach((form) => {
    const { date, time } = form.elements;
    const refresh = () => {
        const options = [...time.options];
        options.forEach((option) => { option.disabled = date.value === form.dataset.today && option.value <= form.dataset.now; });
        if (time.selectedOptions[0]?.disabled) time.value = options.find((option) => !option.disabled)?.value;
    };
    date.addEventListener('change', refresh);
    refresh();
});

// Ringkasan pesanan ikut berubah saat meja diganti.
const picked = document.querySelector('[data-picked]');
document.querySelectorAll('input[name="dining_table_id"][data-label]').forEach((radio) => {
    const update = () => { if (radio.checked) picked.textContent = radio.dataset.label; };
    radio.addEventListener('change', update);
    window.addEventListener('pageshow', update);
});

// Tombol untuk melihat sandi yang sedang diketik.
document.querySelectorAll('input[type="password"]').forEach((input) => {
    const box = document.createElement('div');
    const button = document.createElement('button');
    box.className = 'reveal';
    button.type = 'button';
    button.textContent = 'Lihat';
    button.setAttribute('aria-label', 'Lihat sandi');
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.textContent = show ? 'Tutup' : 'Lihat';
        button.setAttribute('aria-label', show ? 'Tutup sandi' : 'Lihat sandi');
    });
    input.replaceWith(box);
    box.append(input, button);
    if (input.autofocus) input.focus();
});

// Halaman menu: pencarian dan penanda kategori yang sedang dilihat.
const search = document.querySelector('[data-menu-search]');
if (search) {
    const courses = [...document.querySelectorAll('.course')];
    const none = document.querySelector('[data-menu-none]');
    search.closest('label').hidden = false;
    search.addEventListener('input', () => {
        const words = search.value.trim().toLowerCase().split(/\s+/);
        let found = 0;
        courses.forEach((course) => {
            let inside = 0;
            course.querySelectorAll('.dishes > li').forEach((dish) => {
                const text = `${course.querySelector('h2').textContent} ${dish.textContent}`.toLowerCase();
                dish.hidden = !words.every((word) => text.includes(word));
                if (!dish.hidden) inside++;
            });
            course.hidden = inside === 0;
            found += inside;
        });
        none.textContent = found ? '' : `Tidak ada menu yang cocok dengan "${search.value.trim()}". Coba kata lain.`;
    });

    const links = [...document.querySelectorAll('.menu-bar nav a')];
    const mark = () => {
        const line = document.querySelector('.menu-bar').getBoundingClientRect().bottom + 80;
        const now = courses.filter((course) => !course.hidden && course.getBoundingClientRect().top <= line).pop() ?? courses[0];
        links.forEach((link) => link.hash === `#${now.id}` ? link.setAttribute('aria-current', 'true') : link.removeAttribute('aria-current'));
    };
    links.forEach((link) => link.addEventListener('click', () => { if (search.value) { search.value = ''; search.dispatchEvent(new Event('input')); } }));
    window.addEventListener('scroll', mark, { passive: true });
    mark();
}

// Galeri dibuka besar di atas halaman.
const lightbox = document.getElementById('lightbox');
document.querySelectorAll('[data-lightbox]').forEach((root) => {
    const links = [...root.querySelectorAll('a')];
    let current = 0;
    const show = (next) => {
        current = (next + links.length) % links.length;
        lightbox.querySelector('img').src = links[current].href;
        lightbox.querySelector('img').alt = links[current].dataset.caption;
        lightbox.querySelector('figcaption').textContent = links[current].dataset.caption;
    };
    links.forEach((link, i) => link.addEventListener('click', (event) => { event.preventDefault(); show(i); lightbox.showModal(); }));
    lightbox.querySelectorAll('[data-step]').forEach((button) => button.addEventListener('click', () => show(current + Number(button.dataset.step))));
    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') show(current + 1);
        if (event.key === 'ArrowLeft') show(current - 1);
    });
});
