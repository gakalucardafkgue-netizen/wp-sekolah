<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SMP_KALIPARE_VERSION', '1.8.0' );

function smp_islam_kalipare_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 240,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
}
add_action( 'after_setup_theme', 'smp_islam_kalipare_setup' );

/**
 * Membaca file milik tema. Mengembalikan isi file, atau false jika tidak bisa dibaca.
 */
function smp_islam_kalipare_read_asset( $path ) {
    if ( ! is_readable( $path ) ) {
        return false;
    }
    $content = file_get_contents( $path );
    return ( false === $content || '' === trim( $content ) ) ? false : $content;
}

function smp_islam_kalipare_scripts() {
    wp_enqueue_style( 'google-fonts-inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), null );

    /*
     * style.css dan hover-fx.js dicetak langsung (inline) ke dalam halaman.
     * Dengan begitu tampilan dan animasi tetap jalan walau server tidak bisa
     * menyajikan file statis di folder tema (kasus umum di Docker / wp-env,
     * aturan rewrite, atau plugin cache). Jika file tidak terbaca, otomatis
     * kembali memakai <link> / <script src> biasa.
     */
    $css = smp_islam_kalipare_read_asset( get_stylesheet_directory() . '/style.css' );
    if ( $css ) {
        wp_register_style( 'smp-kalipare-style', false, array(), SMP_KALIPARE_VERSION );
        wp_enqueue_style( 'smp-kalipare-style' );
        wp_add_inline_style( 'smp-kalipare-style', $css );
    } else {
        wp_enqueue_style( 'smp-kalipare-style', get_stylesheet_uri(), array(), SMP_KALIPARE_VERSION );
    }

    wp_enqueue_script( 'tailwindcss-cdn', 'https://cdn.tailwindcss.com', array(), null, false );
    wp_enqueue_script( 'lucide-icons', 'https://unpkg.com/lucide@latest', array(), null, false );
    wp_enqueue_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', false );
    wp_enqueue_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'gsap' ), '3.12.5', false );

    // Paket animasi hover (sorotan kartu, tilt, efek magnetik, parallax hero).
    $js = smp_islam_kalipare_read_asset( get_template_directory() . '/hover-fx.js' );
    if ( $js ) {
        wp_register_script( 'smp-kalipare-hover-fx', false, array(), SMP_KALIPARE_VERSION, true );
        wp_enqueue_script( 'smp-kalipare-hover-fx' );
        wp_add_inline_script( 'smp-kalipare-hover-fx', $js );
    } else {
        wp_enqueue_script( 'smp-kalipare-hover-fx', get_template_directory_uri() . '/hover-fx.js', array(), SMP_KALIPARE_VERSION, true );
    }
}
add_action( 'wp_enqueue_scripts', 'smp_islam_kalipare_scripts' );

/**
 * Pengaturan Header untuk menu WP Admin.
 */
function smp_islam_kalipare_header_defaults() {
    return array(
        'address'           => 'Jl. Raya Kalipare No. 45, Kab. Malang, Jawa Timur',
        'address_icon'      => 'map-pin',
        'phone'             => '(0341) 395-821',
        'phone_icon'        => 'phone',
        'status'            => 'NPSN: 20517489 • Terakreditasi A',
        'status_icon'       => 'shield-check',
        'brand_name'        => 'SMP ISLAM KALIPARE',
        'brand_subtitle'    => 'Kabupaten Malang • Jawa Timur',
        'logo_id'           => 0,
        'logo_size'         => 48,
    );
}

function smp_islam_kalipare_header_options() {
    return wp_parse_args(
        get_option( 'smp_kalipare_header_options', array() ),
        smp_islam_kalipare_header_defaults()
    );
}

function smp_islam_kalipare_sanitize_header_options( $input ) {
    if ( ! is_array( $input ) ) {
        add_settings_error(
            'smp_kalipare_header_options',
            'invalid_header_options',
            'Data yang dikirim tidak valid.',
            'error'
        );
        return smp_islam_kalipare_header_options();
    }

    foreach ( $input as $value ) {
        if ( ! is_scalar( $value ) ) {
            add_settings_error(
                'smp_kalipare_header_options',
                'invalid_header_field',
                'Pastikan setiap kolom berisi nilai yang valid.',
                'error'
            );
            return smp_islam_kalipare_header_options();
        }
    }

    $address_icon = isset( $input['address_icon'] ) ? sanitize_text_field( $input['address_icon'] ) : '';
    $phone_icon   = isset( $input['phone_icon'] ) ? sanitize_text_field( $input['phone_icon'] ) : '';
    $status_icon  = isset( $input['status_icon'] ) ? sanitize_text_field( $input['status_icon'] ) : '';

    $logo_size = isset( $input['logo_size'] ) ? absint( $input['logo_size'] ) : 48;
    $logo_size = max( 24, min( 96, $logo_size ) );

    return array(
        'address'           => isset( $input['address'] ) ? sanitize_text_field( $input['address'] ) : '',
        'address_icon'      => $address_icon,
        'phone'             => isset( $input['phone'] ) ? sanitize_text_field( $input['phone'] ) : '',
        'phone_icon'        => $phone_icon,
        'status'            => isset( $input['status'] ) ? sanitize_text_field( $input['status'] ) : '',
        'status_icon'       => $status_icon,
        'brand_name'        => isset( $input['brand_name'] ) ? sanitize_text_field( $input['brand_name'] ) : '',
        'brand_subtitle'    => isset( $input['brand_subtitle'] ) ? sanitize_text_field( $input['brand_subtitle'] ) : '',
        'logo_id'           => isset( $input['logo_id'] ) ? absint( $input['logo_id'] ) : 0,
        'logo_size'         => $logo_size,
    );
}

function smp_islam_kalipare_register_header_settings() {
    register_setting(
        'smp_kalipare_header',
        'smp_kalipare_header_options',
        'smp_islam_kalipare_sanitize_header_options'
    );
}
add_action( 'admin_init', 'smp_islam_kalipare_register_header_settings' );

function smp_islam_kalipare_header_admin_menu() {
    add_menu_page(
        'Edit Header',
        'Edit Header',
        'manage_options',
        'smp-edit-header',
        'smp_islam_kalipare_header_admin_page',
        'dashicons-admin-appearance',
        59
    );
}
add_action( 'admin_menu', 'smp_islam_kalipare_header_admin_menu' );

