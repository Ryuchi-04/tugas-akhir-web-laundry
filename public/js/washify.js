document.addEventListener('DOMContentLoaded', function () {
    // ---- Tampilkan / sembunyikan password ----
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector(btn.dataset.togglePassword);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    // ---- Loading state pada tombol submit form[data-loading] ----
    document.querySelectorAll('form[data-loading]').forEach(function (form) {
        var btn = form.querySelector('button[type="submit"]');
        if (!btn) return;
        btn.dataset.originalHtml = btn.innerHTML;

        form.addEventListener('submit', function () {
            // Jika form butuh konfirmasi dan belum dikonfirmasi, jangan tampilkan loading dulu.
            if (form.hasAttribute('data-confirm') && form.dataset.confirmed !== '1') return;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                (btn.dataset.loadingText || 'Memproses...');
        });
    });

    // ---- Toast flash message ----
    if (window.bootstrap) {
        document.querySelectorAll('.toast[data-autoshow]').forEach(function (el) {
            new bootstrap.Toast(el, { delay: 4500 }).show();
        });
    }

    // ---- Modal konfirmasi untuk form[data-confirm] ----
    var modalEl = document.getElementById('confirmModal');
    if (modalEl && window.bootstrap) {
        var modal = new bootstrap.Modal(modalEl);
        var okBtn = modalEl.querySelector('[data-confirm-ok]');
        var pendingForm = null;

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.matches || !form.matches('form[data-confirm]') || form.dataset.confirmed === '1') return;

            e.preventDefault();
            pendingForm = form;
            modalEl.querySelector('[data-confirm-title]').textContent = form.dataset.confirmTitle || 'Konfirmasi';
            modalEl.querySelector('[data-confirm-message]').textContent = form.dataset.confirm || 'Apakah Anda yakin?';
            okBtn.textContent = form.dataset.confirmOk || 'Ya, lanjutkan';
            modal.show();
        });

        okBtn.addEventListener('click', function () {
            if (!pendingForm) return;
            var form = pendingForm;
            pendingForm = null;
            form.dataset.confirmed = '1';
            modal.hide();
            if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
        });
    }

    // ---- Reset tombol saat halaman dipulihkan dari tombol "Back" browser ----
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        document.querySelectorAll('form[data-loading] button[type="submit"]').forEach(function (btn) {
            btn.disabled = false;
            if (btn.dataset.originalHtml) btn.innerHTML = btn.dataset.originalHtml;
        });
        document.querySelectorAll('form[data-confirm]').forEach(function (f) { delete f.dataset.confirmed; });
    });
});
