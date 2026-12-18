(function () {
    const body = document.body;
    const toggle = document.getElementById('sidebarToggle');
    if (toggle) {
        toggle.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                body.classList.toggle('sidebar-mobile-open');
            } else {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('rplSidebarCollapsed', body.classList.contains('sidebar-collapsed') ? '1' : '0');
            }
        });
    }
    if (window.innerWidth >= 992 && localStorage.getItem('rplSidebarCollapsed') === '1') {
        body.classList.add('sidebar-collapsed');
    }

    document.querySelectorAll('.confirm-delete').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const message = form.dataset.message || 'Data yang dihapus tidak dapat dikembalikan.';
            if (typeof Swal === 'undefined') {
                if (window.confirm(message)) form.submit();
                return;
            }
            Swal.fire({
                title: 'Hapus data?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f57c00',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    document.querySelectorAll('[data-preview-target]').forEach(function (input) {
        input.addEventListener('change', function () {
            const preview = document.querySelector(input.dataset.previewTarget);
            if (!preview || !input.files || !input.files[0]) return;
            if (preview.tagName === 'SPAN') {
                const image = document.createElement('img');
                image.id = preview.id;
                image.className = preview.className;
                image.alt = 'Pratinjau foto profil';
                image.src = URL.createObjectURL(input.files[0]);
                preview.replaceWith(image);
            } else {
                preview.src = URL.createObjectURL(input.files[0]);
            }
            preview.classList.remove('d-none');
            const placeholder = document.querySelector(input.dataset.previewPlaceholder);
            if (placeholder) placeholder.classList.add('d-none');
        });
    });

    document.querySelectorAll('[data-submit-loading]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const button = form.querySelector('[type="submit"]');
            if (!button) return;
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        });
    });
})();