function smp_islam_kalipare_header_admin_assets( $hook ) {
    if ( 'toplevel_page_smp-edit-header' !== $hook ) {
        return;
    }

    wp_enqueue_media();
    wp_register_script( 'smp-header-admin-lucide', 'https://unpkg.com/lucide@latest', array(), null, true );
    wp_enqueue_script( 'smp-header-admin-lucide' );

    wp_add_inline_style(
        'common',
        '
        .smp-icon-input-row{display:flex;align-items:center;gap:8px;margin:0}
        .smp-icon-picker-trigger{width:40px;height:40px;flex:0 0 40px;border:1px solid #8c8f94;border-radius:6px;background:#fff;display:inline-flex;align-items:center;justify-content:center;padding:0;cursor:pointer;color:#1d2327}
        .smp-icon-picker-trigger:hover,.smp-icon-picker-trigger:focus{border-color:#2271b1;color:#2271b1;box-shadow:0 0 0 1px #2271b1}
        .smp-icon-preview{width:100%;height:100%;display:inline-flex;align-items:center;justify-content:center}
        .smp-icon-preview svg{width:20px;height:20px}
        .smp-icon-library{max-width:760px;margin-top:14px;border:1px solid #c3c4c7;border-radius:8px;background:#fff;padding:14px}
        .smp-icon-library-search{width:100%;max-width:none;margin-bottom:12px}
        .smp-icon-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(82px,1fr));gap:8px;max-height:360px;overflow:auto;padding:2px}
        .smp-icon-choice{min-height:72px;border:1px solid #dcdcde;border-radius:7px;background:#f6f7f7;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:7px;padding:8px 4px;cursor:pointer;color:#1d2327}
        .smp-icon-choice:hover,.smp-icon-choice.is-active{border-color:#2271b1;background:#f0f6fc;box-shadow:0 0 0 1px #2271b1}
        .smp-icon-choice svg{width:22px;height:22px}
        .smp-icon-choice span{font-size:10px;line-height:1.2;text-align:center;word-break:break-word}
        .smp-header-page-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;max-width:1500px;min-height:64px}
        .smp-header-page-heading h1{margin:0}
        .smp-header-save-notice{position:static;flex:0 1 520px;width:auto;margin:0}
        .smp-header-editor-layout{display:grid;grid-template-columns:minmax(0,1fr);gap:24px;align-items:start;max-width:1500px}
        .smp-header-editor-layout.has-sidebar{grid-template-columns:minmax(0,1.35fr) minmax(320px,.9fr)}
        .smp-header-page-title,.smp-header-page-description{color:#1d2327}
        .smp-header-fields{min-width:0}
        .smp-header-sidebar{min-width:0}
        .smp-header-live-preview{box-sizing:border-box;width:100%;padding:16px;border:1px solid #c3c4c7;border-radius:8px;background:#fff}
        .smp-header-live-preview h2{margin:0 0 12px;color:#1d2327;font-size:16px}
        .smp-header-preview-frame{overflow:hidden;border:1px solid #dcdcde;border-radius:6px;background:#fff}
        .smp-header-preview-topbar{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:8px 12px;background:#064e3b;color:#ecfdf5;font-size:9px}
        .smp-header-preview-info{display:flex;align-items:center;gap:10px;min-width:0}
        .smp-header-preview-item{display:flex;align-items:center;gap:4px;min-width:0}
        .smp-header-preview-item span:last-child{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .smp-header-preview-item svg{width:12px;height:12px;flex:0 0 12px;color:#fbbf24}
        .smp-header-preview-status{color:#fcd34d;white-space:nowrap}
        .smp-header-preview-status svg{width:12px;height:12px;margin-right:4px;vertical-align:middle}
        .smp-header-preview-nav{display:flex;align-items:center;gap:12px;padding:12px 14px;background:#fff;color:#334155}
        .smp-header-preview-logo{display:flex;flex:0 0 auto;align-items:center;justify-content:center;overflow:hidden;border:2px solid #fbbf24;border-radius:10px;background:#fff;padding:3px}
        .smp-header-preview-logo img{width:100%;height:100%;object-fit:contain}
        .smp-header-preview-logo svg{width:100%;height:100%;color:#064e3b}
        .smp-header-preview-brand{min-width:0;flex:1}
        .smp-header-preview-brand strong{display:block;overflow:hidden;color:#064e3b;font-size:11px;line-height:1.2;text-overflow:ellipsis;white-space:nowrap}
        .smp-header-preview-brand small{display:block;overflow:hidden;margin-top:3px;color:#b45309;font-size:8px;text-overflow:ellipsis;white-space:nowrap}
        .smp-header-preview-links{display:flex;gap:10px;color:#475569;font-size:9px;white-space:nowrap}
        .smp-header-preview-caption{margin:10px 0 0;color:#646970;font-size:11px}
        .smp-header-toolbar{margin:14px 0}
        .smp-header-fields .form-table th{width:170px}
        .smp-header-fields .form-table td{min-width:0}
        .smp-header-edit-row{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
        .smp-header-edit-row>.regular-text{flex:1 1 190px;min-width:160px}
        .smp-icon-input-row{flex:0 1 auto;min-width:0}
        .smp-icon-input-row .smp-lucide-input{display:none}
        .smp-icon-library{box-sizing:border-box;width:100%;margin-top:0;border:1px solid #c3c4c7;border-radius:8px;background:#fff;padding:14px}
        @media screen and (max-width:1100px){.smp-header-editor-layout.has-sidebar{grid-template-columns:minmax(0,1fr)}}
        @media screen and (max-width:782px){.smp-header-save-notice{flex:1 1 auto;min-width:0}.smp-header-edit-row{align-items:flex-start;flex-direction:column}.smp-icon-input-row{flex-wrap:wrap}}
        '
    );

    wp_add_inline_script(
        'smp-header-admin-lucide',
        "document.addEventListener('DOMContentLoaded', function () {
            function toKebab(value) {
                return value.replace(/([a-z0-9])([A-Z])/g, '$1-$2').replace(/([A-Z])([A-Z][a-z])/g, '$1-$2').toLowerCase();
            }

            function toPascal(value) {
                return value.split(/[-_\\s]+/).map(function (part) {
                    return part.charAt(0).toUpperCase() + part.slice(1);
                }).join('');
            }

            function createIconSvg(name) {
                if (!window.lucide || !window.lucide.icons) return null;
                var iconNode = window.lucide.icons[toPascal(name)];
                if (!iconNode) return null;

                var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                var attrs = {
                    xmlns: 'http://www.w3.org/2000/svg',
                    width: '24',
                    height: '24',
                    viewBox: '0 0 24 24',
                    fill: 'none',
                    stroke: 'currentColor',
                    'stroke-width': '2',
                    'stroke-linecap': 'round',
                    'stroke-linejoin': 'round',
                    'aria-hidden': 'true',
                    class: 'lucide lucide-' + name
                };
                Object.keys(attrs).forEach(function (key) { svg.setAttribute(key, attrs[key]); });

                function appendNode(parent, node) {
                    var element = document.createElementNS('http://www.w3.org/2000/svg', node[0]);
                    Object.keys(node[1] || {}).forEach(function (key) {
                        element.setAttribute(key, node[1][key]);
                    });
                    (node[2] || []).forEach(function (child) { appendNode(element, child); });
                    parent.appendChild(element);
                }

                iconNode.forEach(function (node) { appendNode(svg, node); });
                return svg;
            }

            var names = [];
            if (window.lucide && window.lucide.icons) {
                names = Object.keys(window.lucide.icons).map(toKebab).filter(function (name, index, all) {
                    return name && all.indexOf(name) === index;
                }).sort();
            }

            var datalist = document.getElementById('lucide-icon-library');
            if (datalist) {
                datalist.innerHTML = names.map(function (name) {
                    return '<option value=\"' + name.replace(/\"/g, '&quot;') + '\"></option>';
                }).join('');
            }

            var activeField = null;
            var editorLayout = document.getElementById('smp-header-editor-layout');
            var sidebar = document.getElementById('smp-header-sidebar');
            var desktopPreview = document.getElementById('smp-desktop-preview');
            var grid = document.getElementById('smp-icon-grid');
            var search = document.getElementById('smp-icon-search');
            var library = document.querySelector('.smp-icon-library');
            var previewToggle = document.getElementById('smp-toggle-desktop-preview');

            function closeSidebar() {
                if (sidebar) sidebar.hidden = true;
                if (editorLayout) editorLayout.classList.remove('has-sidebar');
                if (previewToggle) previewToggle.setAttribute('aria-expanded', 'false');
            }

            function showSidebar(panel) {
                if (!sidebar || !editorLayout) return;
                sidebar.hidden = false;
                editorLayout.classList.add('has-sidebar');
                if (desktopPreview) desktopPreview.hidden = panel !== 'preview';
                if (library) library.hidden = panel !== 'icons';
                if (previewToggle) previewToggle.setAttribute('aria-expanded', panel === 'preview' ? 'true' : 'false');
            }

            function updateLivePreview() {
                var previewFields = [
                    ['smp-address', 'smp-preview-address'],
                    ['smp-phone', 'smp-preview-phone'],
                    ['smp-status', 'smp-preview-status'],
                    ['smp-brand-name', 'smp-preview-brand-name'],
                    ['smp-brand-subtitle', 'smp-preview-brand-subtitle']
                ];
                previewFields.forEach(function (pair) {
                    var input = document.getElementById(pair[0]);
                    var output = document.getElementById(pair[1]);
                    if (input && output) output.textContent = input.value;
                });

                [
                    ['smp-address-icon', 'smp-preview-address-icon'],
                    ['smp-phone-icon', 'smp-preview-phone-icon'],
                    ['smp-status-icon', 'smp-preview-status-icon']
                ].forEach(function (pair) {
                    var input = document.getElementById(pair[0]);
                    var output = document.getElementById(pair[1]);
                    if (!input || !output) return;
                    output.innerHTML = '';
                    var svg = createIconSvg(input.value.trim());
                    if (svg) output.appendChild(svg);
                });

                var sizeInput = document.getElementById('smp-logo-size');
                var logoFrame = document.getElementById('smp-preview-logo-frame');
                if (sizeInput && logoFrame) {
                    logoFrame.style.width = sizeInput.value + 'px';
                    logoFrame.style.height = sizeInput.value + 'px';
                }

                var logoInput = document.getElementById('smp-logo-id');
                var logoPreview = document.getElementById('smp-logo-preview');
                var previewLogo = document.getElementById('smp-preview-logo');
                var fallbackLogo = document.getElementById('smp-preview-logo-fallback');
                if (logoInput && logoPreview && previewLogo && fallbackLogo) {
                    var logoUrl = logoInput.value ? logoPreview.getAttribute('src') : logoPreview.dataset.defaultSrc;
                    if (logoUrl) {
                        previewLogo.src = logoUrl;
                        previewLogo.hidden = false;
                        fallbackLogo.hidden = true;
                    } else {
                        previewLogo.removeAttribute('src');
                        previewLogo.hidden = true;
                        fallbackLogo.hidden = false;
                        fallbackLogo.innerHTML = '';
                        var fallbackSvg = createIconSvg('school');
                        if (fallbackSvg) fallbackLogo.appendChild(fallbackSvg);
                    }
                }
            }

            function refreshPreview(input) {
                var preview = document.querySelector('[data-preview-for=\"' + input.id + '\"]');
                if (!preview) return;
                var name = input.value.trim() || 'circle';
                preview.innerHTML = '';
                var svg = createIconSvg(name);
                if (svg) preview.appendChild(svg);
            }

            function renderIcons(filter) {
                if (!grid) return;
                var query = (filter || '').trim().toLowerCase();
                var filtered = names.filter(function (name) { return !query || name.indexOf(query) !== -1; });
                grid.innerHTML = '';
                filtered.forEach(function (name) {
                    var button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'smp-icon-choice';
                    button.dataset.iconName = name;
                    var svg = createIconSvg(name);
                    if (svg) button.appendChild(svg);
                    var label = document.createElement('span');
                    label.textContent = name;
                    button.appendChild(label);
                    button.addEventListener('click', function () {
                        if (!activeField) return;
                        activeField.value = name;
                        refreshPreview(activeField);
                        updateLivePreview();
                        closeSidebar();
                    });
                    grid.appendChild(button);
                });
                document.querySelectorAll('.smp-lucide-input').forEach(function (input) {
                    refreshPreview(input);
                });
                var count = document.getElementById('smp-icon-count');
                if (count) count.textContent = filtered.length + ' icon tersedia';
            }

            document.querySelectorAll('.smp-lucide-input').forEach(function (input) {
                input.addEventListener('input', function () {
                    refreshPreview(input);
                    updateLivePreview();
                });
            });

            document.querySelectorAll('[data-icon-field]').forEach(function (button) {
                button.addEventListener('click', function () {
                    activeField = document.getElementById(button.dataset.iconField);
                    showSidebar('icons');
                    if (library) library.scrollIntoView({behavior: 'smooth', block: 'nearest'});
                    if (search) search.focus({preventScroll: true});
                });
            });

            if (previewToggle) {
                previewToggle.addEventListener('click', function () {
                    var isOpen = sidebar && !sidebar.hidden && desktopPreview && !desktopPreview.hidden;
                    if (isOpen) {
                        closeSidebar();
                    } else {
                        showSidebar('preview');
                        updateLivePreview();
                    }
                });
            }

            document.querySelectorAll('#smp-address, #smp-phone, #smp-status, #smp-brand-name, #smp-brand-subtitle, #smp-logo-size').forEach(function (input) {
                input.addEventListener('input', updateLivePreview);
            });

            document.addEventListener('smp-header-logo-changed', updateLivePreview);

            document.addEventListener('click', function (event) {
                var target = event.target;
                if (!library || library.hidden || !(target instanceof Element)) return;
                if (!library.contains(target) && !target.closest('[data-icon-field]')) {
                    closeSidebar();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeSidebar();
                }
            });

            if (search) search.addEventListener('input', function () { renderIcons(search.value); });
            renderIcons('');
            updateLivePreview();
        });"
    );
}
add_action( 'admin_enqueue_scripts', 'smp_islam_kalipare_header_admin_assets' );

function smp_islam_kalipare_header_admin_notices() {
    $page = isset( $_GET['page'] ) && is_scalar( $_GET['page'] )
        ? sanitize_key( wp_unslash( $_GET['page'] ) )
        : '';
    if ( 'smp-edit-header' !== $page ) {
        return;
    }

    $GLOBALS['smp_islam_kalipare_header_notice'] = '';
    $errors = get_settings_errors( 'smp_kalipare_header_options' );
    foreach ( $errors as $error ) {
        if ( 'error' === $error['type'] ) {
            $GLOBALS['smp_islam_kalipare_header_notice'] = '<div class="notice notice-error is-dismissible smp-header-save-notice" role="alert"><p>Gagal merubah header.</p></div>';
            return;
        }
    }

    $settings_updated = isset( $_GET['settings-updated'] ) && is_scalar( $_GET['settings-updated'] )
        ? sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) )
        : '';
    if ( in_array( $settings_updated, array( 'true', '1' ), true ) ) {
        $GLOBALS['smp_islam_kalipare_header_notice'] = '<div class="notice notice-success is-dismissible smp-header-save-notice" role="status"><p>Berhasil merubah header.</p></div>';
    }
}
add_action( 'admin_notices', 'smp_islam_kalipare_header_admin_notices' );

function smp_islam_kalipare_header_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $options   = smp_islam_kalipare_header_options();
    $logo_url  = $options['logo_id'] ? wp_get_attachment_image_url( $options['logo_id'], 'thumbnail' ) : '';
    $preview_logo_url = $logo_url ? $logo_url : ( has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : '' );
    ?>
    <div class="wrap">
        <div class="smp-header-page-heading">
            <h1 class="smp-header-page-title">Edit Header</h1>
        <?php
        if ( ! empty( $GLOBALS['smp_islam_kalipare_header_notice'] ) ) {
            echo wp_kses_post( $GLOBALS['smp_islam_kalipare_header_notice'] );
        }
        ?>
        </div>
        <p class="description smp-header-page-description">Atur informasi, ikon, dan logo yang tampil pada header website.</p>

        <form method="post" action="options.php">
            <?php settings_fields( 'smp_kalipare_header' ); ?>

            <div class="smp-header-toolbar">
                <button type="button" class="button" id="smp-toggle-desktop-preview" aria-expanded="false" aria-controls="smp-desktop-preview">Pratinjau Desktop</button>
            </div>

            <div class="smp-header-editor-layout" id="smp-header-editor-layout">
            <div class="smp-header-fields">
            <table class="form-table" role="presentation">
                <tbody>
                    <tr>
                        <th scope="row"><label for="smp-address">Alamat Sekolah</label></th>
                        <td>
                            <div class="smp-header-edit-row">
                            <input type="text" id="smp-address" name="smp_kalipare_header_options[address]" class="regular-text" value="<?php echo esc_attr( $options['address'] ); ?>">
                            <p class="smp-icon-input-row">
                                <input type="hidden" id="smp-address-icon" class="smp-lucide-input" name="smp_kalipare_header_options[address_icon]" value="<?php echo esc_attr( $options['address_icon'] ); ?>">
                                <button type="button" class="smp-icon-picker-trigger" data-icon-field="smp-address-icon" aria-label="Pilih icon alamat" title="Pilih icon alamat">
                                    <span class="smp-icon-preview" data-preview-for="smp-address-icon"></span>
                                </button>
                            </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="smp-phone">Nomor Telepon</label></th>
                        <td>
                            <div class="smp-header-edit-row">
                            <input type="text" id="smp-phone" name="smp_kalipare_header_options[phone]" class="regular-text" value="<?php echo esc_attr( $options['phone'] ); ?>">
                            <p class="smp-icon-input-row">
                                <input type="hidden" id="smp-phone-icon" class="smp-lucide-input" name="smp_kalipare_header_options[phone_icon]" value="<?php echo esc_attr( $options['phone_icon'] ); ?>">
                                <button type="button" class="smp-icon-picker-trigger" data-icon-field="smp-phone-icon" aria-label="Pilih icon telepon" title="Pilih icon telepon">
                                    <span class="smp-icon-preview" data-preview-for="smp-phone-icon"></span>
                                </button>
                            </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="smp-status">NPSN &amp; Akreditasi</label></th>
                        <td>
                            <div class="smp-header-edit-row">
                            <input type="text" id="smp-status" name="smp_kalipare_header_options[status]" class="regular-text" value="<?php echo esc_attr( $options['status'] ); ?>">
                            <p class="smp-icon-input-row">
                                <input type="hidden" id="smp-status-icon" class="smp-lucide-input" name="smp_kalipare_header_options[status_icon]" value="<?php echo esc_attr( $options['status_icon'] ); ?>">
                                <button type="button" class="smp-icon-picker-trigger" data-icon-field="smp-status-icon" aria-label="Pilih icon NPSN dan akreditasi" title="Pilih icon NPSN dan akreditasi">
                                    <span class="smp-icon-preview" data-preview-for="smp-status-icon"></span>
                                </button>
                            </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="smp-brand-name">Nama di Sebelah Logo</label></th>
                        <td>
                            <input type="text" id="smp-brand-name" name="smp_kalipare_header_options[brand_name]" class="regular-text" value="<?php echo esc_attr( $options['brand_name'] ); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="smp-brand-subtitle">Subjudul di Sebelah Logo</label></th>
                        <td>
                            <input type="text" id="smp-brand-subtitle" name="smp_kalipare_header_options[brand_subtitle]" class="regular-text" value="<?php echo esc_attr( $options['brand_subtitle'] ); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Logo Website</th>
                        <td>
                            <div style="width:96px;height:96px;border:1px solid #c3c4c7;border-radius:8px;background:#fff;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:10px;">
                                <img id="smp-logo-preview" src="<?php echo esc_url( $logo_url ); ?>" data-default-src="<?php echo esc_url( $preview_logo_url ); ?>" alt="Pratinjau logo" style="<?php echo $logo_url ? 'width:100%;height:100%;object-fit:contain;' : 'display:none;'; ?>">
                            </div>
                            <input type="hidden" id="smp-logo-id" name="smp_kalipare_header_options[logo_id]" value="<?php echo esc_attr( $options['logo_id'] ); ?>">
                            <button type="button" class="button" id="smp-upload-logo">Pilih / Ganti Logo</button>
                            <button type="button" class="button" id="smp-remove-logo" <?php echo $logo_url ? '' : 'style="display:none;"'; ?>>Hapus Logo</button>
                            <p class="description">Gambar akan dipotong proporsional dan diperkecil otomatis sesuai ukuran header.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="smp-logo-size">Ukuran Logo Header</label></th>
                        <td>
                            <input type="range" id="smp-logo-size" name="smp_kalipare_header_options[logo_size]" min="24" max="96" value="<?php echo esc_attr( $options['logo_size'] ); ?>" oninput="document.getElementById('smp-logo-size-value').textContent=this.value+'px'">
                            <strong id="smp-logo-size-value"><?php echo esc_html( $options['logo_size'] ); ?>px</strong>
                        </td>
                    </tr>
                </tbody>
            </table>

            <datalist id="lucide-icon-library"></datalist>
            </div>

            <div class="smp-header-sidebar" id="smp-header-sidebar" hidden>
                <section class="smp-header-live-preview" id="smp-desktop-preview" hidden>
                    <h2>Pratinjau Desktop</h2>
                    <div class="smp-header-preview-frame">
                        <div class="smp-header-preview-topbar">
                            <div class="smp-header-preview-info">
                                <span class="smp-header-preview-item">
                                    <span id="smp-preview-address-icon"></span>
                                    <span id="smp-preview-address"><?php echo esc_html( $options['address'] ); ?></span>
                                </span>
                                <span class="smp-header-preview-item">
                                    <span id="smp-preview-phone-icon"></span>
                                    <span id="smp-preview-phone"><?php echo esc_html( $options['phone'] ); ?></span>
                                </span>
                            </div>
                            <span class="smp-header-preview-item smp-header-preview-status">
                                <span id="smp-preview-status-icon"></span>
                                <span id="smp-preview-status"><?php echo esc_html( $options['status'] ); ?></span>
                            </span>
                        </div>
                        <div class="smp-header-preview-nav">
                            <div class="smp-header-preview-logo" id="smp-preview-logo-frame" style="width: <?php echo esc_attr( $options['logo_size'] ); ?>px; height: <?php echo esc_attr( $options['logo_size'] ); ?>px;">
                                <img id="smp-preview-logo" src="<?php echo esc_url( $preview_logo_url ); ?>" alt="" <?php echo $preview_logo_url ? '' : 'hidden'; ?>>
                                <span id="smp-preview-logo-fallback" <?php echo $preview_logo_url ? 'hidden' : ''; ?>></span>
                            </div>
                            <div class="smp-header-preview-brand">
                                <strong id="smp-preview-brand-name"><?php echo esc_html( $options['brand_name'] ); ?></strong>
                                <small id="smp-preview-brand-subtitle"><?php echo esc_html( $options['brand_subtitle'] ); ?></small>
                            </div>
                            <div class="smp-header-preview-links" aria-hidden="true"><span>Profil</span><span>Akademik</span><span>Kontak</span></div>
                        </div>
                    </div>
                    <p class="smp-header-preview-caption">Tampilan pratinjau header desktop.</p>
                </section>

                <div class="smp-icon-library" hidden>
                    <input type="search" id="smp-icon-search" class="regular-text smp-icon-library-search" aria-label="Cari icon">
                    <p id="smp-icon-count" class="description"></p>
                    <div id="smp-icon-grid" class="smp-icon-grid"></div>
                </div>
            </div>
            </div>

            <?php submit_button( 'Simpan Perubahan Header' ); ?>
        </form>
    </div>

    <script>
    window.setTimeout(function () {
        document.querySelectorAll('.smp-header-save-notice').forEach(function (notice) {
            notice.style.transition = 'opacity 0.3s ease';
            notice.style.opacity = '0';
            window.setTimeout(function () { notice.remove(); }, 300);
        });
    }, 5000);

    jQuery(function ($) {
        var frame;
        $('#smp-upload-logo').on('click', function (event) {
            event.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({
                title: 'Pilih Logo Website',
                button: { text: 'Gunakan Logo Ini' },
                library: { type: 'image' },
                multiple: false
            });
            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#smp-logo-id').val(attachment.id);
                $('#smp-logo-preview').attr('src', attachment.url).css({'display':'block','width':'100%','height':'100%','object-fit':'contain'});
                $('#smp-remove-logo').show();
                document.dispatchEvent(new Event('smp-header-logo-changed'));
            });
            frame.open();
        });
        $('#smp-remove-logo').on('click', function () {
            $('#smp-logo-id').val('');
            $('#smp-logo-preview').removeAttr('src').hide();
            $(this).hide();
            document.dispatchEvent(new Event('smp-header-logo-changed'));
        });
    });
    </script>
    <?php
}

/**
 * Pengaturan Hero Beranda.
 */
function smp_islam_kalipare_hero_defaults() {
    return array(
        'badge'             => 'Terakreditasi A • Unggul dalam Imtaq & Iptek',
        'title_before'      => 'Selamat Datang di Website ',
        'title_highlight'   => 'SMP Islam Kalipare',
        'description'       => "SMP Islam Kalipare menghadirkan pendidikan menengah pertama yang memadukan Kurikulum Merdeka, pembinaan Tahfidz Al-Qur'an, dan literasi digital.",
        'primary_label'     => 'Info PPDB 2026',
        'secondary_label'   => 'Baca Berita',
        'tertiary_label'    => 'Jelajahi Profil',
        'background_video'  => 'https://assets.mixkit.co/videos/preview/mixkit-students-walking-in-a-university-hallway-42632-large.mp4',
        'background_video_id' => 0,
        'card_image_id'     => 0,
        'card_title'        => 'Putar Video SMP Islam Kalipare',
        'card_duration'     => '01:30',
        'profile_video'     => '',
        'profile_video_id'  => 0,
    );
}

function smp_islam_kalipare_hero_options() {
    return wp_parse_args( get_option( 'smp_kalipare_hero_options', array() ), smp_islam_kalipare_hero_defaults() );
}

function smp_islam_kalipare_sanitize_hero_options( $input ) {
    if ( ! is_array( $input ) ) {
        add_settings_error( 'smp_kalipare_hero_options', 'invalid_hero_options', 'Data yang dikirim tidak valid.', 'error' );
        return smp_islam_kalipare_hero_options();
    }
    $clean = array();
    foreach ( array( 'badge', 'title_before', 'title_highlight', 'description', 'primary_label', 'secondary_label', 'tertiary_label', 'card_title', 'card_duration' ) as $key ) {
        $clean[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( wp_unslash( $input[ $key ] ) ) : '';
    }
    foreach ( array( 'background_video', 'profile_video' ) as $key ) {
        $clean[ $key ] = isset( $input[ $key ] ) ? esc_url_raw( wp_unslash( $input[ $key ] ) ) : '';
    }
    $clean['background_video_id'] = isset( $input['background_video_id'] ) ? absint( $input['background_video_id'] ) : 0;
    $clean['profile_video_id']    = isset( $input['profile_video_id'] ) ? absint( $input['profile_video_id'] ) : 0;
    $clean['card_image_id']       = isset( $input['card_image_id'] ) ? absint( $input['card_image_id'] ) : 0;
    return $clean;
}

function smp_islam_kalipare_register_hero_settings() {
    register_setting( 'smp_kalipare_hero', 'smp_kalipare_hero_options', 'smp_islam_kalipare_sanitize_hero_options' );
}
add_action( 'admin_init', 'smp_islam_kalipare_register_hero_settings' );

function smp_islam_kalipare_hero_admin_menu() {
    add_menu_page(
        'Hero Beranda',
        'Hero Beranda',
        'manage_options',
        'smp-hero-beranda',
        'smp_islam_kalipare_hero_admin_page',
        'dashicons-format-image',
        58
    );
    add_submenu_page(
        'smp-hero-beranda',
        'Edit Data',
        'Edit Data',
        'manage_options',
        'smp-hero-edit-data',
        'smp_islam_kalipare_hero_data_admin_page'
    );
}
add_action( 'admin_menu', 'smp_islam_kalipare_hero_admin_menu' );

function smp_islam_kalipare_hero_data_defaults() {
    return array(
        array( 'id' => 'founding-year', 'value' => '1998', 'label' => 'Tahun Berdiri*', 'accent' => 'emerald' ),
        array( 'id' => 'accreditation', 'value' => 'A', 'label' => 'Akreditasi BAN-S/M', 'accent' => 'amber' ),
        array( 'id' => 'active-students', 'value' => '480+', 'label' => 'Siswa Aktif*', 'accent' => 'emerald' ),
        array( 'id' => 'staff', 'value' => '38+', 'label' => 'Guru & Karyawan*', 'accent' => 'emerald' ),
    );
}

function smp_islam_kalipare_hero_data_options() {
    $data = get_option( 'smp_kalipare_hero_data', null );
    if ( null === $data ) {
        return smp_islam_kalipare_hero_data_defaults();
    }
    if ( ! is_array( $data ) ) {
        return smp_islam_kalipare_hero_data_defaults();
    }

    $normalized = array();
    foreach ( $data as $item ) {
        if ( ! is_array( $item ) ) {
            continue;
        }
        $item = smp_islam_kalipare_sanitize_hero_data_item( $item );
        if ( '' === $item['id'] || '' === $item['value'] || '' === $item['label'] ) {
            continue;
        }
        $normalized[] = $item;
    }
    return $normalized;
}

function smp_islam_kalipare_sanitize_hero_data_item( $item ) {
    return array(
        'id'     => isset( $item['id'] ) ? sanitize_key( $item['id'] ) : '',
        'value'  => isset( $item['value'] ) ? sanitize_text_field( wp_unslash( $item['value'] ) ) : '',
        'label'  => isset( $item['label'] ) ? sanitize_text_field( wp_unslash( $item['label'] ) ) : '',
        'accent' => isset( $item['accent'] ) && 'amber' === $item['accent'] ? 'amber' : 'emerald',
    );
}

function smp_islam_kalipare_hero_data_redirect( $status ) {
    wp_safe_redirect( add_query_arg( array( 'page' => 'smp-hero-edit-data', 'status' => $status ), admin_url( 'admin.php' ) ) );
    exit;
}

function smp_islam_kalipare_hero_data_save() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_hero_data_save' ) ) {
        smp_islam_kalipare_hero_data_redirect( 'failed' );
    }

    $id     = isset( $_POST['item_id'] ) ? sanitize_key( wp_unslash( $_POST['item_id'] ) ) : '';
    $value  = isset( $_POST['item_value'] ) ? sanitize_text_field( wp_unslash( $_POST['item_value'] ) ) : '';
    $label  = isset( $_POST['item_label'] ) ? sanitize_text_field( wp_unslash( $_POST['item_label'] ) ) : '';
    $accent = isset( $_POST['item_accent'] ) && 'amber' === $_POST['item_accent'] ? 'amber' : 'emerald';

    if ( '' === $value || '' === $label ) {
        smp_islam_kalipare_hero_data_redirect( 'failed' );
    }

    $data = smp_islam_kalipare_hero_data_options();
    $item_id = $id ?: sanitize_title( $label ) . '-' . wp_rand( 10000, 99999 );
    $item = array( 'id' => $item_id, 'value' => $value, 'label' => $label, 'accent' => $accent );

    $found = false;
    foreach ( $data as $index => $existing ) {
        if ( isset( $existing['id'] ) && $existing['id'] === $item_id ) {
            $data[ $index ] = $item;
            $found = true;
            break;
        }
    }
    if ( ! $found ) {
        $data[] = $item;
    }

    update_option( 'smp_kalipare_hero_data', array_map( 'smp_islam_kalipare_sanitize_hero_data_item', $data ), false );
    smp_islam_kalipare_hero_data_redirect( 'success' );
}
add_action( 'admin_post_smp_hero_data_save', 'smp_islam_kalipare_hero_data_save' );

function smp_islam_kalipare_hero_data_delete() {
    if ( ! current_user_can( 'manage_options') || ! check_admin_referer( 'smp_hero_data_delete' ) ) {
        smp_islam_kalipare_hero_data_redirect( 'failed' );
    }
    $id = isset( $_GET['item_id'] ) ? sanitize_key( wp_unslash( $_GET['item_id'] ) ) : '';
    if ( '' === $id ) {
        smp_islam_kalipare_hero_data_redirect( 'failed' );
    }
    $data = array_values( array_filter( smp_islam_kalipare_hero_data_options(), function ( $item ) use ( $id ) {
        return isset( $item['id'] ) && $item['id'] !== $id;
    } ) );
    update_option( 'smp_kalipare_hero_data', array_map( 'smp_islam_kalipare_sanitize_hero_data_item', $data ), false );
    smp_islam_kalipare_hero_data_redirect( 'deleted' );
}
add_action( 'admin_post_smp_hero_data_delete', 'smp_islam_kalipare_hero_data_delete' );

function smp_islam_kalipare_hero_admin_assets( $hook ) {
    if ( ! in_array( $hook, array( 'toplevel_page_smp-hero-beranda', 'smp-hero-beranda_page_smp-hero-edit-data' ), true ) ) {
        return;
    }
    if ( 'toplevel_page_smp-hero-beranda' === $hook ) {
        wp_enqueue_media();
    }
    wp_add_inline_style(
        'common',
        '
        .smp-hero-page-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;max-width:1500px;min-height:64px}
        .smp-hero-page-heading h1{margin:0;color:#1d2327}
        .smp-hero-save-notice{position:static;box-sizing:border-box;flex:0 1 520px;width:520px;max-width:520px;margin:0}
        .smp-hero-data-layout{display:grid;grid-template-columns:minmax(0,1fr) 320px;gap:24px;align-items:start;max-width:1500px}
        .smp-hero-data-table{width:100%;background:#fff}
        .smp-hero-data-form{background:#fff;border:1px solid #c3c4c7;padding:16px}
        .smp-hero-data-form input[type=text],.smp-hero-data-form select{width:100%}
        @media screen and (max-width:1100px){.smp-hero-data-layout{grid-template-columns:minmax(0,1fr)}}
        @media screen and (max-width:782px){.smp-hero-save-notice{flex:1 1 auto;width:100%;max-width:none;min-width:0}}
        '
    );
}
add_action( 'admin_enqueue_scripts', 'smp_islam_kalipare_hero_admin_assets' );

function smp_islam_kalipare_hero_data_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $data = smp_islam_kalipare_hero_data_options();
    $edit_id = isset( $_GET['edit'] ) ? sanitize_key( wp_unslash( $_GET['edit'] ) ) : '';
    $editing = null;
    foreach ( $data as $item ) {
        if ( isset( $item['id'] ) && $item['id'] === $edit_id ) {
            $editing = $item;
            break;
        }
    }
    $status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
    ?>
    <div class="wrap">
        <div class="smp-hero-page-heading">
            <h1>Edit Data</h1>
            <?php if ( 'success' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-hero-save-notice" role="status"><p>Berhasil merubah data Hero Beranda.</p></div>
            <?php elseif ( 'deleted' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-hero-save-notice" role="status"><p>Berhasil menghapus data Hero Beranda.</p></div>
            <?php elseif ( 'failed' === $status ) : ?>
                <div class="notice notice-error is-dismissible smp-hero-save-notice" role="alert"><p>Gagal merubah data Hero Beranda.</p></div>
            <?php endif; ?>
        </div>
        <p class="description">Kelola data statistik yang tampil pada bagian Hero Beranda.</p>

        <div class="smp-hero-data-layout">
            <table class="widefat striped smp-hero-data-table">
                <thead><tr><th>Nilai</th><th>Label</th><th>Warna</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if ( empty( $data ) ) : ?>
                    <tr><td colspan="4">Belum ada data.</td></tr>
                <?php else : foreach ( $data as $item ) :
                    $edit_url = add_query_arg( array( 'page' => 'smp-hero-edit-data', 'edit' => $item['id'] ), admin_url( 'admin.php' ) );
                    $delete_url = wp_nonce_url( add_query_arg( array( 'action' => 'smp_hero_data_delete', 'item_id' => $item['id'] ), admin_url( 'admin-post.php' ) ), 'smp_hero_data_delete' );
                ?>
                    <tr>
                        <td><strong><?php echo esc_html( $item['value'] ); ?></strong></td>
                        <td><?php echo esc_html( $item['label'] ); ?></td>
                        <td><?php echo esc_html( ucfirst( $item['accent'] ) ); ?></td>
                        <td>
                            <a class="button button-small" href="<?php echo esc_url( $edit_url ); ?>">Edit</a>
                            <a class="button button-small" href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('Hapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>

            <form class="smp-hero-data-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <h2><?php echo $editing ? 'Edit Data' : 'Tambah Data'; ?></h2>
                <input type="hidden" name="action" value="smp_hero_data_save">
                <input type="hidden" name="item_id" value="<?php echo esc_attr( $editing['id'] ?? '' ); ?>">
                <?php wp_nonce_field( 'smp_hero_data_save' ); ?>
                <p><label for="hero-data-value"><strong>Nilai</strong></label><br><input type="text" id="hero-data-value" name="item_value" value="<?php echo esc_attr( $editing['value'] ?? '' ); ?>" required></p>
                <p><label for="hero-data-label"><strong>Label</strong></label><br><input type="text" id="hero-data-label" name="item_label" value="<?php echo esc_attr( $editing['label'] ?? '' ); ?>" required></p>
                <p><label for="hero-data-accent"><strong>Warna</strong></label><br>
                    <select id="hero-data-accent" name="item_accent">
                        <option value="emerald" <?php selected( $editing['accent'] ?? 'emerald', 'emerald' ); ?>>Hijau</option>
                        <option value="amber" <?php selected( $editing['accent'] ?? 'emerald', 'amber' ); ?>>Kuning</option>
                    </select>
                </p>
                <?php submit_button( $editing ? 'Perbarui Data' : 'Tambah Data', 'primary', 'submit', false ); ?>
                <?php if ( $editing ) : ?><a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=smp-hero-edit-data' ) ); ?>">Batal</a><?php endif; ?>
            </form>
        </div>
    </div>
    <script>
    window.setTimeout(function () {
        document.querySelectorAll('.smp-hero-save-notice').forEach(function (notice) {
            notice.style.transition = 'opacity 0.3s ease';
            notice.style.opacity = '0';
            window.setTimeout(function () { notice.remove(); }, 300);
        });
    }, 5000);
    </script>
    <?php
}

function smp_islam_kalipare_hero_admin_notices() {
    $page = isset( $_GET['page'] ) && is_scalar( $_GET['page'] )
        ? sanitize_key( wp_unslash( $_GET['page'] ) )
        : '';
    if ( 'smp-hero-beranda' !== $page ) {
        return;
    }

    $GLOBALS['smp_islam_kalipare_hero_notice'] = '';
    $errors = get_settings_errors( 'smp_kalipare_hero_options' );
    foreach ( $errors as $error ) {
        if ( 'error' === $error['type'] ) {
            $GLOBALS['smp_islam_kalipare_hero_notice'] = '<div class="notice notice-error is-dismissible smp-hero-save-notice" role="alert"><p>Gagal merubah Hero Beranda.</p></div>';
            return;
        }
    }

    $settings_updated = isset( $_GET['settings-updated'] ) && is_scalar( $_GET['settings-updated'] )
        ? sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) )
        : '';
    if ( in_array( $settings_updated, array( 'true', '1' ), true ) ) {
        $GLOBALS['smp_islam_kalipare_hero_notice'] = '<div class="notice notice-success is-dismissible smp-hero-save-notice" role="status"><p>Berhasil merubah Hero Beranda.</p></div>';
    }
}
add_action( 'admin_notices', 'smp_islam_kalipare_hero_admin_notices' );

function smp_islam_kalipare_hero_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $options = smp_islam_kalipare_hero_options();
    $card_url   = $options['card_image_id'] ? wp_get_attachment_image_url( $options['card_image_id'], 'large' ) : '';
    ?>
    <div class="wrap">
        <div class="smp-hero-page-heading">
            <h1>Hero Beranda</h1>
            <?php
            if ( ! empty( $GLOBALS['smp_islam_kalipare_hero_notice'] ) ) {
                echo wp_kses_post( $GLOBALS['smp_islam_kalipare_hero_notice'] );
            }
            ?>
        </div>
        <p class="description">Kustomisasi teks, tombol, dan media pada bagian Hero Beranda.</p>
        <form method="post" action="options.php">
            <?php settings_fields( 'smp_kalipare_hero' ); ?>
            <table class="form-table" role="presentation">
                <tr><th><label for="hero-badge">Badge Hero</label></th><td><input id="hero-badge" type="text" class="regular-text" name="smp_kalipare_hero_options[badge]" value="<?php echo esc_attr( $options['badge'] ); ?>"></td></tr>
                <tr><th><label for="hero-title-before">Judul Bagian Putih</label></th><td><input id="hero-title-before" type="text" class="regular-text" name="smp_kalipare_hero_options[title_before]" value="<?php echo esc_attr( $options['title_before'] ); ?>"></td></tr>
                <tr><th><label for="hero-title-highlight">Judul Sorotan</label></th><td><input id="hero-title-highlight" type="text" class="regular-text" name="smp_kalipare_hero_options[title_highlight]" value="<?php echo esc_attr( $options['title_highlight'] ); ?>"></td></tr>
                <tr><th><label for="hero-description">Deskripsi</label></th><td><textarea id="hero-description" class="large-text" rows="4" name="smp_kalipare_hero_options[description]"><?php echo esc_textarea( $options['description'] ); ?></textarea></td></tr>
                <tr><th><label for="hero-primary">Tombol Utama</label></th><td><input id="hero-primary" type="text" class="regular-text" name="smp_kalipare_hero_options[primary_label]" value="<?php echo esc_attr( $options['primary_label'] ); ?>"></td></tr>
                <tr><th><label for="hero-secondary">Tombol Kedua</label></th><td><input id="hero-secondary" type="text" class="regular-text" name="smp_kalipare_hero_options[secondary_label]" value="<?php echo esc_attr( $options['secondary_label'] ); ?>"></td></tr>
                <tr><th><label for="hero-tertiary">Tombol Ketiga</label></th><td><input id="hero-tertiary" type="text" class="regular-text" name="smp_kalipare_hero_options[tertiary_label]" value="<?php echo esc_attr( $options['tertiary_label'] ); ?>"></td></tr>
                <tr><th><label for="hero-background-video">URL Video Latar</label></th><td>
                    <input id="hero-background-video" type="url" class="large-text" name="smp_kalipare_hero_options[background_video]" value="<?php echo esc_attr( $options['background_video'] ); ?>">
                    <p>
                        <input type="hidden" id="hero-background-video-id" name="smp_kalipare_hero_options[background_video_id]" value="<?php echo esc_attr( $options['background_video_id'] ); ?>">
                        <button type="button" class="button" id="hero-background-video-upload">Pilih/Upload Video Latar</button>
                        <button type="button" class="button" id="hero-background-video-remove">Hapus Video Latar</button>
                        <span id="hero-background-video-name" class="description"></span>
                    </p>
                    <p class="description">Media yang dipilih dari Media Library menjadi sumber utama. URL manual dipakai jika Media Library kosong.</p>
                </td></tr>
                <tr><th><label for="hero-profile-video">URL Video Profil Modal</label></th><td>
                    <input id="hero-profile-video" type="url" class="large-text" name="smp_kalipare_hero_options[profile_video]" value="<?php echo esc_attr( $options['profile_video'] ); ?>">
                    <p>
                        <input type="hidden" id="hero-profile-video-id" name="smp_kalipare_hero_options[profile_video_id]" value="<?php echo esc_attr( $options['profile_video_id'] ); ?>">
                        <button type="button" class="button" id="hero-profile-video-upload">Pilih/Upload Video Profil</button>
                        <button type="button" class="button" id="hero-profile-video-remove">Hapus Video Profil</button>
                        <span id="hero-profile-video-name" class="description"></span>
                    </p>
                    <p class="description">Kosongkan Media dan URL untuk memakai video latar. Media yang dipilih menjadi sumber utama.</p>
                </td></tr>
                <tr><th>Gambar Kartu Video</th><td>
                    <input type="hidden" id="hero-card-image-id" name="smp_kalipare_hero_options[card_image_id]" value="<?php echo esc_attr( $options['card_image_id'] ); ?>">
                    <div id="hero-card-preview"><?php if ( $card_url ) : ?><img src="<?php echo esc_url( $card_url ); ?>" style="max-width:320px;height:auto;"><?php endif; ?></div>
                    <button type="button" class="button" id="hero-card-upload">Pilih Gambar</button>
                    <button type="button" class="button" id="hero-card-remove">Hapus</button>
                </td></tr>
                <tr><th><label for="hero-card-title">Judul Kartu Video</label></th><td><input id="hero-card-title" type="text" class="regular-text" name="smp_kalipare_hero_options[card_title]" value="<?php echo esc_attr( $options['card_title'] ); ?>"></td></tr>
                <tr><th><label for="hero-card-duration">Durasi Kartu</label></th><td><input id="hero-card-duration" type="text" class="small-text" name="smp_kalipare_hero_options[card_duration]" value="<?php echo esc_attr( $options['card_duration'] ); ?>"></td></tr>
            </table>
            <?php submit_button( 'Simpan Pengaturan Hero' ); ?>
        </form>
    </div>
    <script>
    window.setTimeout(function () {
        document.querySelectorAll('.smp-hero-save-notice').forEach(function (notice) {
            notice.style.transition = 'opacity 0.3s ease';
            notice.style.opacity = '0';
            window.setTimeout(function () { notice.remove(); }, 300);
        });
    }, 5000);

    jQuery(function ($) {
        function bindMedia(buttonId, inputId, previewId) {
            var frame;
            $('#' + buttonId).on('click', function (event) {
                event.preventDefault();
                if (frame) { frame.open(); return; }
                frame = wp.media({
                    title:'Pilih Gambar Hero',
                    button:{text:'Gunakan Gambar Ini'},
                    library:{type:'image'},
                    multiple:false
                });
                frame.on('select', function () {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#' + inputId).val(attachment.id);
                    var preview = document.getElementById(previewId);
                    if (preview) {
                        preview.innerHTML = '';
                        var image = document.createElement('img');
                        image.src = attachment.url;
                        image.style.maxWidth = '320px';
                        image.style.height = 'auto';
                        preview.appendChild(image);
                    }
                });
                frame.open();
            });
        }
        bindMedia('hero-card-upload', 'hero-card-image-id', 'hero-card-preview');

        function bindVideo(buttonId, inputId, urlId, nameId) {
            var frame;
            $('#' + buttonId).on('click', function (event) {
                event.preventDefault();
                if (frame) { frame.open(); return; }
                frame = wp.media({
                    title: 'Pilih Video',
                    button: { text: 'Gunakan Video Ini' },
                    library: { type: 'video' },
                    multiple: false
                });
                frame.on('select', function () {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#' + inputId).val(attachment.id);
                    $('#' + urlId).val(attachment.url);
                    $('#' + nameId).text(attachment.title || attachment.filename || 'Video dipilih');
                });
                frame.open();
            });
        }
        bindVideo('hero-background-video-upload', 'hero-background-video-id', 'hero-background-video', 'hero-background-video-name');
        bindVideo('hero-profile-video-upload', 'hero-profile-video-id', 'hero-profile-video', 'hero-profile-video-name');
        $('#hero-background-video-remove').on('click', function () {
            $('#hero-background-video-id').val('');
            $('#hero-background-video').val('');
            $('#hero-background-video-name').text('');
        });
        $('#hero-profile-video-remove').on('click', function () {
            $('#hero-profile-video-id').val('');
            $('#hero-profile-video').val('');
            $('#hero-profile-video-name').text('');
        });
        $('#hero-card-remove').on('click', function () { $('#hero-card-image-id').val(''); $('#hero-card-preview').empty(); });
    });
    </script>
    <?php
}

/**
 * Komentar diagnosa di <head> (lihat lewat View Source) untuk memastikan
 * tema yang aktif benar dan file-filenya terbaca.
 */
function smp_islam_kalipare_debug_comment() {
    $css = get_stylesheet_directory() . '/style.css';
    $js  = get_template_directory() . '/hover-fx.js';
    printf(
        "<!-- SMP Islam Kalipare theme v%s | folder: %s | style.css: %s | hover-fx.js: %s -->\n",
        esc_html( SMP_KALIPARE_VERSION ),
        esc_html( basename( get_template_directory() ) ),
        is_readable( $css ) ? esc_html( filesize( $css ) . ' bytes' ) : 'TIDAK TERBACA',
        is_readable( $js ) ? esc_html( filesize( $js ) . ' bytes' ) : 'TIDAK TERBACA'
    );
}
add_action( 'wp_head', 'smp_islam_kalipare_debug_comment', 1 );

/**
 * Data Kepala Sekolah (CRUD).
 */
function smp_islam_kalipare_principal_defaults() {
    return array(
        array(
            'id' => 'kepala-sekolah-utama',
            'name' => 'Drs. H. Ahmad Fauzi, M.Pd.I',
            'role' => 'Kepala Sekolah',
            'school' => 'SMP Islam Kalipare',
            'photo_id' => 0,
            'video_id' => 0,
            'video_url' => '',
            'greeting' => "Assalamu'alaikum Warahmatullahi Wabarakatuh. Selamat datang di website resmi SMP Islam Kalipare. Kami berkomitmen menghadirkan lingkungan belajar yang aman, religius, dan adaptif terhadap perkembangan teknologi agar setiap peserta didik tumbuh menjadi generasi Qurani yang cerdas dan berakhlak mulia.",
            'active' => 1,
        ),
    );
}

function smp_islam_kalipare_principals_options() {
    $data = get_option( 'smp_kalipare_principals', null );
    if ( ! is_array( $data ) ) {
        return smp_islam_kalipare_principal_defaults();
    }
    $normalized = array();
    foreach ( $data as $item ) {
        if ( ! is_array( $item ) ) {
            continue;
        }
        $item = smp_islam_kalipare_sanitize_principal( $item );
        if ( '' === $item['id'] || '' === $item['name'] ) {
            continue;
        }
        $normalized[] = $item;
    }
    return $normalized ?: smp_islam_kalipare_principal_defaults();
}

function smp_islam_kalipare_active_principal() {
    $principals = smp_islam_kalipare_principals_options();
    foreach ( $principals as $principal ) {
        if ( ! empty( $principal['active'] ) ) {
            return $principal;
        }
    }
    if ( ! empty( $principals[0] ) ) {
        return $principals[0];
    }
    $defaults = smp_islam_kalipare_principal_defaults();
    return $defaults[0];
}

function smp_islam_kalipare_principal_redirect( $status ) {
    wp_safe_redirect( add_query_arg( array( 'page' => 'smp-kepala-sekolah', 'status' => $status ), admin_url( 'admin.php' ) ) );
    exit;
}

function smp_islam_kalipare_principal_admin_menu() {
    add_menu_page(
        'Kepala Sekolah',
        'Kepala Sekolah',
        'manage_options',
        'smp-kepala-sekolah',
        'smp_islam_kalipare_principal_admin_page',
        'dashicons-businessperson',
        57
    );
}
add_action( 'admin_menu', 'smp_islam_kalipare_principal_admin_menu' );

function smp_islam_kalipare_principal_admin_assets( $hook ) {
    if ( 'toplevel_page_smp-kepala-sekolah' !== $hook ) {
        return;
    }
    wp_enqueue_media();
    wp_add_inline_style(
        'common',
        '
        .smp-principal-page-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;max-width:1500px;min-height:64px}
        .smp-principal-page-heading h1{margin:0;color:#1d2327}
        .smp-principal-save-notice{position:static;box-sizing:border-box;flex:0 1 520px;width:520px;max-width:520px;margin:0}
        .smp-principal-layout{display:grid;grid-template-columns:minmax(0,1fr) 380px;gap:24px;align-items:start;max-width:1500px}
        .smp-principal-form{background:#fff;border:1px solid #c3c4c7;padding:16px}
        .smp-principal-form input[type=text],.smp-principal-form textarea{width:100%}
        .smp-principal-photo-preview{width:120px;height:150px;border:1px solid #c3c4c7;background:#fff;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:8px}
        .smp-principal-photo-preview img{width:100%;height:100%;object-fit:cover}
        @media screen and (max-width:1100px){.smp-principal-layout{grid-template-columns:minmax(0,1fr)}}
        @media screen and (max-width:782px){.smp-principal-save-notice{flex:1 1 auto;width:100%;max-width:none}.smp-principal-page-heading{align-items:flex-start;flex-direction:column}}
        '
    );
}
add_action( 'admin_enqueue_scripts', 'smp_islam_kalipare_principal_admin_assets' );

function smp_islam_kalipare_sanitize_principal( $item ) {
    return array(
        'id' => isset( $item['id'] ) ? sanitize_key( $item['id'] ) : '',
        'name' => isset( $item['name'] ) ? sanitize_text_field( wp_unslash( $item['name'] ) ) : '',
        'role' => isset( $item['role'] ) ? sanitize_text_field( wp_unslash( $item['role'] ) ) : 'Kepala Sekolah',
        'school' => isset( $item['school'] ) ? sanitize_text_field( wp_unslash( $item['school'] ) ) : '',
        'photo_id' => isset( $item['photo_id'] ) ? absint( $item['photo_id'] ) : 0,
        'video_id' => isset( $item['video_id'] ) ? absint( $item['video_id'] ) : 0,
        'video_url' => isset( $item['video_url'] ) ? esc_url_raw( wp_unslash( $item['video_url'] ) ) : '',
        'greeting' => isset( $item['greeting'] ) ? sanitize_textarea_field( wp_unslash( $item['greeting'] ) ) : '',
        'active' => ! empty( $item['active'] ) ? 1 : 0,
    );
}

function smp_islam_kalipare_principal_save() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_principal_save' ) ) {
        smp_islam_kalipare_principal_redirect( 'failed' );
    }
    $id = isset( $_POST['principal_id'] ) ? sanitize_key( wp_unslash( $_POST['principal_id'] ) ) : '';
    $name = isset( $_POST['principal_name'] ) ? sanitize_text_field( wp_unslash( $_POST['principal_name'] ) ) : '';
    $role = isset( $_POST['principal_role'] ) ? sanitize_text_field( wp_unslash( $_POST['principal_role'] ) ) : '';
    $school = isset( $_POST['principal_school'] ) ? sanitize_text_field( wp_unslash( $_POST['principal_school'] ) ) : '';
    $greeting = isset( $_POST['principal_greeting'] ) ? sanitize_textarea_field( wp_unslash( $_POST['principal_greeting'] ) ) : '';
    $photo_id = isset( $_POST['principal_photo_id'] ) ? absint( $_POST['principal_photo_id'] ) : 0;
    $video_id = isset( $_POST['principal_video_id'] ) ? absint( $_POST['principal_video_id'] ) : 0;
    $video_url = isset( $_POST['principal_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['principal_video_url'] ) ) : '';
    if ( '' === $name || '' === $role ) {
        smp_islam_kalipare_principal_redirect( 'failed' );
    }

    $principals = smp_islam_kalipare_principals_options();
    $principal_id = $id ?: sanitize_title( $name ) . '-' . wp_rand( 10000, 99999 );
    $item = array( 'id' => $principal_id, 'name' => $name, 'role' => $role, 'school' => $school, 'photo_id' => $photo_id, 'video_id' => $video_id, 'video_url' => $video_url, 'greeting' => $greeting, 'active' => 0 );
    $found = false;
    foreach ( $principals as $index => $principal ) {
        if ( isset( $principal['id'] ) && $principal['id'] === $principal_id ) {
            $item['active'] = ! empty( $principal['active'] ) ? 1 : 0;
            $principals[ $index ] = $item;
            $found = true;
            break;
        }
    }
    if ( ! $found ) {
        $principals[] = $item;
    }
    update_option( 'smp_kalipare_principals', array_map( 'smp_islam_kalipare_sanitize_principal', $principals ), false );
    smp_islam_kalipare_principal_redirect( 'success' );
}
add_action( 'admin_post_smp_principal_save', 'smp_islam_kalipare_principal_save' );

function smp_islam_kalipare_principal_delete() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_principal_delete' ) ) {
        smp_islam_kalipare_principal_redirect( 'failed' );
    }
    $id = isset( $_GET['item_id'] ) ? sanitize_key( wp_unslash( $_GET['item_id'] ) ) : '';
    $principals = array_values( array_filter( smp_islam_kalipare_principals_options(), function ( $principal ) use ( $id ) {
        return isset( $principal['id'] ) && $principal['id'] !== $id;
    } ) );
    if ( empty( $principals ) ) {
        smp_islam_kalipare_principal_redirect( 'failed' );
    }
    $has_active = false;
    foreach ( $principals as $principal ) {
        if ( ! empty( $principal['active'] ) ) {
            $has_active = true;
            break;
        }
    }
    if ( ! $has_active ) {
        $principals[0]['active'] = 1;
    }
    update_option( 'smp_kalipare_principals', array_map( 'smp_islam_kalipare_sanitize_principal', $principals ), false );
    smp_islam_kalipare_principal_redirect( 'deleted' );
}
add_action( 'admin_post_smp_principal_delete', 'smp_islam_kalipare_principal_delete' );

function smp_islam_kalipare_principal_activate() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_principal_activate' ) ) {
        smp_islam_kalipare_principal_redirect( 'failed' );
    }
    $id = isset( $_GET['item_id'] ) ? sanitize_key( wp_unslash( $_GET['item_id'] ) ) : '';
    $principals = smp_islam_kalipare_principals_options();
    foreach ( $principals as &$principal ) {
        $principal['active'] = isset( $principal['id'] ) && $principal['id'] === $id ? 1 : 0;
    }
    unset( $principal );
    update_option( 'smp_kalipare_principals', array_map( 'smp_islam_kalipare_sanitize_principal', $principals ), false );
    smp_islam_kalipare_principal_redirect( 'success' );
}
add_action( 'admin_post_smp_principal_activate', 'smp_islam_kalipare_principal_activate' );

function smp_islam_kalipare_principal_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $principals = smp_islam_kalipare_principals_options();
    $edit_id = isset( $_GET['edit'] ) ? sanitize_key( wp_unslash( $_GET['edit'] ) ) : '';
    $editing = null;
    foreach ( $principals as $principal ) {
        if ( isset( $principal['id'] ) && $principal['id'] === $edit_id ) {
            $editing = $principal;
            break;
        }
    }
    $photo_url = $editing && ! empty( $editing['photo_id'] ) ? wp_get_attachment_image_url( $editing['photo_id'], 'medium' ) : '';
    $status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
    ?>
    <div class="wrap">
        <div class="smp-principal-page-heading">
            <h1>Kepala Sekolah</h1>
            <?php if ( 'success' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-principal-save-notice" role="status"><p>Berhasil merubah data Kepala Sekolah.</p></div>
            <?php elseif ( 'deleted' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-principal-save-notice" role="status"><p>Berhasil menghapus data Kepala Sekolah.</p></div>
            <?php elseif ( 'failed' === $status ) : ?>
                <div class="notice notice-error is-dismissible smp-principal-save-notice" role="alert"><p>Gagal merubah data Kepala Sekolah.</p></div>
            <?php endif; ?>
        </div>
        <p class="description">Kelola data Kepala Sekolah dan sambutan yang ditampilkan di website.</p>
        <div class="smp-principal-layout">
            <table class="widefat striped">
                <thead><tr><th>Nama</th><th>Jabatan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ( $principals as $principal ) :
                    $edit_url = add_query_arg( array( 'page' => 'smp-kepala-sekolah', 'edit' => $principal['id'] ), admin_url( 'admin.php' ) );
                    $activate_url = wp_nonce_url( add_query_arg( array( 'action' => 'smp_principal_activate', 'item_id' => $principal['id'] ), admin_url( 'admin-post.php' ) ), 'smp_principal_activate' );
                    $delete_url = wp_nonce_url( add_query_arg( array( 'action' => 'smp_principal_delete', 'item_id' => $principal['id'] ), admin_url( 'admin-post.php' ) ), 'smp_principal_delete' );
                ?>
                    <tr>
                        <td><strong><?php echo esc_html( $principal['name'] ); ?></strong></td>
                        <td><?php echo esc_html( $principal['role'] ); ?></td>
                        <td><?php echo ! empty( $principal['active'] ) ? '<span class="dashicons dashicons-yes-alt"></span> Aktif' : 'Tidak aktif'; ?></td>
                        <td>
                            <a class="button button-small" href="<?php echo esc_url( $edit_url ); ?>">Edit</a>
                            <?php if ( empty( $principal['active'] ) ) : ?><a class="button button-small" href="<?php echo esc_url( $activate_url ); ?>">Aktifkan</a><?php endif; ?>
                            <a class="button button-small" href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('Hapus data Kepala Sekolah ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <form class="smp-principal-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <h2><?php echo $editing ? 'Edit Kepala Sekolah' : 'Tambah Kepala Sekolah'; ?></h2>
                <input type="hidden" name="action" value="smp_principal_save">
                <input type="hidden" name="principal_id" value="<?php echo esc_attr( $editing['id'] ?? '' ); ?>">
                <?php wp_nonce_field( 'smp_principal_save' ); ?>
                <p><label><strong>Nama</strong></label><input type="text" name="principal_name" value="<?php echo esc_attr( $editing['name'] ?? '' ); ?>" required></p>
                <p><label><strong>Jabatan</strong></label><input type="text" name="principal_role" value="<?php echo esc_attr( $editing['role'] ?? 'Kepala Sekolah' ); ?>" required></p>
                <p><label><strong>Sekolah/Unit</strong></label><input type="text" name="principal_school" value="<?php echo esc_attr( $editing['school'] ?? 'SMP Islam Kalipare' ); ?>"></p>
                <p><label><strong>Sambutan</strong></label><textarea name="principal_greeting" rows="7"><?php echo esc_textarea( $editing['greeting'] ?? '' ); ?></textarea></p>
                <p><strong>Foto</strong></p>
                <div class="smp-principal-photo-preview" id="smp-principal-photo-preview">
                    <?php if ( $photo_url ) : ?><img src="<?php echo esc_url( $photo_url ); ?>" alt=""><?php endif; ?>
                </div>
                <input type="hidden" id="smp-principal-photo-id" name="principal_photo_id" value="<?php echo esc_attr( $editing['photo_id'] ?? 0 ); ?>">
                <button type="button" class="button" id="smp-principal-photo-upload">Pilih / Upload Foto</button>
                <button type="button" class="button" id="smp-principal-photo-remove">Hapus Foto</button>
                <p class="description"><strong>Ukuran rekomendasi:</strong> rasio 4:5 (potret), minimal 800 × 1000 px; format JPG/PNG/WebP, maks. 2 MB.</p>
                <p>
                    <label><strong>Video Berpidato</strong></label>
                    <input type="url" id="smp-principal-video-url" name="principal_video_url" class="widefat" value="<?php echo esc_attr( $editing['video_url'] ?? '' ); ?>" placeholder="https://...">
                    <input type="hidden" id="smp-principal-video-id" name="principal_video_id" value="<?php echo esc_attr( $editing['video_id'] ?? 0 ); ?>">
                </p>
                <p>
                    <button type="button" class="button" id="smp-principal-video-upload">Pilih / Upload Video</button>
                    <button type="button" class="button" id="smp-principal-video-remove">Hapus Video</button>
                </p>
                <p><?php submit_button( $editing ? 'Perbarui Data' : 'Tambah Data', 'primary', 'submit', false ); ?>
                <?php if ( $editing ) : ?> <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=smp-kepala-sekolah' ) ); ?>">Batal</a><?php endif; ?></p>
            </form>
        </div>
    </div>
    <script>
    jQuery(function ($) {
        var frame;
        $('#smp-principal-photo-upload').on('click', function (event) {
            event.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({ title: 'Pilih Foto Kepala Sekolah', button: { text: 'Gunakan Foto Ini' }, library: { type: 'image' }, multiple: false });
            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#smp-principal-photo-id').val(attachment.id);
                $('#smp-principal-photo-preview').html('<img src="' + attachment.url + '" alt="">');
            });
            frame.open();
        });
        $('#smp-principal-photo-remove').on('click', function () {
            $('#smp-principal-photo-id').val('');
            $('#smp-principal-photo-preview').empty();
        });

        var videoFrame;
        $('#smp-principal-video-upload').on('click', function (event) {
            event.preventDefault();
            if (videoFrame) { videoFrame.open(); return; }
            videoFrame = wp.media({ title: 'Pilih Video Kepala Sekolah', button: { text: 'Gunakan Video Ini' }, library: { type: 'video' }, multiple: false });
            videoFrame.on('select', function () {
                var attachment = videoFrame.state().get('selection').first().toJSON();
                $('#smp-principal-video-id').val(attachment.id);
                $('#smp-principal-video-url').val(attachment.url);
            });
            videoFrame.open();
        });
        $('#smp-principal-video-remove').on('click', function () {
            $('#smp-principal-video-id').val('');
            $('#smp-principal-video-url').val('');
        });
    });
    window.setTimeout(function () {
        document.querySelectorAll('.smp-principal-save-notice').forEach(function (notice) {
            notice.style.transition = 'opacity 0.3s ease';
            notice.style.opacity = '0';
            window.setTimeout(function () { notice.remove(); }, 300);
        });
    }, 5000);
    </script>
    <?php
}

/**
 * Manajemen Quote Banner.
 */
function smp_islam_kalipare_quote_defaults() {
    return array(
        array(
            'id' => 'quote-utama',
            'text' => 'Ilmu tanpa amal bagaikan pohon tanpa buah; akhlak mulia adalah mahkota dari setiap kecerdasan.',
            'source' => 'SMP Islam Kalipare • Unggul dalam Imtaq & Iptek',
            'active' => 1,
        ),
    );
}

function smp_islam_kalipare_quotes_options() {
    $data = get_option( 'smp_kalipare_quotes', null );
    if ( ! is_array( $data ) ) {
        return smp_islam_kalipare_quote_defaults();
    }
    $normalized = array();
    foreach ( $data as $item ) {
        if ( ! is_array( $item ) ) {
            continue;
        }
        $normalized_item = array(
            'id' => isset( $item['id'] ) ? sanitize_key( $item['id'] ) : '',
            'text' => isset( $item['text'] ) ? sanitize_textarea_field( wp_unslash( $item['text'] ) ) : '',
            'source' => isset( $item['source'] ) ? sanitize_text_field( wp_unslash( $item['source'] ) ) : '',
            'active' => ! empty( $item['active'] ) ? 1 : 0,
        );
        if ( '' !== $normalized_item['id'] && '' !== $normalized_item['text'] ) {
            $normalized[] = $normalized_item;
        }
    }
    return $normalized ?: smp_islam_kalipare_quote_defaults();
}

function smp_islam_kalipare_active_quote() {
    foreach ( smp_islam_kalipare_quotes_options() as $quote ) {
        if ( ! empty( $quote['active'] ) ) {
            return $quote;
        }
    }
    $quotes = smp_islam_kalipare_quotes_options();
    return $quotes[0];
}

function smp_islam_kalipare_quote_redirect( $status ) {
    wp_safe_redirect( add_query_arg( array( 'page' => 'smp-quote', 'status' => $status ), admin_url( 'admin.php' ) ) );
    exit;
}

function smp_islam_kalipare_quote_admin_menu() {
    add_menu_page(
        'Quote',
        'Quote',
        'manage_options',
        'smp-quote',
        'smp_islam_kalipare_quote_admin_page',
        'dashicons-format-quote',
        56
    );
}
add_action( 'admin_menu', 'smp_islam_kalipare_quote_admin_menu' );

function smp_islam_kalipare_quote_admin_assets( $hook ) {
    if ( 'toplevel_page_smp-quote' !== $hook ) {
        return;
    }
    wp_add_inline_style(
        'common',
        '
        .smp-quote-page-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;max-width:1500px;min-height:64px}
        .smp-quote-page-heading h1{margin:0;color:#1d2327}
        .smp-quote-save-notice{position:static;box-sizing:border-box;flex:0 1 520px;width:520px;max-width:520px;margin:0}
        .smp-quote-layout{display:grid;grid-template-columns:minmax(0,1fr) 380px;gap:24px;align-items:start;max-width:1500px}
        .smp-quote-form{background:#fff;border:1px solid #c3c4c7;padding:16px}
        .smp-quote-form textarea,.smp-quote-form input[type=text]{width:100%}
        @media screen and (max-width:1100px){.smp-quote-layout{grid-template-columns:minmax(0,1fr)}}
        @media screen and (max-width:782px){.smp-quote-save-notice{flex:1 1 auto;width:100%;max-width:none}.smp-quote-page-heading{align-items:flex-start;flex-direction:column}}
        '
    );
}
add_action( 'admin_enqueue_scripts', 'smp_islam_kalipare_quote_admin_assets' );

function smp_islam_kalipare_quote_save() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_quote_save' ) ) {
        smp_islam_kalipare_quote_redirect( 'failed' );
    }
    $id = isset( $_POST['quote_id'] ) ? sanitize_key( wp_unslash( $_POST['quote_id'] ) ) : '';
    $text = isset( $_POST['quote_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['quote_text'] ) ) : '';
    $source = isset( $_POST['quote_source'] ) ? sanitize_text_field( wp_unslash( $_POST['quote_source'] ) ) : '';
    if ( '' === $text ) {
        smp_islam_kalipare_quote_redirect( 'failed' );
    }

    $quotes = smp_islam_kalipare_quotes_options();
    $quote_id = $id ?: sanitize_title( substr( $text, 0, 40 ) ) . '-' . wp_rand( 10000, 99999 );
    $item = array( 'id' => $quote_id, 'text' => $text, 'source' => $source, 'active' => 0 );
    $found = false;
    foreach ( $quotes as $index => $quote ) {
        if ( isset( $quote['id'] ) && $quote['id'] === $quote_id ) {
            $item['active'] = ! empty( $quote['active'] ) ? 1 : 0;
            $quotes[ $index ] = $item;
            $found = true;
            break;
        }
    }
    if ( ! $found ) {
        $quotes[] = $item;
    }
    update_option( 'smp_kalipare_quotes', $quotes, false );
    smp_islam_kalipare_quote_redirect( 'success' );
}
add_action( 'admin_post_smp_quote_save', 'smp_islam_kalipare_quote_save' );

function smp_islam_kalipare_quote_delete() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_quote_delete' ) ) {
        smp_islam_kalipare_quote_redirect( 'failed' );
    }
    $id = isset( $_GET['item_id'] ) ? sanitize_key( wp_unslash( $_GET['item_id'] ) ) : '';
    $quotes = array_values( array_filter( smp_islam_kalipare_quotes_options(), function ( $quote ) use ( $id ) {
        return isset( $quote['id'] ) && $quote['id'] !== $id;
    } ) );
    if ( empty( $quotes ) ) {
        smp_islam_kalipare_quote_redirect( 'failed' );
    }
    $has_active = false;
    foreach ( $quotes as $quote ) {
        if ( ! empty( $quote['active'] ) ) {
            $has_active = true;
            break;
        }
    }
    if ( ! $has_active ) {
        $quotes[0]['active'] = 1;
    }
    update_option( 'smp_kalipare_quotes', $quotes, false );
    smp_islam_kalipare_quote_redirect( 'deleted' );
}
add_action( 'admin_post_smp_quote_delete', 'smp_islam_kalipare_quote_delete' );

function smp_islam_kalipare_quote_activate() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_quote_activate' ) ) {
        smp_islam_kalipare_quote_redirect( 'failed' );
    }
    $id = isset( $_GET['item_id'] ) ? sanitize_key( wp_unslash( $_GET['item_id'] ) ) : '';
    $quotes = smp_islam_kalipare_quotes_options();
    foreach ( $quotes as &$quote ) {
        $quote['active'] = isset( $quote['id'] ) && $quote['id'] === $id ? 1 : 0;
    }
    unset( $quote );
    update_option( 'smp_kalipare_quotes', $quotes, false );
    smp_islam_kalipare_quote_redirect( 'success' );
}
add_action( 'admin_post_smp_quote_activate', 'smp_islam_kalipare_quote_activate' );

function smp_islam_kalipare_quote_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $quotes = smp_islam_kalipare_quotes_options();
    $edit_id = isset( $_GET['edit'] ) ? sanitize_key( wp_unslash( $_GET['edit'] ) ) : '';
    $editing = null;
    foreach ( $quotes as $quote ) {
        if ( isset( $quote['id'] ) && $quote['id'] === $edit_id ) {
            $editing = $quote;
            break;
        }
    }
    $status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
    ?>
    <div class="wrap">
        <div class="smp-quote-page-heading">
            <h1>Quote</h1>
            <?php if ( 'success' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-quote-save-notice" role="status"><p>Berhasil merubah Quote.</p></div>
            <?php elseif ( 'deleted' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-quote-save-notice" role="status"><p>Berhasil menghapus Quote.</p></div>
            <?php elseif ( 'failed' === $status ) : ?>
                <div class="notice notice-error is-dismissible smp-quote-save-notice" role="alert"><p>Gagal merubah Quote.</p></div>
            <?php endif; ?>
        </div>
        <p class="description">Kelola kutipan yang ditampilkan pada banner Quote.</p>
        <div class="smp-quote-layout">
            <table class="widefat striped">
                <thead><tr><th>Tulisan</th><th>Sumber</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ( $quotes as $quote ) :
                    $edit_url = add_query_arg( array( 'page' => 'smp-quote', 'edit' => $quote['id'] ), admin_url( 'admin.php' ) );
                    $activate_url = wp_nonce_url( add_query_arg( array( 'action' => 'smp_quote_activate', 'item_id' => $quote['id'] ), admin_url( 'admin-post.php' ) ), 'smp_quote_activate' );
                    $delete_url = wp_nonce_url( add_query_arg( array( 'action' => 'smp_quote_delete', 'item_id' => $quote['id'] ), admin_url( 'admin-post.php' ) ), 'smp_quote_delete' );
                ?>
                    <tr>
                        <td><?php echo esc_html( $quote['text'] ); ?></td>
                        <td><?php echo esc_html( $quote['source'] ); ?></td>
                        <td><?php echo ! empty( $quote['active'] ) ? '<span class="dashicons dashicons-yes-alt"></span> Aktif' : 'Tidak aktif'; ?></td>
                        <td>
                            <a class="button button-small" href="<?php echo esc_url( $edit_url ); ?>">Edit</a>
                            <?php if ( empty( $quote['active'] ) ) : ?><a class="button button-small" href="<?php echo esc_url( $activate_url ); ?>">Aktifkan</a><?php endif; ?>
                            <a class="button button-small" href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('Hapus Quote ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <form class="smp-quote-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <h2><?php echo $editing ? 'Edit Quote' : 'Tambah Quote'; ?></h2>
                <input type="hidden" name="action" value="smp_quote_save">
                <input type="hidden" name="quote_id" value="<?php echo esc_attr( $editing['id'] ?? '' ); ?>">
                <?php wp_nonce_field( 'smp_quote_save' ); ?>
                <p><label><strong>Tulisan</strong></label><textarea name="quote_text" rows="7" required><?php echo esc_textarea( $editing['text'] ?? '' ); ?></textarea></p>
                <p><label><strong>Sumber / Tagline</strong></label><input type="text" name="quote_source" value="<?php echo esc_attr( $editing['source'] ?? '' ); ?>"></p>
                <p><?php submit_button( $editing ? 'Perbarui Quote' : 'Tambah Quote', 'primary', 'submit', false ); ?>
                <?php if ( $editing ) : ?> <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=smp-quote' ) ); ?>">Batal</a><?php endif; ?></p>
            </form>
        </div>
    </div>
    <script>
    window.setTimeout(function () {
        document.querySelectorAll('.smp-quote-save-notice').forEach(function (notice) {
            notice.style.transition = 'opacity 0.3s ease';
            notice.style.opacity = '0';
            window.setTimeout(function () { notice.remove(); }, 300);
        });
    }, 5000);
    </script>
    <?php
}

/**
 * Manajemen Sejarah Sekolah.
 */
function smp_islam_kalipare_history_defaults() {
    return array(
        array( 'id' => 'sejarah-1998', 'year' => '1998', 'title' => 'Pendirian Awal Sekolah', 'description' => 'Berawal dari kepedulian para tokoh masyarakat dan ulama Kecamatan Kalipare terhadap pentingnya pendidikan Islam tingkat menengah yang terjangkau dan bermutu.' ),
        array( 'id' => 'sejarah-2008', 'year' => '2008', 'title' => 'Pengembangan Gedung & Fasilitas', 'description' => 'Pembangunan gedung ruang kelas baru, masjid sekolah sebagai pusat ibadah, serta laboratorium dasar untuk menunjang proses belajar mengajar yang lebih representatif.' ),
        array( 'id' => 'sejarah-2016', 'year' => '2016', 'title' => 'Meraih Akreditasi A', 'description' => 'Berhasil memperoleh predikat Akreditasi A (Unggul) sebagai bukti komitmen peningkatan mutu manajemen sekolah, kompetensi pendidik, dan prestasi peserta didik.' ),
        array( 'id' => 'sejarah-2022', 'year' => '2022 – Sekarang', 'title' => 'Era Digital & Kurikulum Merdeka', 'description' => "Integrasi Kurikulum Merdeka, penguatan program Tahfidz Al-Qur'an, dan digitalisasi layanan sekolah melalui laboratorium komputer modern serta sistem informasi terpadu." ),
    );
}

function smp_islam_kalipare_history_options() {
    $data = get_option( 'smp_kalipare_history', null );
    if ( ! is_array( $data ) ) {
        return smp_islam_kalipare_history_defaults();
    }
    $normalized = array();
    foreach ( $data as $item ) {
        if ( ! is_array( $item ) ) {
            continue;
        }
        $item = array(
            'id' => isset( $item['id'] ) ? sanitize_key( $item['id'] ) : '',
            'year' => isset( $item['year'] ) ? sanitize_text_field( wp_unslash( $item['year'] ) ) : '',
            'title' => isset( $item['title'] ) ? sanitize_text_field( wp_unslash( $item['title'] ) ) : '',
            'description' => isset( $item['description'] ) ? sanitize_textarea_field( wp_unslash( $item['description'] ) ) : '',
        );
        if ( '' !== $item['id'] && '' !== $item['year'] && '' !== $item['title'] ) {
            $normalized[] = $item;
        }
    }
    return $normalized ?: smp_islam_kalipare_history_defaults();
}

function smp_islam_kalipare_history_redirect( $status ) {
    wp_safe_redirect( add_query_arg( array( 'page' => 'smp-sejarah-sekolah', 'status' => $status ), admin_url( 'admin.php' ) ) );
    exit;
}

function smp_islam_kalipare_history_admin_menu() {
    add_menu_page(
        'Sejarah Sekolah',
        'Sejarah Sekolah',
        'manage_options',
        'smp-sejarah-sekolah',
        'smp_islam_kalipare_history_admin_page',
        'dashicons-calendar-alt',
        55
    );
}
add_action( 'admin_menu', 'smp_islam_kalipare_history_admin_menu' );

function smp_islam_kalipare_history_admin_assets( $hook ) {
    if ( 'toplevel_page_smp-sejarah-sekolah' !== $hook ) {
        return;
    }
    wp_add_inline_style(
        'common',
        '
        .smp-history-page-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;max-width:1500px;min-height:64px}
        .smp-history-page-heading h1{margin:0;color:#1d2327}
        .smp-history-save-notice{position:static;box-sizing:border-box;flex:0 1 520px;width:520px;max-width:520px;margin:0}
        .smp-history-layout{display:grid;grid-template-columns:minmax(0,1fr) 380px;gap:24px;align-items:start;max-width:1500px}
        .smp-history-form{background:#fff;border:1px solid #c3c4c7;padding:16px}
        .smp-history-form input[type=text],.smp-history-form textarea{width:100%}
        @media screen and (max-width:1100px){.smp-history-layout{grid-template-columns:minmax(0,1fr)}}
        @media screen and (max-width:782px){.smp-history-save-notice{flex:1 1 auto;width:100%;max-width:none}.smp-history-page-heading{align-items:flex-start;flex-direction:column}}
        '
    );
}
add_action( 'admin_enqueue_scripts', 'smp_islam_kalipare_history_admin_assets' );

function smp_islam_kalipare_history_save() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_history_save' ) ) {
        smp_islam_kalipare_history_redirect( 'failed' );
    }
    $id = isset( $_POST['history_id'] ) ? sanitize_key( wp_unslash( $_POST['history_id'] ) ) : '';
    $year = isset( $_POST['history_year'] ) ? sanitize_text_field( wp_unslash( $_POST['history_year'] ) ) : '';
    $title = isset( $_POST['history_title'] ) ? sanitize_text_field( wp_unslash( $_POST['history_title'] ) ) : '';
    $description = isset( $_POST['history_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['history_description'] ) ) : '';
    if ( '' === $year || '' === $title ) {
        smp_islam_kalipare_history_redirect( 'failed' );
    }

    $history = smp_islam_kalipare_history_options();
    $history_id = $id ?: sanitize_title( $year . '-' . $title ) . '-' . wp_rand( 10000, 99999 );
    $item = array( 'id' => $history_id, 'year' => $year, 'title' => $title, 'description' => $description );
    $found = false;
    foreach ( $history as $index => $existing ) {
        if ( isset( $existing['id'] ) && $existing['id'] === $history_id ) {
            $history[ $index ] = $item;
            $found = true;
            break;
        }
    }
    if ( ! $found ) {
        $history[] = $item;
    }
    update_option( 'smp_kalipare_history', $history, false );
    smp_islam_kalipare_history_redirect( 'success' );
}
add_action( 'admin_post_smp_history_save', 'smp_islam_kalipare_history_save' );

function smp_islam_kalipare_history_delete() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_history_delete' ) ) {
        smp_islam_kalipare_history_redirect( 'failed' );
    }
    $id = isset( $_GET['item_id'] ) ? sanitize_key( wp_unslash( $_GET['item_id'] ) ) : '';
    $history = array_values( array_filter( smp_islam_kalipare_history_options(), function ( $item ) use ( $id ) {
        return isset( $item['id'] ) && $item['id'] !== $id;
    } ) );
    if ( empty( $history ) ) {
        smp_islam_kalipare_history_redirect( 'failed' );
    }
    update_option( 'smp_kalipare_history', $history, false );
    smp_islam_kalipare_history_redirect( 'deleted' );
}
add_action( 'admin_post_smp_history_delete', 'smp_islam_kalipare_history_delete' );

function smp_islam_kalipare_history_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $history = smp_islam_kalipare_history_options();
    $edit_id = isset( $_GET['edit'] ) ? sanitize_key( wp_unslash( $_GET['edit'] ) ) : '';
    $editing = null;
    foreach ( $history as $item ) {
        if ( isset( $item['id'] ) && $item['id'] === $edit_id ) {
            $editing = $item;
            break;
        }
    }
    $status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
    ?>
    <div class="wrap">
        <div class="smp-history-page-heading">
            <h1>Sejarah Sekolah</h1>
            <?php if ( 'success' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-history-save-notice" role="status"><p>Berhasil merubah Sejarah Sekolah.</p></div>
            <?php elseif ( 'deleted' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-history-save-notice" role="status"><p>Berhasil menghapus Sejarah Sekolah.</p></div>
            <?php elseif ( 'failed' === $status ) : ?>
                <div class="notice notice-error is-dismissible smp-history-save-notice" role="alert"><p>Gagal merubah Sejarah Sekolah.</p></div>
            <?php endif; ?>
        </div>
        <p class="description">Kelola item timeline Sejarah Sekolah.</p>
        <div class="smp-history-layout">
            <table class="widefat striped">
                <thead><tr><th>Tahun</th><th>Judul</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ( $history as $item ) :
                    $edit_url = add_query_arg( array( 'page' => 'smp-sejarah-sekolah', 'edit' => $item['id'] ), admin_url( 'admin.php' ) );
                    $delete_url = wp_nonce_url( add_query_arg( array( 'action' => 'smp_history_delete', 'item_id' => $item['id'] ), admin_url( 'admin-post.php' ) ), 'smp_history_delete' );
                ?>
                    <tr>
                        <td><strong><?php echo esc_html( $item['year'] ); ?></strong></td>
                        <td><?php echo esc_html( $item['title'] ); ?></td>
                        <td>
                            <a class="button button-small" href="<?php echo esc_url( $edit_url ); ?>">Edit</a>
                            <a class="button button-small" href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('Hapus item sejarah ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <form class="smp-history-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <h2><?php echo $editing ? 'Edit Sejarah' : 'Tambah Sejarah'; ?></h2>
                <input type="hidden" name="action" value="smp_history_save">
                <input type="hidden" name="history_id" value="<?php echo esc_attr( $editing['id'] ?? '' ); ?>">
                <?php wp_nonce_field( 'smp_history_save' ); ?>
                <p><label><strong>Tahun / Periode</strong></label><input type="text" name="history_year" value="<?php echo esc_attr( $editing['year'] ?? '' ); ?>" required></p>
                <p><label><strong>Judul</strong></label><input type="text" name="history_title" value="<?php echo esc_attr( $editing['title'] ?? '' ); ?>" required></p>
                <p><label><strong>Deskripsi</strong></label><textarea name="history_description" rows="7"><?php echo esc_textarea( $editing['description'] ?? '' ); ?></textarea></p>
                <p><?php submit_button( $editing ? 'Perbarui Sejarah' : 'Tambah Sejarah', 'primary', 'submit', false ); ?>
                <?php if ( $editing ) : ?> <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=smp-sejarah-sekolah' ) ); ?>">Batal</a><?php endif; ?></p>
            </form>
        </div>
    </div>
    <script>
    window.setTimeout(function () {
        document.querySelectorAll('.smp-history-save-notice').forEach(function (notice) {
            notice.style.transition = 'opacity 0.3s ease';
            notice.style.opacity = '0';
            window.setTimeout(function () { notice.remove(); }, 300);
        });
    }, 5000);
    </script>
    <?php
}

/**
 * Manajemen Visi & Misi.
 */
function smp_islam_kalipare_vision_mission_defaults() {
    return array(
        'vision' => 'Terwujudnya peserta didik yang unggul dalam prestasi akademik dan non-akademik, berlandaskan iman, takwa, penguasaan IPTEK, serta berakhlak mulia.',
        'missions' => array(
            array( 'id' => 'misi-1', 'text' => 'Melaksanakan pembelajaran berbasis Kurikulum Merdeka yang aktif dan inovatif.' ),
            array( 'id' => 'misi-2', 'text' => "Menyelenggarakan pembinaan Tahfidz Al-Qur'an dan pembiasaan ibadah harian." ),
            array( 'id' => 'misi-3', 'text' => 'Mengembangkan literasi digital serta bakat siswa melalui kegiatan ekstrakurikuler.' ),
        ),
    );
}

function smp_islam_kalipare_vision_mission_options() {
    $data = get_option( 'smp_kalipare_vision_mission', null );
    $defaults = smp_islam_kalipare_vision_mission_defaults();
    if ( ! is_array( $data ) ) {
        return $defaults;
    }

    $missions = array();
    if ( isset( $data['missions'] ) && is_array( $data['missions'] ) ) {
        foreach ( $data['missions'] as $mission ) {
            if ( ! is_array( $mission ) ) {
                continue;
            }
            $id = isset( $mission['id'] ) ? sanitize_key( $mission['id'] ) : '';
            $text = isset( $mission['text'] ) ? sanitize_text_field( wp_unslash( $mission['text'] ) ) : '';
            if ( '' !== $id && '' !== $text ) {
                $missions[] = array( 'id' => $id, 'text' => $text );
            }
        }
    }

    return array(
        'vision' => isset( $data['vision'] ) ? sanitize_textarea_field( wp_unslash( $data['vision'] ) ) : $defaults['vision'],
        'missions' => $missions ?: $defaults['missions'],
    );
}

function smp_islam_kalipare_vision_mission_redirect( $status ) {
    wp_safe_redirect( add_query_arg( array( 'page' => 'smp-visi-misi', 'status' => $status ), admin_url( 'admin.php' ) ) );
    exit;
}

function smp_islam_kalipare_vision_mission_admin_menu() {
    add_menu_page(
        'Visi & Misi',
        'Visi & Misi',
        'manage_options',
        'smp-visi-misi',
        'smp_islam_kalipare_vision_mission_admin_page',
        'dashicons-awards',
        54
    );
}
add_action( 'admin_menu', 'smp_islam_kalipare_vision_mission_admin_menu' );

function smp_islam_kalipare_vision_mission_admin_assets( $hook ) {
    if ( 'toplevel_page_smp-visi-misi' !== $hook ) {
        return;
    }
    wp_add_inline_style(
        'common',
        '
        .smp-vm-page-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;max-width:1500px;min-height:64px}
        .smp-vm-page-heading h1{margin:0;color:#1d2327}
        .smp-vm-save-notice{position:static;box-sizing:border-box;flex:0 1 520px;width:520px;max-width:520px;margin:0}
        .smp-vm-layout{display:grid;grid-template-columns:minmax(0,1fr) 380px;gap:24px;align-items:start;max-width:1500px}
        .smp-vm-form{background:#fff;border:1px solid #c3c4c7;padding:16px}
        .smp-vm-form input[type=text],.smp-vm-form textarea{width:100%}
        @media screen and (max-width:1100px){.smp-vm-layout{grid-template-columns:minmax(0,1fr)}}
        @media screen and (max-width:782px){.smp-vm-save-notice{flex:1 1 auto;width:100%;max-width:none}.smp-vm-page-heading{align-items:flex-start;flex-direction:column}}
        '
    );
}
add_action( 'admin_enqueue_scripts', 'smp_islam_kalipare_vision_mission_admin_assets' );

function smp_islam_kalipare_vision_mission_save() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_vm_save' ) ) {
        smp_islam_kalipare_vision_mission_redirect( 'failed' );
    }

    $vision = isset( $_POST['vm_vision'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vm_vision'] ) ) : null;
    $mission_id = isset( $_POST['mission_id'] ) ? sanitize_key( wp_unslash( $_POST['mission_id'] ) ) : '';
    $mission_text = isset( $_POST['mission_text'] ) ? sanitize_text_field( wp_unslash( $_POST['mission_text'] ) ) : '';
    $options = smp_islam_kalipare_vision_mission_options();

    if ( null !== $vision ) {
        $options['vision'] = $vision;
    }
    if ( '' !== $mission_text ) {
        $mission_id = $mission_id ?: sanitize_title( $mission_text ) . '-' . wp_rand( 10000, 99999 );
        $found = false;
        foreach ( $options['missions'] as $index => $mission ) {
            if ( $mission['id'] === $mission_id ) {
                $options['missions'][ $index ]['text'] = $mission_text;
                $found = true;
                break;
            }
        }
        if ( ! $found ) {
            $options['missions'][] = array( 'id' => $mission_id, 'text' => $mission_text );
        }
    }

    update_option( 'smp_kalipare_vision_mission', $options, false );
    smp_islam_kalipare_vision_mission_redirect( 'success' );
}
add_action( 'admin_post_smp_vm_save', 'smp_islam_kalipare_vision_mission_save' );

function smp_islam_kalipare_mission_delete() {
    if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'smp_vm_delete' ) ) {
        smp_islam_kalipare_vision_mission_redirect( 'failed' );
    }
    $id = isset( $_GET['item_id'] ) ? sanitize_key( wp_unslash( $_GET['item_id'] ) ) : '';
    $options = smp_islam_kalipare_vision_mission_options();
    $options['missions'] = array_values( array_filter( $options['missions'], function ( $mission ) use ( $id ) {
        return $mission['id'] !== $id;
    } ) );
    update_option( 'smp_kalipare_vision_mission', $options, false );
    smp_islam_kalipare_vision_mission_redirect( 'deleted' );
}
add_action( 'admin_post_smp_vm_delete', 'smp_islam_kalipare_mission_delete' );

function smp_islam_kalipare_vision_mission_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $options = smp_islam_kalipare_vision_mission_options();
    $edit_id = isset( $_GET['edit'] ) ? sanitize_key( wp_unslash( $_GET['edit'] ) ) : '';
    $editing = null;
    foreach ( $options['missions'] as $mission ) {
        if ( $mission['id'] === $edit_id ) {
            $editing = $mission;
            break;
        }
    }
    $status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
    ?>
    <div class="wrap">
        <div class="smp-vm-page-heading">
            <h1>Visi &amp; Misi</h1>
            <?php if ( 'success' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-vm-save-notice" role="status"><p>Berhasil merubah Visi &amp; Misi.</p></div>
            <?php elseif ( 'deleted' === $status ) : ?>
                <div class="notice notice-success is-dismissible smp-vm-save-notice" role="status"><p>Berhasil menghapus Misi.</p></div>
            <?php elseif ( 'failed' === $status ) : ?>
                <div class="notice notice-error is-dismissible smp-vm-save-notice" role="alert"><p>Gagal merubah Visi &amp; Misi.</p></div>
            <?php endif; ?>
        </div>
        <p class="description">Kelola teks Visi dan item Misi sekolah.</p>
        <div class="smp-vm-layout">
            <table class="widefat striped">
                <thead><tr><th>Misi</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ( $options['missions'] as $mission ) :
                    $edit_url = add_query_arg( array( 'page' => 'smp-visi-misi', 'edit' => $mission['id'] ), admin_url( 'admin.php' ) );
                    $delete_url = wp_nonce_url( add_query_arg( array( 'action' => 'smp_vm_delete', 'item_id' => $mission['id'] ), admin_url( 'admin-post.php' ) ), 'smp_vm_delete' );
                ?>
                    <tr>
                        <td><?php echo esc_html( $mission['text'] ); ?></td>
                        <td>
                            <a class="button button-small" href="<?php echo esc_url( $edit_url ); ?>">Edit</a>
                            <a class="button button-small" href="<?php echo esc_url( $delete_url ); ?>" onclick="return confirm('Hapus misi ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <form class="smp-vm-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <h2><?php echo $editing ? 'Edit Misi' : 'Tambah / Ubah'; ?></h2>
                <input type="hidden" name="action" value="smp_vm_save">
                <input type="hidden" name="mission_id" value="<?php echo esc_attr( $editing['id'] ?? '' ); ?>">
                <?php wp_nonce_field( 'smp_vm_save' ); ?>
                <p><label><strong>Visi Sekolah</strong></label><textarea name="vm_vision" rows="6"><?php echo esc_textarea( $options['vision'] ); ?></textarea></p>
                <p><label><strong><?php echo $editing ? 'Teks Misi' : 'Tambah Misi'; ?></strong></label><textarea name="mission_text" rows="4"><?php echo esc_textarea( $editing['text'] ?? '' ); ?></textarea></p>
                <p><?php submit_button( $editing ? 'Perbarui Misi' : 'Simpan Visi / Tambah Misi', 'primary', 'submit', false ); ?>
                <?php if ( $editing ) : ?> <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=smp-visi-misi' ) ); ?>">Batal</a><?php endif; ?></p>
            </form>
        </div>
    </div>
    <script>
    window.setTimeout(function () {
        document.querySelectorAll('.smp-vm-save-notice').forEach(function (notice) {
            notice.style.transition = 'opacity 0.3s ease';
            notice.style.opacity = '0';
            window.setTimeout(function () { notice.remove(); }, 300);
        });
    }, 5000);
    </script>
    <?php
}
