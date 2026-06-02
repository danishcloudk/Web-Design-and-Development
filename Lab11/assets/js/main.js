// MyWebsite — main.js

// Navbar scroll effect
window.addEventListener('scroll', () => {
    const nav = document.getElementById('mainNav');
    if (nav) {
        nav.style.boxShadow = window.scrollY > 30
            ? '0 4px 30px rgba(0,0,0,0.5)'
            : 'none';
    }
});

// Password strength checker
const pwInput = document.getElementById('password');
const strengthBar = document.getElementById('strengthBar');
const strengthText = document.getElementById('strengthText');

if (pwInput && strengthBar) {
    pwInput.addEventListener('input', () => {
        const val = pwInput.value;
        let strength = 0;
        if (val.length >= 8) strength++;
        if (/[A-Z]/.test(val)) strength++;
        if (/[0-9]/.test(val)) strength++;
        if (/[^A-Za-z0-9]/.test(val)) strength++;

        strengthBar.className = 'password-strength';
        if (val.length === 0) {
            strengthBar.style.width = '0';
            if (strengthText) strengthText.textContent = '';
        } else if (strength <= 1) {
            strengthBar.classList.add('strength-weak');
            if (strengthText) { strengthText.textContent = 'Weak'; strengthText.style.color = '#ef4444'; }
        } else if (strength <= 2) {
            strengthBar.classList.add('strength-medium');
            if (strengthText) { strengthText.textContent = 'Medium'; strengthText.style.color = '#f59e0b'; }
        } else {
            strengthBar.classList.add('strength-strong');
            if (strengthText) { strengthText.textContent = 'Strong'; strengthText.style.color = '#00e5a0'; }
        }
    });
}

// Password toggle visibility
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = document.getElementById(btn.dataset.target);
        const icon = btn.querySelector('i');
        if (target.type === 'password') {
            target.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            target.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
});

// Auto-dismiss alerts after 4s
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        bsAlert.close();
    }, 4000);
});

// Confirm delete
document.querySelectorAll('.btn-delete-confirm').forEach(btn => {
    btn.addEventListener('click', e => {
        if (!confirm('Are you sure you want to delete this account? This action cannot be undone.')) {
            e.preventDefault();
        }
    });
});
