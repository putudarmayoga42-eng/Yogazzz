// public/js/script.js
function showLoginAlert() {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-warning alert-dismissible fade show fixed-top m-3 animate__animated animate__bounceInDown';
    alertDiv.style.zIndex = '9999';
    alertDiv.innerHTML = `
        Anda harus login terlebih dahulu!
        <a href="/login" class="alert-link">Klik di sini untuk login</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 5000);
}