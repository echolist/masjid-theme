<?php
/**
 * Template halaman utama (Beranda) dinamis untuk Masjid Premium Theme
 *
 * @package Masjid_Premium_Theme
 */

get_header(); ?>

    <!-- Hero Section -->
    <section class="hero-section" id="beranda">
        <?php
        $hero_bg_id = get_theme_mod( 'hero_background', '' );
        if ( $hero_bg_id ) {
            $hero_bg_url = wp_get_attachment_image_url( $hero_bg_id, 'full' );
        }
        $hero_bg_url = $hero_bg_url ?? get_template_directory_uri() . '/images/mosque_hero_bg.png';
        ?>
        <div class="hero-bg" style="background-image: linear-gradient(180deg, var(--color-hero-overlay-start) 0%, var(--color-hero-overlay-end) 100%), url('<?php echo esc_url( $hero_bg_url ); ?>');"></div>
        <div class="container hero-container">
            <div class="hero-content">
                <div class="bismillah-calligraphy">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
                <h1 class="hero-title"><?php echo esc_html( get_theme_mod( 'hero_title', 'Masjid & TPA' ) ); ?></h1>
                <p class="hero-tagline"><?php echo esc_html( get_theme_mod( 'hero_tagline', "Membangun Umat yang Bertaqwa, Amanah, dan Berwawasan Luas berlandaskan Al-Qur'an dan Sunnah." ) ); ?></p>
                <div class="hero-buttons">
                    <a href="#jadwal" class="btn btn-gold">Lihat Jadwal Kajian</a>
                    <a href="#profil" class="btn btn-outline">Kenali Kami</a>
                </div>
            </div>

            <!-- Prayer Times Widget -->
            <div class="prayer-widget glass-panel" id="prayerTimesWidget">
                <div class="widget-header">
                    <div class="widget-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Jadwal Sholat <?php echo esc_html( get_theme_mod( 'prayer_city', 'Jogjakarta' ) ); ?></span>
                    </div>
                    <div class="widget-date" id="widgetDate">23 Mei 2026</div>
                </div>
                <div class="prayer-grid">
                    <div class="prayer-time-card" id="shubuhCard">
                        <span class="prayer-name">Shubuh</span>
                        <span class="prayer-time" id="shubuhTime">04:23</span>
                    </div>
                    <div class="prayer-time-card" id="dhuhurCard">
                        <span class="prayer-name">Dhuhur</span>
                        <span class="prayer-time" id="dhuhurTime">11:39</span>
                    </div>
                    <div class="prayer-time-card" id="asharCard">
                        <span class="prayer-name">Ashar</span>
                        <span class="prayer-time" id="asharTime">14:59</span>
                    </div>
                    <div class="prayer-time-card" id="maghribCard">
                        <span class="prayer-name">Maghrib</span>
                        <span class="prayer-time" id="maghribTime">17:31</span>
                    </div>
                    <div class="prayer-time-card" id="isyaCard">
                        <span class="prayer-name">Isya</span>
                        <span class="prayer-time" id="isyaTime">18:43</span>
                    </div>
                </div>
                <div class="prayer-countdown" id="prayerCountdown">Menghitung mundur ke waktu sholat berikutnya...</div>
            </div>
        </div>
    </section>

    <!-- Profile Section -->
    <section class="section-padding bg-cream" id="profil">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Profil Singkat</span>
                <h2 class="section-title">Masjid</h2>
                <div class="divider-gold"></div>
            </div>

            <?php
            $about_category = get_theme_mod( 'about_category', '' );
            $about_count    = get_theme_mod( 'about_post_count', 1 );
            $about_query    = null;

            if ( $about_category ) {
                $about_query = new WP_Query( array(
                    'category_name'  => $about_category,
                    'posts_per_page' => $about_count,
                    'post_status'    => 'publish',
                ) );
            }

            if ( ! $about_query || ! $about_query->have_posts() ) {
                $about_query = new WP_Query( array(
                    'posts_per_page' => $about_count,
                    'post_status'    => 'publish',
                    'meta_query'     => array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ),
                    'ignore_sticky_posts' => true,
                ) );
            }
            ?>

            <div class="profile-grid">
                <div class="profile-desc">
                    <?php if ( $about_query->have_posts() ) : ?>
                        <?php while ( $about_query->have_posts() ) : $about_query->the_post(); ?>
                            <h3><?php the_title(); ?></h3>
                            <div><?php the_content(); ?></div>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php else : ?>
                        <h3><?php esc_html_e( 'Tentang Masjid', 'masjid-premium-theme' ); ?></h3>
                        <p>Masjid ini berdiri sebagai pusat ibadah, dakwah, dan pembinaan moral umat. Dengan arsitektur yang nyaman dan ramah lingkungan, masjid kami tidak hanya sekadar tempat ibadah sholat lima waktu, namun juga pusat kajian keilmuan Islam dan pemberdayaan ekonomi umat yang amanah.</p>
                        <p>Kami memiliki komitmen penuh terhadap transparansi kepengurusan, pengelolaan dana infaq/sedekah jamaah yang efisien, serta program pendidikan anak-anak melalui Taman Pendidikan Al-Qur'an (TPA) untuk mencetak generasi Qur'ani yang berakhlak mulia.</p>
                    <?php endif; ?>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <span class="stat-num"><?php echo esc_html( get_theme_mod( 'stat_jamaah', '800+' ) ); ?></span>
                            <span class="stat-label">Kapasitas Jamaah</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-num"><?php echo esc_html( get_theme_mod( 'stat_kajian', '12' ) ); ?></span>
                            <span class="stat-label">Kajian Rutin / Bulan</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-num"><?php echo esc_html( get_theme_mod( 'stat_santri', '150+' ) ); ?></span>
                            <span class="stat-label">Santri TPA Aktif</span>
                        </div>
                    </div>
                </div>

                <div class="profile-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <div class="feature-text">
                            <h4>Ibadah Nyaman & Khusyuk</h4>
                            <p>Ruang utama Full AC, karpet tebal berkualitas, sound system jernih, dan area wudhu suci bersih.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                        </div>
                        <div class="feature-text">
                            <h4>Kajian Keilmuan Variatif</h4>
                            <p>Kajian rutin membahas Fikih, Tafsir, Aqidah, Hadits, Tazkiyatun Nafs oleh Ustadz kompeten.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <div class="feature-text">
                            <h4>Taman Pendidikan Al-Qur'an (TPA)</h4>
                            <p>Program mengaji, hafalan juz amma, adab Islami, dan kegiatan kreatif edukatif untuk anak-anak.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kajian Section -->
    <section class="section-padding" id="jadwal">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Jadwal Dakwah</span>
                <h2 class="section-title">Kajian Rutin Masjid</h2>
                <div class="divider-gold"></div>
            </div>

            <!-- Query all Kajian for Dynamic Dropdown & Filter Grid -->
            <?php
            $kajian_args = array(
                'post_type' => 'kajian',
                'posts_per_page' => -1,
                'post_status' => 'publish'
            );
            $kajian_query = new WP_Query( $kajian_args );
            
            // Mengambil daftar ustadz unik untuk filter dropdown
            $ustadz_list = array();
            if ( $kajian_query->have_posts() ) {
                while ( $kajian_query->have_posts() ) {
                    $kajian_query->the_post();
                    $ust = get_post_meta( get_the_ID(), '_kajian_ustadz', true );
                    if ( $ust ) {
                        $ustadz_list[] = $ust;
                    }
                }
                $ustadz_list = array_unique( $ustadz_list );
                wp_reset_postdata();
            }
            ?>

            <!-- Kajian Filters -->
            <div class="filter-container">
                <div class="filter-group">
                    <span class="filter-label">Filter Hari:</span>
                    <div class="filter-buttons" id="dayFilters">
                        <button class="btn-filter active" data-day="all">Semua Hari</button>
                        <button class="btn-filter" data-day="Senin">Senin</button>
                        <button class="btn-filter" data-day="Selasa">Selasa</button>
                        <button class="btn-filter" data-day="Rabu">Rabu</button>
                        <button class="btn-filter" data-day="Kamis">Kamis</button>
                        <button class="btn-filter" data-day="Jumat">Jumat</button>
                        <button class="btn-filter" data-day="Sabtu">Sabtu</button>
                        <button class="btn-filter" data-day="Ahad">Ahad</button>
                    </div>
                </div>

                <div class="filter-search-row">
                    <div class="filter-select-wrapper">
                        <label for="ustadzSelect" class="sr-only">Filter Ustadz</label>
                        <select id="ustadzSelect" class="form-select">
                            <option value="all">Semua Ustadz</option>
                            <?php foreach ( $ustadz_list as $ustadz ) : ?>
                                <option value="<?php echo esc_attr( $ustadz ); ?>"><?php echo esc_html( $ustadz ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="search-input-wrapper">
                        <input type="text" id="kajianSearch" class="form-input" placeholder="Cari kajian atau kitab...">
                        <span class="search-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kajian Grid -->
            <div class="kajian-grid" id="kajianGrid">
                <?php
                if ( $kajian_query->have_posts() ) :
                    while ( $kajian_query->have_posts() ) : $kajian_query->the_post();
                        $id = get_the_ID();
                        $ustadz = get_post_meta( $id, '_kajian_ustadz', true );
                        $hari = get_post_meta( $id, '_kajian_hari', true );
                        $waktu = get_post_meta( $id, '_kajian_waktu', true );
                        $lokasi = get_post_meta( $id, '_kajian_lokasi', true );
                        $kitab = get_post_meta( $id, '_kajian_kitab', true );
                        ?>
                        <div class="kajian-card" data-day="<?php echo esc_attr( $hari ); ?>" data-ustadz="<?php echo esc_attr( $ustadz ); ?>">
                            <div class="kajian-badge <?php echo ($hari === 'Jumat') ? 'bg-gold-badge' : ''; ?>">
                                <?php echo esc_html( $hari ); ?>
                            </div>
                            <div class="kajian-body">
                                <h3 class="kajian-title"><?php the_title(); ?></h3>
                                <p class="kajian-ustadz">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span><?php echo esc_html( $ustadz ); ?></span>
                                </p>
                                <ul class="kajian-meta">
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                        <span><?php echo esc_html( $waktu ); ?></span>
                                    </li>
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"></path>
                                            <circle cx="12" cy="9" r="2.5"></circle>
                                        </svg>
                                        <span><?php echo esc_html( $lokasi ); ?></span>
                                    </li>
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                        </svg>
                                        <span><?php echo esc_html( $kitab ); ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    // Default Fallback Kajian jika database kosong saat instalasi pertama
                    ?>
                    <div class="kajian-card" data-day="Senin" data-ustadz="Ustadz Salim A. Fillah">
                        <div class="kajian-badge">Senin</div>
                        <div class="kajian-body">
                            <h3 class="kajian-title">Kajian Kitab Riyadhus Shalihin</h3>
                            <p class="kajian-ustadz">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Ustadz Salim A. Fillah</span>
                            </p>
                            <ul class="kajian-meta">
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <span>Pukul 16:00 - 17:15 WIB (Ba'da Ashar)</span>
                                </li>
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"></path>
                                        <circle cx="12" cy="9" r="2.5"></circle>
                                    </svg>
                                    <span>Ruang Utama Masjid</span>
                                </li>
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                    </svg>
                                    <span>Pembahasan Adab, Akhlak, dan Hadits</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Empty State for Kajian -->
            <div id="kajianEmptyState" class="empty-state" style="display: none;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="icon-lg">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <p>Tidak ada kajian rutin yang cocok dengan kriteria pencarian/filter Anda.</p>
            </div>
        </div>
    </section>

    <!-- Keuangan Section -->
    <section class="section-padding bg-cream" id="keuangan">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Transparansi Umat</span>
                <h2 class="section-title">Laporan Keuangan Masjid</h2>
                <div class="divider-gold"></div>
            </div>

            <?php
            // Ambil statistik keuangan real-time dari database WP
            $fin_stats = masjid_get_financial_stats();
            ?>

            <!-- Financial Summary Cards -->
            <div class="financial-summary">
                <div class="finance-card card-saldo">
                    <div class="finance-card-header">
                        <span>Total Saldo Masjid</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <line x1="12" y1="10" x2="12" y2="14"></line>
                            <line x1="8" y1="12" x2="16" y2="12"></line>
                        </svg>
                    </div>
                    <div class="finance-amount">Rp <?php echo number_format( $fin_stats['balance'] ?: 48750000, 0, ',', '.' ); ?></div>
                    <div class="finance-sub">Pembaruan Kas: Real-time</div>
                </div>

                <div class="finance-card card-pemasukan">
                    <div class="finance-card-header">
                        <span>Pemasukan Bulan Ini</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm text-green">
                            <line x1="12" y1="19" x2="12" y2="5"></line>
                            <polyline points="5 12 12 5 19 12"></polyline>
                        </svg>
                    </div>
                    <div class="finance-amount text-green">Rp <?php echo number_format( $fin_stats['month_in'] ?: 23400000, 0, ',', '.' ); ?></div>
                    <div class="finance-sub">Dari Infaq, Sedekah & Wakaf</div>
                </div>

                <div class="finance-card card-pengeluaran">
                    <div class="finance-card-header">
                        <span>Pengeluaran Bulan Ini</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm text-red">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <polyline points="19 12 12 19 5 12"></polyline>
                        </svg>
                    </div>
                    <div class="finance-amount text-red">Rp <?php echo number_format( $fin_stats['month_out'] ?: 12650000, 0, ',', '.' ); ?></div>
                    <div class="finance-sub">Beban Operasional & Dakwah</div>
                </div>
            </div>

            <!-- Financial Table Button Link -->
            <div style="text-align: center; margin-bottom: 40px;">
                <p style="margin-bottom: 20px; color: var(--color-text-muted);">Transparansi adalah amanah kami. Untuk melihat mutasi kas bulanan secara mendetail atau mendownload laporan resmi, silakan buka halaman pembukuan lengkap.</p>
                <a href="<?php echo esc_url( get_permalink( get_page_by_path('laporan-keuangan') ) ?: home_url('/laporan-keuangan') ); ?>" class="btn btn-gold">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs" style="margin-right:8px;">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <span>Lihat Rincian & Cetak Laporan Keuangan</span>
                </a>
            </div>

            <!-- Donasi CTA -->
            <div class="donation-cta">
                <div class="donation-cta-content">
                    <h4><?php echo esc_html( get_theme_mod( 'donation_title', 'Mari Salurkan Infaq Terbaik Anda' ) ); ?></h4>
                    <p><?php echo esc_html( get_theme_mod( 'donation_description', 'Dukung kegiatan dakwah, operasional harian, serta pembinaan generasi Islami demi kemaslahatan jamaah.' ) ); ?></p>
                </div>
                <div class="donation-cta-bank">
                    <div class="bank-details">
                        <span class="bank-name"><?php echo esc_html( get_theme_mod( 'bank_name', 'Bank Syariah Indonesia (BSI)' ) ); ?></span>
                        <span class="bank-account" id="bankAcc"><?php echo esc_html( get_theme_mod( 'bank_account', '714 888 1234' ) ); ?></span>
                        <span class="bank-holder"><?php echo esc_html( get_theme_mod( 'bank_holder', 'a.n. Yayasan Masjid' ) ); ?></span>
                    </div>
                    <button class="btn btn-gold" id="btnCopyBank">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        <span>Salin Rekening</span>
                    </button>
                    <?php
                    $qris_id = get_theme_mod( 'qris_image', '' );
                    if ( $qris_id ) :
                        $qris_url = wp_get_attachment_image_url( $qris_id, 'medium' );
                        if ( $qris_url ) : ?>
                            <div class="qris-wrapper">
                                <img src="<?php echo esc_url( $qris_url ); ?>" alt="QRIS" class="qris-image" />
                                <span class="qris-label">Scan QRIS untuk Donasi</span>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- TPA Section -->
    <section class="section-padding" id="tpa">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Pendidikan Anak</span>
                <h2 class="section-title">Taman Pendidikan Al-Qur'an (TPA)</h2>
                <div class="divider-gold"></div>
            </div>

            <div class="tpa-intro-grid">
                <div class="tpa-intro-card card-green">
                    <h3>Mencetak Generasi Qur'ani</h3>
                    <p>TPA membina anak-anak usia 5-15 tahun dalam mempelajari Al-Qur'an, tajwid, tahfidz Juz Amma, serta membiasakan adab harian islami dengan kurikulum yang ramah anak dan asyik.</p>
                    <ul class="tpa-info-list">
                        <li><strong>Hari Belajar:</strong> Selasa, Kamis & Sabtu</li>
                        <li><strong>Waktu Belajar:</strong> Pukul 15:45 - 17:15 WIB (Ba'da Ashar)</li>
                        <li><strong>Jenjang Kelas:</strong> Iqra' (Awal), Al-Qur'an (Menengah), Tahfidz (Lanjutan)</li>
                    </ul>
                    <a href="#kontak" class="btn btn-gold btn-sm">Daftarkan Santri</a>
                </div>

                <div class="tpa-reports-container">
                    <h3>Laporan & Dokumentasi Kegiatan TPA</h3>
                    
                    <?php
                    $tpa_args = array(
                        'post_type' => 'tpa_kegiatan',
                        'posts_per_page' => 3,
                        'post_status' => 'publish'
                    );
                    $tpa_query = new WP_Query( $tpa_args );
                    
                    if ( $tpa_query->have_posts() ) :
                        while ( $tpa_query->have_posts() ) : $tpa_query->the_post();
                            ?>
                            <div class="tpa-report-item">
                                <div class="tpa-report-img">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <?php the_post_thumbnail( array(60, 60) ); ?>
                                    <?php else : ?>
                                        <div class="tpa-placeholder-img">📚</div>
                                    <?php endif; ?>
                                </div>
                                <div class="tpa-report-body">
                                    <span class="tpa-report-date"><?php echo get_the_date(); ?></span>
                                    <h4><?php the_title(); ?></h4>
                                    <p><?php echo wp_trim_words( get_the_excerpt(), 18, '...' ); ?></p>
                                </div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        // Fallback Default TPA Reports if database is empty
                        ?>
                        <div class="tpa-report-item">
                            <div class="tpa-report-img">
                                <div class="tpa-placeholder-img">📚</div>
                            </div>
                            <div class="tpa-report-body">
                                <span class="tpa-report-date">21 Mei 2026</span>
                                <h4>Penyaluran Iqra' Baru & Meja Lipat TPA</h4>
                                <p>Alhamdulillah, sebanyak 50 paket mushaf Iqra' baru dan meja lipat kayu telah disalurkan untuk kenyamanan mengaji santri kelas pemula TPA.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Agenda Terkini Section -->
    <section class="section-padding" id="agenda">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Kegiatan Masjid</span>
                <h2 class="section-title">Agenda Terkini</h2>
                <div class="divider-gold"></div>
            </div>

            <?php
            $agenda_now  = Masjid\Agenda::get_now();
            $agenda_upcoming = Masjid\Agenda::get_upcoming( 4 );
            $has_agenda = ! empty( $agenda_now ) || ! empty( $agenda_upcoming );
            ?>

            <?php if ( ! empty( $agenda_now ) ) : ?>
                <div class="agenda-now-banner">
                    <div class="agenda-now-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div class="agenda-now-content">
                        <span class="agenda-now-label">Sedang Berlangsung Sekarang</span>
                        <?php foreach ( $agenda_now as $item ) : ?>
                            <h3><?php echo esc_html( $item['title'] ); ?></h3>
                            <p><?php echo esc_html( $item['lokasi'] ) . ( $item['waktu_mulai'] ? ' &middot; ' . esc_html( $item['waktu_mulai'] . ( $item['waktu_selesai'] ? ' - ' . $item['waktu_selesai'] : '' ) ) : '' ); ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $agenda_upcoming ) ) : ?>
                <div class="agenda-upcoming">
                    <h3 class="agenda-upcoming-title">Akan Datang</h3>
                    <div class="agenda-grid">
                        <?php foreach ( $agenda_upcoming as $item ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $item['id'] ) ); ?>" class="agenda-card">
                                <div class="agenda-card-date">
                                    <span class="agenda-date-day"><?php echo $item['tanggal'] ? esc_html( date_i18n( 'd', strtotime( $item['tanggal'] ) ) ) : '—'; ?></span>
                                    <span class="agenda-date-month"><?php echo $item['tanggal'] ? esc_html( date_i18n( 'M', strtotime( $item['tanggal'] ) ) ) : ''; ?></span>
                                </div>
                                <div class="agenda-card-body">
                                    <h4><?php echo esc_html( $item['title'] ); ?></h4>
                                    <ul class="agenda-card-meta">
                                        <?php if ( $item['waktu_mulai'] ) : ?>
                                            <li>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <polyline points="12 6 12 12 16 14"></polyline>
                                                </svg>
                                                <span><?php echo esc_html( $item['waktu_mulai'] . ( $item['waktu_selesai'] ? ' - ' . $item['waktu_selesai'] : '' ) ); ?></span>
                                            </li>
                                        <?php endif; ?>
                                        <?php if ( $item['lokasi'] ) : ?>
                                            <li>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"></path>
                                                    <circle cx="12" cy="9" r="2.5"></circle>
                                                </svg>
                                                <span><?php echo esc_html( $item['lokasi'] ); ?></span>
                                            </li>
                                        <?php endif; ?>
                                        <?php if ( $item['pengirim'] ) : ?>
                                            <li>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-xs">
                                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="12" cy="7" r="4"></circle>
                                                </svg>
                                                <span><?php echo esc_html( $item['pengirim'] ); ?></span>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( ! $has_agenda ) : ?>
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="icon-lg">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <p>Belum ada agenda terkini. Silakan cek kembali nanti.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Galeri Section -->
    <section class="section-padding bg-cream" id="galeri">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Dokumentasi</span>
                <h2 class="section-title">Galeri Kegiatan Masjid & TPA</h2>
                <div class="divider-gold"></div>
            </div>

            <?php
            $galeri_items = Masjid\Galeri::get_all();
            $has_galeri = ! empty( $galeri_items );
            ?>

            <!-- Gallery Tabs -->
            <div class="gallery-tabs">
                <button class="btn-tab active" data-filter="all">Semua Foto</button>
                <button class="btn-tab" data-filter="masjid">Kegiatan Masjid</button>
                <button class="btn-tab" data-filter="tpa">Kegiatan TPA</button>
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-grid" id="galleryGrid">
                <?php if ( $has_galeri ) : ?>
                    <?php foreach ( $galeri_items as $item ) :
                        $cat_class = ( 'Kegiatan TPA' === $item['kategori'] ) ? 'tpa' : 'masjid';
                        $img_src   = $item['img_url'];
                        $bg_style  = $img_src ? 'background-image:url(' . esc_url( $img_src ) . ');background-size:cover;background-position:center;' : 'background-color:#064e3b; color:#D4AF37;';
                        $fallback  = $img_src ? '' : '🕌';
                    ?>
                        <div class="gallery-item" data-category="<?php echo esc_attr( $cat_class ); ?>" data-img="<?php echo esc_url( $item['img_full'] ?: $img_src ); ?>" data-caption="<?php echo esc_attr( $item['caption'] ?: $item['title'] ); ?>">
                            <div class="gallery-img-wrapper">
                                <div class="gallery-placeholder-bg" style="<?php echo $bg_style; ?>"><?php echo $fallback; ?></div>
                                <div class="gallery-info">
                                    <span class="gallery-cat"><?php echo esc_html( $item['kategori'] ); ?></span>
                                    <h4><?php echo esc_html( $item['title'] ); ?></h4>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Fallback default gallery items -->
                    <div class="gallery-item" data-category="masjid" data-img="" data-caption="Kajian Akbar Ahad Pagi Jogja">
                        <div class="gallery-img-wrapper">
                            <div class="gallery-placeholder-bg" style="background-color: #064e3b; color: #D4AF37;">🕌</div>
                            <div class="gallery-info">
                                <span class="gallery-cat">Kegiatan Masjid</span>
                                <h4>Kajian Akbar Ahad Pagi Jogja</h4>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="tpa" data-img="" data-caption="Santri Belajar Menulis Huruf Hijaiyah">
                        <div class="gallery-img-wrapper">
                            <div class="gallery-placeholder-bg" style="background-color: #0B4C35; color: #FAF9F6;">📖</div>
                            <div class="gallery-info">
                                <span class="gallery-cat">Kegiatan TPA</span>
                                <h4>Santri Belajar Menulis Huruf Hijaiyah</h4>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="masjid" data-img="" data-caption="Buka Puasa Bersama & Santunan Anak Yatim">
                        <div class="gallery-img-wrapper">
                            <div class="gallery-placeholder-bg" style="background-color: #d97706; color: #FAF9F6;">🍲</div>
                            <div class="gallery-info">
                                <span class="gallery-cat">Kegiatan Masjid</span>
                                <h4>Buka Puasa Bersama & Santunan Anak Yatim</h4>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="tpa" data-img="" data-caption="Penyerahan Piala Juara Festival Anak Sholeh">
                        <div class="gallery-img-wrapper">
                            <div class="gallery-placeholder-bg" style="background-color: #0D5C3A; color: #D4AF37;">🏅</div>
                            <div class="gallery-info">
                                <span class="gallery-cat">Kegiatan TPA</span>
                                <h4>Penyerahan Piala Juara Festival Anak Sholeh</h4>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="masjid" data-img="" data-caption="Kerja Bakti Bersih Masjid Sambut Ramadhan">
                        <div class="gallery-img-wrapper">
                            <div class="gallery-placeholder-bg" style="background-color: #1f2937; color: #D4AF37;">🧹</div>
                            <div class="gallery-info">
                                <span class="gallery-cat">Kegiatan Masjid</span>
                                <h4>Kerja Bakti Bersih Masjid Sambut Ramadhan</h4>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item" data-category="tpa" data-img="" data-caption="Keceriaan Outbound Tadabbur Alam Kaliurang">
                        <div class="gallery-img-wrapper">
                            <div class="gallery-placeholder-bg" style="background-color: #064e3b; color: #FAF9F6;">🌳</div>
                            <div class="gallery-info">
                                <span class="gallery-cat">Kegiatan TPA</span>
                                <h4>Keceriaan Outbound Tadabbur Alam Kaliurang</h4>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Artikel & Pengumuman Section -->
    <section class="section-padding" id="artikel">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Wawasan & Agenda</span>
                <h2 class="section-title">Artikel & Pengumuman</h2>
                <div class="divider-gold"></div>
            </div>

            <div class="news-grid">
                <!-- Articles Column -->
                <div class="articles-col">
                    <div class="col-header">
                        <h3>Artikel & Ceramah Islami</h3>
                        <div class="search-input-wrapper select-sm">
                            <input type="text" id="articleSearch" class="form-input input-sm" placeholder="Cari artikel...">
                        </div>
                    </div>

                    <div class="articles-list" id="articlesList">
                        <?php
                        $article_args = array(
                            'post_type' => 'post',
                            'posts_per_page' => 3,
                            'category_name' => 'artikel', // Hanya mengambil kategori artikel
                            'post_status' => 'publish'
                        );
                        $article_query = new WP_Query( $article_args );
                        
                        // Jika tidak ada postingan kategori artikel, kueri semua postingan default
                        if ( ! $article_query->have_posts() ) {
                            $article_args['category_name'] = '';
                            $article_query = new WP_Query( $article_args );
                        }

                        if ( $article_query->have_posts() ) :
                            while ( $article_query->have_posts() ) : $article_query->the_post();
                                $categories = get_the_category();
                                $cat_name = !empty($categories) ? $categories[0]->name : 'Dakwah';
                                ?>
                                <article class="article-item" data-category="<?php echo esc_attr( $cat_name ); ?>" data-title="<?php the_title_attribute(); ?>">
                                    <div class="article-meta">
                                        <span class="article-cat"><?php echo esc_html( $cat_name ); ?></span>
                                        <span class="article-date"><?php echo get_the_date(); ?></span>
                                    </div>
                                    <h4 class="article-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <p class="article-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?></p>
                                </article>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            // Fallback default articles
                            ?>
                            <article class="article-item" data-category="Fiqih" data-title="Keutamaan Sholat Tepat Waktu Secara Berjamaah di Masjid">
                                <div class="article-meta">
                                    <span class="article-cat">Fiqih</span>
                                    <span class="article-date">20 Mei 2026</span>
                                </div>
                                <h4 class="article-title"><a href="#artikel">Keutamaan Sholat Tepat Waktu Secara Berjamaah di Masjid</a></h4>
                                <p class="article-excerpt">Sholat berjamaah di masjid memiliki derajat keutamaan yang sangat besar dibandingkan sholat sendirian. Artikel ini mengupas dalil shahih...</p>
                            </article>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Pengumuman Resmi Column -->
                <div class="announcements-col">
                    <div class="col-header">
                        <h3>Pengumuman Resmi</h3>
                    </div>

                    <div class="pengumuman-list">
                        <?php
                        $pengumuman_items = Masjid\Pengumuman_Resmi::get_active( 4 );
                        
                        if ( ! empty( $pengumuman_items ) ) :
                            foreach ( $pengumuman_items as $item ) :
                                $p_color = '#6b7280';
                                $p_label = 'Biasa';
                                if ( 'penting' === $item['prioritas'] ) {
                                    $p_color = '#d97706';
                                    $p_label = 'Penting';
                                } elseif ( 'sangat_penting' === $item['prioritas'] ) {
                                    $p_color = '#ef4444';
                                    $p_label = 'Sangat Penting';
                                }
                                ?>
                                <div class="pengumuman-item" style="border-left-color: <?php echo esc_attr( $p_color ); ?>;">
                                    <div class="pengumuman-meta">
                                        <span class="pengumuman-date"><?php echo $item['tanggal'] ? esc_html( date_i18n( 'd F Y', strtotime( $item['tanggal'] ) ) ) : ''; ?></span>
                                        <span class="pengumuman-priority" style="color:<?php echo esc_attr( $p_color ); ?>;"><?php echo esc_html( $p_label ); ?></span>
                                    </div>
                                    <?php if ( $item['nomor'] ) : ?>
                                        <span class="pengumuman-nomor">No. <?php echo esc_html( $item['nomor'] ); ?></span>
                                    <?php endif; ?>
                                    <h4 class="pengumuman-title"><?php echo esc_html( $item['title'] ); ?></h4>
                                    <p class="pengumuman-excerpt"><?php echo wp_trim_words( $item['content'], 18, '...' ); ?></p>
                                </div>
                                <?php
                            endforeach;
                        else :
                            // Fallback default pengumuman
                            ?>
                            <div class="pengumuman-item">
                                <div class="pengumuman-meta">
                                    <span class="pengumuman-date">1 Juni 2026</span>
                                    <span class="pengumuman-priority" style="color:#d97706;">Penting</span>
                                </div>
                                <span class="pengumuman-nomor">No. 001/PNG/DM/VI/2026</span>
                                <h4 class="pengumuman-title">Rapat Tahunan Pengurus Masjid & TPA</h4>
                                <p class="pengumuman-excerpt">Diumumkan kepada seluruh pengurus dan takmir masjid untuk menghadiri rapat tahunan yang akan dilaksanakan pada Ahad, 15 Juni 2026 di Ruang Serbaguna Masjid.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Location Section -->
    <section class="section-padding bg-cream" id="kontak">
        <div class="container">
            <div class="section-header">
                <span class="section-subtitle">Hubungi Pengurus</span>
                <h2 class="section-title">Kontak & Lokasi Masjid</h2>
                <div class="divider-gold"></div>
            </div>

            <div class="contact-grid">
                <!-- Form Column -->
                <div class="contact-card glass-panel">
                    <h3>Kirim Pesan Ke Pengurus</h3>
                    <form id="contactForm" class="contact-form">
                        <div class="form-group">
                            <label for="cName" class="form-label">Nama Lengkap</label>
                            <input type="text" id="cName" class="form-input" placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="cEmail" class="form-label">Alamat Email</label>
                            <input type="email" id="cEmail" class="form-input" placeholder="alamat@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="cSubject" class="form-label">Subjek / Perihal</label>
                            <select id="cSubject" class="form-select" required>
                                <option value="Infaq & Donasi">Pertanyaan Donasi/Infaq</option>
                                <option value="Pendaftaran TPA">Pendaftaran Santri TPA</option>
                                <option value="Pertanyaan Kajian">Konsultasi / Tanya Jadwal Kajian</option>
                                <option value="Umum">Saran & Masukan Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="cMessage" class="form-label">Pesan Anda</label>
                            <textarea id="cMessage" class="form-input text-area" placeholder="Tuliskan pesan Anda di sini secara detail..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold btn-full" id="btnSubmitContact">Kirim Pesan Sekarang</button>
                    </form>
                    <div id="contactFeedback" class="form-feedback" style="display: none;"></div>
                </div>

                <!-- Info & Map Column -->
                <div class="contact-info-col">
                    <div class="info-block">
                        <div class="info-item">
                            <div class="info-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"></path>
                                    <circle cx="12" cy="9" r="2.5"></circle>
                                </svg>
                            </div>
                            <div class="info-text">
                                <h4>Alamat Lengkap</h4>
                                <p><?php echo esc_html( get_theme_mod( 'contact_address', 'Jl. Masjid Agung, Kota, Provinsi 12345' ) ); ?></p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>
                            <div class="info-text">
                                <h4>Hubungi / WhatsApp</h4>
                                <p><?php echo esc_html( masjid_premium_format_wa( get_theme_mod( 'wa_number', '62888812345678' ) ) ); ?> (Sekretariat Masjid)</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div class="info-text">
                                <h4>Email Resmi</h4>
                                <p><?php echo esc_html( get_theme_mod( 'contact_email', 'info@masjid.example.com' ) ); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Interactive Styled Map -->
                    <div class="map-container glass-panel">
                        <?php
                        $map_embed = get_theme_mod( 'map_embed_url', '' );
                        $map_link  = get_theme_mod( 'map_marker_link', 'https://maps.google.com' );
                        if ( $map_embed ) : ?>
                            <iframe src="<?php echo esc_url( $map_embed ); ?>" width="100%" height="100%" style="border:0;min-height:300px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <?php else : ?>
                            <div class="map-placeholder">
                                <span class="map-marker-icon">📍</span>
                                <h4>Peta Lokasi Masjid</h4>
                                <p><?php echo esc_html( get_theme_mod( 'contact_address', 'Jl. Masjid Agung, Kota, Provinsi 12345' ) ); ?></p>
                                <a href="<?php echo esc_url( $map_link ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">Buka di Google Maps</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
