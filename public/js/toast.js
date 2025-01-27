document.addEventListener('DOMContentLoaded', function() {
    const toastElList = document.querySelectorAll('.toast');
    const toasts = [...toastElList].map(toastEl => new bootstrap.Toast(toastEl));
    toasts.forEach(toast => toast.show());
});