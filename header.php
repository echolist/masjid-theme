<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- Resource hints to speed up DNS lookup of Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <!-- Header Navigation -->
    <header class="main-header" id="mainHeader">
        <div class="container header-container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <span class="logo-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </span>
                <?php endif; ?>
                <div class="logo-text">
                    <span class="brand-name"><?php bloginfo( 'name' ); ?></span>
                    <span class="brand-sub"><?php bloginfo( 'description' ); ?></span>
                </div>
            </a>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-toggle" id="mobileToggle" aria-label="Buka Menu Navigasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="menu-open">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="menu-close" style="display: none;">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            <!-- Nav Links -->
            <nav class="nav-menu" id="navMenu">
                <?php
                if ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => '',
                        'items_wrap'     => '<ul>%3$s</ul>',
                        'depth'          => 1,
                    ) );
                } else {
                    // Fallback navigasi jika admin belum menyusun menu di WP Admin
                    ?>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#beranda" class="nav-link">Beranda</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#profil" class="nav-link">Profil</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#jadwal" class="nav-link">Kajian</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#keuangan" class="nav-link">Keuangan</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#tpa" class="nav-link">TPA</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#galeri" class="nav-link">Galeri</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#artikel" class="nav-link">Artikel</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#kontak" class="nav-link">Kontak</a></li>
                    </ul>
                    <?php
                }
                ?>
                <div class="nav-cta">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>#keuangan" class="btn btn-gold btn-sm">Donasi</a>
                </div>
            </nav>
        </div>
    </header>
