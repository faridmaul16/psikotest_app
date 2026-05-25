// resources/js/app.js
import './bootstrap';

// ============================================================
// Global utilities untuk PsikoTest HR
// ============================================================

// ── Auto-dismiss flash messages ──────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s, transform 0.5s';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // ── Confirm delete forms ──────────────────────────────────
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', e => {
            const msg = form.dataset.confirm || 'Yakin ingin menghapus data ini?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ── Table row clickable ───────────────────────────────────
    document.querySelectorAll('tr[data-href]').forEach(row => {
        row.style.cursor = 'pointer';
        row.addEventListener('click', () => {
            window.location.href = row.dataset.href;
        });
    });

    // ── Sidebar active state ──────────────────────────────────
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-item').forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

    // ── Number input: prevent negative ───────────────────────
    document.querySelectorAll('input[type="number"]').forEach(input => {
        if (!input.min) input.min = '0';
    });

    // ── Tooltips sederhana ────────────────────────────────────
    document.querySelectorAll('[data-tooltip]').forEach(el => {
        el.addEventListener('mouseenter', e => {
            const tip = document.createElement('div');
            tip.textContent = el.dataset.tooltip;
            tip.style.cssText = `
                position:fixed; background:#1E293B; color:white; padding:6px 12px;
                border-radius:8px; font-size:12px; z-index:9999; pointer-events:none;
                white-space:nowrap; box-shadow:0 4px 12px rgba(0,0,0,0.2);
            `;
            tip.id = 'tooltip-active';
            document.body.appendChild(tip);

            const rect = el.getBoundingClientRect();
            tip.style.top  = (rect.bottom + 8) + 'px';
            tip.style.left = (rect.left + rect.width/2 - tip.offsetWidth/2) + 'px';
        });

        el.addEventListener('mouseleave', () => {
            document.getElementById('tooltip-active')?.remove();
        });
    });

    // ── Copy to clipboard buttons ─────────────────────────────
    document.querySelectorAll('[data-copy]').forEach(btn => {
        btn.addEventListener('click', () => {
            navigator.clipboard.writeText(btn.dataset.copy).then(() => {
                const original = btn.textContent;
                btn.textContent = '✓ Disalin!';
                setTimeout(() => btn.textContent = original, 2000);
            });
        });
    });

    // ── Search input debounce ─────────────────────────────────
    let searchTimeout;
    document.querySelectorAll('input[data-live-search]').forEach(input => {
        input.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                input.closest('form')?.submit();
            }, 500);
        });
    });
});

// ── Global AJAX helper ────────────────────────────────────────
window.ajaxPost = async (url, data = {}) => {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const res = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
        },
        body: JSON.stringify(data),
    });
    return res.json();
};

// ── Format angka Indonesia ────────────────────────────────────
window.formatNumber = (num) => new Intl.NumberFormat('id-ID').format(num);
window.formatPercent = (num) => `${parseFloat(num).toFixed(1)}%`;
