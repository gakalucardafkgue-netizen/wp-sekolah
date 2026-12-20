<?php get_header(); ?>



    <!-- Scroll Progress Bar -->
    <div class="fixed top-0 left-0 right-0 h-1 bg-emerald-950/15 z-50">
        <div id="scroll-progress" class="h-full gold-gradient" style="width: 5.70017%;"></div>
    </div>

    <!-- Top Bar Informasi -->
    <div class="bg-emerald-950 text-emerald-100 text-xs py-2 border-b border-emerald-800/80 hidden md:block">
        <?php $header_options = smp_islam_kalipare_header_options(); ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <?php if ( $header_options['address'] ) : ?>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="<?php echo esc_attr( $header_options['address_icon'] ?: 'map-pin' ); ?>" aria-hidden="true" class="w-3.5 h-3.5 text-amber-400"></i>
                        <?php echo esc_html( $header_options['address'] ); ?>
                    </span>
                <?php endif; ?>
                <?php if ( $header_options['phone'] ) : ?>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="<?php echo esc_attr( $header_options['phone_icon'] ?: 'phone' ); ?>" aria-hidden="true" class="w-3.5 h-3.5 text-amber-400"></i>
                        <?php echo esc_html( $header_options['phone'] ); ?>
                    </span>
                <?php endif; ?>
            </div>
            <?php if ( $header_options['status'] ) : ?>
                <span class="text-amber-300 font-medium inline-flex items-center gap-1.5">
                    <i data-lucide="<?php echo esc_attr( $header_options['status_icon'] ?: 'shield-check' ); ?>" aria-hidden="true" class="w-3.5 h-3.5 text-amber-400"></i>
                    <?php echo esc_html( $header_options['status'] ); ?>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sticky Header Glassmorphism -->
    <header id="main-header" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 transition-all duration-300 scrolled">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand / Logo -->
            <a href="#beranda" onclick="navigateToHome('#beranda'); return false;" class="flex items-center gap-3.5 group shrink-0">
                <?php
                $header_logo_url = $header_options['logo_id'] ? wp_get_attachment_image_url( $header_options['logo_id'], 'full' ) : '';
                $logo_size       = max( 24, min( 96, (int) $header_options['logo_size'] ) );
                ?>
                <div class="rounded-2xl bg-white p-1 shadow-md border-2 border-amber-400 overflow-hidden flex items-center justify-center transition-transform duration-300 group-hover:scale-105" style="width: <?php echo esc_attr( $logo_size ); ?>px; height: <?php echo esc_attr( $logo_size ); ?>px;">
                    <?php if ( $header_logo_url ) : ?>
                        <img src="<?php echo esc_url( $header_logo_url ); ?>" alt="<?php echo esc_attr( $header_options['brand_name'] ?: get_bloginfo( 'name' ) ); ?>" class="w-full h-full object-contain">
                    <?php elseif ( has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <svg viewBox="0 0 64 64" class="w-full h-full" xmlns="http://www.w3.org/2000/svg" aria-label="Logo SMP Islam Kalipare">
                            <defs>
                                <linearGradient id="shieldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#065f46"></stop>
                                    <stop offset="100%" stop-color="#064e3b"></stop>
                                </linearGradient>
                            </defs>
                            <path d="M32 4L10 12v18c0 14.5 9.4 24.4 22 30 12.6-5.6 22-15.5 22-30V12L32 4z" fill="url(#shieldGrad)" stroke="#f59e0b" stroke-width="2.5"></path>
                            <path d="M32 16l3.2 6.5 7.2 1-5.2 5.1 1.2 7.2-6.4-3.4-6.4 3.4 1.2-7.2-5.2-5.1 7.2-1L32 16z" fill="#fbbf24"></path>
                            <path d="M20 42c4-2 8-2 12 0 4-2 8-2 12 0v4c-4-2-8-2-12 0-4-2-8-2-12 0v-4z" fill="#ffffff"></path>
                        </svg>
                    <?php endif; ?>
                </div>
                <div>
                    <?php if ( $header_options['brand_name'] ) : ?>
                        <span class="font-extrabold text-base sm:text-lg text-emerald-950 block leading-none tracking-tight"><?php echo esc_html( $header_options['brand_name'] ); ?></span>
                    <?php endif; ?>
                    <?php if ( $header_options['brand_subtitle'] ) : ?>
                        <span class="text-[11px] font-semibold text-amber-600 uppercase block mt-1 tracking-wide"><?php echo esc_html( $header_options['brand_subtitle'] ); ?></span>
                    <?php endif; ?>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-5 xl:gap-6 text-sm font-semibold text-slate-700">
                <a href="#beranda" data-nav="beranda" onclick="navigateToHome('#beranda'); return false;" class="nav-link active hover:text-emerald-800 transition-colors">Beranda</a>

                <!-- Dropdown Profil -->
                <div class="relative group py-2">
                    <button type="button" data-nav="profil" onclick="navigateToHome('#profil')" class="nav-link hover:text-emerald-800 transition-colors inline-flex items-center gap-1">
                        <span>Profil</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" aria-hidden="true" class="lucide lucide-chevron-down w-4 h-4 transition-transform duration-200 group-hover:rotate-180"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div class="absolute left-0 top-full pt-1 w-60 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 z-50">
                        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-2 space-y-1">
                            <a href="#profil" onclick="navigateToHome('#profil'); return false;" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="message-square-quote" aria-hidden="true" class="lucide lucide-message-square-quote w-4 h-4 text-amber-500"><path d="M14 14a2 2 0 0 0 2-2V8h-2"></path><path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z"></path><path d="M8 14a2 2 0 0 0 2-2V8H8"></path></svg>
                                <span>Sambutan Kepala Sekolah</span>
                            </a>
                            <a href="#sejarah" onclick="navigateToHome('#sejarah'); return false;" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="history" aria-hidden="true" class="lucide lucide-history w-4 h-4 text-amber-500"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M12 7v5l4 2"></path></svg>
                                <span>Sejarah Sekolah</span>
                            </a>
                            <a href="#visi-misi" onclick="navigateToHome('#visi-misi'); return false;" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="target" aria-hidden="true" class="lucide lucide-target w-4 h-4 text-amber-500"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>
                                <span>Visi &amp; Misi</span>
                            </a>
                            <button type="button" onclick="navigateToGuru()" class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 transition-colors text-left">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" aria-hidden="true" class="lucide lucide-users w-4 h-4 text-amber-500"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg>
                                <span>Guru &amp; Karyawan</span>
                            </button>
                        </div>
                    </div>
                </div>

                <a href="#akademik" data-nav="akademik" onclick="navigateToHome('#akademik'); return false;" class="nav-link hover:text-emerald-800 transition-colors">Akademik</a>
                <button type="button" data-nav="berita" onclick="navigateToBerita()" class="nav-link hover:text-emerald-800 transition-colors">Berita</button>
                <button type="button" data-nav="galeri" onclick="navigateToGaleri()" class="nav-link hover:text-emerald-800 transition-colors">Galeri</button>
                <a href="#kontak" data-nav="kontak" onclick="scrollToSection('#kontak'); return false;" class="nav-link hover:text-emerald-800 transition-colors">Kontak</a>
                <button type="button" onclick="openPpdbModal()" class="btn-shimmer gold-gradient text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow hover:shadow-md transition-all inline-flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="sparkles" aria-hidden="true" class="lucide lucide-sparkles w-3.5 h-3.5"><path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path><path d="M20 2v4"></path><path d="M22 4h-4"></path><circle cx="4" cy="20" r="2"></circle></svg>
                    <span>PPDB Online</span>
                </button>
            </nav>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" type="button" class="lg:hidden p-2.5 rounded-xl bg-slate-100 hover:bg-emerald-50 text-emerald-950 transition-colors" aria-label="Buka Menu Navigasi" aria-expanded="false">
                <span class="hb-lines" aria-hidden="true"><span></span><span></span><span></span></span>
            </button>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-slate-200 shadow-lg absolute inset-x-0 top-20 z-30">
            <div class="px-4 py-4 space-y-1.5 text-sm font-semibold text-slate-700">
                <a href="#beranda" onclick="navigateToHome('#beranda'); closeMobileMenu(); return false;" class="block px-4 py-2.5 rounded-xl hover:bg-emerald-50 hover:text-emerald-900">Beranda</a>

                <!-- Mobile Submenu Profil -->
                <div class="rounded-xl bg-slate-50/70">
                    <button type="button" onclick="const sm = document.getElementById('mobile-profil-submenu'); sm.classList.toggle('hidden'); document.getElementById('mobile-profil-chevron').classList.toggle('rotate-180');" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl hover:bg-emerald-50 hover:text-emerald-900">
                        <span>Profil</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-down" aria-hidden="true" id="mobile-profil-chevron" class="lucide lucide-chevron-down w-4 h-4 transition-transform duration-200"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                    <div id="mobile-profil-submenu" class="hidden pl-6 pr-2 pb-2 space-y-1 text-xs">
                        <a href="#profil" onclick="navigateToHome('#profil'); closeMobileMenu(); return false;" class="block px-3 py-2 rounded-lg hover:bg-emerald-100 hover:text-emerald-900">Sambutan Kepala Sekolah</a>
                        <a href="#sejarah" onclick="navigateToHome('#sejarah'); closeMobileMenu(); return false;" class="block px-3 py-2 rounded-lg hover:bg-emerald-100 hover:text-emerald-900">Sejarah Sekolah</a>
                        <a href="#visi-misi" onclick="navigateToHome('#visi-misi'); closeMobileMenu(); return false;" class="block px-3 py-2 rounded-lg hover:bg-emerald-100 hover:text-emerald-900">Visi &amp; Misi</a>
                        <button type="button" onclick="navigateToGuru(); closeMobileMenu();" class="w-full text-left px-3 py-2 rounded-lg hover:bg-emerald-100 hover:text-emerald-900">Guru &amp; Karyawan</button>
                    </div>
                </div>

                <a href="#akademik" onclick="navigateToHome('#akademik'); closeMobileMenu(); return false;" class="block px-4 py-2.5 rounded-xl hover:bg-emerald-50 hover:text-emerald-900">Akademik</a>
                <button type="button" onclick="navigateToBerita(); closeMobileMenu();" class="w-full text-left px-4 py-2.5 rounded-xl hover:bg-emerald-50 hover:text-emerald-900">Berita &amp; Pengumuman</button>
                <button type="button" onclick="navigateToGaleri(); closeMobileMenu();" class="w-full text-left px-4 py-2.5 rounded-xl hover:bg-emerald-50 hover:text-emerald-900">Galeri</button>
                <a href="#kontak" onclick="scrollToSection('#kontak'); closeMobileMenu(); return false;" class="block px-4 py-2.5 rounded-xl hover:bg-emerald-50 hover:text-emerald-900">Kontak</a>
                <button type="button" onclick="closeMobileMenu(); openPpdbModal();" class="w-full mt-2 btn-shimmer gold-gradient text-white font-bold text-xs px-5 py-3 rounded-xl shadow flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="sparkles" aria-hidden="true" class="lucide lucide-sparkles w-4 h-4"><path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path><path d="M20 2v4"></path><path d="M22 4h-4"></path><circle cx="4" cy="20" r="2"></circle></svg>
                    <span>PPDB Online</span>
                </button>
            </div>
        </div>
    </header>

    <!-- ========================================================= -->
    <!-- VIEW 1: BERANDA (MAIN LANDING PAGE)                       -->
    <!-- ========================================================= -->
    <main id="view-home">
        <!-- Hero Section with Multi-Layer Parallax & Background Video -->
        <?php
        $hero_options = smp_islam_kalipare_hero_options();
        $hero_card_url = $hero_options['card_image_id'] ? wp_get_attachment_image_url( $hero_options['card_image_id'], 'large' ) : '';
        $hero_background_attachment_url = $hero_options['background_video_id'] ? wp_get_attachment_url( $hero_options['background_video_id'] ) : false;
        $hero_profile_attachment_url = $hero_options['profile_video_id'] ? wp_get_attachment_url( $hero_options['profile_video_id'] ) : false;
        $hero_background_video_url = $hero_background_attachment_url ?: $hero_options['background_video'];
        $hero_profile_video_url = $hero_profile_attachment_url ?: $hero_options['profile_video'];
        $hero_profile_video = $hero_profile_video_url ?: $hero_background_video_url;
        $hero_has_background_video = ! empty( trim( (string) $hero_background_video_url ) );
        ?>
        <section id="beranda" class="relative overflow-hidden text-white py-20 sm:py-24 lg:py-32 min-h-[540px] flex items-center<?php echo $hero_has_background_video ? '' : ' hero-video-fallback bg-emerald-950'; ?>">
            <!-- Parallax Layer 1: Full-bleed HTML5 Background Video -->
            <?php if ( $hero_has_background_video ) : ?>
                <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
                    <video id="hero-bg-video" autoplay="" muted="" loop="" playsinline="" class="h-full w-full" style="object-fit:cover;object-position:center;" onerror="this.style.display='none'" src="<?php echo esc_url( $hero_background_video_url ); ?>">
                    </video>
                </div>
            <?php endif; ?>

            <?php if ( ! $hero_has_background_video ) : ?>
                <!-- Emerald Gradient + Islamic Pattern Overlay -->
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-950/92 via-emerald-950/80 to-emerald-900/60 z-0 pointer-events-none"></div>
                <div data-parallax-speed="0.16" class="islamic-pattern absolute -inset-y-16 inset-x-0 opacity-45 z-0 pointer-events-none"></div>

                <!-- Parallax Layer 2: Glowing Orbs -->
                <div data-parallax-speed="-0.18" class="absolute -top-24 -right-20 w-[26rem] h-[26rem] rounded-full bg-amber-400/20 blur-3xl animate-pulse-glow pointer-events-none z-0"></div>
                <div data-parallax-speed="0.14" class="absolute -bottom-28 -left-24 w-[24rem] h-[24rem] rounded-full bg-emerald-400/20 blur-3xl animate-pulse-glow pointer-events-none z-0"></div>

                <!-- Parallax Layer 3: Floating Geometric Accents -->
                <div data-parallax-speed="-0.28" class="absolute top-14 right-[10%] w-20 h-20 border-2 border-amber-400/30 rounded-2xl pointer-events-none hidden md:block z-0">
                    <div class="w-full h-full animate-float-slow flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="star" aria-hidden="true" class="lucide lucide-star w-7 h-7 text-amber-300/40"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.12 2.12 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.12 2.12 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.12 2.12 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.12 2.12 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.12 2.12 0 0 0 1.597-1.16z"></path></svg>
                    </div>
                </div>
                <div data-parallax-speed="0.20" class="absolute bottom-20 right-[22%] w-12 h-12 border-2 border-emerald-300/30 rounded-lg rotate-45 pointer-events-none hidden md:block z-0"></div>
                <div data-parallax-speed="-0.15" class="absolute top-1/2 left-[4%] w-9 h-9 bg-amber-400/20 rounded-full pointer-events-none hidden lg:block z-0"></div>
            <?php endif; ?>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    <!-- Kolom Kiri: Teks Utama Hero -->
                    <div class="lg:col-span-7">
                        <span class="reveal visible inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-900/90 border border-amber-400/50 text-amber-300 text-xs font-bold mb-6 shadow-lg">
                            <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                            <?php echo esc_html( $hero_options['badge'] ); ?>
                        </span>
                        <h1 class="reveal visible delay-100 text-3xl sm:text-5xl lg:text-5xl xl:text-6xl font-extrabold leading-tight tracking-tight drop-shadow-sm min-h-[2.4em]">
                            <span id="typewriter-white" class="text-white"></span><span id="typewriter-orange" class="text-amber-400"></span><span class="typewriter-cursor" aria-hidden="true"></span><span id="typewriter-rest" class="typewriter-rest" aria-hidden="true"></span>
                        </h1>
                        <script>
                            (function () {
                                const whiteEl = document.getElementById('typewriter-white');
                                const orangeEl = document.getElementById('typewriter-orange');
                                const restEl = document.getElementById('typewriter-rest');
                                if (!whiteEl || !orangeEl || !restEl) return;

                                const partWhite = <?php echo wp_json_encode( $hero_options['title_before'] ); ?>;
                                const partOrange = <?php echo wp_json_encode( $hero_options['title_highlight'] ); ?>;
                                const fullText = partWhite + partOrange;

                                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                    whiteEl.textContent = partWhite;
                                    orangeEl.textContent = partOrange;
                                    restEl.textContent = '';
                                    return;
                                }

                                let index = 0;
                                let timer = null;

                                // Teks yang belum diketik tetap ada di layout (tersembunyi), sehingga
                                // pergantian baris sudah final sejak awal dan tidak ada yang naik turun.
                                function renderText(length) {
                                    const whiteLength = Math.min(length, partWhite.length);
                                    whiteEl.textContent = partWhite.slice(0, whiteLength);
                                    orangeEl.textContent = length > partWhite.length
                                        ? partOrange.slice(0, length - partWhite.length)
                                        : '';
                                    restEl.textContent = fullText.slice(length);
                                }

                                function startCycle() {
                                    if (timer) clearTimeout(timer);
                                    index = 0;
                                    renderText(0);
                                    typeNext();
                                }

                                function typeNext() {
                                    renderText(index);
                                    if (index < fullText.length) {
                                        index++;
                                        timer = setTimeout(typeNext, 65);
                                        return;
                                    }

                                    // Jeda 5 detik saat tulisan sudah lengkap, lalu ulangi
                                    timer = setTimeout(startCycle, 5000);
                                }

                                startCycle();
                            })();
                        </script>
                        <p class="reveal visible delay-200 mt-5 text-emerald-100 text-base sm:text-lg max-w-2xl leading-relaxed">
                            <?php echo esc_html( $hero_options['description'] ); ?>
                        </p>
                        <div class="reveal visible delay-300 mt-8 flex flex-wrap gap-3.5 items-center">
                            <button type="button" onclick="openPpdbModal()" class="btn-shimmer gold-gradient text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all inline-flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="sparkles" aria-hidden="true" class="lucide lucide-sparkles w-4 h-4"><path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path><path d="M20 2v4"></path><path d="M22 4h-4"></path><circle cx="4" cy="20" r="2"></circle></svg>
                                <span><?php echo esc_html( $hero_options['primary_label'] ); ?></span>
                            </button>
                            <button type="button" onclick="navigateToBerita()" class="px-6 py-3.5 rounded-xl bg-emerald-900/80 hover:bg-emerald-800 border border-amber-400/60 text-white font-bold text-sm backdrop-blur-md shadow-lg hover:-translate-y-0.5 transition-all inline-flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="newspaper" aria-hidden="true" class="lucide lucide-newspaper w-4 h-4 text-amber-300"><path d="M15 18h-5"></path><path d="M18 14h-8"></path><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0v-9a2 2 0 0 1 2-2h2"></path><rect width="8" height="4" x="10" y="6" rx="1"></rect></svg>
                                <span><?php echo esc_html( $hero_options['secondary_label'] ); ?></span>
                            </button>
                            <a href="#profil" onclick="scrollToSection('#profil'); return false;" class="px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-semibold text-sm backdrop-blur-sm transition-all inline-flex items-center gap-2">
                                <span><?php echo esc_html( $hero_options['tertiary_label'] ); ?></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-down" aria-hidden="true" class="lucide lucide-arrow-down w-4 h-4"><path d="M12 5v14"></path><path d="m19 12-7 7-7-7"></path></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Kartu Video Play Interaktif -->
                    <div class="lg:col-span-5 reveal visible delay-200">
                        <button type="button" onclick="openHeroVideoModal()" class="group relative w-full text-left rounded-3xl overflow-hidden border-2 border-amber-400/50 bg-emerald-950/60 shadow-2xl hover:border-amber-400 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-amber-400/40" aria-label="Putar Video Profil SMP Islam Kalipare">
                            <div class="aspect-video relative overflow-hidden">
                                <img src="<?php echo esc_url( $hero_card_url ?: 'https://picsum.photos/seed/smpik-video/800/450' ); ?>" alt="Preview Video Profil SMP Islam Kalipare" class="w-full h-full object-cover opacity-85 transition-transform duration-500 group-hover:scale-105" onerror="this.src='https://placehold.co/800x450/064e3b/ffffff?text=Video+Profil'">
                                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/85 via-emerald-950/30 to-transparent"></div>

                                <!-- Tombol Play Berdenyut di Tengah -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="relative flex h-20 w-20 items-center justify-center">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-50"></span>
                                        <span class="relative inline-flex rounded-full h-16 w-16 gold-gradient text-white shadow-xl border-2 border-white/80 items-center justify-center transition-transform duration-300 group-hover:scale-110">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="play" aria-hidden="true" class="lucide lucide-play w-7 h-7 fill-white ml-1"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"></path></svg>
                                        </span>
                                    </span>
                                </div>

                                <!-- Label Bawah -->
                                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-400/20 border border-amber-400/50 text-amber-300 text-[10px] font-bold uppercase tracking-wider">Video Profil</span>
                                        <p class="text-sm font-extrabold text-white mt-1 leading-tight"><?php echo esc_html( $hero_options['card_title'] ); ?></p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-black/45 backdrop-blur-sm text-white text-[11px] font-semibold"><?php echo esc_html( $hero_options['card_duration'] ); ?></span>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistik Singkat (Animated Counters) -->
        <section class="relative z-20 -mt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal bg-white rounded-2xl shadow-xl border border-slate-200/80 p-6 sm:p-8 visible">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-center divide-y sm:divide-y-0 lg:divide-x divide-slate-200/80">
                    <?php
                    $hero_stats = smp_islam_kalipare_hero_data_options();
                    foreach ( $hero_stats as $index => $stat ) :
                        $value = (string) $stat['value'];
                        $is_numeric = preg_match( '/^(\d+)(\D*)$/', $value, $matches );
                        $target = $is_numeric ? $matches[1] : '';
                        $suffix = $is_numeric ? $matches[2] : '';
                        $accent = isset( $stat['accent'] ) && 'amber' === $stat['accent'] ? 'text-amber-500' : 'text-emerald-950';
                    ?>
                        <div class="<?php echo 0 === $index ? 'pt-2' : 'pt-4'; ?> lg:pt-0">
                            <?php if ( $is_numeric ) : ?>
                                <div class="text-3xl sm:text-4xl font-extrabold <?php echo esc_attr( $accent ); ?> counter" data-target="<?php echo esc_attr( $target ); ?>" data-suffix="<?php echo esc_attr( $suffix ); ?>"><?php echo esc_html( $value ); ?></div>
                            <?php else : ?>
                                <div class="text-3xl sm:text-4xl font-extrabold <?php echo esc_attr( $accent ); ?>"><?php echo esc_html( $value ); ?></div>
                            <?php endif; ?>
                            <div class="text-xs sm:text-sm font-semibold text-slate-600 mt-1"><?php echo esc_html( $stat['label'] ); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Sambutan Kepala Sekolah (#profil) -->
        <section id="profil" class="py-20 bg-white border-b border-slate-200 relative overflow-hidden">
            <?php
            $principal = smp_islam_kalipare_active_principal();
            $principal_photo_url = ! empty( $principal['photo_id'] ) ? wp_get_attachment_image_url( $principal['photo_id'], 'medium' ) : '';
            $principal_video_attachment_url = ! empty( $principal['video_id'] ) ? wp_get_attachment_url( $principal['video_id'] ) : false;
            $principal_video_url = $principal_video_attachment_url ?: ( $principal['video_url'] ?? '' );
            ?>
            <div data-parallax-speed="0.06" class="absolute -right-24 top-12 w-72 h-72 rounded-full bg-emerald-50 pointer-events-none"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-[268px_minmax(0,1fr)] items-start gap-10 lg:gap-12">
                    <div class="w-full reveal lg:justify-self-end">
                        <div data-parallax-speed="-0.03" class="modern-card w-full max-w-[268px] mx-auto rounded-3xl overflow-hidden border border-slate-200 shadow-lg bg-emerald-950 text-white p-4 text-center relative">
                            <div id="principal-hover-media" tabindex="0" role="img" aria-label="Foto Kepala Sekolah; arahkan kursor untuk memutar video" class="group/principal w-full aspect-[4/5] mx-auto rounded-2xl emerald-gradient border-2 border-amber-400 flex items-center justify-center shadow-inner mb-3.5 overflow-hidden relative">
                                <img id="principal-hover-photo" src="<?php echo esc_url( $principal_photo_url ?: 'https://picsum.photos/seed/kepsek-smpik/480/600' ); ?>" alt="<?php echo esc_attr( $principal['name'] . ' - ' . $principal['role'] ); ?>" class="w-full h-full object-cover transition-opacity duration-300" style="object-position:center 15%;" onerror="this.src='https://placehold.co/480x600/064e3b/ffffff?text=Kepala+Sekolah'">
                                <?php if ( $principal_video_url ) : ?>
                                    <video id="principal-hover-video" loop="" playsinline="" preload="metadata" class="absolute inset-0 w-full h-full object-cover opacity-0 invisible transition-opacity duration-300" src="<?php echo esc_url( $principal_video_url ); ?>"></video>
                                <?php endif; ?>
                            </div>
                            <h3 class="font-extrabold text-base text-white px-1 leading-snug"><?php echo esc_html( $principal['name'] ); ?></h3>
                            <p class="text-[11px] font-semibold text-amber-300 uppercase tracking-wider mt-1"><?php echo esc_html( $principal['role'] ); ?></p>
                            <div class="mt-3 pt-3 border-t border-emerald-800 flex items-center justify-center gap-2 text-xs text-emerald-200">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="award" aria-hidden="true" class="lucide lucide-award w-4 h-4 text-amber-400"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path><circle cx="12" cy="8" r="6"></circle></svg>
                                <span><?php echo esc_html( $principal['school'] ?: 'SMP Islam Kalipare' ); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="w-full max-w-3xl reveal delay-100">
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-amber-600 mb-2">
                            Profil Pimpinan
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-emerald-950">Sambutan Kepala Sekolah</h2>
                        <p class="text-amber-600 font-bold mt-2"><?php echo esc_html( $principal['name'] ); ?></p>
                        <blockquote class="mt-6 p-6 bg-slate-50 border-l-4 border-amber-500 rounded-r-2xl italic text-slate-700 leading-relaxed shadow-sm">
                            "<?php echo esc_html( $principal['greeting'] ); ?>"
                        </blockquote>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <button type="button" onclick="navigateToGuru()" class="px-5 py-2.5 rounded-xl emerald-gradient text-white text-xs font-bold shadow hover:opacity-95 transition-opacity inline-flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="users" aria-hidden="true" class="lucide lucide-users w-4 h-4 text-amber-300"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg>
                                <span>Kenali Guru &amp; Karyawan</span>
                            </button>
                            <a href="#sejarah" onclick="scrollToSection('#sejarah'); return false;" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-emerald-950 text-xs font-bold transition-colors inline-flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="history" aria-hidden="true" class="lucide lucide-history w-4 h-4 text-amber-600"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M12 7v5l4 2"></path></svg>
                                <span>Baca Sejarah Sekolah</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php if ( $principal_video_url ) : ?>
        <script>
        (function () {
            const media = document.getElementById('principal-hover-media');
            const photo = document.getElementById('principal-hover-photo');
            const video = document.getElementById('principal-hover-video');
            if (!media || !photo || !video) return;

            function showVideo() {
                video.classList.remove('opacity-0', 'invisible');
                video.classList.add('opacity-100', 'visible');
                photo.classList.add('opacity-0');
                video.muted = false;
                var playPromise = video.play();
                if (playPromise && typeof playPromise.catch === 'function') {
                    playPromise.catch(function () {
                        video.muted = true;
                        video.play().catch(function () {});
                    });
                }
            }

            function showPhoto() {
                video.pause();
                video.currentTime = 0;
                video.classList.add('opacity-0', 'invisible');
                video.classList.remove('opacity-100', 'visible');
                photo.classList.remove('opacity-0');
            }

            media.addEventListener('mouseenter', showVideo);
            media.addEventListener('mouseleave', showPhoto);
            media.addEventListener('focusin', showVideo);
            media.addEventListener('focusout', showPhoto);
        })();
        </script>
        <?php endif; ?>

        <!-- Sejarah Sekolah (#sejarah) - Timeline Vertikal Modern -->
        <section id="sejarah" class="py-20 bg-slate-50 border-b border-slate-200 relative overflow-hidden">
            <div data-parallax-speed="-0.08" class="absolute -left-20 top-24 w-64 h-64 rounded-full bg-amber-100/70 blur-2xl pointer-events-none"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-2xl mx-auto mb-14 reveal">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="history" aria-hidden="true" class="lucide lucide-history w-4 h-4 text-amber-500"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M12 7v5l4 2"></path></svg>
                        Jejak Langkah
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-emerald-950">Sejarah Sekolah</h2>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                        Perjalanan panjang SMP Islam Kalipare dalam mengabdikan diri mencetak generasi berilmu dan berakhlakul karimah di Kabupaten Malang.
                    </p>
                    <p class="text-[11px] text-slate-400 mt-2 italic">*Rincian tahun dan naskah tonggak sejarah di bawah ini bersifat contoh ilustratif yang dapat disesuaikan.</p>
                </div>

                <!-- Vertical Timeline -->
                <div class="relative max-w-4xl mx-auto">
                    <!-- Center Line -->
                    <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-1 -translate-x-1/2 bg-gradient-to-b from-emerald-800 via-amber-500 to-emerald-800 rounded-full opacity-30"></div>
                    <div class="md:hidden absolute left-5 top-0 bottom-0 w-1 bg-gradient-to-b from-emerald-800 via-amber-500 to-emerald-800 rounded-full opacity-30"></div>

                    <div class="space-y-10">
                        <?php foreach ( smp_islam_kalipare_history_options() as $index => $history_item ) :
                            $left = 0 === $index % 2;
                            $dot_class = 0 === $index % 2 ? 'bg-amber-500' : 'bg-emerald-700';
                            $badge_class = 0 === $index % 2 ? 'bg-emerald-900 text-amber-300' : 'bg-amber-500 text-white';
                        ?>
                            <div class="relative grid md:grid-cols-2 gap-6 items-center reveal">
                                <?php if ( $left ) : ?>
                                    <div class="md:text-right pl-14 md:pl-0 md:pr-10">
                                        <div class="modern-card bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                                            <span class="inline-block px-3 py-1 rounded-full <?php echo esc_attr( $badge_class ); ?> text-xs font-bold mb-2"><?php echo esc_html( $history_item['year'] ); ?></span>
                                            <h3 class="text-lg font-extrabold text-emerald-950"><?php echo esc_html( $history_item['title'] ); ?></h3>
                                            <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed"><?php echo esc_html( $history_item['description'] ); ?></p>
                                        </div>
                                    </div>
                                    <div class="absolute left-5 md:left-1/2 -translate-x-1/2 w-5 h-5 rounded-full <?php echo esc_attr( $dot_class ); ?> border-4 border-white shadow"></div>
                                    <div class="hidden md:block"></div>
                                <?php else : ?>
                                    <div class="hidden md:block"></div>
                                    <div class="absolute left-5 md:left-1/2 -translate-x-1/2 w-5 h-5 rounded-full <?php echo esc_attr( $dot_class ); ?> border-4 border-white shadow"></div>
                                    <div class="pl-14 md:pl-10">
                                        <div class="modern-card bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                                            <span class="inline-block px-3 py-1 rounded-full <?php echo esc_attr( $badge_class ); ?> text-xs font-bold mb-2"><?php echo esc_html( $history_item['year'] ); ?></span>
                                            <h3 class="text-lg font-extrabold text-emerald-950"><?php echo esc_html( $history_item['title'] ); ?></h3>
                                            <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed"><?php echo esc_html( $history_item['description'] ); ?></p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Visi & Misi (#visi-misi) -->
        <section id="visi-misi" class="py-20 bg-white border-b border-slate-200">
            <?php $vision_mission = smp_islam_kalipare_vision_mission_options(); ?>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 reveal">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="target" aria-hidden="true" class="lucide lucide-target w-4 h-4 text-amber-500"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>
                        Arah &amp; Tujuan
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-emerald-950">Visi &amp; Misi</h2>
                </div>

                <div class="grid lg:grid-cols-2 gap-8">
                    <div class="reveal visi-misi-float cursor-pointer emerald-gradient text-white p-8 rounded-3xl border border-amber-400/50 shadow-lg">
                        <div class="w-12 h-12 rounded-2xl gold-gradient text-white flex items-center justify-center mb-5 shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="eye" aria-hidden="true" class="lucide lucide-eye w-6 h-6"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-amber-300 mb-3">Visi Sekolah</h3>
                        <p class="font-semibold text-emerald-50 leading-relaxed text-base">
                            <?php echo esc_html( $vision_mission['vision'] ); ?>
                        </p>
                    </div>
                    <div class="reveal delay-100 visi-misi-float cursor-pointer bg-slate-50 p-8 rounded-3xl border border-slate-200 shadow-sm">
                        <div class="w-12 h-12 rounded-2xl gold-gradient text-white flex items-center justify-center mb-5 shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="compass" aria-hidden="true" class="lucide lucide-compass w-6 h-6"><circle cx="12" cy="12" r="10"></circle><path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z"></path></svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-emerald-950 mb-4">Misi Utama</h3>
                        <ul class="space-y-3 text-sm text-slate-700">
                            <?php foreach ( $vision_mission['missions'] as $mission ) : ?>
                                <li class="flex items-start gap-2.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-5 h-5 text-emerald-600 shrink-0 mt-0.5"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg>
                                    <span><?php echo esc_html( $mission['text'] ); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Parallax Divider Banner (Kutipan Pendidikan) -->
        <section class="relative overflow-hidden py-20 text-white text-center">
            <?php
            $active_quote = smp_islam_kalipare_active_quote();
            $quote_text = trim( (string) $active_quote['text'] );
            $quote_parts = array_map( 'trim', preg_split( '/[;]/', $quote_text, 2 ) );
            $quote_first = '"' . $quote_parts[0] . ( isset( $quote_parts[1] ) ? ';' : '"' );
            $quote_second = isset( $quote_parts[1] ) ? $quote_parts[1] . '"' : '';
            ?>
            <div data-parallax-speed="0.18" class="islamic-pattern absolute -inset-y-16 inset-x-0 z-0 pointer-events-none"></div>
            <div class="absolute inset-0 bg-emerald-950/60 z-0"></div>
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 reveal">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="quote" aria-hidden="true" class="lucide lucide-quote w-10 h-10 text-amber-400 mx-auto mb-4 opacity-90"><path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path></svg>
                <svg class="w-full max-w-4xl mx-auto" viewBox="0 0 1000 170" role="img" aria-labelledby="quote-outline-title">
                    <title id="quote-outline-title"><?php echo esc_html( $quote_text ); ?></title>
                    <text x="500" y="68" text-anchor="middle" font-size="34" font-weight="800">
                        <tspan class="outline-draw-text" x="500" textLength="920" lengthAdjust="spacingAndGlyphs"><?php echo esc_html( $quote_first ); ?></tspan>
                        <?php if ( $quote_second ) : ?><tspan class="outline-draw-text" x="500" y="126" text-anchor="middle" textLength="920" lengthAdjust="spacingAndGlyphs"><?php echo esc_html( $quote_second ); ?></tspan><?php endif; ?>
                    </text>
                </svg>
                <span class="block mt-4 text-xs sm:text-sm font-semibold text-amber-300 uppercase tracking-widest">
                    <?php echo esc_html( $active_quote['source'] ); ?>
                </span>
            </div>
        </section>

        <!-- Akademik (#akademik) -->
        <section id="akademik" class="py-20 bg-slate-50 border-b border-slate-200 relative overflow-hidden">
            <div data-parallax-speed="0.07" class="absolute -right-24 bottom-10 w-80 h-80 rounded-full bg-emerald-100/60 blur-3xl pointer-events-none"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-2xl mx-auto mb-12 reveal">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-amber-600 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="graduation-cap" aria-hidden="true" class="lucide lucide-graduation-cap w-4 h-4"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"></path><path d="M22 10v6"></path><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path></svg>
                        Kurikulum &amp; Pembinaan
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-emerald-950">Akademik &amp; Program Unggulan</h2>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                        Sinergi antara kurikulum nasional, pendidikan agama Islam, pengembangan teknologi, dan pembinaan karakter harian.
                    </p>
                </div>

                <!-- 4 Program Unggulan Cards -->
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="reveal modern-card group cursor-pointer bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all">
                        <div class="w-12 h-12 rounded-xl emerald-gradient text-amber-300 flex items-center justify-center mb-4 transition-transform duration-500 group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="book-open-check" aria-hidden="true" class="lucide lucide-book-open-check w-6 h-6"><path d="M12 5v16"></path><path d="m16 12 2 2 4-4"></path><path d="M22 6V5a2 2 0 0 0-1.999-2L16 3.002A5 5 0 0 0 12 5a5 5 0 0 0-4-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 1.999 2H8a5 5 0 0 1 4 2 5 5 0 0 1 4-2h4.001A2 2 0 0 0 22 17v-1.344"></path></svg>
                        </div>
                        <h3 class="font-extrabold text-emerald-950 text-base mb-2 group-hover:text-emerald-800 transition-colors">Kurikulum Merdeka</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Pembelajaran berdiferensiasi dan proyek penguatan profil pelajar Pancasila yang kontekstual.</p>
                    </div>
                    <div class="reveal delay-100 modern-card group cursor-pointer bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all">
                        <div class="w-12 h-12 rounded-xl gold-gradient text-white flex items-center justify-center mb-4 transition-transform duration-500 group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="book-open" aria-hidden="true" class="lucide lucide-book-open w-6 h-6"><path d="M12 5v16"></path><path d="M20.001 19A2 2 0 0 0 22 17V5a2 2 0 0 0-1.999-2L16 3.002A5 5 0 0 0 12 5a5 5 0 0 0-4-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 1.999 2H8a5 5 0 0 1 4 2 5 5 0 0 1 4-2z"></path></svg>
                        </div>
                        <h3 class="font-extrabold text-emerald-950 text-base mb-2 group-hover:text-emerald-800 transition-colors">Program Tahfidz</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Bimbingan tahsin dan hafalan Al-Qur'an terjadwal dengan target bertahap setiap jenjang kelas.</p>
                    </div>
                    <div class="reveal delay-200 modern-card group cursor-pointer bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all">
                        <div class="w-12 h-12 rounded-xl emerald-gradient text-amber-300 flex items-center justify-center mb-4 transition-transform duration-500 group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="cpu" aria-hidden="true" class="lucide lucide-cpu w-6 h-6"><path d="M12 20v2"></path><path d="M12 2v2"></path><path d="M17 20v2"></path><path d="M17 2v2"></path><path d="M2 12h2"></path><path d="M2 17h2"></path><path d="M2 7h2"></path><path d="M20 12h2"></path><path d="M20 17h2"></path><path d="M20 7h2"></path><path d="M7 20v2"></path><path d="M7 2v2"></path><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="8" y="8" width="8" height="8" rx="1"></rect></svg>
                        </div>
                        <h3 class="font-extrabold text-emerald-950 text-base mb-2 group-hover:text-emerald-800 transition-colors">Literasi Digital &amp; STEM</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Penguasaan informatika dasar, praktikum sains, dan pemanfaatan media belajar digital secara sehat.</p>
                    </div>
                    <div class="reveal delay-300 modern-card group cursor-pointer bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all">
                        <div class="w-12 h-12 rounded-xl gold-gradient text-white flex items-center justify-center mb-4 transition-transform duration-500 group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="heart-handshake" aria-hidden="true" class="lucide lucide-heart-handshake w-6 h-6"><path d="M19.414 14.414C21 12.828 22 11.5 22 9.5a5.5 5.5 0 0 0-9.591-3.676.6.6 0 0 1-.818.001A5.5 5.5 0 0 0 2 9.5c0 2.3 1.5 4 3 5.5l5.535 5.362a2 2 0 0 0 2.879.052 2.12 2.12 0 0 0-.004-3 2.124 2.124 0 1 0 3-3 2.124 2.124 0 0 0 3.004 0 2 2 0 0 0 0-2.828l-1.881-1.882a2.41 2.41 0 0 0-3.409 0l-1.71 1.71a2 2 0 0 1-2.828 0 2 2 0 0 1 0-2.828l2.823-2.762"></path></svg>
                        </div>
                        <h3 class="font-extrabold text-emerald-950 text-base mb-2 group-hover:text-emerald-800 transition-colors">Ibadah &amp; Karakter</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Pembiasaan sholat Dhuha, sholat Dhuhur berjamaah, tadarus pagi, dan budaya 5S di sekolah.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Berita & Pengumuman Terbaru di Beranda (3 Berita) -->
        <section id="berita-terbaru" class="py-20 bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4 mb-10 reveal">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-amber-600 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="newspaper" aria-hidden="true" class="lucide lucide-newspaper w-4 h-4"><path d="M15 18h-5"></path><path d="M18 14h-8"></path><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0v-9a2 2 0 0 1 2-2h2"></path><rect width="8" height="4" x="10" y="6" rx="1"></rect></svg>
                            Kabar Terkini
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-emerald-950">Berita &amp; Pengumuman Terbaru</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1.5">Ikuti 3 informasi dan kegiatan terbaru dari SMP Islam Kalipare.</p>
                    </div>
                    <button type="button" onclick="navigateToBerita()" class="self-start md:self-auto px-5 py-2.5 rounded-xl emerald-gradient text-white text-xs font-bold shadow hover:opacity-95 transition-opacity inline-flex items-center gap-2">
                        <span>Lihat Semua Berita</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-4 h-4 text-amber-300"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </button>
                </div>

                <!-- Dynamic 3-Card Grid -->
                <div id="home-berita-grid" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <article onclick="openBeritaModal(0)" class="modern-card group cursor-pointer bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita1-smpik/800/480" alt="Pembukaan PPDB Gelombang 1 Tahun Ajaran Baru" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-amber-100 text-amber-800 border-amber-200 shadow-sm">Pengumuman</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">15 Mei 2026 • Panitia PPDB</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Pembukaan PPDB Gelombang 1 Tahun Ajaran Baru</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Pendaftaran peserta didik baru SMP Islam Kalipare gelombang pertama resmi dibuka secara online maupun langsung di sekolah.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                
                    <article onclick="openBeritaModal(1)" class="modern-card group cursor-pointer bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita2-smpik/800/480" alt="Siswa SMP Islam Kalipare Raih Juara Lomba Tahfidz Kabupaten" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200 shadow-sm">Prestasi</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">04 Mei 2026 • Tim Humas</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Siswa SMP Islam Kalipare Raih Juara Lomba Tahfidz Kabupaten</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Alhamdulillah, perwakilan siswa berhasil meraih prestasi membanggakan pada ajang Musabaqah Hifdzil Qur'an tingkat Kabupaten Malang.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                
                    <article onclick="openBeritaModal(2)" class="modern-card group cursor-pointer bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita3-smpik/800/480" alt="Peringatan Isra Mi'raj &amp; Pengajian Akbar Sekolah" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-sky-100 text-sky-800 border-sky-200 shadow-sm">Kegiatan</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">22 April 2026 • OSIS &amp; Keagamaan</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Peringatan Isra Mi'raj &amp; Pengajian Akbar Sekolah</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Seluruh warga sekolah mengikuti peringatan Isra Mi'raj Nabi Muhammad SAW dengan khidmat di masjid sekolah.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Galeri Kegiatan & Fasilitas (#galeri) -->
        <section id="galeri" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4 mb-10 reveal">
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-amber-600 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="camera" aria-hidden="true" class="lucide lucide-camera w-4 h-4"><path d="M13.997 4a2 2 0 0 1 1.76 1.05l.486.9A2 2 0 0 0 18.003 7H20a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h1.997a2 2 0 0 0 1.759-1.048l.489-.904A2 2 0 0 1 10.004 4z"></path><circle cx="12" cy="13" r="3"></circle></svg>
                            Dokumentasi &amp; Sarana
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-emerald-950">Galeri Kegiatan &amp; Fasilitas</h2>
                        <p class="text-xs text-slate-500 mt-1.5">Klik kartu dokumentasi untuk melihat detail dalam tampilan Lightbox.</p>
                    </div>
                    <button type="button" onclick="navigateToGaleri()" class="self-start md:self-auto px-5 py-2.5 rounded-xl emerald-gradient text-white text-xs font-bold shadow hover:opacity-95 transition-opacity inline-flex items-center gap-2">
                        <span>Tampilkan Semua Galeri</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-4 h-4 text-amber-300"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                    </button>
                </div>

                <!-- Grid Galeri Beranda (3 Kartu) -->
                <div id="home-gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-slate-50" data-category="Keagamaan" data-title="Kegiatan Tahfidz Al-Qur'an" data-desc="Pembinaan hafalan Al-Qur'an rutin bersama ustadz dan ustadzah di masjid sekolah." data-image="https://picsum.photos/seed/tahfidz-smpik/800/520" onclick="openLightbox(this)">
                        <div class="h-48 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/tahfidz-smpik/800/520" alt="Kegiatan Tahfidz Al-Qur'an" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                            <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Keagamaan</span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-emerald-950 text-base">Kegiatan Tahfidz</h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Pembinaan hafalan Al-Qur'an rutin bersama ustadz dan ustadzah.</p>
                        </div>
                    </article>

                    <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-slate-50" data-category="Akademik" data-title="Pembelajaran Kurikulum Merdeka" data-desc="Suasana kelas interaktif yang mendorong kolaborasi, proyek kreatif, dan nalar kritis siswa." data-image="https://picsum.photos/seed/belajar-smpik/800/520" onclick="openLightbox(this)">
                        <div class="h-48 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/belajar-smpik/800/520" alt="Pembelajaran Kurikulum Merdeka" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                            <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Akademik</span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-emerald-950 text-base">Pembelajaran Aktif</h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Implementasi Kurikulum Merdeka dengan pendampingan guru berkompeten.</p>
                        </div>
                    </article>

                    <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-slate-50" data-category="Fasilitas" data-title="Laboratorium Komputer" data-desc="Fasilitas komputer modern untuk mendukung literasi digital, informatika, dan asesmen berbasis komputer." data-image="https://picsum.photos/seed/labkom-smpik/800/520" onclick="openLightbox(this)">
                        <div class="h-48 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/labkom-smpik/800/520" alt="Laboratorium Komputer" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                            <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Fasilitas</span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-emerald-950 text-base">Laboratorium Komputer</h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Sarana praktik literasi digital dan asesmen berbasis komputer.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <!-- ========================================================= -->
    <!-- VIEW 2: HALAMAN BARU - GURU & KARYAWAN                    -->
    <!-- ========================================================= -->
    <main id="view-guru" class="hidden">
        <!-- Mini Parallax Hero Banner -->
        <section class="relative overflow-hidden text-white py-16 lg:py-20">
            <div data-parallax-speed="0.2" class="islamic-pattern absolute -inset-y-12 inset-x-0 z-0 pointer-events-none"></div>
            <div data-parallax-speed="-0.15" class="absolute -top-20 -right-16 w-72 h-72 rounded-full bg-amber-400/20 blur-3xl pointer-events-none z-0"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- Breadcrumb & Back Button -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <nav class="text-xs text-emerald-200 flex items-center gap-2">
                        <a href="#beranda" onclick="navigateToHome('#beranda'); return false;" class="hover:text-amber-300 transition-colors">Beranda</a>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-right" aria-hidden="true" class="lucide lucide-chevron-right w-3.5 h-3.5 text-amber-400"><path d="m9 18 6-6-6-6"></path></svg>
                        <span class="text-amber-300 font-semibold">Guru &amp; Karyawan</span>
                    </nav>
                    <button type="button" onclick="navigateToHome('#beranda')" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white text-xs font-bold transition-all inline-flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-left" aria-hidden="true" class="lucide lucide-arrow-left w-4 h-4"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>
                        <span>Kembali ke Beranda</span>
                    </button>
                </div>
                <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-900/90 border border-amber-400/50 text-amber-300 text-xs font-bold mb-3">
                    Pendidik &amp; Tenaga Kependidikan
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Guru &amp; Karyawan SMP Islam Kalipare</h1>
                <p class="mt-3 text-emerald-100 text-sm sm:text-base max-w-2xl leading-relaxed">
                    Mengenal jajaran pimpinan, dewan guru berpengalaman, serta karyawan tata usaha yang berdedikasi mendampingi tumbuh kembang siswa.
                </p>
            </div>
        </section>

        <!-- Search Bar, Filter Tabs & Directory Grid -->
        <section class="relative z-20 pb-16 bg-slate-50 min-h-[60vh]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Controls -->
                <div class="-mt-12 sm:-mt-14 bg-white p-5 rounded-2xl border border-slate-200 shadow-xl mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <!-- Category Tabs -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-guru-filter="Semua" class="guru-filter-btn active px-4 py-2 rounded-xl text-xs font-bold transition-all bg-emerald-900 text-white shadow-sm">Semua</button>
                        <button type="button" data-guru-filter="Pimpinan" class="guru-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Pimpinan</button>
                        <button type="button" data-guru-filter="Dewan Guru" class="guru-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Dewan Guru</button>
                        <button type="button" data-guru-filter="Karyawan &amp; TU" class="guru-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Karyawan &amp; TU</button>
                    </div>

                    <!-- Search Input -->
                    <div class="relative w-full lg:w-80">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" aria-hidden="true" class="lucide lucide-search w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
                        <input id="guru-search" type="text" placeholder="Cari nama, mapel, atau jabatan..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-slate-50">
                    </div>
                </div>

                <p class="text-xs text-slate-500 mb-6 italic">*Daftar nama guru dan karyawan di bawah ini (selain Kepala Sekolah) merupakan contoh ilustratif untuk keperluan pratinjau halaman.</p>

                <!-- Dynamic Grid -->
                <div id="guru-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <article onclick="openGuruModal(0)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">AF</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-amber-100 text-amber-800 border-amber-200 mb-2">Pimpinan</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Drs. H. Ahmad Fauzi, M.Pd.I</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Kepala Sekolah</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(1)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">HB</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-amber-100 text-amber-800 border-amber-200 mb-2">Pimpinan</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Ust. M. Hasan Basri, S.Pd.I</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Waka Kurikulum &amp; Tahfidz</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(2)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">SA</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-amber-100 text-amber-800 border-amber-200 mb-2">Pimpinan</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Siti Aminah, S.Pd</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Waka Kesiswaan</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(3)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">BS</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200 mb-2">Dewan Guru</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Budi Santoso, S.Pd</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Guru Matematika</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(4)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">NH</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200 mb-2">Dewan Guru</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Nur Hidayati, S.Pd</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Guru Bahasa Indonesia</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(5)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">AZ</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200 mb-2">Dewan Guru</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Ahmad Zainuddin, S.Kom</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Guru Informatika &amp; Lab</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(6)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">LF</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200 mb-2">Dewan Guru</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Lailatul Fitria, S.Pd</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Guru Bahasa Inggris</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(7)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">RK</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200 mb-2">Dewan Guru</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Rina Kurniawati, S.Pd</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Guru IPA</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(8)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">HW</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-slate-100 text-slate-700 border-slate-200 mb-2">Karyawan &amp; TU</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Hendra Wijaya, S.E</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Kepala Tata Usaha</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                
                    <article onclick="openGuruModal(9)" class="modern-card cursor-pointer bg-white rounded-2xl border border-slate-200 p-6 text-center flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl emerald-gradient text-amber-300 font-extrabold text-xl flex items-center justify-center border-2 border-amber-400/70 shadow-md mb-4">DL</div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-slate-100 text-slate-700 border-slate-200 mb-2">Karyawan &amp; TU</span>
                        <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">Dewi Lestari, A.Md</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1">Staf Administrasi &amp; Perpustakaan</p>
                        <span class="mt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3 h-3"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                    </article>
                </div>

                <!-- Empty State -->
                <div id="guru-empty" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search-x" aria-hidden="true" class="lucide lucide-search-x w-10 h-10 text-slate-300 mx-auto mb-3"><path d="m13.5 8.5-5 5"></path><path d="m8.5 8.5 5 5"></path><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                    <p class="font-bold text-emerald-950">Data tidak ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Coba kata kunci atau kategori lain.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- ========================================================= -->
    <!-- VIEW 3: HALAMAN BARU - BERITA & PENGUMUMAN                -->
    <!-- ========================================================= -->
    <main id="view-berita" class="hidden">
        <!-- Mini Parallax Hero Banner -->
        <section class="relative overflow-hidden text-white py-16 lg:py-20">
            <div data-parallax-speed="0.2" class="islamic-pattern absolute -inset-y-12 inset-x-0 z-0 pointer-events-none"></div>
            <div data-parallax-speed="-0.15" class="absolute -top-20 -right-16 w-72 h-72 rounded-full bg-amber-400/20 blur-3xl pointer-events-none z-0"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <nav class="text-xs text-emerald-200 flex items-center gap-2">
                        <a href="#beranda" onclick="navigateToHome('#beranda'); return false;" class="hover:text-amber-300 transition-colors">Beranda</a>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-right" aria-hidden="true" class="lucide lucide-chevron-right w-3.5 h-3.5 text-amber-400"><path d="m9 18 6-6-6-6"></path></svg>
                        <span class="text-amber-300 font-semibold">Berita &amp; Pengumuman</span>
                    </nav>
                    <button type="button" onclick="navigateToHome('#beranda')" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white text-xs font-bold transition-all inline-flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-left" aria-hidden="true" class="lucide lucide-arrow-left w-4 h-4"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>
                        <span>Kembali ke Beranda</span>
                    </button>
                </div>
                <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-900/90 border border-amber-400/50 text-amber-300 text-xs font-bold mb-3">
                    Kabar Terkini Sekolah
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Berita &amp; Pengumuman</h1>
                <p class="mt-3 text-emerald-100 text-sm sm:text-base max-w-2xl leading-relaxed">
                    Informasi terbaru seputar kegiatan, prestasi peserta didik, agenda keagamaan, serta pengumuman resmi SMP Islam Kalipare.
                </p>
            </div>
        </section>

        <!-- Search, Filter Tabs & News Grid -->
        <section class="relative z-20 pb-16 bg-slate-50 min-h-[60vh]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="-mt-12 sm:-mt-14 bg-white p-5 rounded-2xl border border-slate-200 shadow-xl mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-berita-filter="Semua" class="berita-filter-btn active px-4 py-2 rounded-xl text-xs font-bold transition-all bg-emerald-900 text-white shadow-sm">Semua</button>
                        <button type="button" data-berita-filter="Pengumuman" class="berita-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Pengumuman</button>
                        <button type="button" data-berita-filter="Prestasi" class="berita-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Prestasi</button>
                        <button type="button" data-berita-filter="Kegiatan" class="berita-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Kegiatan</button>
                    </div>
                    <div class="relative w-full lg:w-80">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" aria-hidden="true" class="lucide lucide-search w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
                        <input id="berita-search" type="text" placeholder="Cari judul atau topik berita..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-slate-50">
                    </div>
                </div>

                <p class="text-xs text-slate-500 mb-6 italic">*Daftar artikel berita di bawah ini merupakan contoh ilustratif untuk keperluan pratinjau halaman.</p>

                <div id="berita-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <article onclick="openBeritaModal(0)" class="modern-card group cursor-pointer bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita1-smpik/800/480" alt="Pembukaan PPDB Gelombang 1 Tahun Ajaran Baru" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-amber-100 text-amber-800 border-amber-200 shadow-sm">Pengumuman</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">15 Mei 2026 • Panitia PPDB</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Pembukaan PPDB Gelombang 1 Tahun Ajaran Baru</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Pendaftaran peserta didik baru SMP Islam Kalipare gelombang pertama resmi dibuka secara online maupun langsung di sekolah.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                
                    <article onclick="openBeritaModal(1)" class="modern-card group cursor-pointer bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita2-smpik/800/480" alt="Siswa SMP Islam Kalipare Raih Juara Lomba Tahfidz Kabupaten" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200 shadow-sm">Prestasi</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">04 Mei 2026 • Tim Humas</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Siswa SMP Islam Kalipare Raih Juara Lomba Tahfidz Kabupaten</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Alhamdulillah, perwakilan siswa berhasil meraih prestasi membanggakan pada ajang Musabaqah Hifdzil Qur'an tingkat Kabupaten Malang.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                
                    <article onclick="openBeritaModal(2)" class="modern-card group cursor-pointer bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita3-smpik/800/480" alt="Peringatan Isra Mi'raj &amp; Pengajian Akbar Sekolah" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-sky-100 text-sky-800 border-sky-200 shadow-sm">Kegiatan</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">22 April 2026 • OSIS &amp; Keagamaan</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Peringatan Isra Mi'raj &amp; Pengajian Akbar Sekolah</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Seluruh warga sekolah mengikuti peringatan Isra Mi'raj Nabi Muhammad SAW dengan khidmat di masjid sekolah.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                
                    <article onclick="openBeritaModal(3)" class="modern-card group cursor-pointer bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita4-smpik/800/480" alt="Pelaksanaan Asesmen Sumatif Berbasis Komputer Berjalan Lancar" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-sky-100 text-sky-800 border-sky-200 shadow-sm">Kegiatan</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">10 April 2026 • Waka Kurikulum</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Pelaksanaan Asesmen Sumatif Berbasis Komputer Berjalan Lancar</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Siswa kelas VII hingga IX mengikuti evaluasi belajar memanfaatkan fasilitas laboratorium komputer sekolah.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                
                    <article onclick="openBeritaModal(4)" class="modern-card group cursor-pointer bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita5-smpik/800/480" alt="Jadwal Libur &amp; Pembagian Rapor Semester Genap" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-amber-100 text-amber-800 border-amber-200 shadow-sm">Pengumuman</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">28 Maret 2026 • Tata Usaha</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Jadwal Libur &amp; Pembagian Rapor Semester Genap</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Informasi resmi jadwal pengambilan rapor semester genap dan kalender libur sekolah bagi seluruh wali murid.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                
                    <article onclick="openBeritaModal(5)" class="modern-card group cursor-pointer bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="https://picsum.photos/seed/berita6-smpik/800/480" alt="Tim Pramuka Sabet Penghargaan Regu Terkompak" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-100 text-emerald-800 border-emerald-200 shadow-sm">Prestasi</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">14 Maret 2026 • Pembina Pramuka</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">Tim Pramuka Sabet Penghargaan Regu Terkompak</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">Regu penggalang SMP Islam Kalipare menunjukkan kekompakan dan kedisiplinan dalam perkemahan tingkat kecamatan.</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-right" aria-hidden="true" class="lucide lucide-arrow-right w-3.5 h-3.5"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></span>
                        </div>
                    </article>
                </div>

                <!-- Pagination Berita -->
                <div id="berita-pagination" class="mt-10 flex flex-wrap justify-center items-center gap-2">
                <button type="button" onclick="changeBeritaPage(0)" disabled="" class="px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 disabled:opacity-40 disabled:cursor-not-allowed transition-colors inline-flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-left" aria-hidden="true" class="lucide lucide-chevron-left w-4 h-4"><path d="m15 18-6-6 6-6"></path></svg>
                    <span>Prev</span>
                </button>
            
                    <button type="button" onclick="changeBeritaPage(1)" class="w-9 h-9 rounded-xl text-xs font-bold transition-all bg-emerald-900 text-white shadow-sm">
                        1
                    </button>
                
                    <button type="button" onclick="changeBeritaPage(2)" class="w-9 h-9 rounded-xl text-xs font-bold transition-all bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">
                        2
                    </button>
                
                <button type="button" onclick="changeBeritaPage(2)" class="px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 disabled:opacity-40 disabled:cursor-not-allowed transition-colors inline-flex items-center gap-1">
                    <span>Next</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-right" aria-hidden="true" class="lucide lucide-chevron-right w-4 h-4"><path d="m9 18 6-6-6-6"></path></svg>
                </button>
            </div>

                <div id="berita-empty" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="newspaper" aria-hidden="true" class="lucide lucide-newspaper w-10 h-10 text-slate-300 mx-auto mb-3"><path d="M15 18h-5"></path><path d="M18 14h-8"></path><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0v-9a2 2 0 0 1 2-2h2"></path><rect width="8" height="4" x="10" y="6" rx="1"></rect></svg>
                    <p class="font-bold text-emerald-950">Berita tidak ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Coba kata kunci atau kategori lain.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- ========================================================= -->
    <!-- VIEW 4: HALAMAN LENGKAP - GALERI KEGIATAN & FASILITAS     -->
    <!-- ========================================================= -->
    <main id="view-galeri" class="hidden">
        <!-- Mini Parallax Hero Banner -->
        <section class="relative overflow-hidden text-white py-16 lg:py-20">
            <div data-parallax-speed="0.2" class="islamic-pattern absolute -inset-y-12 inset-x-0 z-0 pointer-events-none"></div>
            <div data-parallax-speed="-0.15" class="absolute -top-20 -right-16 w-72 h-72 rounded-full bg-amber-400/20 blur-3xl pointer-events-none z-0"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <nav class="text-xs text-emerald-200 flex items-center gap-2">
                        <a href="#beranda" onclick="navigateToHome('#beranda'); return false;" class="hover:text-amber-300 transition-colors">Beranda</a>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-right" aria-hidden="true" class="lucide lucide-chevron-right w-3.5 h-3.5 text-amber-400"><path d="m9 18 6-6-6-6"></path></svg>
                        <span class="text-amber-300 font-semibold">Galeri</span>
                    </nav>
                    <button type="button" onclick="navigateToHome('#beranda')" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white text-xs font-bold transition-all inline-flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-left" aria-hidden="true" class="lucide lucide-arrow-left w-4 h-4"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>
                        <span>Kembali ke Beranda</span>
                    </button>
                </div>
                <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-900/90 border border-amber-400/50 text-amber-300 text-xs font-bold mb-3">
                    Dokumentasi &amp; Sarana
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Galeri Kegiatan &amp; Fasilitas</h1>
                <p class="mt-3 text-emerald-100 text-sm sm:text-base max-w-2xl leading-relaxed">
                    Kumpulan dokumentasi aktivitas pembelajaran, kegiatan keagamaan, ekstrakurikuler, serta fasilitas penunjang di SMP Islam Kalipare.
                </p>
            </div>
        </section>

        <!-- Filter & Full Gallery Grid -->
        <section class="relative z-20 pb-16 bg-slate-50 min-h-[60vh]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="-mt-12 sm:-mt-14 bg-white p-5 rounded-2xl border border-slate-200 shadow-xl mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-filter="Semua" class="gallery-filter-btn active px-4 py-2 rounded-xl text-xs font-bold transition-all bg-emerald-900 text-white shadow-sm">Semua</button>
                        <button type="button" data-filter="Akademik" class="gallery-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Akademik</button>
                        <button type="button" data-filter="Keagamaan" class="gallery-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Keagamaan</button>
                        <button type="button" data-filter="Ekstrakurikuler" class="gallery-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Ekstrakurikuler</button>
                        <button type="button" data-filter="Fasilitas" class="gallery-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">Fasilitas</button>
                    </div>
                    <div class="relative w-full lg:w-80">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="search" aria-hidden="true" class="lucide lucide-search w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"><path d="m21 21-4.34-4.34"></path><circle cx="11" cy="11" r="8"></circle></svg>
                        <input id="galeri-search" type="text" placeholder="Cari judul atau kategori galeri..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-slate-50">
                    </div>
                </div>

                <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-white" data-category="Keagamaan" data-title="Kegiatan Tahfidz Al-Qur'an" data-desc="Pembinaan hafalan Al-Qur'an rutin bersama ustadz dan ustadzah di masjid sekolah." data-image="https://picsum.photos/seed/tahfidz-smpik/800/520" onclick="openLightbox(this)">
                    <div class="h-48 relative overflow-hidden bg-emerald-950">
                        <img src="https://picsum.photos/seed/tahfidz-smpik/800/520" alt="Kegiatan Tahfidz Al-Qur'an" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Keagamaan</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-emerald-950 text-base">Kegiatan Tahfidz</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Pembinaan hafalan Al-Qur'an rutin bersama ustadz dan ustadzah.</p>
                    </div>
                </article>
            
                <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-white" data-category="Akademik" data-title="Pembelajaran Kurikulum Merdeka" data-desc="Suasana kelas interaktif yang mendorong kolaborasi, proyek kreatif, dan nalar kritis siswa." data-image="https://picsum.photos/seed/belajar-smpik/800/520" onclick="openLightbox(this)">
                    <div class="h-48 relative overflow-hidden bg-emerald-950">
                        <img src="https://picsum.photos/seed/belajar-smpik/800/520" alt="Pembelajaran Kurikulum Merdeka" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Akademik</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-emerald-950 text-base">Pembelajaran Aktif</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Implementasi Kurikulum Merdeka dengan pendampingan guru berkompeten.</p>
                    </div>
                </article>
            
                <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-white" data-category="Fasilitas" data-title="Laboratorium Komputer" data-desc="Fasilitas komputer modern untuk mendukung literasi digital, informatika, dan asesmen berbasis komputer." data-image="https://picsum.photos/seed/labkom-smpik/800/520" onclick="openLightbox(this)">
                    <div class="h-48 relative overflow-hidden bg-emerald-950">
                        <img src="https://picsum.photos/seed/labkom-smpik/800/520" alt="Laboratorium Komputer" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Fasilitas</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-emerald-950 text-base">Laboratorium Komputer</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Sarana praktik literasi digital dan asesmen berbasis komputer.</p>
                    </div>
                </article>
            
                <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-white" data-category="Ekstrakurikuler" data-title="Ekstrakurikuler Pramuka" data-desc="Kegiatan kepanduan mingguan yang membentuk karakter mandiri, disiplin, tangguh, dan peduli sesama." data-image="https://picsum.photos/seed/pramuka-smpik/800/520" onclick="openLightbox(this)">
                    <div class="h-48 relative overflow-hidden bg-emerald-950">
                        <img src="https://picsum.photos/seed/pramuka-smpik/800/520" alt="Ekstrakurikuler Pramuka" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Ekstrakurikuler</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-emerald-950 text-base">Ekstrakurikuler Pramuka</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Membentuk karakter mandiri, tangguh, dan peduli sesama.</p>
                    </div>
                </article>
            
                <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-white" data-category="Fasilitas" data-title="Perpustakaan Sekolah" data-desc="Ruang baca yang nyaman dengan koleksi buku pelajaran, literasi Islam, dan bacaan pengetahuan umum." data-image="https://picsum.photos/seed/perpus-smpik/800/520" onclick="openLightbox(this)">
                    <div class="h-48 relative overflow-hidden bg-emerald-950">
                        <img src="https://picsum.photos/seed/perpus-smpik/800/520" alt="Perpustakaan Sekolah" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Fasilitas</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-emerald-950 text-base">Perpustakaan Sekolah</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Koleksi buku pelajaran, literasi Islam, dan bacaan umum yang nyaman.</p>
                    </div>
                </article>
            
                <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-white" data-category="Keagamaan" data-title="Masjid &amp; Sholat Berjamaah" data-desc="Pusat ibadah berjamaah, kajian keislaman, peringatan hari besar Islam, dan pembinaan akhlak mulia." data-image="https://picsum.photos/seed/masjid-smpik/800/520" onclick="openLightbox(this)">
                    <div class="h-48 relative overflow-hidden bg-emerald-950">
                        <img src="https://picsum.photos/seed/masjid-smpik/800/520" alt="Masjid &amp; Sholat Berjamaah" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">Keagamaan</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-emerald-950 text-base">Masjid Sekolah</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">Pusat ibadah berjamaah, kajian keislaman, dan pembinaan akhlak.</p>
                    </div>
                </article>
            </div>

                <!-- Pagination Galeri -->
                <div id="galeri-pagination" class="mt-10 flex flex-wrap justify-center items-center gap-2">
                <button type="button" onclick="changeGaleriPage(0)" disabled="" class="px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 disabled:opacity-40 disabled:cursor-not-allowed transition-colors inline-flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-left" aria-hidden="true" class="lucide lucide-chevron-left w-4 h-4"><path d="m15 18-6-6 6-6"></path></svg>
                    <span>Prev</span>
                </button>
            
                    <button type="button" onclick="changeGaleriPage(1)" class="w-9 h-9 rounded-xl text-xs font-bold transition-all bg-emerald-900 text-white shadow-sm">
                        1
                    </button>
                
                    <button type="button" onclick="changeGaleriPage(2)" class="w-9 h-9 rounded-xl text-xs font-bold transition-all bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900">
                        2
                    </button>
                
                <button type="button" onclick="changeGaleriPage(2)" class="px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 disabled:opacity-40 disabled:cursor-not-allowed transition-colors inline-flex items-center gap-1">
                    <span>Next</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="chevron-right" aria-hidden="true" class="lucide lucide-chevron-right w-4 h-4"><path d="m9 18 6-6-6-6"></path></svg>
                </button>
            </div>

                <div id="galeri-empty" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="image-off" aria-hidden="true" class="lucide lucide-image-off w-10 h-10 text-slate-300 mx-auto mb-3"><line x1="2" x2="22" y1="2" y2="22"></line><path d="M10.41 10.41a2 2 0 1 1-2.83-2.83"></path><line x1="13.5" x2="6" y1="13.5" y2="21"></line><line x1="18" x2="21" y1="12" y2="15"></line><path d="M3.59 3.59A2 2 0 0 0 3 5v14a2 2 0 0 0 2 2h14c.55 0 1.052-.22 1.41-.59"></path><path d="M21 15V5a2 2 0 0 0-2-2H9"></path></svg>
                    <p class="font-bold text-emerald-950">Galeri tidak ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Pilih kategori lain untuk melihat dokumentasi.</p>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak" class="bg-emerald-950 text-emerald-100 pt-16 pb-8 border-t-4 border-amber-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10 border-b border-emerald-800/80">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-white p-1 border border-amber-400 flex items-center justify-center shrink-0">
                            <svg viewBox="0 0 64 64" class="w-full h-full" xmlns="http://www.w3.org/2000/svg" aria-label="Logo Footer">
                                <path d="M32 4L10 12v18c0 14.5 9.4 24.4 22 30 12.6-5.6 22-15.5 22-30V12L32 4z" fill="#064e3b" stroke="#f59e0b" stroke-width="2.5"></path>
                                <path d="M32 16l3.2 6.5 7.2 1-5.2 5.1 1.2 7.2-6.4-3.4-6.4 3.4 1.2-7.2-5.2-5.1 7.2-1L32 16z" fill="#fbbf24"></path>
                                <path d="M20 42c4-2 8-2 12 0 4-2 8-2 12 0v4c-4-2-8-2-12 0-4-2-8-2-12 0v-4z" fill="#ffffff"></path>
                            </svg>
                        </div>
                        <span class="font-extrabold text-white">SMP ISLAM KALIPARE</span>
                    </div>
                    <div>
                        <p class="text-xs text-emerald-200/85 leading-relaxed">
                            Lembaga pendidikan Islam menengah pertama yang berkomitmen mencetak generasi Qurani, cerdas, dan berakhlak mulia.
                        </p>
                    </div>
                    <!-- Ikon Sosial Media -->
                    <div class="pt-1">
                        <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-2.5">Temukan Kami</h4>
                        <div class="flex items-center gap-2.5">
                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer" aria-label="TikTok SMP Islam Kalipare" class="w-9 h-9 rounded-xl bg-emerald-900/90 border border-emerald-700/80 text-emerald-100 hover:bg-amber-500 hover:border-amber-400 hover:text-white flex items-center justify-center transition-all duration-300 hover:-translate-y-1 shadow-sm">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"></path>
                            </svg>
                        </a>
                        <!-- YouTube -->
                        <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube SMP Islam Kalipare" class="w-9 h-9 rounded-xl bg-emerald-900/90 border border-emerald-700/80 text-emerald-100 hover:bg-amber-500 hover:border-amber-400 hover:text-white flex items-center justify-center transition-all duration-300 hover:-translate-y-1 shadow-sm">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"></path>
                            </svg>
                        </a>
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram SMP Islam Kalipare" class="w-9 h-9 rounded-xl bg-emerald-900/90 border border-emerald-700/80 text-emerald-100 hover:bg-amber-500 hover:border-amber-400 hover:text-white flex items-center justify-center transition-all duration-300 hover:-translate-y-1 shadow-sm">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path>
                            </svg>
                        </a>
                        <!-- WhatsApp -->
                        <a href="https://wa.me/62341395821" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp SMP Islam Kalipare" class="w-9 h-9 rounded-xl bg-emerald-900/90 border border-emerald-700/80 text-emerald-100 hover:bg-amber-500 hover:border-amber-400 hover:text-white flex items-center justify-center transition-all duration-300 hover:-translate-y-1 shadow-sm">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"></path>
                            </svg>
                        </a>
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div>
                    <h4 class="font-bold text-white text-sm uppercase mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2.5 text-xs text-emerald-200/85">
                        <li><a href="#beranda" onclick="navigateToHome('#beranda'); return false;" class="hover:text-amber-300 transition-colors">Beranda</a></li>
                        <li><a href="#profil" onclick="navigateToHome('#profil'); return false;" class="hover:text-amber-300 transition-colors">Sambutan Kepala Sekolah</a></li>
                        <li><a href="#sejarah" onclick="navigateToHome('#sejarah'); return false;" class="hover:text-amber-300 transition-colors">Sejarah Sekolah</a></li>
                        <li><a href="#visi-misi" onclick="navigateToHome('#visi-misi'); return false;" class="hover:text-amber-300 transition-colors">Visi &amp; Misi</a></li>
                        <li><button type="button" onclick="navigateToGuru()" class="hover:text-amber-300 transition-colors">Guru &amp; Karyawan</button></li>
                    </ul>
                </div>

                <!-- Kolom 3: Informasi & Layanan -->
                <div>
                    <h4 class="font-bold text-white text-sm uppercase mb-4">Informasi &amp; Layanan</h4>
                    <ul class="space-y-2.5 text-xs text-emerald-200/85">
                        <li><a href="#akademik" onclick="navigateToHome('#akademik'); return false;" class="hover:text-amber-300 transition-colors">Program Akademik</a></li>
                        <li><button type="button" onclick="navigateToBerita()" class="hover:text-amber-300 transition-colors">Berita &amp; Pengumuman</button></li>
                        <li><button type="button" onclick="navigateToGaleri()" class="hover:text-amber-300 transition-colors">Galeri Dokumentasi</button></li>
                        <li><button type="button" onclick="openPpdbModal()" class="hover:text-amber-300 transition-colors">Pendaftaran PPDB Online</button></li>
                    </ul>
                </div>

                <!-- Kolom 4: Kontak Sekolah -->
                <div>
                    <h4 class="font-bold text-white text-sm uppercase mb-4">Kontak Kami</h4>
                    <ul class="space-y-3 text-xs text-emerald-200/85">
                        <li class="flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="map-pin" aria-hidden="true" class="lucide lucide-map-pin w-4 h-4 text-amber-400 shrink-0 mt-0.5"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Jl. Raya Kalipare No. 45, Kec. Kalipare, Kab. Malang, Jawa Timur</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="phone" aria-hidden="true" class="lucide lucide-phone w-4 h-4 text-amber-400 shrink-0"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path></svg>
                            <span>(0341) 395-821</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="mail" aria-hidden="true" class="lucide lucide-mail w-4 h-4 text-amber-400 shrink-0"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>
                            <span>info@smpislamkalipare.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 text-center text-xs text-emerald-300/80">
                © 2026 SMP Islam Kalipare, Kabupaten Malang. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    <!-- Tombol Kembali ke Atas -->
    <button id="back-to-top" type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="Kembali ke atas" class="fixed bottom-6 right-6 z-40 w-11 h-11 rounded-2xl gold-gradient text-white shadow-xl flex items-center justify-center opacity-0 pointer-events-none translate-y-3 transition-all duration-300 hover:scale-105">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="arrow-up" aria-hidden="true" class="lucide lucide-arrow-up w-5 h-5"><path d="m5 12 7-7 7 7"></path><path d="M12 19V5"></path></svg>
    </button>

    <!-- Tombol Download Template ZIP -->
    

    <!-- Tombol Download Tema WordPress -->
    

    <!-- MODAL 1: PPDB ONLINE -->
    <div id="ppdb-modal" class="modal-backdrop fixed inset-0 z-50 bg-emerald-950/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target === this) closePpdbModal()">
        <div class="modal-panel bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="emerald-gradient p-5 text-white flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300">Tahun Ajaran 2026/2027</span>
                    <h3 class="font-extrabold text-lg">Formulir PPDB Online</h3>
                </div>
                <button type="button" onclick="closePpdbModal()" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="x" aria-hidden="true" class="lucide lucide-x w-5 h-5"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                </button>
            </div>
            <div class="p-6">
                <form id="ppdb-form" onsubmit="submitPpdbForm(event)" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-emerald-950 mb-1">Nama Lengkap Calon Siswa</label>
                        <input type="text" required="" placeholder="Masukkan nama lengkap" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-emerald-950 mb-1">Asal SD / MI</label>
                            <input type="text" required="" placeholder="Nama sekolah asal" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-emerald-950 mb-1">No. WhatsApp Wali</label>
                            <input type="tel" required="" placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        </div>
                    </div>
                    <button type="submit" class="w-full btn-shimmer gold-gradient text-white font-bold text-sm py-3 rounded-xl shadow-md">Kirim Pendaftaran</button>
                </form>
                <div id="ppdb-success" class="hidden text-center py-4 space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="check-circle-2" aria-hidden="true" class="lucide lucide-check-circle-2 w-8 h-8"><circle cx="12" cy="12" r="10"></circle><path d="m16 9-5.5 5.5L8 12"></path></svg>
                    </div>
                    <h4 class="font-extrabold text-emerald-950 text-lg">Pendaftaran Terkirim!</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">Terima kasih telah mendaftar. Panitia PPDB SMP Islam Kalipare akan segera menghubungi melalui WhatsApp.</p>
                    <button type="button" onclick="resetAndClosePpdb()" class="px-6 py-2.5 rounded-xl emerald-gradient text-white text-xs font-bold">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: LIGHTBOX GALERI -->
    <div id="lightbox-modal" class="modal-backdrop fixed inset-0 z-50 bg-emerald-950/80 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target === this) closeLightbox()">
        <div class="modal-panel bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden border border-slate-200">
            <div class="relative bg-emerald-950 aspect-video">
                <img id="lightbox-image" src="" alt="Foto Galeri" class="w-full h-full object-cover">
                <button type="button" onclick="closeLightbox()" class="absolute top-4 right-4 p-2 rounded-xl bg-black/50 hover:bg-black/70 text-white transition-colors" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="x" aria-hidden="true" class="lucide lucide-x w-5 h-5"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                </button>
                <span id="lightbox-category" class="absolute bottom-3 left-4 px-3 py-1 rounded-full bg-amber-500 text-white text-[11px] font-bold"></span>
            </div>
            <div class="p-6">
                <h3 id="lightbox-title" class="font-extrabold text-emerald-950 text-lg"></h3>
                <p id="lightbox-desc" class="text-sm text-slate-600 mt-2 leading-relaxed"></p>
            </div>
        </div>
    </div>

    <!-- MODAL 3: DETAIL GURU -->
    <div id="guru-modal" class="modal-backdrop fixed inset-0 z-50 bg-emerald-950/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target === this) closeGuruModal()">
        <div class="modal-panel bg-white w-full max-w-md rounded-3xl shadow-2xl p-6 text-center border border-slate-200 relative">
            <button type="button" onclick="closeGuruModal()" class="absolute top-4 right-4 p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700" aria-label="Tutup">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="x" aria-hidden="true" class="lucide lucide-x w-4 h-4"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
            </button>
            <div id="gm-initials" class="w-20 h-20 mx-auto rounded-2xl emerald-gradient text-amber-300 font-extrabold text-2xl flex items-center justify-center border-2 border-amber-400 shadow-md mb-4"></div>
            <span id="gm-category" class="inline-block px-3 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 mb-2"></span>
            <h3 id="gm-name" class="font-extrabold text-emerald-950 text-lg"></h3>
            <p id="gm-role" class="text-xs font-semibold text-emerald-700 mt-1"></p>
            <p id="gm-desc" class="text-sm text-slate-600 mt-4 leading-relaxed"></p>
        </div>
    </div>

    <!-- MODAL 4: DETAIL BERITA -->
    <div id="berita-modal" class="modal-backdrop fixed inset-0 z-50 bg-emerald-950/80 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target === this) closeBeritaModal()">
        <div class="modal-panel bg-white w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-3xl shadow-2xl border border-slate-200">
            <div class="relative bg-emerald-950 aspect-video">
                <img id="bm-image" src="" alt="Foto Berita" class="w-full h-full object-cover">
                <button type="button" onclick="closeBeritaModal()" class="absolute top-4 right-4 p-2 rounded-xl bg-black/50 hover:bg-black/70 text-white transition-colors" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="x" aria-hidden="true" class="lucide lucide-x w-5 h-5"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                </button>
                <span id="bm-category" class="absolute bottom-3 left-4 px-3 py-1 rounded-full bg-amber-500 text-white text-[11px] font-bold"></span>
            </div>
            <div class="p-6">
                <span id="bm-date" class="text-xs font-semibold text-slate-400"></span>
                <h3 id="bm-title" class="font-extrabold text-emerald-950 text-xl mt-1 leading-snug"></h3>
                <p id="bm-author" class="text-xs font-semibold text-emerald-700 mt-2"></p>
                <div id="bm-content" class="text-sm text-slate-700 mt-4 leading-relaxed whitespace-pre-line"></div>
            </div>
        </div>
    </div>

    <!-- MODAL 5: VIDEO PROFIL -->
    <div id="hero-video-modal" class="modal-backdrop fixed inset-0 z-50 bg-emerald-950/85 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target === this) closeHeroVideoModal()">
        <div class="modal-panel bg-emerald-950 w-full max-w-4xl rounded-3xl shadow-2xl overflow-hidden border border-amber-400/40">
            <div class="px-5 py-4 flex items-center justify-between border-b border-emerald-800">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-300">Video Profil</span>
                    <h3 class="font-extrabold text-white text-base">SMP Islam Kalipare</h3>
                </div>
                <button type="button" onclick="closeHeroVideoModal()" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors" aria-label="Tutup Video">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="x" aria-hidden="true" class="lucide lucide-x w-5 h-5"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                </button>
            </div>
            <div class="bg-black aspect-video relative">
                <video id="hero-modal-player" controls="" playsinline="" class="w-full h-full object-cover" poster="https://placehold.co/1280x720/064e3b/fbbf24?text=Video+Profil+SMP+Islam+Kalipare">
                    Browser Anda tidak mendukung pemutar video HTML5.
                </video>
            </div>
        </div>
    </div>

    <script>
        /* =====================================================================
         * KONFIGURASI UTAMA (Cukup ganti URL di bawah dengan video asli sekolah)
         * ===================================================================== */
        const HERO_BACKGROUND_VIDEO_URL = <?php echo wp_json_encode( $hero_background_video_url, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;
        const HERO_PROFILE_VIDEO_URL = <?php echo wp_json_encode( $hero_profile_video, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;

        // Terapkan URL Video Background Hero
        const heroBgVideo = document.getElementById('hero-bg-video');
        if (heroBgVideo && HERO_BACKGROUND_VIDEO_URL) {
            heroBgVideo.src = HERO_BACKGROUND_VIDEO_URL;
            heroBgVideo.addEventListener('error', () => { heroBgVideo.style.display = 'none'; });
        }

        if (typeof lucide !== 'undefined') lucide.createIcons();

        // Utility: Lock / Unlock Body Scroll saat modal terbuka
        function syncBodyScrollLock() {
            const anyOpen = document.querySelectorAll('.modal-backdrop.open').length > 0;
            document.body.classList.toggle('overflow-hidden', anyOpen);
        }

        // Data Direktori Guru & Karyawan (data contoh ilustratif selain Kepala Sekolah)
        const staffData = [
            { name: 'Drs. H. Ahmad Fauzi, M.Pd.I', initials: 'AF', category: 'Pimpinan', role: 'Kepala Sekolah', desc: 'Memimpin dan mengarahkan visi pendidikan Islam serta pengembangan mutu SMP Islam Kalipare.' },
            { name: 'Ust. M. Hasan Basri, S.Pd.I', initials: 'HB', category: 'Pimpinan', role: 'Waka Kurikulum & Tahfidz', desc: 'Koordinator implementasi Kurikulum Merdeka dan program pembinaan Tahfidz Al-Qur\'an.' },
            { name: 'Siti Aminah, S.Pd', initials: 'SA', category: 'Pimpinan', role: 'Waka Kesiswaan', desc: 'Membina kedisiplinan, organisasi siswa (OSIS), serta pengembangan bakat ekstrakurikuler.' },
            { name: 'Budi Santoso, S.Pd', initials: 'BS', category: 'Dewan Guru', role: 'Guru Matematika', desc: 'Pengajar Matematika kelas VII–IX dengan pendekatan pembelajaran aktif dan kontekstual.' },
            { name: 'Nur Hidayati, S.Pd', initials: 'NH', category: 'Dewan Guru', role: 'Guru Bahasa Indonesia', desc: 'Pembimbing literasi sekolah dan pengajar Bahasa Indonesia yang kreatif.' },
            { name: 'Ahmad Zainuddin, S.Kom', initials: 'AZ', category: 'Dewan Guru', role: 'Guru Informatika & Lab', desc: 'Mengampu mata pelajaran Informatika dan pengelola Laboratorium Komputer sekolah.' },
            { name: 'Lailatul Fitria, S.Pd', initials: 'LF', category: 'Dewan Guru', role: 'Guru Bahasa Inggris', desc: 'Pengajar Bahasa Inggris sekaligus pembina ekstrakurikuler English Club.' },
            { name: 'Rina Kurniawati, S.Pd', initials: 'RK', category: 'Dewan Guru', role: 'Guru IPA', desc: 'Mengampu Ilmu Pengetahuan Alam dan koordinator praktikum laboratorium sains.' },
            { name: 'Hendra Wijaya, S.E', initials: 'HW', category: 'Karyawan & TU', role: 'Kepala Tata Usaha', desc: 'Mengelola administrasi persuratan, data siswa, dan layanan informasi sekolah.' },
            { name: 'Dewi Lestari, A.Md', initials: 'DL', category: 'Karyawan & TU', role: 'Staf Administrasi & Perpustakaan', desc: 'Melayani administrasi sekolah dan pengelolaan koleksi buku perpustakaan.' }
        ];

        let currentGuruFilter = 'Semua';
        let currentGuruSearch = '';

        function renderGuruGrid() {
            const grid = document.getElementById('guru-grid');
            const empty = document.getElementById('guru-empty');
            if (!grid || !empty) return;

            const query = currentGuruSearch.trim().toLowerCase();
            const filtered = staffData.filter(p => {
                const matchCategory = currentGuruFilter === 'Semua' || p.category === currentGuruFilter;
                const matchQuery = !query
                    || p.name.toLowerCase().includes(query)
                    || p.role.toLowerCase().includes(query)
                    || p.category.toLowerCase().includes(query);
                return matchCategory && matchQuery;
            });

            if (filtered.length === 0) {
                grid.innerHTML = '';
                empty.classList.remove('hidden');
                return;
            }
            empty.classList.add('hidden');

            grid.innerHTML = filtered.map(p => {
                const badgeClass = p.category === 'Pimpinan'
                    ? 'bg-amber-100 text-amber-800 border-amber-200'
                    : p.category === 'Dewan Guru'
                        ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                        : 'bg-slate-100 text-slate-700 border-slate-200';
                return `
                    <article onclick="openGuruModal(${staffData.indexOf(p)})" class="modern-card guru-card cursor-pointer bg-white rounded-2xl border border-slate-200 overflow-hidden h-full flex flex-col text-center">
                        <div class="guru-card-photo w-full aspect-[4/5] bg-emerald-950 overflow-hidden shrink-0">
                            <img src="https://picsum.photos/seed/guru-${p.initials.toLowerCase()}-smpik/480/600"
                                alt="Foto ${p.name}"
                                class="w-full h-full object-cover object-top"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='https://placehold.co/480x600/064e3b/fbbf24?text=${encodeURIComponent(p.initials)}'">
                        </div>
                        <div class="p-5 flex-1 flex flex-col items-center">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border ${badgeClass} mb-2">${p.category}</span>
                            <h3 class="font-extrabold text-emerald-950 text-sm leading-snug">${p.name}</h3>
                            <p class="text-xs font-medium text-slate-500 mt-1">${p.role}</p>
                            <span class="mt-auto pt-4 text-[11px] font-bold text-amber-600 inline-flex items-center gap-1">Lihat Profil <i data-lucide="arrow-right" class="w-3 h-3"></i></span>
                        </div>
                    </article>
                `;
            }).join('');

            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        // Filter & Search Guru
        document.querySelectorAll('.guru-filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                currentGuruFilter = btn.dataset.guruFilter;
                document.querySelectorAll('.guru-filter-btn').forEach(b => {
                    b.classList.remove('active', 'bg-emerald-900', 'text-white', 'shadow-sm');
                    b.classList.add('bg-slate-100', 'text-slate-700');
                });
                btn.classList.add('active', 'bg-emerald-900', 'text-white', 'shadow-sm');
                btn.classList.remove('bg-slate-100', 'text-slate-700');
                renderGuruGrid();
            });
        });
        const guruSearchInput = document.getElementById('guru-search');
        if (guruSearchInput) {
            guruSearchInput.addEventListener('input', e => {
                currentGuruSearch = e.target.value;
                renderGuruGrid();
            });
        }
        renderGuruGrid();

        // Data Berita & Pengumuman (contoh ilustratif)
        const beritaData = [
            {
                title: 'Pembukaan PPDB Gelombang 1 Tahun Ajaran Baru',
                category: 'Pengumuman',
                date: '15 Mei 2026',
                author: 'Panitia PPDB',
                image: 'https://picsum.photos/seed/berita1-smpik/800/480',
                excerpt: 'Pendaftaran peserta didik baru SMP Islam Kalipare gelombang pertama resmi dibuka secara online maupun langsung di sekolah.',
                content: 'SMP Islam Kalipare Kabupaten Malang secara resmi membuka Penerimaan Peserta Didik Baru (PPDB) Gelombang 1 untuk tahun ajaran baru.\n\nCalon siswa dapat melakukan pendaftaran secara daring melalui tombol PPDB Online di website ini atau datang langsung ke ruang Tata Usaha sekolah pada jam kerja (Senin–Sabtu, pukul 07.30–13.00 WIB).\n\nPersyaratan umum meliputi fotokopi akta kelahiran, kartu keluarga, dan surat keterangan lulus dari SD/MI asal.'
            },
            {
                title: 'Siswa SMP Islam Kalipare Raih Juara Lomba Tahfidz Kabupaten',
                category: 'Prestasi',
                date: '04 Mei 2026',
                author: 'Tim Humas',
                image: 'https://picsum.photos/seed/berita2-smpik/800/480',
                excerpt: 'Alhamdulillah, perwakilan siswa berhasil meraih prestasi membanggakan pada ajang Musabaqah Hifdzil Qur\'an tingkat Kabupaten Malang.',
                content: 'Prestasi membanggakan kembali diraih oleh peserta didik SMP Islam Kalipare dalam ajang lomba Tahfidz Al-Qur\'an tingkat Kabupaten Malang.\n\nCapaian ini merupakan buah dari pembinaan rutin program Tahfidz sekolah serta dukungan penuh dari para ustadz, ustadzah, dan orang tua wali murid.\n\nSemoga prestasi ini menjadi inspirasi bagi seluruh siswa untuk terus semangat mencintai dan menghafal Al-Qur\'an.'
            },
            {
                title: 'Peringatan Isra Mi\'raj & Pengajian Akbar Sekolah',
                category: 'Kegiatan',
                date: '22 April 2026',
                author: 'OSIS & Keagamaan',
                image: 'https://picsum.photos/seed/berita3-smpik/800/480',
                excerpt: 'Seluruh warga sekolah mengikuti peringatan Isra Mi\'raj Nabi Muhammad SAW dengan khidmat di masjid sekolah.',
                content: 'Dalam rangka memperingati Isra Mi\'raj Nabi Muhammad SAW, SMP Islam Kalipare menggelar kegiatan doa bersama, pembacaan shalawat, dan tausiyah keislaman di masjid sekolah.\n\nKegiatan ini bertujuan menanamkan kecintaan kepada Rasulullah SAW serta memperkuat pembiasaan sholat lima waktu bagi seluruh peserta didik.'
            },
            {
                title: 'Pelaksanaan Asesmen Sumatif Berbasis Komputer Berjalan Lancar',
                category: 'Kegiatan',
                date: '10 April 2026',
                author: 'Waka Kurikulum',
                image: 'https://picsum.photos/seed/berita4-smpik/800/480',
                excerpt: 'Siswa kelas VII hingga IX mengikuti evaluasi belajar memanfaatkan fasilitas laboratorium komputer sekolah.',
                content: 'Asesmen sumatif berbasis komputer telah dilaksanakan dengan tertib dan lancar di Laboratorium Komputer SMP Islam Kalipare.\n\nDigitalisasi evaluasi ini menjadi bagian dari penguatan literasi teknologi serta transparansi penilaian di lingkungan sekolah.'
            },
            {
                title: 'Jadwal Libur & Pembagian Rapor Semester Genap',
                category: 'Pengumuman',
                date: '28 Maret 2026',
                author: 'Tata Usaha',
                image: 'https://picsum.photos/seed/berita5-smpik/800/480',
                excerpt: 'Informasi resmi jadwal pengambilan rapor semester genap dan kalender libur sekolah bagi seluruh wali murid.',
                content: 'Diberitahukan kepada seluruh orang tua/wali murid kelas VII dan VIII bahwa pembagian rapor semester genap akan dilaksanakan sesuai jadwal yang tertera pada surat edaran resmi.\n\nMohon kehadiran Bapak/Ibu wali murid tepat waktu di ruang kelas masing-masing.'
            },
            {
                title: 'Tim Pramuka Sabet Penghargaan Regu Terkompak',
                category: 'Prestasi',
                date: '14 Maret 2026',
                author: 'Pembina Pramuka',
                image: 'https://picsum.photos/seed/berita6-smpik/800/480',
                excerpt: 'Regu penggalang SMP Islam Kalipare menunjukkan kekompakan dan kedisiplinan dalam perkemahan tingkat kecamatan.',
                content: 'Dalam kegiatan perkemahan dan lomba kepanduan tingkat Kecamatan Kalipare, regu penggalang SMP Islam Kalipare berhasil meraih penghargaan sebagai Regu Terkompak.\n\nSelamat kepada seluruh anggota regu dan pembina atas kerja keras serta semangat kebersamaannya.'
            },
            {
                title: 'Workshop Literasi Digital & Keamanan Internet bagi Siswa',
                category: 'Kegiatan',
                date: '02 Maret 2026',
                author: 'Tim IT Sekolah',
                image: 'https://picsum.photos/seed/berita7-smpik/800/480',
                excerpt: 'Edukasi penggunaan internet sehat dan pemanfaatan teknologi untuk mendukung proses belajar mengajar.',
                content: 'SMP Islam Kalipare menyelenggarakan workshop literasi digital yang diikuti seluruh perwakilan kelas.\n\nMateri meliputi etika bermedia sosial, keamanan data pribadi, serta pemanfaatan sumber belajar digital yang kredibel.'
            },
            {
                title: 'Bakti Sosial & Santunan Ramadhan bersama OSIS',
                category: 'Kegiatan',
                date: '18 Februari 2026',
                author: 'OSIS & Keagamaan',
                image: 'https://picsum.photos/seed/berita8-smpik/800/480',
                excerpt: 'Menumbuhkan empati dan kepedulian sosial siswa melalui kegiatan berbagi kepada masyarakat sekitar sekolah.',
                content: 'Pengurus OSIS bersama para guru menyalurkan paket sembako dan santunan kepada warga yang membutuhkan di sekitar lingkungan Kecamatan Kalipare.\n\nKegiatan ini menjadi bagian dari pembinaan karakter peduli sesama.'
            },
            {
                title: 'Pengumuman Jadwal Ekstrakurikuler Semester Genap',
                category: 'Pengumuman',
                date: '05 Februari 2026',
                author: 'Waka Kesiswaan',
                image: 'https://picsum.photos/seed/berita9-smpik/800/480',
                excerpt: 'Daftar jadwal terbaru kegiatan ekstrakurikuler Pramuka, Banjari, Futsal, dan English Club.',
                content: 'Diberitahukan kepada seluruh peserta didik bahwa jadwal kegiatan ekstrakurikuler semester genap telah diperbarui.\n\nSiswa diharapkan mengikuti minimal satu kegiatan ekstrakurikuler sesuai minat dan bakat masing-masing.'
            }
        ];

        const ITEMS_PER_PAGE = 6;
        let currentBeritaFilter = 'Semua';
        let currentBeritaSearch = '';
        let currentBeritaPage = 1;

        function renderPagination(containerId, totalItems, currentPage, onPageChangeFnName) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE);
            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }
            let html = `
                <button type="button" onclick="${onPageChangeFnName}(${currentPage - 1})"
                        ${currentPage === 1 ? 'disabled' : ''}
                        class="px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 disabled:opacity-40 disabled:cursor-not-allowed transition-colors inline-flex items-center gap-1">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                    <span>Prev</span>
                </button>
            `;
            for (let i = 1; i <= totalPages; i++) {
                const isActive = i === currentPage;
                html += `
                    <button type="button" onclick="${onPageChangeFnName}(${i})"
                            class="w-9 h-9 rounded-xl text-xs font-bold transition-all ${isActive ? 'bg-emerald-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50 hover:text-emerald-900'}">
                        ${i}
                    </button>
                `;
            }
            html += `
                <button type="button" onclick="${onPageChangeFnName}(${currentPage + 1})"
                        ${currentPage === totalPages ? 'disabled' : ''}
                        class="px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-emerald-50 hover:text-emerald-900 disabled:opacity-40 disabled:cursor-not-allowed transition-colors inline-flex items-center gap-1">
                    <span>Next</span>
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </button>
            `;
            container.innerHTML = html;
        }

        function changeBeritaPage(page) {
            currentBeritaPage = page;
            renderBeritaGrid();
            const section = document.getElementById('berita-grid');
            if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function renderBeritaGrid() {
            const grid = document.getElementById('berita-grid');
            const empty = document.getElementById('berita-empty');
            if (!grid || !empty) return;

            const query = currentBeritaSearch.trim().toLowerCase();
            const filtered = beritaData.filter(b => {
                const matchCategory = currentBeritaFilter === 'Semua' || b.category === currentBeritaFilter;
                const matchQuery = !query
                    || b.title.toLowerCase().includes(query)
                    || b.excerpt.toLowerCase().includes(query)
                    || b.category.toLowerCase().includes(query);
                return matchCategory && matchQuery;
            });

            if (filtered.length === 0) {
                grid.innerHTML = '';
                renderPagination('berita-pagination', 0, 1, 'changeBeritaPage');
                empty.classList.remove('hidden');
                return;
            }
            empty.classList.add('hidden');

            const totalPages = Math.ceil(filtered.length / ITEMS_PER_PAGE);
            if (currentBeritaPage > totalPages) currentBeritaPage = 1;
            const start = (currentBeritaPage - 1) * ITEMS_PER_PAGE;
            const pageItems = filtered.slice(start, start + ITEMS_PER_PAGE);

            grid.innerHTML = pageItems.map(b => {
                const badgeClass = b.category === 'Pengumuman'
                    ? 'bg-amber-100 text-amber-800 border-amber-200'
                    : b.category === 'Prestasi'
                        ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                        : 'bg-sky-100 text-sky-800 border-sky-200';
                return `
                    <article onclick="openBeritaModal(${beritaData.indexOf(b)})" class="modern-card group cursor-pointer bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="${b.image}"
                                 alt="${b.title}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                 onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border ${badgeClass} shadow-sm">${b.category}</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">${b.date} &bull; ${b.author}</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">${b.title}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">${b.excerpt}</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
                        </div>
                    </article>
                `;
            }).join('');

            renderPagination('berita-pagination', filtered.length, currentBeritaPage, 'changeBeritaPage');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        document.querySelectorAll('.berita-filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                currentBeritaFilter = btn.dataset.beritaFilter;
                currentBeritaPage = 1;
                document.querySelectorAll('.berita-filter-btn').forEach(b => {
                    b.classList.remove('active', 'bg-emerald-900', 'text-white', 'shadow-sm');
                    b.classList.add('bg-slate-100', 'text-slate-700');
                });
                btn.classList.add('active', 'bg-emerald-900', 'text-white', 'shadow-sm');
                btn.classList.remove('bg-slate-100', 'text-slate-700');
                renderBeritaGrid();
            });
        });
        const beritaSearchInput = document.getElementById('berita-search');
        if (beritaSearchInput) {
            beritaSearchInput.addEventListener('input', e => {
                currentBeritaSearch = e.target.value;
                currentBeritaPage = 1;
                renderBeritaGrid();
            });
        }
        renderBeritaGrid();

        // Data Galeri Lengkap (dengan pagination 6 kartu per halaman)
        const galeriData = [
            {
                title: 'Kegiatan Tahfidz',
                fullTitle: "Kegiatan Tahfidz Al-Qur'an",
                category: 'Keagamaan',
                desc: "Pembinaan hafalan Al-Qur'an rutin bersama ustadz dan ustadzah di masjid sekolah.",
                shortDesc: "Pembinaan hafalan Al-Qur'an rutin bersama ustadz dan ustadzah.",
                image: 'https://picsum.photos/seed/tahfidz-smpik/800/520'
            },
            {
                title: 'Pembelajaran Aktif',
                fullTitle: 'Pembelajaran Kurikulum Merdeka',
                category: 'Akademik',
                desc: 'Suasana kelas interaktif yang mendorong kolaborasi, proyek kreatif, dan nalar kritis siswa.',
                shortDesc: 'Implementasi Kurikulum Merdeka dengan pendampingan guru berkompeten.',
                image: 'https://picsum.photos/seed/belajar-smpik/800/520'
            },
            {
                title: 'Laboratorium Komputer',
                fullTitle: 'Laboratorium Komputer',
                category: 'Fasilitas',
                desc: 'Fasilitas komputer modern untuk mendukung literasi digital, informatika, dan asesmen berbasis komputer.',
                shortDesc: 'Sarana praktik literasi digital dan asesmen berbasis komputer.',
                image: 'https://picsum.photos/seed/labkom-smpik/800/520'
            },
            {
                title: 'Ekstrakurikuler Pramuka',
                fullTitle: 'Ekstrakurikuler Pramuka',
                category: 'Ekstrakurikuler',
                desc: 'Kegiatan kepanduan mingguan yang membentuk karakter mandiri, disiplin, tangguh, dan peduli sesama.',
                shortDesc: 'Membentuk karakter mandiri, tangguh, dan peduli sesama.',
                image: 'https://picsum.photos/seed/pramuka-smpik/800/520'
            },
            {
                title: 'Perpustakaan Sekolah',
                fullTitle: 'Perpustakaan Sekolah',
                category: 'Fasilitas',
                desc: 'Ruang baca yang nyaman dengan koleksi buku pelajaran, literasi Islam, dan bacaan pengetahuan umum.',
                shortDesc: 'Koleksi buku pelajaran, literasi Islam, dan bacaan umum yang nyaman.',
                image: 'https://picsum.photos/seed/perpus-smpik/800/520'
            },
            {
                title: 'Masjid Sekolah',
                fullTitle: 'Masjid & Sholat Berjamaah',
                category: 'Keagamaan',
                desc: 'Pusat ibadah berjamaah, kajian keislaman, peringatan hari besar Islam, dan pembinaan akhlak mulia.',
                shortDesc: 'Pusat ibadah berjamaah, kajian keislaman, dan pembinaan akhlak.',
                image: 'https://picsum.photos/seed/masjid-smpik/800/520'
            },
            {
                title: 'Upacara Bendera',
                fullTitle: 'Upacara Bendera Hari Senin',
                category: 'Akademik',
                desc: 'Pelaksanaan upacara bendera rutin untuk menanamkan jiwa nasionalisme dan kedisiplinan siswa.',
                shortDesc: 'Menumbuhkan kedisiplinan dan semangat kebangsaan peserta didik.',
                image: 'https://picsum.photos/seed/upacara-smpik/800/520'
            },
            {
                title: 'Hadrah & Banjari',
                fullTitle: 'Grup Hadrah & Sholawat Banjari',
                category: 'Ekstrakurikuler',
                desc: 'Latihan seni islami hadrah banjari sebagai sarana syiar dan pengembangan bakat siswa.',
                shortDesc: 'Pengembangan bakat seni islami dan sholawat bersama.',
                image: 'https://picsum.photos/seed/hadrah-smpik/800/520'
            },
            {
                title: 'Laboratorium IPA',
                fullTitle: 'Praktikum Laboratorium IPA',
                category: 'Fasilitas',
                desc: 'Ruang praktikum sains yang dilengkapi alat peraga untuk menunjang pembelajaran berbasis eksperimen.',
                shortDesc: 'Mendukung praktikum sains dan eksperimen belajar siswa.',
                image: 'https://picsum.photos/seed/labipa-smpik/800/520'
            }
        ];

        let currentGaleriFilter = 'Semua';
        let currentGaleriSearch = '';
        let currentGaleriPage = 1;

        function changeGaleriPage(page) {
            currentGaleriPage = page;
            renderGaleriGrid();
            const section = document.getElementById('gallery-grid');
            if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function renderGaleriGrid() {
            const grid = document.getElementById('gallery-grid');
            const empty = document.getElementById('galeri-empty');
            if (!grid || !empty) return;

            const query = currentGaleriSearch.trim().toLowerCase();
            const filtered = galeriData.filter(g => {
                const matchCategory = currentGaleriFilter === 'Semua' || g.category === currentGaleriFilter;
                const matchQuery = !query
                    || g.title.toLowerCase().includes(query)
                    || g.fullTitle.toLowerCase().includes(query)
                    || g.category.toLowerCase().includes(query)
                    || g.desc.toLowerCase().includes(query);
                return matchCategory && matchQuery;
            });
            if (filtered.length === 0) {
                grid.innerHTML = '';
                renderPagination('galeri-pagination', 0, 1, 'changeGaleriPage');
                empty.classList.remove('hidden');
                return;
            }
            empty.classList.add('hidden');

            const totalPages = Math.ceil(filtered.length / ITEMS_PER_PAGE);
            if (currentGaleriPage > totalPages) currentGaleriPage = 1;
            const start = (currentGaleriPage - 1) * ITEMS_PER_PAGE;
            const pageItems = filtered.slice(start, start + ITEMS_PER_PAGE);

            grid.innerHTML = pageItems.map(g => `
                <article class="gallery-item modern-card group cursor-pointer border border-slate-200 rounded-2xl overflow-hidden bg-white"
                         data-category="${g.category}"
                         data-title="${g.fullTitle}"
                         data-desc="${g.desc}"
                         data-image="${g.image}"
                         onclick="openLightbox(this)">
                    <div class="h-48 relative overflow-hidden bg-emerald-950">
                        <img src="${g.image}"
                             alt="${g.fullTitle}"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                             onerror="this.src='https://placehold.co/800x520/064e3b/ffffff?text=Foto+Galeri'">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/75 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-900/85 border border-amber-400/50 text-[10px] uppercase tracking-wider font-bold text-amber-300 backdrop-blur-sm">${g.category}</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-emerald-950 text-base">${g.title}</h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">${g.shortDesc}</p>
                    </div>
                </article>
            `).join('');

            renderPagination('galeri-pagination', filtered.length, currentGaleriPage, 'changeGaleriPage');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
        renderGaleriGrid();

        // Render 3 Berita Terbaru di Layar Beranda
        function renderHomeBeritaGrid() {
            const homeGrid = document.getElementById('home-berita-grid');
            if (!homeGrid) return;
            const topThree = beritaData.slice(0, 3);
            homeGrid.innerHTML = topThree.map((b, idx) => {
                const badgeClass = b.category === 'Pengumuman'
                    ? 'bg-amber-100 text-amber-800 border-amber-200'
                    : b.category === 'Prestasi'
                        ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                        : 'bg-sky-100 text-sky-800 border-sky-200';
                return `
                    <article onclick="openBeritaModal(${idx})" class="modern-card group cursor-pointer bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
                        <div class="h-44 relative overflow-hidden bg-emerald-950">
                            <img src="${b.image}"
                                 alt="${b.title}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                 onerror="this.src='https://placehold.co/800x480/064e3b/ffffff?text=Foto+Berita'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/60 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border ${badgeClass} shadow-sm">${b.category}</span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="text-[11px] font-semibold text-slate-400 mb-1.5">${b.date} &bull; ${b.author}</span>
                            <h3 class="font-extrabold text-emerald-950 text-base leading-snug mb-2">${b.title}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed flex-1">${b.excerpt}</p>
                            <span class="mt-4 text-xs font-bold text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i></span>
                        </div>
                    </article>
                `;
            }).join('');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
        renderHomeBeritaGrid();

        // SPA Navigation
        const viewHome = document.getElementById('view-home');
        const viewGuru = document.getElementById('view-guru');
        const viewBerita = document.getElementById('view-berita');
        const viewGaleri = document.getElementById('view-galeri');
        const navLinks = document.querySelectorAll('.nav-link');

        function setActiveNav(key) {
            navLinks.forEach(link => {
                link.classList.toggle('active', link.dataset.nav === key);
            });
        }

        function navigateToGuru() {
            viewHome.classList.add('hidden');
            if (viewBerita) viewBerita.classList.add('hidden');
            if (viewGaleri) viewGaleri.classList.add('hidden');
            viewGuru.classList.remove('hidden');
            viewGuru.classList.remove('view-enter');
            void viewGuru.offsetWidth;
            viewGuru.classList.add('view-enter');
            setActiveNav('guru');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            updateParallax();
        }

        function navigateToBerita() {
            viewHome.classList.add('hidden');
            viewGuru.classList.add('hidden');
            if (viewGaleri) viewGaleri.classList.add('hidden');
            if (viewBerita) {
                viewBerita.classList.remove('hidden');
                viewBerita.classList.remove('view-enter');
                void viewBerita.offsetWidth;
                viewBerita.classList.add('view-enter');
            }
            setActiveNav('berita');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            updateParallax();
        }

        function navigateToGaleri() {
            viewHome.classList.add('hidden');
            viewGuru.classList.add('hidden');
            if (viewBerita) viewBerita.classList.add('hidden');
            if (viewGaleri) {
                viewGaleri.classList.remove('hidden');
                viewGaleri.classList.remove('view-enter');
                void viewGaleri.offsetWidth;
                viewGaleri.classList.add('view-enter');
            }
            setActiveNav('galeri');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            updateParallax();
        }

        function navigateToHome(sectionHash) {
            viewGuru.classList.add('hidden');
            if (viewBerita) viewBerita.classList.add('hidden');
            if (viewGaleri) viewGaleri.classList.add('hidden');
            viewHome.classList.remove('hidden');
            viewHome.classList.remove('view-enter');
            void viewHome.offsetWidth;
            viewHome.classList.add('view-enter');
            const key = (sectionHash || '#beranda').replace('#', '');
            setActiveNav(key);
            if (sectionHash && sectionHash !== '#beranda') {
                setTimeout(() => scrollToSection(sectionHash), 60);
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
            updateParallax();
        }

        function scrollToSection(hash) {
            const target = document.querySelector(hash);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // Mobile Drawer: hamburger berubah menjadi X saat menu terbuka
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        function setMobileMenu(open) {
            if (!menuBtn || !mobileMenu) return;
            mobileMenu.classList.toggle('hidden', !open);
            menuBtn.setAttribute('aria-expanded', String(open));
            menuBtn.setAttribute('aria-label', open ? 'Tutup Menu Navigasi' : 'Buka Menu Navigasi');
        }
        function closeMobileMenu() {
            setMobileMenu(false);
        }
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => setMobileMenu(mobileMenu.classList.contains('hidden')));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMobileMenu(); });
            window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => { if (e.matches) closeMobileMenu(); });
        }

        // Multi-Layer Parallax using requestAnimationFrame (respects prefers-reduced-motion)
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const parallaxElements = document.querySelectorAll('[data-parallax-speed]');
        let ticking = false;
        function updateParallax() {
            if (prefersReducedMotion) return;
            const scrollY = window.scrollY;
            parallaxElements.forEach(el => {
                const speed = parseFloat(el.dataset.parallaxSpeed || 0);
                const rect = el.parentElement.getBoundingClientRect();
                const offset = (rect.top + scrollY - scrollY) * speed;
                el.style.transform = `translate3d(0, ${-offset}px, 0)`;
            });
            ticking = false;
        }

        const progressBar = document.getElementById('scroll-progress');
        const header = document.getElementById('main-header');
        const backToTop = document.getElementById('back-to-top');

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updateParallax);
                ticking = true;
            }
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            if (progressBar && docHeight > 0) {
                progressBar.style.width = `${Math.min(100, (scrollTop / docHeight) * 100)}%`;
            }
            if (header) header.classList.toggle('scrolled', scrollTop > 20);
            if (backToTop) {
                if (scrollTop > 350) {
                    backToTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
                } else {
                    backToTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
                }
            }
        }, { passive: true });
        updateParallax();

        // Scroll Reveal Observer
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // Animated Number Counters
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.target, 10);
                const suffix = el.dataset.suffix || '';
                const duration = 1400;
                const startTime = performance.now();
                function step(now) {
                    const p = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = Math.floor(eased * target) + suffix;
                    if (p < 1) requestAnimationFrame(step);
                    else el.textContent = target + suffix;
                }
                requestAnimationFrame(step);
                observer.unobserve(el);
            });
        }, { threshold: 0.5 });
        document.querySelectorAll('.counter').forEach(el => counterObserver.observe(el));

        // Gallery Filter (hanya pada halaman penuh #view-galeri)
        document.querySelectorAll('#view-galeri .gallery-filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                currentGaleriFilter = btn.dataset.filter;
                currentGaleriPage = 1;
                document.querySelectorAll('#view-galeri .gallery-filter-btn').forEach(b => {
                    b.classList.remove('active', 'bg-emerald-900', 'text-white', 'shadow-sm');
                    b.classList.add('bg-slate-100', 'text-slate-700');
                });
                btn.classList.add('active', 'bg-emerald-900', 'text-white', 'shadow-sm');
                btn.classList.remove('bg-slate-100', 'text-slate-700');
                renderGaleriGrid();
            });
        });
        const galeriSearchInput = document.getElementById('galeri-search');
        if (galeriSearchInput) {
            galeriSearchInput.addEventListener('input', e => {
                currentGaleriSearch = e.target.value;
                currentGaleriPage = 1;
                renderGaleriGrid();
            });
        }

        // Modals
        function openPpdbModal() { document.getElementById('ppdb-modal').classList.add('open'); syncBodyScrollLock(); }
        function closePpdbModal() { document.getElementById('ppdb-modal').classList.remove('open'); syncBodyScrollLock(); }
        function submitPpdbForm(e) {
            e.preventDefault();
            document.getElementById('ppdb-form').classList.add('hidden');
            document.getElementById('ppdb-success').classList.remove('hidden');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
        function resetAndClosePpdb() {
            document.getElementById('ppdb-form').reset();
            document.getElementById('ppdb-form').classList.remove('hidden');
            document.getElementById('ppdb-success').classList.add('hidden');
            closePpdbModal();
        }

        function openLightbox(card) {
            document.getElementById('lightbox-title').textContent = card.dataset.title;
            document.getElementById('lightbox-desc').textContent = card.dataset.desc;
            document.getElementById('lightbox-category').textContent = card.dataset.category;
            const imgEl = document.getElementById('lightbox-image');
            if (imgEl) {
                imgEl.src = card.dataset.image || 'https://placehold.co/800x520/064e3b/fbbf24?text=Galeri+Sekolah';
                imgEl.alt = card.dataset.title || 'Foto Galeri';
            }
            document.getElementById('lightbox-modal').classList.add('open');
            syncBodyScrollLock();
        }
        function closeLightbox() { document.getElementById('lightbox-modal').classList.remove('open'); syncBodyScrollLock(); }

        function openGuruModal(idx) {
            const p = staffData[idx];
            if (!p) return;
            document.getElementById('gm-initials').textContent = p.initials;
            document.getElementById('gm-category').textContent = p.category;
            document.getElementById('gm-name').textContent = p.name;
            document.getElementById('gm-role').textContent = p.role;
            document.getElementById('gm-desc').textContent = p.desc;
            document.getElementById('guru-modal').classList.add('open');
            syncBodyScrollLock();
        }
        function closeGuruModal() { document.getElementById('guru-modal').classList.remove('open'); syncBodyScrollLock(); }

        function openBeritaModal(idx) {
            const b = beritaData[idx];
            if (!b) return;
            document.getElementById('bm-category').textContent = b.category;
            document.getElementById('bm-date').textContent = b.date;
            document.getElementById('bm-title').textContent = b.title;
            document.getElementById('bm-content').textContent = b.content;
            document.getElementById('bm-author').textContent = `Dipublikasikan oleh: ${b.author}`;
            const imgEl = document.getElementById('bm-image');
            if (imgEl) {
                imgEl.src = b.image || 'https://placehold.co/900x500/064e3b/fbbf24?text=Berita+Sekolah';
                imgEl.alt = b.title;
            }
            document.getElementById('berita-modal').classList.add('open');
            syncBodyScrollLock();
        }
        function closeBeritaModal() { document.getElementById('berita-modal').classList.remove('open'); syncBodyScrollLock(); }

        // Hero Video Modal
        function openHeroVideoModal() {
            const modal = document.getElementById('hero-video-modal');
            const player = document.getElementById('hero-modal-player');
            if (player && HERO_PROFILE_VIDEO_URL) {
                player.src = HERO_PROFILE_VIDEO_URL;
                player.currentTime = 0;
                player.play().catch(() => {});
            }
            if (modal) modal.classList.add('open');
            syncBodyScrollLock();
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
        function closeHeroVideoModal() {
            const modal = document.getElementById('hero-video-modal');
            const player = document.getElementById('hero-modal-player');
            if (player) player.pause();
            if (modal) modal.classList.remove('open');
            syncBodyScrollLock();
        }

        // Close modals with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closePpdbModal();
                closeLightbox();
                closeGuruModal();
                closeBeritaModal();
                closeHeroVideoModal();
            }
        });

        /* =====================================================================
         * FUNGSI DOWNLOAD TEMPLATE ZIP
         * ===================================================================== */
        async function downloadTemplateZip() {
            const btn = document.getElementById('download-zip-btn');
            const originalHtml = btn ? btn.innerHTML : '';
            try {
                if (typeof JSZip === 'undefined') {
                    throw new Error('Pustaka JSZip belum termuat. Periksa koneksi internet Anda.');
                }
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span>Menyiapkan ZIP...</span>';
                }

                // Ambil seluruh HTML dokumen saat ini secara utuh
                const fullHtml = '<!DOCTYPE html>\n' + document.documentElement.outerHTML;

                const zip = new JSZip();
                zip.file('index.html', fullHtml);
                zip.file(
                    'README.txt',
                    'Template Website SMP Islam Kalipare\n\nCara menggunakan:\n1. Ekstrak file ZIP ini.\n2. Buka file index.html menggunakan browser.\n3. Untuk mengedit teks, gambar, atau tautan sosial media, buka index.html dengan teks editor (VS Code, Notepad++, dll).\n'
                );

                const blob = await zip.generateAsync({ type: 'blob' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'template-smp-islam-kalipare.zip';
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            } catch (err) {
                console.error('Gagal membuat ZIP:', err);
                if (btn) {
                    btn.innerHTML = '<span>Gagal Mengunduh</span>';
                    setTimeout(() => {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }, 2000);
                    return;
                }
            }
            if (btn) {
                btn.innerHTML = '<span>Berhasil!</span>';
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }, 1500);
            }
        }

        /* =====================================================================
         * FUNGSI DOWNLOAD TEMA WORDPRESS (.ZIP SIAP UPLOAD)
         * ===================================================================== */
        async function downloadWordPressTheme() {
            const btn = document.getElementById('download-wp-btn');
            const originalHtml = btn ? btn.innerHTML : '';
            try {
                if (typeof JSZip === 'undefined') {
                    throw new Error('Pustaka JSZip belum termuat. Periksa koneksi internet Anda.');
                }
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span>Menyiapkan Tema WP...</span>';
                }

                // Ambil CSS kustom dari tag <style> pertama
                const styleTag = document.querySelector('head style');
                const customCss = styleTag ? styleTag.textContent.trim() : '';

                // 1. style.css (Wajib untuk mengenali tema di WordPress)
                const wpStyleCss = `/*
Theme Name: SMP Islam Kalipare
Theme URI: https://smpislamkalipare.sch.id
Author: SMP Islam Kalipare
Author URI: https://smpislamkalipare.sch.id
Description: Tema WordPress responsif untuk SMP Islam Kalipare, Kabupaten Malang (berbasis Tailwind CSS, Lucide Icons, dan GSAP).
Version: 1.0.0
Requires at least: 6.0
Requires PHP: 7.4
Text Domain: smp-islam-kalipare
*/

${customCss}
`;

                // 2. functions.php (Registrasi aset & dukungan tema WordPress)
                const wpFunctionsPhp = `<${'?php'}
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function smp_islam_kalipare_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'smp_islam_kalipare_setup' );

function smp_islam_kalipare_scripts() {
    wp_enqueue_style( 'google-fonts-inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), null );
    wp_enqueue_style( 'smp-kalipare-style', get_stylesheet_uri(), array(), '1.0.0' );

    wp_enqueue_script( 'tailwindcss-cdn', 'https://cdn.tailwindcss.com', array(), null, false );
    wp_enqueue_script( 'lucide-icons', 'https://unpkg.com/lucide@latest', array(), null, false );
    wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', false );
    wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'gsap' ), '3.12.5', false );
}
add_action( 'wp_enqueue_scripts', 'smp_islam_kalipare_scripts' );
`;

                // 3. header.php
                const wpHeaderPhp = `<!DOCTYPE html>
<html <${'?php'} language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<${'?php'} bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <${'?php'} wp_head(); ?>
</head>
<body <${'?php'} body_class( 'bg-slate-50 text-slate-800 antialiased overflow-x-hidden' ); ?>>
<${'?php'} wp_body_open(); ?>
`;

                // 4. footer.php
                const wpFooterPhp = `<${'?php'} wp_footer(); ?>
</body>
</html>
`;

                // 5. Bersihkan tombol download sementara dari body agar tidak tampil di website WP asli
                const bodyClone = document.body.cloneNode(true);
                const dlZipBtn = bodyClone.querySelector('#download-zip-btn');
                const dlWpBtn = bodyClone.querySelector('#download-wp-btn');
                if (dlZipBtn) dlZipBtn.remove();
                if (dlWpBtn) dlWpBtn.remove();

                const wpIndexPhp = `<${'?php'} get_header(); ?>\n\n${bodyClone.innerHTML}\n\n<${'?php'} get_footer(); ?>\n`;

                // 6. Panduan Instalasi
                const readmeWp = `Panduan Pemasangan Tema WordPress - SMP Islam Kalipare
=====================================================
1. Login ke Dashboard WordPress Anda (domainanda.com/wp-admin).
2. Buka menu Appearance (Tampilan) -> Themes (Tema).
3. Klik tombol "Add New" (Tambah Baru) -> "Upload Theme" (Unggah Tema).
4. Pilih file "smp-islam-kalipare-wp-theme.zip" ini lalu klik "Install Now".
5. Setelah selesai, klik "Activate" (Aktifkan).

Catatan:
- Semua halaman (Beranda, Guru & Karyawan, Berita, Galeri) dan animasi langsung aktif.
- Untuk mengubah teks, foto, atau tautan sosial media, Anda dapat mengedit file index.php melalui Appearance -> Theme File Editor atau langsung di kode sumber tema.
`;

                // Masukkan semua file ke dalam folder tema agar kompatibel dengan WordPress
                const zip = new JSZip();
                const folder = zip.folder('smp-islam-kalipare');
                folder.file('style.css', wpStyleCss);
                folder.file('functions.php', wpFunctionsPhp);
                folder.file('header.php', wpHeaderPhp);
                folder.file('footer.php', wpFooterPhp);
                folder.file('index.php', wpIndexPhp);
                folder.file('README-WORDPRESS.txt', readmeWp);

                const blob = await zip.generateAsync({ type: 'blob' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'smp-islam-kalipare-wp-theme.zip';
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            } catch (err) {
                console.error('Gagal membuat Tema WordPress:', err);
                if (btn) {
                    btn.innerHTML = '<span>Gagal Mengunduh</span>';
                    setTimeout(() => {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                        if (typeof lucide !== 'undefined') lucide.createIcons();
                    }, 2000);
                    return;
                }
            }
            if (btn) {
                btn.innerHTML = '<span>Berhasil!</span>';
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }, 1500);
            }
        }

        /* =====================================================================
         * EFEK WAVE (RIPPLE) UNTUK SEMUA TOMBOL
         * ===================================================================== */
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('button, a.btn-shimmer, a.magnetic-btn');
            if (!btn || btn.disabled) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            btn.classList.add('wave-btn');
            const rect = btn.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const ripple = document.createElement('span');
            ripple.className = 'wave-ripple';
            ripple.style.width = `${size}px`;
            ripple.style.height = `${size}px`;
            ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${e.clientY - rect.top - size / 2}px`;

            btn.appendChild(ripple);
            ripple.addEventListener('animationend', () => ripple.remove());
        });

        /* =====================================================================
         * INTEGRASI GSAP + SCROLLTRIGGER
         * ===================================================================== */
        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined' && !prefersReducedMotion) {
            gsap.registerPlugin(ScrollTrigger);

            // Hero entrance animation
            gsap.from('#beranda h1, #beranda p, #beranda .flex.flex-wrap', {
                y: 30,
                opacity: 0,
                duration: 0.9,
                stagger: 0.12,
                ease: 'power3.out',
                clearProps: 'transform,opacity'
            });

            // Smooth GSAP ScrollTrigger Parallax for data-parallax-speed layers
            document.querySelectorAll('[data-parallax-speed]').forEach(el => {
                const speed = parseFloat(el.dataset.parallaxSpeed || 0);
                gsap.to(el, {
                    y: () => speed * 140,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: el.parentElement,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: true
                    }
                });
            });

            // Staggered card reveal for Akademik, Galeri, & Sejarah
            ['#akademik .grid', '#galeri #gallery-grid'].forEach(selector => {
                const container = document.querySelector(selector);
                if (!container) return;
                gsap.from(container.children, {
                    y: 36,
                    opacity: 0,
                    duration: 0.75,
                    stagger: 0.1,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: container,
                        start: 'top 82%',
                        once: true
                    }
                });
            });

            // Timeline Sejarah Motion Reveal
            gsap.utils.toArray('#sejarah .space-y-10 > div').forEach((item, i) => {
                gsap.from(item, {
                    x: i % 2 === 0 ? -40 : 40,
                    opacity: 0,
                    duration: 0.8,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: item,
                        start: 'top 85%',
                        once: true
                    }
                });
            });

            // 3D Tilt Motion on Cards (Desktop Pointer)
            const isFinePointer = window.matchMedia('(pointer: fine)').matches;
            if (isFinePointer) {
                document.querySelectorAll('#akademik .modern-card, #galeri .modern-card, #profil .modern-card').forEach(card => {
                    card.classList.add('motion-tilt');
                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const x = (e.clientX - rect.left) / rect.width - 0.5;
                        const y = (e.clientY - rect.top) / rect.height - 0.5;
                        card.style.transform = `perspective(800px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg) translateY(-6px)`;
                    });
                    card.addEventListener('mouseleave', () => {
                        card.style.transform = '';
                    });
                });

                // Magnetic Motion on Hero CTA Buttons
                document.querySelectorAll('#beranda button, #beranda a').forEach(btn => {
                    btn.classList.add('magnetic-btn');
                    btn.addEventListener('mousemove', (e) => {
                        const rect = btn.getBoundingClientRect();
                        const x = (e.clientX - rect.left - rect.width / 2) * 0.12;
                        const y = (e.clientY - rect.top - rect.height / 2) * 0.12;
                        btn.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0)`;
                    });
                    btn.addEventListener('mouseleave', () => {
                        btn.style.transform = '';
                    });
                });
            }
        }
    </script>



<?php get_footer(); ?>
