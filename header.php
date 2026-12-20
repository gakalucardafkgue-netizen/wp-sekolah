<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <noscript><style>#school-loading-screen { display: none !important; }</style></noscript>
</head>
<body <?php body_class( 'bg-slate-50 text-slate-800 antialiased overflow-x-hidden' ); ?>>
<?php wp_body_open(); ?>

<div id="school-loading-screen" role="status" aria-live="polite" aria-label="Memuat halaman SMP Islam Kalipare">
    <div class="sl-bg" aria-hidden="true">
        <span class="sl-orb sl-orb-a"></span>
        <span class="sl-orb sl-orb-b"></span>
        <span class="sl-grid"></span>
    </div>
    <div class="sl-content">
        <div class="sl-emblem">
            <svg class="sl-ring" viewBox="0 0 200 200" aria-hidden="true">
                <defs>
                    <linearGradient id="slGold" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#fde68a"></stop>
                        <stop offset="100%" stop-color="#f59e0b"></stop>
                    </linearGradient>
                </defs>
                <circle class="sl-ring-track" cx="100" cy="100" r="92"></circle>
                <circle class="sl-ring-bar" id="sl-ring-bar" cx="100" cy="100" r="92"></circle>
            </svg>
            <span class="sl-orbit" aria-hidden="true"></span>
            <span class="sl-pulse" aria-hidden="true"></span>
            <span class="sl-pulse sl-pulse-2" aria-hidden="true"></span>
            <div class="sl-logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <linearGradient id="slShield" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#065f46"></stop>
                            <stop offset="100%" stop-color="#064e3b"></stop>
                        </linearGradient>
                    </defs>
                    <path d="M32 4L10 12v18c0 14.5 9.4 24.4 22 30 12.6-5.6 22-15.5 22-30V12L32 4z" fill="url(#slShield)" stroke="#f59e0b" stroke-width="2.5"></path>
                    <path d="M32 16l3.2 6.5 7.2 1-5.2 5.1 1.2 7.2-6.4-3.4-6.4 3.4 1.2-7.2-5.2-5.1 7.2-1L32 16z" fill="#fbbf24"></path>
                    <path d="M20 42c4-2 8-2 12 0 4-2 8-2 12 0v4c-4-2-8-2-12 0-4-2-8-2-12 0v-4z" fill="#ffffff"></path>
                </svg>
                <?php endif; ?>
            </div>
        </div>
        <div class="sl-name">SMP Islam Kalipare</div>
        <div class="sl-subtitle">Unggul dalam Imtaq &amp; Iptek</div>
        <div class="sl-bar" aria-hidden="true"><span id="sl-bar-fill"></span></div>
        <div class="sl-percent" aria-hidden="true"><span id="sl-percent">0</span>%</div>
    </div>
</div>
<script>
    (function () {
        const screen = document.getElementById('school-loading-screen');
        if (!screen) return;

        const html = document.documentElement;
        html.classList.add('school-loading-active');

        const ring = document.getElementById('sl-ring-bar');
        const fill = document.getElementById('sl-bar-fill');
        const label = document.getElementById('sl-percent');
        const CIRC = 2 * Math.PI * 92;
        const MIN_VISIBLE = 1400;   // tampil minimal agar animasi terlihat
        const MAX_WAIT = 4500;      // batas aman jika ada sumber yang lambat
        const startTime = performance.now();

        let progress = 0;
        let pageLoaded = false;
        let dismissed = false;

        function render(p) {
            const value = Math.min(100, Math.max(0, p));
            if (ring) ring.style.strokeDashoffset = (CIRC * (1 - value / 100)).toFixed(1);
            if (fill) fill.style.width = value.toFixed(1) + '%';
            if (label) label.textContent = String(Math.round(value));
        }

        function dismiss() {
            if (dismissed) return;
            dismissed = true;
            screen.classList.add('is-hidden');
            html.classList.remove('school-loading-active');
            window.setTimeout(function () { screen.remove(); }, 1100);
        }

        function tick(now) {
            if (dismissed) return;
            if (pageLoaded) {
                progress += (100 - progress) * 0.16 + 0.5;
                if (progress >= 99.5) {
                    render(100);
                    window.setTimeout(dismiss, 350);
                    return;
                }
            } else {
                const t = Math.min((now - startTime) / 2800, 1);
                progress = Math.max(progress, 90 * (1 - Math.pow(1 - t, 3)));
            }
            render(progress);
            window.requestAnimationFrame(tick);
        }

        function markLoaded() {
            const wait = Math.max(0, MIN_VISIBLE - (performance.now() - startTime));
            window.setTimeout(function () { pageLoaded = true; }, wait);
        }

        if (document.readyState === 'complete') {
            markLoaded();
        } else {
            window.addEventListener('load', markLoaded, { once: true });
        }
        window.setTimeout(function () { pageLoaded = true; }, MAX_WAIT);

        window.requestAnimationFrame(tick);
    })();
</script>
