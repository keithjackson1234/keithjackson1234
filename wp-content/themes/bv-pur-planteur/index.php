<?php
/**
 * Index Template — B&V Pur Planteur
 *
 * WordPress main fallback loop template. Displays posts in a clean,
 * branded grid with thumbnail, category badge, title, excerpt, date,
 * author, and a "Lire la suite" read-more link.
 *
 * Used when no more-specific template (home.php, archive.php, etc.)
 * exists for the current query context.
 *
 * @package BV_Pur_Planteur
 * @since   1.0.0
 */

get_header();
?>

<div class="container">
    <div class="page-content-wrapper index-wrapper">

        <?php if ( have_posts() ) : ?>

            <!-- ── Page/Archive heading ─────────────────────────────── -->
            <header class="page-header index-page-header animate-on-scroll" data-animation="fade-up">

                <?php if ( is_home() && ! is_front_page() ) : ?>
                    <h1 class="page-header__title">
                        <?php
                        $blog_page_id = get_option( 'page_for_posts' );
                        echo $blog_page_id ? esc_html( get_the_title( $blog_page_id ) ) : esc_html__( 'Actualités', 'bvpp' );
                        ?>
                    </h1>

                <?php elseif ( is_category() ) : ?>
                    <p class="page-header__label"><?php esc_html_e( 'Catégorie / Category', 'bvpp' ); ?></p>
                    <h1 class="page-header__title"><?php single_cat_title(); ?></h1>
                    <?php if ( category_description() ) : ?>
                        <div class="page-header__description"><?php echo wp_kses_post( category_description() ); ?></div>
                    <?php endif; ?>

                <?php elseif ( is_tag() ) : ?>
                    <p class="page-header__label"><?php esc_html_e( 'Tag', 'bvpp' ); ?></p>
                    <h1 class="page-header__title"><?php single_tag_title(); ?></h1>

                <?php elseif ( is_author() ) : ?>
                    <p class="page-header__label"><?php esc_html_e( 'Articles de / Articles by', 'bvpp' ); ?></p>
                    <h1 class="page-header__title"><?php the_author(); ?></h1>

                <?php elseif ( is_year() ) : ?>
                    <p class="page-header__label"><?php esc_html_e( 'Archives', 'bvpp' ); ?></p>
                    <h1 class="page-header__title">
                        <?php
                        /* translators: %s: archive year */
                        printf( esc_html__( 'Année %s / Year %s', 'bvpp' ), esc_html( get_the_date( 'Y' ) ), esc_html( get_the_date( 'Y' ) ) );
                        ?>
                    </h1>

                <?php elseif ( is_month() ) : ?>
                    <p class="page-header__label"><?php esc_html_e( 'Archives', 'bvpp' ); ?></p>
                    <h1 class="page-header__title">
                        <?php echo esc_html( get_the_date( 'F Y' ) ); ?>
                    </h1>

                <?php elseif ( is_search() ) : ?>
                    <p class="page-header__label"><?php esc_html_e( 'Résultats pour / Results for', 'bvpp' ); ?></p>
                    <h1 class="page-header__title">
                        &ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;
                    </h1>
                    <p class="page-header__count">
                        <?php
                        /* translators: %d: number of search results */
                        printf( esc_html__( '%d résultat(s) trouvé(s)', 'bvpp' ), (int) $wp_query->found_posts );
                        ?>
                    </p>

                <?php else : ?>
                    <h1 class="page-header__title">
                        <?php esc_html_e( 'Actualités &amp; Nouvelles', 'bvpp' ); ?>
                        <span class="page-header__title-sub">/ News &amp; Updates</span>
                    </h1>
                <?php endif; ?>

                <!-- Amber decorative bar -->
                <div class="page-header__bar" aria-hidden="true"></div>

            </header><!-- /.page-header -->


            <!-- ── Posts Grid ──────────────────────────────────────── -->
            <div class="posts-grid" role="list" aria-label="<?php esc_attr_e( 'Liste des articles', 'bvpp' ); ?>">

                <?php
                $post_counter = 0;
                while ( have_posts() ) :
                    the_post();
                    $post_counter++;

                    // Stagger animation delay per card
                    $delay = ( ( $post_counter - 1 ) % 3 ) * 100;
                    ?>

                    <article
                        id="post-<?php the_ID(); ?>"
                        <?php post_class( 'posts-grid__item post-card animate-on-scroll' ); ?>
                        role="listitem"
                        data-animation="fade-up"
                        data-delay="<?php echo esc_attr( $delay ); ?>"
                        aria-labelledby="post-title-<?php the_ID(); ?>"
                    >

                        <!-- Thumbnail -->
                        <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-card__thumbnail-wrap">
                            <a
                                href="<?php the_permalink(); ?>"
                                class="post-card__thumbnail-link"
                                tabindex="-1"
                                aria-hidden="true"
                            >
                                <?php
                                the_post_thumbnail(
                                    'medium_large',
                                    array(
                                        'class'   => 'post-card__thumbnail',
                                        'loading' => 'lazy',
                                        'alt'     => get_the_title(),
                                    )
                                );
                                ?>
                                <div class="post-card__thumbnail-overlay" aria-hidden="true"></div>
                            </a>

                            <!-- Category badge(s) overlaid on image -->
                            <?php
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) :
                                ?>
                                <div class="post-card__categories">
                                    <?php foreach ( array_slice( $categories, 0, 2 ) as $cat ) : ?>
                                        <a
                                            href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
                                            class="post-card__category-badge"
                                        >
                                            <?php echo esc_html( $cat->name ); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                        </div><!-- /.post-card__thumbnail-wrap -->
                        <?php else : ?>
                        <!-- Placeholder when no thumbnail -->
                        <div class="post-card__thumbnail-wrap post-card__thumbnail-wrap--no-image">
                            <a href="<?php the_permalink(); ?>" class="post-card__thumbnail-link" tabindex="-1" aria-hidden="true">
                                <div class="post-card__thumbnail-placeholder" aria-hidden="true">
                                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    <span>B<span style="font-style:italic">&amp;</span>V</span>
                                </div>
                            </a>
                            <?php
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) :
                                ?>
                                <div class="post-card__categories">
                                    <?php foreach ( array_slice( $categories, 0, 2 ) as $cat ) : ?>
                                        <a
                                            href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
                                            class="post-card__category-badge"
                                        >
                                            <?php echo esc_html( $cat->name ); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>


                        <!-- Card body -->
                        <div class="post-card__body">

                            <!-- Meta: date + author -->
                            <div class="post-card__meta">
                                <time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                    <!-- Calendar icon -->
                                    <svg class="post-card__meta-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                    <?php echo esc_html( get_the_date() ); ?>
                                </time>

                                <?php
                                $author_id   = get_the_author_meta( 'ID' );
                                $author_name = get_the_author();
                                if ( $author_name ) :
                                    ?>
                                    <span class="post-card__author" aria-label="<?php esc_attr_e( 'Auteur', 'bvpp' ); ?>">
                                        <!-- User icon -->
                                        <svg class="post-card__meta-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                        <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" class="post-card__author-link">
                                            <?php echo esc_html( $author_name ); ?>
                                        </a>
                                    </span>
                                <?php endif; ?>

                                <!-- Reading time estimate -->
                                <?php
                                $content      = get_the_content();
                                $word_count   = str_word_count( wp_strip_all_tags( $content ) );
                                $reading_mins = max( 1, (int) round( $word_count / 200 ) );
                                ?>
                                <span class="post-card__reading-time">
                                    <!-- Clock icon -->
                                    <svg class="post-card__meta-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    <?php
                                    /* translators: %d: number of minutes to read */
                                    printf( esc_html( _n( '%d min de lecture', '%d min de lecture', $reading_mins, 'bvpp' ) ), $reading_mins );
                                    ?>
                                </span>

                            </div><!-- /.post-card__meta -->


                            <!-- Title -->
                            <h2 class="post-card__title" id="post-title-<?php the_ID(); ?>">
                                <a href="<?php the_permalink(); ?>" class="post-card__title-link" rel="bookmark">
                                    <?php the_title(); ?>
                                </a>
                            </h2>


                            <!-- Excerpt -->
                            <div class="post-card__excerpt">
                                <?php
                                if ( has_excerpt() ) {
                                    the_excerpt();
                                } else {
                                    // Auto-generate a short excerpt
                                    $auto_excerpt = wp_trim_words( get_the_content(), 25, '&hellip;' );
                                    echo '<p>' . esc_html( $auto_excerpt ) . '</p>';
                                }
                                ?>
                            </div><!-- /.post-card__excerpt -->


                            <!-- Footer: read-more link + tags -->
                            <div class="post-card__footer">

                                <a
                                    href="<?php the_permalink(); ?>"
                                    class="post-card__read-more"
                                    aria-label="<?php
                                        /* translators: %s: post title */
                                        echo esc_attr( sprintf( __( 'Lire la suite de : %s', 'bvpp' ), get_the_title() ) );
                                    ?>"
                                >
                                    <?php esc_html_e( 'Lire la suite', 'bvpp' ); ?>
                                    <span class="post-card__read-more-en" aria-hidden="true">/ Read more</span>
                                    <!-- Arrow icon -->
                                    <svg class="post-card__read-more-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                        <line x1="5" y1="12" x2="19" y2="12"/>
                                        <polyline points="12 5 19 12 12 19"/>
                                    </svg>
                                </a>

                                <?php
                                // Tags
                                $tags = get_the_tags();
                                if ( $tags && ! is_wp_error( $tags ) ) :
                                    ?>
                                    <div class="post-card__tags" aria-label="<?php esc_attr_e( 'Tags', 'bvpp' ); ?>">
                                        <?php foreach ( array_slice( $tags, 0, 3 ) as $tag ) : ?>
                                            <a
                                                href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"
                                                class="post-card__tag"
                                            >
                                                #<?php echo esc_html( $tag->slug ); ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                            </div><!-- /.post-card__footer -->

                        </div><!-- /.post-card__body -->

                    </article><!-- /.post-card -->

                <?php endwhile; ?>

            </div><!-- /.posts-grid -->


            <!-- ── Pagination ──────────────────────────────────────── -->
            <?php
            $pagination_args = array(
                'prev_text' => sprintf(
                    '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg> %s',
                    esc_html__( 'Articles précédents / Previous', 'bvpp' )
                ),
                'next_text' => sprintf(
                    '%s <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
                    esc_html__( 'Articles suivants / Next', 'bvpp' )
                ),
                'type'      => 'list',
                'mid_size'  => 2,
            );
            $pagination = paginate_links( $pagination_args );
            if ( $pagination ) :
                ?>
                <nav class="posts-pagination" aria-label="<?php esc_attr_e( 'Pagination des articles', 'bvpp' ); ?>">
                    <?php echo wp_kses_post( $pagination ); ?>
                </nav>
            <?php endif; ?>


        <?php else : /* No posts found */ ?>

            <!-- ── Empty State ─────────────────────────────────────── -->
            <div class="no-posts animate-on-scroll" data-animation="fade-up">

                <div class="no-posts__icon" aria-hidden="true">
                    <!-- Inbox / empty SVG -->
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/>
                        <path d="M5.45 5.11L2 12v6a2 2 0 002 2h16a2 2 0 002-2v-6l-3.45-6.89A2 2 0 0016.76 4H7.24a2 2 0 00-1.79 1.11z"/>
                    </svg>
                </div>

                <h1 class="no-posts__title">
                    <?php esc_html_e( 'Aucun article trouvé', 'bvpp' ); ?>
                </h1>
                <p class="no-posts__subtitle">
                    <em><?php esc_html_e( 'No articles found', 'bvpp' ); ?></em>
                </p>

                <?php if ( is_search() ) : ?>
                    <p class="no-posts__message">
                        <?php
                        printf(
                            /* translators: %s: search query */
                            esc_html__( 'Votre recherche pour &laquo; %s &raquo; n\'a retourné aucun résultat. Essayez d\'autres termes.', 'bvpp' ),
                            '<strong>' . esc_html( get_search_query() ) . '</strong>'
                        );
                        ?>
                    </p>
                    <p class="no-posts__message no-posts__message--en">
                        <em>
                        <?php
                        printf(
                            /* translators: %s: search query */
                            esc_html__( 'Your search for &ldquo;%s&rdquo; returned no results. Please try different terms.', 'bvpp' ),
                            esc_html( get_search_query() )
                        );
                        ?>
                        </em>
                    </p>
                    <!-- Search form -->
                    <div class="no-posts__search">
                        <?php get_search_form(); ?>
                    </div>

                <?php else : ?>
                    <p class="no-posts__message">
                        <?php esc_html_e( 'Il n\'y a pas encore d\'articles publiés dans cette section. Revenez bientôt pour découvrir nos actualités et nouveautés.', 'bvpp' ); ?>
                    </p>
                    <p class="no-posts__message no-posts__message--en">
                        <em><?php esc_html_e( 'There are no published articles in this section yet. Come back soon to discover our news and new arrivals.', 'bvpp' ); ?></em>
                    </p>
                <?php endif; ?>

                <!-- Navigation links back to key pages -->
                <div class="no-posts__links">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="no-posts__btn no-posts__btn--primary">
                        <!-- Home icon -->
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <?php esc_html_e( 'Retour à l\'accueil / Back to Home', 'bvpp' ); ?>
                    </a>
                    <a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/produits/' ) ); ?>" class="no-posts__btn no-posts__btn--secondary">
                        <!-- Shopping bag icon -->
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 01-8 0"/>
                        </svg>
                        <?php esc_html_e( 'Voir nos produits / View Products', 'bvpp' ); ?>
                    </a>
                </div>

            </div><!-- /.no-posts -->

        <?php endif; ?>

    </div><!-- /.page-content-wrapper -->
</div><!-- /.container -->

<?php get_footer(); ?>
