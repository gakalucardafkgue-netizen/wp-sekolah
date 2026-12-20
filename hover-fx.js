/*!
 * Hover FX Pack v1.1 - SMP Islam Kalipare
 * - Sorotan cahaya mengikuti kursor pada kartu
 * - Tilt 3D untuk kartu yang belum punya tilt bawaan (termasuk kartu dinamis)
 * - Efek magnetik pada tombol shimmer & ikon sosial media
 * - Parallax mengikuti mouse pada dekorasi hero
 *
 * Semua memakai event delegation, sehingga kartu hasil filter/pagination
 * (Guru, Berita, Galeri) otomatis ikut beranimasi.
 * Dinonaktifkan otomatis di layar sentuh dan jika pengguna memilih
 * "kurangi gerakan" di sistemnya.
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (reduceMotion || !finePointer) return;

    var doc = document;
    doc.documentElement.classList.add('fx-on');

    /* Kartu yang sudah memiliki tilt bawaan dari index.php: jangan digandakan */
    var nativeTilt = new WeakSet();
    var nativeMagnet = new WeakSet();
    doc.querySelectorAll('.motion-tilt').forEach(function (el) { nativeTilt.add(el); });
    doc.querySelectorAll('.magnetic-btn').forEach(function (el) { nativeMagnet.add(el); });

    /* ------------------------------------------------------------------
     * Pointer move (digabung dalam satu requestAnimationFrame)
     * ------------------------------------------------------------------ */
    var pendingEvent = null;
    var frame = 0;

    doc.addEventListener('pointermove', function (e) {
        if (e.pointerType && e.pointerType !== 'mouse') return;
        pendingEvent = e;

        if (!frame) frame = requestAnimationFrame(processPointer);
    }, { passive: true });

    function processPointer() {
        frame = 0;
        var e = pendingEvent;
        if (!e || !(e.target instanceof Element)) return;
        var target = e.target;

        /* Sorotan cahaya + tilt pada kartu */
        var card = target.closest('.modern-card');
        if (card) {
            var rect = card.getBoundingClientRect();
            var x = e.clientX - rect.left;
            var y = e.clientY - rect.top;
            card.style.setProperty('--mx', x.toFixed(0) + 'px');
            card.style.setProperty('--my', y.toFixed(0) + 'px');

            if (!nativeTilt.has(card) && !card.closest('#home-berita-grid, #berita-grid, #home-gallery-grid, #gallery-grid')) {
                if (!card.classList.contains('motion-tilt')) card.classList.add('motion-tilt');
                var nx = x / rect.width - 0.5;
                var ny = y / rect.height - 0.5;
                card.style.transform =
                    'perspective(900px) rotateX(' + (-ny * 5).toFixed(2) + 'deg) rotateY(' + (nx * 5).toFixed(2) + 'deg) translateY(-6px)';
            }
        }

        /* Efek magnetik */
        var magnet = target.closest('.btn-shimmer, footer a[aria-label]');
        if (magnet && !nativeMagnet.has(magnet)) {
            var mr = magnet.getBoundingClientRect();
            var mx = (e.clientX - mr.left - mr.width / 2) * 0.18;
            var my = (e.clientY - mr.top - mr.height / 2) * 0.18;
            magnet.style.setProperty('--mag-x', mx.toFixed(1) + 'px');
            magnet.style.setProperty('--mag-y', my.toFixed(1) + 'px');
        }
    }

    /* Reset saat kursor keluar dari kartu / tombol */
    doc.addEventListener('pointerout', function (e) {
        var from = e.target;
        if (!(from instanceof Element)) return;
        var to = e.relatedTarget instanceof Element ? e.relatedTarget : null;

        var card = from.closest('.modern-card');
        if (card && !(to && card.contains(to))) {
            if (!nativeTilt.has(card)) card.style.transform = '';
            card.style.removeProperty('--mx');
            card.style.removeProperty('--my');
        }

        var magnet = from.closest('.btn-shimmer, footer a[aria-label]');
        if (magnet && !(to && magnet.contains(to))) {
            magnet.style.removeProperty('--mag-x');
            magnet.style.removeProperty('--mag-y');
        }
    }, { passive: true });


    /* ------------------------------------------------------------------
     * Parallax mengikuti mouse pada dekorasi hero
     * (memakai properti "translate" agar tidak bentrok dengan GSAP)
     * ------------------------------------------------------------------ */
    var hero = doc.getElementById('beranda');
    if (hero) {
        var layers = Array.prototype.filter.call(
            hero.querySelectorAll('[data-parallax-speed]'),
            function (el) {
                return !el.querySelector('video') && !el.classList.contains('islamic-pattern');
            }
        );

        hero.addEventListener('pointermove', function (e) {
            if (e.pointerType && e.pointerType !== 'mouse') return;
            var r = hero.getBoundingClientRect();
            var nx = (e.clientX - r.left) / r.width - 0.5;
            var ny = (e.clientY - r.top) / r.height - 0.5;
            layers.forEach(function (el) {
                var speed = parseFloat(el.getAttribute('data-parallax-speed')) || 0.1;
                var k = speed * 180;
                el.style.translate = (nx * k).toFixed(1) + 'px ' + (ny * k).toFixed(1) + 'px';
            });
        }, { passive: true });

        hero.addEventListener('pointerleave', function () {
            layers.forEach(function (el) { el.style.translate = ''; });
        });
    }
})();
