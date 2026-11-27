import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

document.addEventListener('DOMContentLoaded', () => {
    // Mobile sidebar drawer
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('sidebar-open-btn');
    const closeBtn = document.getElementById('sidebar-close-btn');

    const toggleSidebar = (show) => {
        if (!sidebar || !backdrop) return;
        if (show) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            openBtn?.setAttribute('aria-expanded', 'true');
            closeBtn?.focus();
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            openBtn?.setAttribute('aria-expanded', 'false');
        }
    };

    if (openBtn) openBtn.addEventListener('click', () => toggleSidebar(true));
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            toggleSidebar(false);
            openBtn?.focus();
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', () => {
            toggleSidebar(false);
            openBtn?.focus();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && backdrop && !backdrop.classList.contains('hidden')) {
            toggleSidebar(false);
            openBtn?.focus();
        }
    });

    // Dismissible notification alerts
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.closest('[role="alert"]');
            if (target) target.remove();
        });
    });

    // Show / hide password toggle on auth forms
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            const icon = btn.querySelector('i');
            if (!input) return;

            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            btn.setAttribute('aria-pressed', reveal ? 'true' : 'false');

            if (icon) {
                icon.classList.toggle('bi-eye', !reveal);
                icon.classList.toggle('bi-eye-slash', reveal);
            }
        });
    });

    // Live projected stock calculator on restock form
    const qtyInput = document.getElementById('qty');
    const projectedEl = document.getElementById('projected-stock-value');
    if (qtyInput && projectedEl) {
        const currentStock = parseInt(projectedEl.getAttribute('data-current-stock') || '0', 10);
        const updateProjection = () => {
            const added = Math.max(0, parseInt(qtyInput.value || '0', 10) || 0);
            projectedEl.textContent = (currentStock + added).toLocaleString('id-ID');
        };
        qtyInput.addEventListener('input', updateProjection);
        updateProjection();
    }
});
