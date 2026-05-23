<?php
/**
 * Archive Template
 *
 * Blog/news archive for B&V Pur Planteur theme.
 *
 * @package BV_Pur_Planteur
 * @text-domain bvpp
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<!-- ============================================================
     ARCHIVE HERO
     ============================================================ -->
<section class="archive-hero" style="background: linear-gradient(135deg, #C8610A 0%, #1A0A00 100%); padding: 80px 0 60px;">
    <div class="container">
        <div class="archive-hero__inner" style="text-align: center; color: #FFF8F0;">

            <?php if ( is_category() ) : ?>
                <span class="archive-hero__eyebrow" style="display:block; font-size:0.85rem; letter-spacing:0.2em; text-transform:uppercase; color:#D4AF37; margin-bottom:12px;">
                    <?php esc_html_e( 'Catégorie', 'bvpp' ); ?>
                </span>
                <h1 class="archive-hero__title" style="font-family:'Playfair Display',serif; font-size:clamp(2rem,5vw,3.5rem); margin:0 0 20px; color:#FFF8F0;">
                    <?php single_cat_title(); ?>
                </h1>
                <?php if ( category_description() ) : ?>
                    <div class="archive-hero__desc" style="max-width:640px; margin:0 auto; font-size:1.05rem; line-height:1.7; color:rgba(255,248,240,0.85);">
                        <?php echo wp_kses_post( category_description() ); ?>
                    </div>
                <?php endif; ?>

            <?php elseif ( is_tag() ) : ?>
                <span class="archive-hero__eyebrow" style="display:block; font-size:0.85rem; letter-spacing:0.2em; text-transform:uppercase; color:#D4AF37; margin-bottom:12px;">
                    <?php esc_html_e( 'Étiquette', 'bvpp' ); ?>
                </span>
                <h1 class="archive-hero__title" style="font-family:'Playfair Display',serif; font-size:clamp(2rem,5vw,3.5rem); margin:0 0 20px; color:#FFF8F0;">
                    <?php single_tag_title(); ?>
                </h1>

            <?php elseif ( is_author() ) : ?>
                <span class="archive-hero__eyebrow" style="display:block; font-size:0.85rem; letter-spacing:0.2em; text-transform:uppercase; color:#D4AF37; margin-bottom:12px;">
                    <?php esc_html_e( 'Auteur', 'bvpp' ); ?>
                </span>
                <h1 class="archive-hero__title" style="font-family:'Playfair Display',serif; font-size:clamp(2rem,5vw,3.5rem); margin:0 0 20px; color:#FFF8F0;">
                    <?php the_author(); ?>
                </h1>

            <?php elseif ( is_date() ) : ?>
                <span class="archive-hero__eyebrow" style="display:block; font-size:0.85rem; letter-spacing:0.2em; text-transform:uppercase; color:#D4AF37; margin-bottom:12px;">
                    <?php esc_html_e( 'Archives', 'bvpp' ); ?>
                </span>
                <h1 class="archive-hero__title" style="font-family:'Playfair Display',serif; font-size:clamp(2rem,5vw,3.5rem); margin:0 0 20px; color:#FFF8F0;">
                    <?php echo esc_html( get_the_archive_title() ); ?>
                </h1>

            <?php else : ?>
                <span class="archive-hero__eyebrow" style="display:block; font-size:0.85rem; letter-spacing:0.2em; text-transform:uppercase; color:#D4AF37; margin-bottom:12px;">
                    <?php esc_html_e( 'Actualités', 'bvpp' ); ?>
                </span>
                <h1 class="archive-hero__title" style="font-family:'Playfair Display',serif; font-size:clamp(2rem,5vw,3.5rem); margin:0 0 20px; color:#FFF8F0;">
                    <?php echo esc_html( get_the_archive_title() ); ?>
                </h1>
            <?php endif; ?>

            <!-- Decorative divider -->
            <div style="width:60px; height:3px; background:#D4AF37; margin:24px auto 0;"></div>
        </div>
    </div>
</section>

<!-- ============================================================
     MAIN CONTENT AREA
     ============================================================ -->
<div class="archive-wrapper section-padding" style="background:#FFF8F0;">
    <div class="container">
        <div class="archive-layout" style="display:flex; gap:40px; align-items:flex-start;">

            <!-- Posts Grid -->
            <main class="archive-main" style="flex:1; min-width:0;">

                <?php if ( have_posts() ) : ?>

                    <!-- Posts Grid: 2 cols desktop, 1 col mobile -->
                    <div class="posts-grid" style="
                        display: grid;
                        grid-template-columns: repeat(2, 1fr);
                        gap: 32px;
                    ">

                        <?php
                        while ( have_posts() ) :
                            the_post();

                            // Get first category for badge
                            $categories  = get_the_category();
                            $cat_name    = ! empty( $categories ) ? esc_html( $categories[0]->name ) : '';
                            $cat_link    = ! empty( $categories ) ? esc_url( get_category_link( $categories[0]->term_id ) ) : '#';

                            // Featured image or CSS gradient fallback
                            $has_thumb   = has_post_thumbnail();
                            $thumb_url   = $has_thumb ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) : '';
                        ?>

                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card animate-on-scroll' ); ?> style="
                            background: #fff;
                            border-radius: 12px;
                            overflow: hidden;
                            box-shadow: 0 4px 24px rgba(26,10,0,0.08);
                            display: flex;
                            flex-direction: column;
                            transition: transform 0.3s ease, box-shadow 0.3s ease;
                        ">

                            <!-- Featured Image -->
                            <a href="<?php the_permalink(); ?>" class="post-card__image-link" style="display:block; overflow:hidden; aspect-ratio:16/9; flex-shrink:0;">
                                <?php if ( $has_thumb ) : ?>
                                    <img
                                        src="<?php echo esc_url( $thumb_url ); ?>"
                                        alt="<?php the_title_attribute(); ?>"
                                        style="width:100%; height:100%; object-fit:cover; transition:transform 0.4s ease; display:block;"
                                        loading="lazy"
                                    >
                                <?php else : ?>
                                    <!-- Tropical CSS gradient fallback -->
                                    <div style="
                                        width:100%;
                                        height:100%;
                                        background: linear-gradient(135deg, #1B3A2D 0%, #C8610A 40%, #D4AF37 100%);
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                    ">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                                            <!-- Stylized sugarcane/rum leaf icon -->
                                            <ellipse cx="32" cy="32" r="28" fill="rgba(255,248,240,0.15)"/>
                                            <path d="M32 10 C32 10 20 26 20 36 C20 46 26 52 32 54 C38 52 44 46 44 36 C44 26 32 10 32 10Z" fill="rgba(255,248,240,0.3)"/>
                                            <line x1="32" y1="54" x2="32" y2="58" stroke="rgba(255,248,240,0.5)" stroke-width="2"/>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <!-- Card Body -->
                            <div class="post-card__body" style="padding:24px; display:flex; flex-direction:column; flex:1;">

                                <!-- Category Badge -->
                                <?php if ( $cat_name ) : ?>
                                    <a href="<?php echo $cat_link; ?>" class="post-card__category" style="
                                        display: inline-block;
                                        background: #C8610A;
                                        color: #FFF8F0;
                                        font-size: 0.72rem;
                                        font-weight: 700;
                                        letter-spacing: 0.12em;
                                        text-transform: uppercase;
                                        padding: 4px 10px;
                                        border-radius: 4px;
                                        text-decoration: none;
                                        margin-bottom: 12px;
                                        width: fit-content;
                                    ">
                                        <?php echo $cat_name; ?>
                                    </a>
                                <?php endif; ?>

                                <!-- Post Title -->
                                <h2 class="post-card__title" style="font-family:'Playfair Display',serif; font-size:1.25rem; font-weight:700; color:#1A0A00; margin:0 0 10px; line-height:1.35;">
                                    <a href="<?php the_permalink(); ?>" style="text-decoration:none; color:inherit; transition:color 0.2s;">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>

                                <!-- Date -->
                                <time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" style="
                                    font-size: 0.8rem;
                                    color: #8a6a50;
                                    letter-spacing: 0.05em;
                                    margin-bottom: 14px;
                                    display: block;
                                ">
                                    <span aria-hidden="true" style="color:#D4AF37; margin-right:4px;">&#9632;</span>
                                    <?php echo esc_html( get_the_date( 'j F Y' ) ); ?>
                                </time>

                                <!-- Excerpt -->
                                <p class="post-card__excerpt" style="color:#4a3728; font-size:0.92rem; line-height:1.65; margin:0 0 20px; flex:1;">
                                    <?php echo wp_trim_words( get_the_excerpt(), 22, '&hellip;' ); ?>
                                </p>

                                <!-- Read More Button -->
                                <a href="<?php the_permalink(); ?>" class="post-card__btn" style="
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 6px;
                                    color: #C8610A;
                                    font-weight: 700;
                                    font-size: 0.88rem;
                                    text-decoration: none;
                                    letter-spacing: 0.04em;
                                    border-bottom: 2px solid transparent;
                                    padding-bottom: 2px;
                                    transition: border-color 0.2s;
                                    width: fit-content;
                                ">
                                    <?php esc_html_e( 'Lire la suite', 'bvpp' ); ?>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>

                            </div><!-- /.post-card__body -->

                        </article>

                        <?php endwhile; ?>

                    </div><!-- /.posts-grid -->

                    <!-- ============================================================
                         PAGINATION
                         ============================================================ -->
                    <?php
                    $pagination_args = array(
                        'prev_text' => '&larr; ' . esc_html__( 'Articles précédents', 'bvpp' ),
                        'next_text' => esc_html__( 'Articles suivants', 'bvpp' ) . ' &rarr;',
                        'mid_size'  => 2,
                        'type'      => 'plain',
                    );
                    $pagination = paginate_links( $pagination_args );
                    ?>

                    <?php if ( $pagination ) : ?>
                        <nav class="archive-pagination" aria-label="<?php esc_attr_e( 'Navigation des articles', 'bvpp' ); ?>" style="margin-top:48px; text-align:center;">
                            <style>
                                .archive-pagination .page-numbers {
                                    display: inline-block;
                                    padding: 8px 16px;
                                    margin: 0 3px;
                                    border-radius: 6px;
                                    text-decoration: none;
                                    font-weight: 600;
                                    font-size: 0.9rem;
                                    color: #C8610A;
                                    border: 2px solid transparent;
                                    transition: all 0.2s;
                                }
                                .archive-pagination .page-numbers:hover {
                                    background: #C8610A;
                                    color: #FFF8F0;
                                }
                                .archive-pagination .page-numbers.current {
                                    background: #C8610A;
                                    color: #FFF8F0;
                                    border-color: #C8610A;
                                }
                                .archive-pagination .page-numbers.prev,
                                .archive-pagination .page-numbers.next {
                                    border-color: #C8610A;
                                }
                            </style>
                            <?php echo $pagination; ?>
                        </nav>
                    <?php endif; ?>

                <?php else : ?>

                    <!-- No Posts Found -->
                    <div class="no-posts" style="text-align:center; padding:60px 20px;">
                        <div style="font-size:3rem; margin-bottom:16px; color:#D4AF37;">&#9679;</div>
                        <h2 style="font-family:'Playfair Display',serif; color:#1A0A00; margin-bottom:12px;">
                            <?php esc_html_e( 'Aucun article trouvé', 'bvpp' ); ?>
                        </h2>
                        <p style="color:#4a3728; margin-bottom:24px;">
                            <?php esc_html_e( 'Il n\'y a pas encore d\'articles dans cette catégorie. Revenez bientôt !', 'bvpp' ); ?>
                        </p>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">
                            <?php esc_html_e( 'Retour à l\'accueil', 'bvpp' ); ?>
                        </a>
                    </div>

                <?php endif; ?>

            </main><!-- /.archive-main -->

            <!-- Sidebar -->
            <aside class="archive-sidebar" style="width:300px; flex-shrink:0;">
                <?php get_sidebar(); ?>
            </aside>

        </div><!-- /.archive-layout -->
    </div><!-- /.container -->
</div><!-- /.archive-wrapper -->

<!-- Responsive: stack sidebar below posts on mobile/tablet -->
<style>
/* Post card hover effect */
.post-card:hover {
    transform: translateY(-4px) !important;
    box-shadow: 0 12px 40px rgba(200,97,10,0.18) !important;
}
.post-card:hover .post-card__image-link img {
    transform: scale(1.05) !important;
}
.post-card__title a:hover {
    color: #C8610A !important;
}
.post-card__btn:hover {
    border-bottom-color: #C8610A !important;
}

@media (max-width: 900px) {
    .archive-layout {
        flex-direction: column !important;
    }
    .archive-sidebar {
        width: 100% !important;
    }
}

@media (max-width: 640px) {
    .posts-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php get_footer(); ?>
