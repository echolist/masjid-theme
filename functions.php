<?php
/**
 * Masjid Premium Theme Functions and Definitions
 *
 * @package Masjid_Premium_Theme
 * @since 1.0.0
 */

if ( ! function_exists( 'masjid_premium_setup' ) ) :
    /**
     * Menyiapkan fitur bawaan tema kustom.
     */
    function masjid_premium_setup() {
        // Mendukung judul halaman dinamis untuk SEO
        add_theme_support( 'title-tag' );

        // Mengaktifkan gambar unggulan (Post Thumbnails)
        add_theme_support( 'post-thumbnails' );

        // Mendaftarkan menu navigasi utama
        register_nav_menus( array(
            'primary' => esc_html__( 'Menu Utama', 'masjid-premium-theme' ),
        ) );

        // Dukungan markup HTML5 semantik
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );
    }
endif;
add_action( 'after_setup_theme', 'masjid_premium_setup' );

/**
 * Enqueue styles and scripts secara efisien.
 */
function masjid_premium_scripts() {
    wp_enqueue_style( 'masjid-premium-style', get_stylesheet_uri(), array(), '1.0.0' );

    wp_enqueue_style( 'masjid-premium-fonts', 'https://fonts.googleapis.com/css2?family=Amiri:ital@0;1&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap', array(), null );

    wp_enqueue_script( 'masjid-premium-script', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'masjid_premium_scripts' );

/**
 * Filter untuk menambahkan atribut 'defer' pada pemuatan skrip JS tema
 */
function masjid_premium_defer_scripts( $tag, $handle, $src ) {
    if ( 'masjid-premium-script' === $handle ) {
        return '<script src="' . esc_url( $src ) . '" defer></script>' . "\n";
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'masjid_premium_defer_scripts', 10, 3 );


/* ==========================================================================
   OPTIMASI KECEPATAN - PENGHILANGAN BLOAT BAWAAN WORDPRESS
   ========================================================================== */

/**
 * Menonaktifkan skrip & gaya emoji bawaan WordPress yang memperlambat LCP.
 */
function masjid_premium_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    
    add_filter( 'tiny_mce_plugins', 'masjid_premium_disable_emojis_tinymce' );
    add_filter( 'wp_resource_hints', 'masjid_premium_disable_emojis_resource_hints', 10, 2 );
}
add_action( 'init', 'masjid_premium_disable_emojis' );

function masjid_premium_disable_emojis_tinymce( $plugins ) {
    if ( is_array( $plugins ) ) {
        return array_diff( $plugins, array( 'wpemoji' ) );
    }
    return array();
}

function masjid_premium_disable_emojis_resource_hints( $hints, $relation_type ) {
    if ( 'dns-prefetch' === $relation_type ) {
        $emoji_svg_url = apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/2.2.1/svg/' );
        $hints = array_diff( $hints, array( $emoji_svg_url ) );
    }
    return $hints;
}

// Menghapus link generator WP, RSD, wlwmanifest, dan shortlink dari head
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10, 0 );

/* ==========================================================================
   FUNGSI BANTU FORMAT NOMOR WA
   ========================================================================== */

function masjid_premium_format_wa( $number ) {
    $number = preg_replace( '/[^0-9]/', '', $number );
    if ( substr( $number, 0, 2 ) === '62' ) {
        $number = '+62 ' . substr( $number, 2, 3 ) . ' ' . substr( $number, 5, 4 ) . ' ' . substr( $number, 9 );
    }
    return trim( $number );
}


/* ==========================================================================
   REGISTRASI CUSTOM LOGO (WP CUSTOMIZER)
   ========================================================================== */

function masjid_premium_custom_logo_setup() {
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 60,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array( 'brand-name', 'brand-sub' ),
    ) );
}
add_action( 'after_setup_theme', 'masjid_premium_custom_logo_setup' );


/* ==========================================================================
   THEME CUSTOMIZER - INFORMASI MASJID
   ========================================================================== */

