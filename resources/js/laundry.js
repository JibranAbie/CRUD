const ready = (fn) => (document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn());

ready(() => {
    const shell = document.getElementById('shell');

    // Sidebar drawer (tablet / mobile)
    document.querySelectorAll('[data-sidebar-toggle]').forEach((b) => b.addEventListener('click', () => shell?.classList.add('sidebar-open')));
    document.querySelectorAll('[data-sidebar-close]').forEach((b) => b.addEventListener('click', () => shell?.classList.remove('sidebar-open')));

    // Dialog konfirmasi hapus
    const dialog = document.getElementById('confirm-dialog');
    if (dialog) {
        document.querySelectorAll('[data-delete-url]').forEach((btn) =>
            btn.addEventListener('click', () => {
                dialog.querySelector('form').action = btn.dataset.deleteUrl;
                dialog.querySelector('[data-confirm-label]').textContent = btn.dataset.deleteLabel || '';
                dialog.querySelector('[data-confirm-note]').textContent = btn.dataset.deleteNote || '';
                dialog.showModal();
            }),
        );
        dialog.querySelectorAll('[data-dialog-close]').forEach((b) => b.addEventListener('click', () => dialog.close()));
        dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
    }

    // Pencarian berbasis request (debounce) + filter otomatis
    document.querySelectorAll('form[data-live-search]').forEach((form) => {
        const input = form.querySelector('input[name="q"]');
        const wrap = document.querySelector('.table-wrap');
        const submit = () => { wrap?.classList.add('loading'); sessionStorage.setItem('laundry:focus-search', '1'); form.requestSubmit(); };
        let timer;
        input?.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(submit, 450); });
        form.querySelectorAll('select, input[type="date"]').forEach((el) => el.addEventListener('change', submit));
        if (input && sessionStorage.getItem('laundry:focus-search')) {
            sessionStorage.removeItem('laundry:focus-search');
            input.focus();
            input.setSelectionRange(input.value.length, input.value.length);
        }
    });

    // Loading state tombol simpan
    document.querySelectorAll('form[data-submit-loading]').forEach((form) => {
        form.addEventListener('submit', () => form.querySelector('[type="submit"]')?.classList.add('is-loading'));
    });
    window.addEventListener('pageshow', () => document.querySelectorAll('.is-loading').forEach((el) => el.classList.remove('is-loading')));

    // Notifikasi hilang otomatis
    document.querySelectorAll('.alert[data-autohide]').forEach((el) => setTimeout(() => el.remove(), 6000));

    // Form pembelian: baris barang dinamis + total otomatis
    const lines = document.getElementById('lines');
    if (lines) {
        const template = document.getElementById('line-template');
        const money = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
        let index = Number(lines.dataset.next || lines.children.length);

        const recalc = () => {
            let total = 0;
            const rows = lines.querySelectorAll('[data-line]');
            rows.forEach((row) => {
                const subtotal = (Number(row.querySelector('[data-qty]').value) || 0) * (Number(row.querySelector('[data-price]').value) || 0);
                row.querySelector('[data-subtotal]').textContent = money.format(subtotal);
                row.querySelector('[data-remove-line]').disabled = rows.length === 1;
                total += subtotal;
            });
            document.getElementById('grand-total').textContent = money.format(total);
        };

        document.getElementById('add-line').addEventListener('click', () => {
            lines.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', index++));
            recalc();
        });
        lines.addEventListener('input', recalc);
        lines.addEventListener('change', recalc);
        lines.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-remove-line]');
            if (btn && lines.querySelectorAll('[data-line]').length > 1) {
                btn.closest('[data-line]').remove();
                recalc();
            }
        });
        recalc();
    }
});
