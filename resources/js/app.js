document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-flash]').forEach((element) => {
        window.setTimeout(() => element.remove(), 5000);
    });
});
