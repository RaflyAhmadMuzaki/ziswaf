import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-nav-toggle]').forEach((toggle) => {
        const targetId = toggle.getAttribute('data-nav-toggle');
        const menu = targetId ? document.getElementById(targetId) : null;
        if (!menu) {
            return;
        }
        toggle.addEventListener('click', () => {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isExpanded));
            menu.classList.toggle('hidden', isExpanded);
        });
    });

    const openModal = (modal) => {
        if (!modal) {
            return;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
        const focusTarget = modal.querySelector('[data-modal-focus], button, input, select, textarea, a[href]');
        if (focusTarget) {
            focusTarget.focus();
        }
    };

    const closeModal = (modal) => {
        if (!modal) {
            return;
        }
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        if (!document.querySelector('[data-modal][aria-hidden="false"]')) {
            document.body.classList.remove('overflow-hidden');
        }
    };

    document.addEventListener('click', (event) => {
        const openTrigger = event.target.closest('[data-modal-open]');
        if (openTrigger) {
            const id = openTrigger.getAttribute('data-modal-open');
            openModal(id ? document.getElementById(id) : null);
            return;
        }

        const closeTrigger = event.target.closest('[data-modal-close]');
        if (closeTrigger) {
            closeModal(closeTrigger.closest('[data-modal]'));
            return;
        }

        const backdrop = event.target.closest('[data-modal]');
        if (backdrop && event.target === backdrop) {
            closeModal(backdrop);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }
        document.querySelectorAll('[data-modal][aria-hidden="false"]').forEach((modal) => {
            closeModal(modal);
        });
    });

    window.addEventListener('ziswaf:open-modal', (event) => {
        const id = event.detail?.id;
        openModal(id ? document.getElementById(id) : null);
    });

    window.addEventListener('ziswaf:close-modal', (event) => {
        const id = event.detail?.id;
        closeModal(id ? document.getElementById(id) : null);
    });

    const dismissToast = (toast) => {
        if (!toast) {
            return;
        }
        toast.classList.add('opacity-0', 'translate-y-1', 'pointer-events-none');
        window.setTimeout(() => {
            toast.classList.add('hidden');
        }, 200);
    };

    const showToast = (toast, customMessage) => {
        if (!toast) {
            return;
        }
        const messageNode = toast.querySelector('[data-toast-message]');
        if (messageNode && customMessage) {
            messageNode.textContent = customMessage;
        }
        toast.classList.remove('hidden', 'opacity-0', 'translate-y-1', 'pointer-events-none');
        const existingTimer = toast.dataset.timerId ? Number(toast.dataset.timerId) : 0;
        if (existingTimer) {
            window.clearTimeout(existingTimer);
        }
        const duration = Number(toast.getAttribute('data-toast-duration') || '4500');
        if (duration > 0) {
            toast.dataset.timerId = String(window.setTimeout(() => dismissToast(toast), duration));
        }
    };

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const closeBtn = toast.querySelector('[data-toast-close]');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => dismissToast(toast));
        }
        if (toast.getAttribute('data-toast-auto') === 'true') {
            showToast(toast);
        }
    });

    document.addEventListener('click', (event) => {
        const toastTrigger = event.target.closest('[data-toast-trigger]');
        if (!toastTrigger) {
            return;
        }
        const id = toastTrigger.getAttribute('data-toast-trigger');
        const message = toastTrigger.getAttribute('data-toast-text');
        showToast(id ? document.getElementById(id) : document.querySelector('[data-toast]'), message);
    });

    window.addEventListener('ziswaf:toast', (event) => {
        const id = event.detail?.id;
        const message = event.detail?.message;
        showToast(id ? document.getElementById(id) : document.querySelector('[data-toast]'), message);
    });
});
