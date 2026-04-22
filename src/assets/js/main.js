// VulnShop JavaScript
document.addEventListener('DOMContentLoaded', function () {
    // Toggle switches
    document.querySelectorAll('.toggle-switch').forEach(toggle => {
        toggle.addEventListener('click', function () {
            this.classList.toggle('active');
            const input = this.previousElementSibling;
            if (input && input.type === 'hidden') {
                input.value = this.classList.contains('active') ? '1' : '0';
            }
        });
    });

    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // Confirm dangerous actions
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // Hint toggle
    document.querySelectorAll('.hint-toggle').forEach(btn => {
        btn.addEventListener('click', function () {
            const hint = this.closest('.hint-box').querySelector('.hint-content');
            hint.style.display = hint.style.display === 'none' ? 'block' : 'none';
        });
    });
});
