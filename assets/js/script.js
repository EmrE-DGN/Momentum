function openModal() {
    const modal = document.getElementById('addTaskModal');
    if (modal) {
        modal.classList.add('active');
        setTimeout(() => {
            const firstInput = modal.querySelector('input');
            if (firstInput) firstInput.focus();
        }, 100);
    }
}

function closeModal() {
    const modal = document.getElementById('addTaskModal');
    if (modal) modal.classList.remove('active');
}

document.addEventListener('click', (e) => {
    const modal = document.getElementById('addTaskModal');
    if (modal && e.target === modal) {
        closeModal();
    }
});

const userAvatar = document.querySelector('.user-avatar');
if (userAvatar) {
    userAvatar.addEventListener('click', (e) => {
        e.stopPropagation();
        const dropdown = document.getElementById('userDropdown');
        if (dropdown) dropdown.classList.toggle('active');
    });
}

document.addEventListener('click', () => {
    const dropdown = document.getElementById('userDropdown');
    if (dropdown) dropdown.classList.remove('active');
});

function showToast(message, type = 'success') {
    console.log(`Toast (${type}): ${message}`);
}

document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.classList.add('fade-out');
                alert.addEventListener('animationend', () => {
                    alert.remove();
                });
            });
        }, 3000);
    }

    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');

    if (sidebarToggle && sidebar) {
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        document.body.appendChild(overlay);

        sidebarToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        const navLinks = sidebar.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        });
    }

    const dateInputs = document.querySelectorAll('input[type="date"]');
    if (dateInputs.length > 0 && typeof flatpickr !== 'undefined') {
        dateInputs.forEach(input => {
            flatpickr(input, {
                locale: (typeof userLang !== 'undefined' && userLang === 'tr') ? 'tr' : 'default',
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: (typeof userLang !== 'undefined' && userLang === 'tr') ? "d F Y" : "F j, Y",
                allowInput: true
            });
        });
    }
});
