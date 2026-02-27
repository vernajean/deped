(() => {
    const modal = document.getElementById('addModal');
    if (!modal) {
        return;
    }

    function openModal() {
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function onOverlayClick(event) {
        if (event.target === modal) {
            closeModal();
        }
    }

    window.openModal = openModal;
    window.closeModal = closeModal;
    window.onOverlayClick = onOverlayClick;

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    document.querySelectorAll('[data-toast]').forEach(toast => {
        window.setTimeout(() => {
            toast.style.transition = 'opacity 0.4s ease';
            toast.style.opacity = '0';
            window.setTimeout(() => toast.remove(), 400);
        }, 4500);
    });

    if (document.body.dataset.hasFormErrors === '1') {
        openModal();
    }
})();
