/* =============================================================
   SUIT LMS — front-end interactions
   ============================================================= */
(function () {
    'use strict';

    /* ---------- Dark / light theme toggle ---------- */
    const themeBtn = document.getElementById('themeToggle');
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const html = document.documentElement;
            const next = html.dataset.theme === 'dark' ? 'light' : 'dark';
            html.dataset.theme = next;
            localStorage.setItem('suit-theme', next);
        });
    }

    /* ---------- Mobile sidebar ---------- */
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('sidebarToggle');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay && overlay.classList.toggle('open');
        });
        overlay && overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        });
    }

    /* ---------- Auto-dismiss toasts ---------- */
    document.querySelectorAll('[data-toast]').forEach((t, i) => {
        setTimeout(() => {
            t.classList.add('hide');
            setTimeout(() => t.remove(), 400);
        }, 4500 + i * 600);
    });

    /* ---------- Scroll reveal ---------- */
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach(en => {
                if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12 });
        revealEls.forEach(el => io.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('visible'));
    }

    /* ---------- Subtle 3D tilt on cards ---------- */
    const fine = window.matchMedia('(pointer: fine)').matches;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (fine && !reduced) {
        document.querySelectorAll('.tilt').forEach(card => {
            card.addEventListener('mousemove', (ev) => {
                const r = card.getBoundingClientRect();
                const rx = ((ev.clientY - r.top) / r.height - 0.5) * -7;
                const ry = ((ev.clientX - r.left) / r.width - 0.5) * 7;
                card.style.transform = `perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-4px)`;
            });
            card.addEventListener('mouseleave', () => { card.style.transform = ''; });
        });
    }

    /* ---------- Animated counters ---------- */
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseFloat(el.dataset.count) || 0;
        if (reduced) { el.textContent = target.toLocaleString(); return; }
        const dur = 1100, start = performance.now();
        const step = (now) => {
            const p = Math.min(1, (now - start) / dur);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased).toLocaleString();
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });

    /* ---------- Animated progress bars ---------- */
    document.querySelectorAll('.progress-fill[data-width]').forEach(el => {
        requestAnimationFrame(() => { el.style.width = el.dataset.width + '%'; });
    });

    /* ---------- Modal helper: elements with [data-modal-open] / [data-modal-close] ---------- */
    document.querySelectorAll('[data-modal-open]').forEach(btn => {
        btn.addEventListener('click', () => {
            const m = document.querySelector(btn.dataset.modalOpen);
            if (m) m.classList.add('open');
        });
    });
    document.querySelectorAll('[data-modal-close]').forEach(btn => {
        btn.addEventListener('click', () => btn.closest('.modal-overlay').classList.remove('open'));
    });
    document.querySelectorAll('.modal-overlay').forEach(ov => {
        ov.addEventListener('click', (ev) => { if (ev.target === ov) ov.classList.remove('open'); });
    });

    /* ---------- Confirm dialogs ---------- */
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', (ev) => {
            if (!window.confirm(form.dataset.confirm || 'Are you sure?')) ev.preventDefault();
        });
    });

    /* ---------- Dropzone file inputs ---------- */
    document.querySelectorAll('.dropzone').forEach(zone => {
        const input = zone.querySelector('input[type=file]');
        if (!input) return;
        zone.addEventListener('click', () => input.click());
        ['dragover', 'dragleave', 'drop'].forEach(evt =>
            zone.addEventListener(evt, (e) => {
                e.preventDefault();
                zone.classList.toggle('dragging', evt === 'dragover');
                if (evt === 'drop' && e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    showFileName();
                }
            })
        );
        input.addEventListener('change', showFileName);
        function showFileName() {
            if (input.files.length) {
                zone.querySelector('strong').textContent = input.files[0].name;
            }
        }
    });

    /* ---------- Fetch helper with CSRF for API endpoints ---------- */
    window.suitFetch = function (url, options = {}) {
        options.headers = Object.assign({
            'X-CSRF-TOKEN': (document.querySelector('meta[name=csrf-token]') || {}).content || '',
            'Accept': 'application/json'
        }, options.headers || {});
        if (options.body && !(options.body instanceof FormData)) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(options.body);
        }
        return fetch(url, options).then(r => r.json());
    };

    /* ---------- Notification badge polling (30s) ---------- */
    const badge = document.querySelector('.badge-wrap .badge');
    if (badge) {
        setInterval(() => {
            window.suitFetch((window.SUIT_BASE || '') + '/api/notifications.php?action=unread_count')
                .then(res => {
                    if (res && typeof res.data === 'number') {
                        if (res.data > 0) {
                            badge.textContent = res.data > 99 ? '99+' : res.data;
                            badge.style.display = 'flex';
                        } else {
                            badge.style.display = 'none';
                        }
                    }
                }).catch(() => {});
        }, 30000);
    }
})();
