<?php
/**
 * Template untuk menampilkan postingan tunggal (artikel/pengumuman)
 *
 * @package Masjid_Premium_Theme
 */

get_header(); ?>

    <main id="primary" class="site-main section-padding" style="margin-top: 75px;">
        <div class="container" style="max-width: 800px;">
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header" style="margin-bottom: 30px;">
                        <div class="article-meta" style="margin-bottom: 12px; font-size: 0.85rem; font-weight: 700; display: flex; gap: 15px;">
                            <span class="article-cat" style="color: var(--color-primary); text-transform: uppercase;">
                                <?php
                                $categories = get_the_category();
                                if ( ! empty( $categories ) ) {
                                    echo esc_html( $categories[0]->name );
                                } else {
                                    echo esc_html__( 'Dakwah', 'masjid-premium-theme' );
                                }
                                ?>
                            </span>
                            <span class="article-date" style="color: var(--color-text-muted);"><?php echo get_the_date(); ?></span>
                        </div>
                        
                        <h1 class="entry-title" style="font-size: 2.5rem; color: var(--color-primary-dark); font-weight: 800; line-height: 1.2;">
                            <?php the_title(); ?>
                        </h1>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail" style="margin-bottom: 35px; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm);">
                            <?php the_post_thumbnail( 'large', array( 'style' => 'width:100%; height:auto; display:block;' ) ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content" style="color: var(--color-text-main); font-size: 1.1rem; line-height: 1.8;">
                        <?php
                        the_content();
                        ?>
                    </div>

                    <footer class="entry-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(6, 78, 59, 0.1); display: flex; justify-content: space-between; align-items: center;">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>#artikel" class="btn btn-outline-primary btn-sm">
                            &larr; Kembali ke Beranda
                        </a>
                        <div class="share-buttons" style="display:flex; align-items:center; gap:10px;">
                            <span style="font-size:0.85rem; font-weight:700; color:var(--color-text-muted);">Bagikan:</span>
                            <a href="https://api.whatsapp.com/send?text=<?php echo urlencode( get_the_title() . ' - ' . get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-gold btn-sm" style="padding: 6px 12px; font-size: 0.8rem;">WhatsApp</a>
                        </div>
                    </footer>
                </article>
                <?php
            endwhile; // End of the loop.
            ?>
        </div>
    </main>

<?php get_footer(); ?>
