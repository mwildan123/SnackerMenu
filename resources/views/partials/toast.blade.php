<style>
    .toast-stack {
        position: fixed;
        top: 16px;
        right: 16px;
        z-index: 2050;
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: min(360px, calc(100vw - 24px));
        pointer-events: none;
    }
    .snacker-toast {
        pointer-events: auto;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: var(--bg-surface, #ffffff);
        border: 1px solid var(--border, #e6dedd);
        border-left-width: 4px;
        border-radius: 14px;
        padding: 12px 14px;
        box-shadow: 0 12px 30px rgba(24, 20, 20, 0.14);
        animation: toastIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .snacker-toast.hiding {
        animation: toastOut 0.2s ease forwards;
    }
    .snacker-toast.toast-warning { border-left-color: #d97706; }
    .snacker-toast.toast-error { border-left-color: var(--danger, #dc2626); }
    .snacker-toast.toast-success { border-left-color: var(--wa-green, #16803c); }
    .snacker-toast.toast-info { border-left-color: var(--brand, #be1e24); }

    .toast-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .toast-warning .toast-icon { background: #fef3c7; color: #b45309; }
    .toast-error .toast-icon { background: var(--danger-soft, #fef2f2); color: var(--danger, #dc2626); }
    .toast-success .toast-icon { background: #eef9f4; color: var(--wa-green, #16803c); }
    .toast-info .toast-icon { background: var(--brand-soft, #fdf0f0); color: var(--brand, #be1e24); }

    .toast-content { flex: 1; min-width: 0; }
    .toast-title {
        font-size: 13px;
        font-weight: 800;
        color: var(--text-primary, #181414);
        line-height: 1.25;
    }
    .toast-msg {
        font-size: 12px;
        color: var(--text-secondary, #584e4d);
        line-height: 1.4;
        margin-top: 2px;
    }
    .toast-close {
        background: transparent;
        border: none;
        color: var(--text-muted, #8a7f7e);
        font-size: 16px;
        line-height: 1;
        padding: 2px;
        cursor: pointer;
        border-radius: 6px;
    }
    .toast-close:hover {
        color: var(--text-primary, #181414);
        background: var(--bg-subtle, #f2eceb);
    }
    @keyframes toastIn {
        from { opacity: 0; transform: translateY(-10px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes toastOut {
        from { opacity: 1; transform: translateY(0) scale(1); }
        to { opacity: 0; transform: translateY(-8px) scale(0.97); }
    }
    @media (max-width: 576px) {
        .toast-stack {
            right: 50%;
            transform: translateX(50%);
            top: 12px;
        }
    }
</style>

<div class="toast-stack" id="toastStack" aria-live="polite" aria-atomic="true"></div>

<script>
function escapeToastHtml(str) {
    return String(str).replace(/[&<>"']/g, (m) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
}

function showToast(title, message, type = 'info', duration = 3600) {
    const stack = document.getElementById('toastStack');
    if (!stack) return;

    const icons = {
        warning: 'bi-exclamation-triangle-fill',
        error: 'bi-x-circle-fill',
        success: 'bi-check-circle-fill',
        info: 'bi-info-circle-fill'
    };

    const toast = document.createElement('div');
    toast.className = `snacker-toast toast-${type}`;
    toast.innerHTML = `
        <div class="toast-icon"><i class="bi ${icons[type] || icons.info}"></i></div>
        <div class="toast-content">
            <div class="toast-title">${escapeToastHtml(title)}</div>
            <div class="toast-msg">${escapeToastHtml(message)}</div>
        </div>
        <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
    `;

    const dismiss = () => {
        if (toast.classList.contains('hiding')) return;
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 200);
    };

    toast.querySelector('.toast-close').addEventListener('click', dismiss);
    stack.appendChild(toast);

    while (stack.children.length > 3) {
        stack.firstElementChild.remove();
    }

    if (duration > 0) {
        setTimeout(dismiss, duration);
    }
}
</script>
