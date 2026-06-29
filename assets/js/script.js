document.addEventListener('DOMContentLoaded', function () {
    const year = new Date().getFullYear();
    const footer = document.querySelector('.footer p');
    if (footer) {
        footer.textContent = `© ${year} Masagi Computer. Semua hak dilindungi.`;
    }
});
