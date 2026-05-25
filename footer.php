    <!-- Footer -->
    <footer class="main-footer">
        <div class="container footer-grid">
            <div class="footer-brand-col">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo footer-logo">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <span class="logo-icon-gold">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </span>
                    <?php endif; ?>
                    <div class="logo-text">
                        <span class="brand-name text-gold"><?php bloginfo( 'name' ); ?></span>
                        <span class="brand-sub"><?php bloginfo( 'description' ); ?></span>
                    </div>
                </a>
                <p class="footer-desc">Menjadi pusat dakwah Islamiyah yang berlandaskan kasih sayang, keterbukaan informasi, dan pembinaan generasi muda Qur'ani.</p>
                <div class="social-icons">
                    <a href="<?php echo esc_url( get_theme_mod( 'social_youtube', '#' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>
                    </a>
                    <a href="<?php echo esc_url( get_theme_mod( 'social_instagram', '#' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="<?php echo esc_url( get_theme_mod( 'social_facebook', '#' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-sm"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                </div>
            </div>

            <div class="footer-links-col">
                <h4>Navigasi Cepat</h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#beranda">Halaman Utama</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#profil">Profil Masjid</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#jadwal">Jadwal Kajian</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#keuangan">Laporan Keuangan</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#tpa">Kegiatan TPA</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#galeri">Galeri Kegiatan</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#artikel">Artikel Islami</a></li>
                </ul>
            </div>

            <div class="footer-contact-col">
                <h4>Sekretariat Masjid</h4>
                <p><strong>Lokasi:</strong><br><?php echo esc_html( get_theme_mod( 'contact_address', 'Jl. Masjid Agung No. 1, Kota, Provinsi' ) ); ?></p>
                <p><strong>Layanan Infaq & Pertanyaan:</strong><br>WhatsApp: <?php echo esc_html( masjid_premium_format_wa( get_theme_mod( 'wa_number', '62888812345678' ) ) ); ?></p>
                <p><strong>Email:</strong><br><?php echo esc_html( get_theme_mod( 'contact_email', 'info@masjid.example.com' ) ); ?></p>
                <p><strong>Jam Operasional:</strong><br>Buka Setiap Hari (24 Jam untuk Ibadah)</p>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container bottom-container">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Hak Cipta Dilindungi.</p>
                <p>Transparan &bull; Akuntabel &bull; Performa Maksimal</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal for Gallery (Hidden by Default) -->
    <div class="lightbox" id="galleryLightbox" style="display: none;">
        <button class="lightbox-close" id="lightboxClose">&times;</button>
        <div class="lightbox-content-wrapper">
            <div class="lightbox-img-container" id="lightboxImgContainer">
                <div id="lightboxPlaceholder" class="lightbox-placeholder-img">🕌</div>
            </div>
            <div class="lightbox-caption" id="lightboxCaption">Judul Kegiatan</div>
        </div>
    </div>

    <?php
    $wa_number  = get_theme_mod( 'wa_number', '62888812345678' );
    $wa_message = rawurlencode( get_theme_mod( 'wa_message', 'Assalamualaikum wr wb, saya ingin bertanya tentang masjid ini.' ) );
    if ( $wa_number ) : ?>
        <a href="https://wa.me/<?php echo esc_attr( $wa_number ); ?>?text=<?php echo esc_attr( $wa_message ); ?>"
           class="wa-float"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Chat via WhatsApp">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            <span class="wa-float-tooltip">Chat WhatsApp</span>
        </a>
    <?php endif; ?>

    <?php wp_footer(); ?>
</body>
</html>
