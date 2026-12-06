document.addEventListener('DOMContentLoaded', function () {
    const statusPills = document.querySelectorAll('.status-pill');
    statusPills.forEach((pill) => {
        const text = (pill.textContent || '').trim().toLowerCase();
        if (text === 'processing' || text === 'on leave' || text === 'applied') {
            pill.classList.add('warning');
        }
    });

    const toggleButtons = document.querySelectorAll('.toggle-password');
    toggleButtons.forEach((button) => {
        button.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            this.textContent = isPassword ? 'Hide' : 'Show';
        });
    });
});