function masjid_premium_customizer_register( $wp_customize ) {

    /* -----------------------------------------------------------------------
       SECTION: INFORMASI BANK / DONASI
       ----------------------------------------------------------------------- */

    $wp_customize->add_section( 'masjid_premium_bank', array(
        'title'    => __( 'Info Rekening Donasi', 'masjid-premium-theme' ),
        'priority' => 130,
    ) );

    $wp_customize->add_setting( 'bank_name', array(
        'default'           => 'Bank Syariah Indonesia (BSI)',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'bank_name', array(
        'label'   => __( 'Nama Bank', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_bank',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'bank_account', array(
        'default'           => '714 888 1234',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'bank_account', array(
        'label'   => __( 'No. Rekening', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_bank',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'bank_holder', array(
        'default'           => 'a.n. Yayasan Masjid',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'bank_holder', array(
        'label'   => __( 'Atas Nama', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_bank',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'qris_image', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new \WP_Customize_Media_Control( $wp_customize, 'qris_image', array(
        'label'     => __( 'Upload Gambar QRIS', 'masjid-premium-theme' ),
        'section'   => 'masjid_premium_bank',
        'mime_type' => 'image',
    ) ) );

    $wp_customize->add_setting( 'donation_title', array(
        'default'           => 'Mari Salurkan Infaq Terbaik Anda',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'donation_title', array(
        'label'   => __( 'Judul CTA Donasi', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_bank',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'donation_description', array(
        'default'           => 'Dukung kegiatan dakwah, operasional harian, serta pembinaan generasi Islami demi kemaslahatan jamaah.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'donation_description', array(
        'label'   => __( 'Deskripsi CTA Donasi', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_bank',
        'type'    => 'textarea',
    ) );


    /* -----------------------------------------------------------------------
       SECTION: WHATSAPP CHAT
       ----------------------------------------------------------------------- */

    $wp_customize->add_section( 'masjid_premium_wa', array(
        'title'    => __( 'WhatsApp Chat', 'masjid-premium-theme' ),
        'priority' => 125,
    ) );

    $wp_customize->add_setting( 'wa_number', array(
        'default'           => '62888812345678',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'wa_number', array(
        'label'       => __( 'Nomor WhatsApp (dengan kode negara, tanpa +)', 'masjid-premium-theme' ),
        'description' => __( 'Contoh: 62888812345678', 'masjid-premium-theme' ),
        'section'     => 'masjid_premium_wa',
        'type'        => 'text',
    ) );

    $wp_customize->add_setting( 'wa_message', array(
        'default'           => 'Assalamualaikum wr wb, saya ingin bertanya tentang masjid ini.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'wa_message', array(
        'label'   => __( 'Pesan Default', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_wa',
        'type'    => 'textarea',
    ) );


    /* -----------------------------------------------------------------------
       SECTION: MEDIA SOSIAL
       ----------------------------------------------------------------------- */

    $wp_customize->add_section( 'masjid_premium_social', array(
        'title'    => __( 'Media Sosial', 'masjid-premium-theme' ),
        'priority' => 110,
    ) );

    $socials = array(
        'social_youtube'   => array( 'label' => 'YouTube', 'default' => '#' ),
        'social_instagram' => array( 'label' => 'Instagram', 'default' => '#' ),
        'social_facebook'  => array( 'label' => 'Facebook', 'default' => '#' ),
    );

    foreach ( $socials as $key => $data ) {
        $wp_customize->add_setting( $key, array(
            'default'           => $data['default'],
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ) );
        $wp_customize->add_control( $key, array(
            'label'   => sprintf( __( 'URL %s', 'masjid-premium-theme' ), $data['label'] ),
            'section' => 'masjid_premium_social',
            'type'    => 'url',
        ) );
    }


    /* -----------------------------------------------------------------------
       SECTION: GOOGLE MAPS
       ----------------------------------------------------------------------- */

    $wp_customize->add_section( 'masjid_premium_map', array(
        'title'    => __( 'Google Maps', 'masjid-premium-theme' ),
        'priority' => 115,
    ) );

    $wp_customize->add_setting( 'map_embed_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'map_embed_url', array(
        'label'       => __( 'Embed URL Google Maps', 'masjid-premium-theme' ),
        'description' => __( 'Dapatkan dari Google Maps > Bagikan > Sematkan peta. Copy URL src dari iframe.', 'masjid-premium-theme' ),
        'section'     => 'masjid_premium_map',
        'type'        => 'url',
    ) );

    $wp_customize->add_setting( 'map_marker_link', array(
        'default'           => 'https://maps.google.com',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'map_marker_link', array(
        'label'   => __( 'URL Tombol "Buka di Google Maps"', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_map',
        'type'    => 'url',
    ) );


    /* -----------------------------------------------------------------------
       SECTION: KONTAK & ALAMAT
       ----------------------------------------------------------------------- */

    $wp_customize->add_section( 'masjid_premium_contact', array(
        'title'    => __( 'Kontak & Alamat', 'masjid-premium-theme' ),
        'priority' => 120,
    ) );

    $wp_customize->add_setting( 'contact_address', array(
        'default'           => 'Jl. Kaliurang KM 5.6, Sleman, Daerah Istimewa Yogyakarta 55281',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'contact_address', array(
        'label'   => __( 'Alamat Lengkap', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_contact',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'contact_email', array(
        'default'           => 'info@masjid.example.com',
        'sanitize_callback' => 'sanitize_email',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'contact_email', array(
        'label'   => __( 'Email Resmi', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_contact',
        'type'    => 'text',
    ) );


    /* -----------------------------------------------------------------------
       SECTION: TENTANG KAMI (via Post)
       ----------------------------------------------------------------------- */

    $wp_customize->add_section( 'masjid_premium_about', array(
        'title'    => __( 'Tentang Kami', 'masjid-premium-theme' ),
        'priority' => 140,
    ) );

    $categories = get_categories( array( 'hide_empty' => false ) );
    $cat_choices = array( '' => __( 'Pilih Kategori', 'masjid-premium-theme' ) );
    foreach ( $categories as $cat ) {
        $cat_choices[ $cat->slug ] = $cat->name;
    }

    $wp_customize->add_setting( 'about_category', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'about_category', array(
        'label'   => __( 'Kategori Artikel Tentang Kami', 'masjid-premium-theme' ),
        'description' => __( 'Pilih kategori. Post terbaru dari kategori ini akan ditampilkan di bagian Tentang Kami.', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_about',
        'type'    => 'select',
        'choices' => $cat_choices,
    ) );

    $wp_customize->add_setting( 'about_post_count', array(
        'default'           => '1',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'about_post_count', array(
        'label'   => __( 'Jumlah Post yang Ditampilkan', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_about',
        'type'    => 'number',
        'input_attrs' => array( 'min' => 1, 'max' => 5 ),
    ) );

    /* -- Statistik -- */

    $wp_customize->add_setting( 'stat_jamaah', array(
        'default'           => '800+',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'stat_jamaah', array(
        'label'   => __( 'Statistik: Kapasitas Jamaah', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_about',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'stat_kajian', array(
        'default'           => '12',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'stat_kajian', array(
        'label'   => __( 'Statistik: Kajian Rutin / Bulan', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_about',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'stat_santri', array(
        'default'           => '150+',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'stat_santri', array(
        'label'   => __( 'Statistik: Santri TPA Aktif', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_about',
        'type'    => 'text',
    ) );


    /* -----------------------------------------------------------------------
       SECTION: HERO BANNER (Siluet Background, Judul & Subjudul)
       ----------------------------------------------------------------------- */

    $wp_customize->add_section( 'masjid_premium_hero', array(
        'title'    => __( 'Hero Banner', 'masjid-premium-theme' ),
        'priority' => 105,
    ) );

    $wp_customize->add_setting( 'hero_background', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new \WP_Customize_Media_Control( $wp_customize, 'hero_background', array(
        'label'     => __( 'Upload Gambar Siluet Background', 'masjid-premium-theme' ),
        'description' => __( 'Upload gambar siluet masjid atau latar hero. Ukuran ideal: 1920x1080px.', 'masjid-premium-theme' ),
        'section'   => 'masjid_premium_hero',
        'mime_type' => 'image',
    ) ) );

    $wp_customize->add_setting( 'hero_title', array(
        'default'           => 'Masjid & TPA',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'hero_title', array(
        'label'   => __( 'Judul Hero', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'hero_tagline', array(
        'default'           => 'Membangun Umat yang Bertaqwa, Amanah, dan Berwawasan Luas berlandaskan Al-Qur\'an dan Sunnah.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( 'hero_tagline', array(
        'label'   => __( 'Subtitle / Tagline Hero', 'masjid-premium-theme' ),
        'section' => 'masjid_premium_hero',
        'type'    => 'textarea',
    ) );
}
add_action( 'customize_register', 'masjid_premium_customizer_register' );


/* ==========================================================================
   SEMUA CPT, META BOXES, DAN FUNGSI KEUANGAN DARI PLUGIN
   "Masjid Premium - Manajemen Masjid"
   ==========================================================================
   Silakan aktifkan plugin pendamping untuk mengelola:
     - Manajemen Kajian (CPT: kajian)
     - Manajemen Keuangan (CPT: laporan_keuangan)
     - Kegiatan TPA (CPT: tpa_kegiatan)
   ========================================================================== */
