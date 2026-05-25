<?php
/**
 * Main fallback template file for Masjid Premium Theme
 *
 * @package Masjid_Premium_Theme
 */

get_header(); ?>

    <main id="primary" class="site-main section-padding" style="margin-top: 75px;">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title"><?php single_post_title(); ?></h1>
                <div class="divider-gold"></div>
            </div>

            <div class="articles-list" style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 30px;">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) :
                        the_post();
                        $categories = get_the_category();
                        $cat_name = !empty($categories) ? $categories[0]->name : 'Dakwah';
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'article-item' ); ?> style="background-color: var(--color-bg-surface); padding: 25px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); border-left: 4px solid var(--color-primary); transition: var(--transition-normal);">
                            <div class="article-meta" style="display: flex; gap: 15px; font-size: 0.75rem; font-weight: 700; margin-bottom: 10px;">
                                <span class="article-cat" style="color: var(--color-primary); text-transform: uppercase;"><?php echo esc_html( $cat_name ); ?></span>
                                <span class="article-date" style="color: var(--color-text-muted);"><?php echo get_the_date(); ?></span>
                            </div>
                            <h2 class="article-title" style="font-size: 1.5rem; margin-bottom: 10px; font-weight: 800; line-height: 1.3;">
                                <a href="<?php the_permalink(); ?>" style="color: var(--color-primary-dark); text-decoration: none; transition: var(--transition-fast);"><?php the_title(); ?></a>
                            </h2>
                            <p class="article-excerpt" style="font-size: 0.95rem; color: var(--color-text-muted);"><?php echo wp_trim_words( get_the_excerpt(), 25, '...' ); ?></p>
                            <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm" style="margin-top: 15px;">Baca Selengkapnya &rarr;</a>
                        </article>
                        <?php
                    endwhile;

                    // Pagination navigation
                    the_posts_navigation( array(
                        'prev_text' => __( '&larr; Artikel Sebelumnya', 'masjid-premium-theme' ),
                        'next_text' => __( 'Artikel Selanjutnya &rarr;', 'masjid-premium-theme' ),
                    ) );

                else :
                    ?>
                    <div class="empty-state">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="icon-lg">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <p><?php esc_html_e( 'Maaf, tidak ada artikel yang ditemukan.', 'masjid-premium-theme' ); ?></p>
                    </div>
                <?php
                endif;
                ?>
            </div>
        </div>
    </main>

<?php get_footer(); ?>
