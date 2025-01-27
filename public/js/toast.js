document.addEventListener('DOMContentLoaded', function() {
    const toastElList = document.querySelectorAll('.toast');
    const toasts = [...toastElList].map(toastEl => new bootstrap.Toast(toastEl, {
        autohide: true,
        delay: 5000
    }));
    toasts.forEach(toast => toast.show());
});