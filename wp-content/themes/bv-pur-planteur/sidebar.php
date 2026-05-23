<?php
/**
 * Sidebar Template — B&V Pur Planteur
 *
 * Outputs the main widget sidebar. When no widgets are registered, falls
 * back to three hard-coded widgets styled in the brand amber/gold palette:
 *
 *  1. Product categories  — lists WooCommerce product categories with links
 *  2. Newsletter signup   — compact email opt-in form
 *  3. Featured product    — spotlights a single highlighted product
 *
 * The sidebar is registered in functions.php (ID: 'main-sidebar').
 * All widgets respect screen-reader accessibility requirements.
 *
 * @package BV_Pur_Planteur
 * @since   1.0.0
 */

if ( ! is_active_sidebar( 'main-sidebar' ) && ! is_active_sidebar( 'shop-sidebar' ) ) {
    // No widgets are registered → render the built-in fallback widgets below.
    $show_fallback = true;
} else {
    $show_fallback = false;
}
?>

<aside class="sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Barre latérale', 'bvpp' ); ?>">

    <?php if ( ! $show_fallback ) : ?>

        <?php
        /*
         * ── Registered widget areas ──────────────────────────────────
         * Try the shop sidebar first (WooCommerce pages), then main sidebar.
         */
        if ( is_active_sidebar( 'shop-sidebar' ) && ( is_shop() || is_product_category() || is_product() ) ) {
            dynamic_sidebar( 'shop-sidebar' );
        } elseif ( is_active_sidebar( 'main-sidebar' ) ) {
            dynamic_sidebar( 'main-sidebar' );
        }
        ?>

    <?php else : ?>

        <?php
        /*
         * ── FALLBACK: hard-coded sidebar widgets ─────────────────────
         * These are rendered only when no widgets are configured in the
         * WordPress admin. They keep the layout useful during development
         * and for fresh installs.
         */
        ?>


        <!-- ══════════════════════════════════════════════════════════
             WIDGET 1 — Product / Post Categories
             ══════════════════════════════════════════════════════════ -->
        <section
            class="sidebar-widget sidebar-widget--categories animate-on-scroll"
            data-animation="fade-left"
            aria-labelledby="widget-categories-heading"
        >
            <header class="sidebar-widget__header">
                <h2 class="sidebar-widget__title" id="widget-categories-heading">
                    <?php esc_html_e( 'Nos Gammes', 'bvpp' ); ?>
                    <span class="sidebar-widget__title-sub">/ Our Ranges</span>
                </h2>
                <div class="sidebar-widget__title-bar" aria-hidden="true"></div>
            </header>

            <div class="sidebar-widget__body">
                <?php
                /*
                 * Try WooCommerce product categories first;
                 * fall back to standard WordPress post categories.
                 */
                $use_wc_cats = function_exists( 'WC' );

                if ( $use_wc_cats ) {
                    $product_cats = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'orderby'    => 'name',
                        'hide_empty' => false,
                        'exclude'    => get_option( 'default_product_cat' ),
                    ) );

                    if ( ! is_wp_error( $product_cats ) && ! empty( $product_cats ) ) :
                        ?>
                        <ul class="sidebar-categories" role="list">
                            <?php foreach ( $product_cats as $cat ) :
                                $count = (int) $cat->count;
                                ?>
                                <li class="sidebar-categories__item">
                                    <a
                                        href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
                                        class="sidebar-categories__link"
                                    >
                                        <!-- Category arrow icon -->
                                        <svg class="sidebar-categories__icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <polyline points="9 18 15 12 9 6"/>
                                        </svg>
                                        <span class="sidebar-categories__name"><?php echo esc_html( $cat->name ); ?></span>
                                        <span class="sidebar-categories__count" aria-label="<?php
                                            /* translators: %d: number of products */
                                            echo esc_attr( sprintf( _n( '%d produit', '%d produits', $count, 'bvpp' ), $count ) );
                                        ?>">
                                            (<?php echo esc_html( $count ); ?>)
                                        </span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php
                    else :
                        // Hard-coded product category fallback list
                        $cat_list = array(
                            array(
                                'label' => __( 'Authentic Punch', 'bvpp' ),
                                'url'   => home_url( '/produits/authentic-punch/' ),
                                'count' => 0,
                            ),
                            array(
                                'label' => __( 'Séries Limitées', 'bvpp' ),
                                'url'   => home_url( '/produits/series-limitees/' ),
                                'count' => 0,
                            ),
                            array(
                                'label' => __( 'Sans Alcool', 'bvpp' ),
                                'url'   => home_url( '/produits/sans-alcool/' ),
                                'count' => 0,
                            ),
                            array(
                                'label' => __( 'Tous les Produits', 'bvpp' ),
                                'url'   => home_url( '/produits/' ),
                                'count' => 0,
                            ),
                        );
                        ?>
                        <ul class="sidebar-categories" role="list">
                            <?php foreach ( $cat_list as $item ) : ?>
                                <li class="sidebar-categories__item">
                                    <a href="<?php echo esc_url( $item['url'] ); ?>" class="sidebar-categories__link">
                                        <svg class="sidebar-categories__icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <polyline points="9 18 15 12 9 6"/>
                                        </svg>
                                        <span class="sidebar-categories__name"><?php echo esc_html( $item['label'] ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php
                    endif; // end if WC product cats

                } else {
                    // No WooCommerce — use standard post categories
                    $post_cats = get_categories( array(
                        'orderby'    => 'name',
                        'hide_empty' => false,
                    ) );

                    if ( ! empty( $post_cats ) ) :
                        ?>
                        <ul class="sidebar-categories" role="list">
                            <?php foreach ( $post_cats as $cat ) : ?>
                                <li class="sidebar-categories__item">
                                    <a
                                        href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
                                        class="sidebar-categories__link"
                                    >
                                        <svg class="sidebar-categories__icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <polyline points="9 18 15 12 9 6"/>
                                        </svg>
                                        <span class="sidebar-categories__name"><?php echo esc_html( $cat->name ); ?></span>
                                        <span class="sidebar-categories__count">(<?php echo esc_html( $cat->count ); ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php
                    else :
                        ?>
                        <p class="sidebar-widget__empty">
                            <?php esc_html_e( 'Aucune catégorie disponible.', 'bvpp' ); ?>
                        </p>
                        <?php
                    endif;
                } // end WC check
                ?>
            </div><!-- /.sidebar-widget__body -->

        </section><!-- /.sidebar-widget--categories -->


        <!-- ══════════════════════════════════════════════════════════
             WIDGET 2 — Newsletter Signup
             ══════════════════════════════════════════════════════════ -->
        <section
            class="sidebar-widget sidebar-widget--newsletter animate-on-scroll"
            data-animation="fade-left"
            data-delay="100"
            aria-labelledby="widget-newsletter-heading"
        >
            <!-- Amber/gold decorative header strip -->
            <header class="sidebar-widget__header sidebar-widget__header--amber">
                <h2 class="sidebar-widget__title sidebar-widget__title--light" id="widget-newsletter-heading">
                    <?php esc_html_e( 'Newsletter', 'bvpp' ); ?>
                </h2>
                <div class="sidebar-widget__title-bar sidebar-widget__title-bar--gold" aria-hidden="true"></div>
            </header>

            <div class="sidebar-widget__body sidebar-widget__body--newsletter">

                <!-- Envelope decoration -->
                <div class="sidebar-newsletter__icon" aria-hidden="true">
                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>

                <p class="sidebar-newsletter__desc">
                    <?php esc_html_e( 'Recevez nos actualités, éditions limitées et offres exclusives en avant-première.', 'bvpp' ); ?>
                </p>
                <p class="sidebar-newsletter__desc sidebar-newsletter__desc--en">
                    <em><?php esc_html_e( 'Be the first to hear about news, limited editions and exclusive offers.', 'bvpp' ); ?></em>
                </p>

                <form
                    class="sidebar-newsletter__form"
                    method="post"
                    action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
                    aria-label="<?php esc_attr_e( 'Inscription newsletter (barre latérale)', 'bvpp' ); ?>"
                    novalidate
                >
                    <?php wp_nonce_field( 'bvpp_newsletter_subscribe', 'bvpp_newsletter_nonce' ); ?>
                    <input type="hidden" name="action" value="bvpp_newsletter_subscribe">
                    <input type="hidden" name="source" value="sidebar">

                    <div class="sidebar-newsletter__field-wrap">
                        <label for="sidebar-newsletter-email" class="sidebar-newsletter__label">
                            <svg class="sidebar-newsletter__field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <span class="screen-reader-text"><?php esc_html_e( 'Votre adresse email', 'bvpp' ); ?></span>
                        </label>
                        <input
                            type="email"
                            id="sidebar-newsletter-email"
                            name="email"
                            class="sidebar-newsletter__input"
                            placeholder="<?php esc_attr_e( 'votre@email.com', 'bvpp' ); ?>"
                            required
                            autocomplete="email"
                            aria-required="true"
                        >
                    </div>

                    <button type="submit" class="sidebar-newsletter__submit">
                        <?php esc_html_e( "S'inscrire", 'bvpp' ); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </button>

                    <p class="sidebar-newsletter__privacy">
                        <?php esc_html_e( 'Données protégées.', 'bvpp' ); ?>
                        <a
                            href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/politique-de-confidentialite/' ) ); ?>"
                            class="sidebar-newsletter__privacy-link"
                        >
                            <?php esc_html_e( 'Confidentialité', 'bvpp' ); ?>
                        </a>
                    </p>
                </form>

            </div><!-- /.sidebar-widget__body--newsletter -->

        </section><!-- /.sidebar-widget--newsletter -->


        <!-- ══════════════════════════════════════════════════════════
             WIDGET 3 — Featured Product Highlight
             ══════════════════════════════════════════════════════════ -->
        <section
            class="sidebar-widget sidebar-widget--featured animate-on-scroll"
            data-animation="fade-left"
            data-delay="200"
            aria-labelledby="widget-featured-heading"
        >
            <header class="sidebar-widget__header sidebar-widget__header--dark">
                <h2 class="sidebar-widget__title sidebar-widget__title--gold" id="widget-featured-heading">
                    <!-- Star icon -->
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#D4AF37" stroke="#D4AF37" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" style="vertical-align:middle;margin-right:6px;">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                    <?php esc_html_e( 'Produit Vedette', 'bvpp' ); ?>
                </h2>
                <div class="sidebar-widget__title-bar sidebar-widget__title-bar--gold" aria-hidden="true"></div>
            </header>

            <div class="sidebar-widget__body sidebar-widget__body--featured">
                <?php
                /*
                 * Attempt to show a real WooCommerce featured product.
                 * Falls back to a hard-coded placeholder card for dev environments.
                 */
                $featured_product = null;

                if ( function_exists( 'WC' ) ) {
                    $featured_args = array(
                        'post_type'      => 'product',
                        'post_status'    => 'publish',
                        'posts_per_page' => 1,
                        'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
                            array(
                                'taxonomy' => 'product_visibility',
                                'field'    => 'name',
                                'terms'    => 'featured',
                            ),
                        ),
                        'orderby'        => 'rand',
                    );
                    $featured_query = new WP_Query( $featured_args );
                    if ( $featured_query->have_posts() ) {
                        $featured_query->the_post();
                        $featured_product = wc_get_product( get_the_ID() );
                    }
                    wp_reset_postdata();
                }

                if ( $featured_product instanceof WC_Product ) :
                    // ── Real WooCommerce product ──
                    $product_id    = $featured_product->get_id();
                    $product_title = $featured_product->get_name();
                    $product_url   = get_permalink( $product_id );
                    $product_price = $featured_product->get_price_html();
                    $product_img   = get_the_post_thumbnail(
                        $product_id,
                        'woocommerce_thumbnail',
                        array(
                            'class'   => 'sidebar-featured__image',
                            'alt'     => esc_attr( $product_title ),
                            'loading' => 'lazy',
                        )
                    );
                    $product_desc  = wp_trim_words( $featured_product->get_short_description() ?: $featured_product->get_description(), 20, '&hellip;' );
                    ?>

                    <article class="sidebar-featured" aria-labelledby="sidebar-featured-title-<?php echo esc_attr( $product_id ); ?>">

                        <!-- Badge -->
                        <div class="sidebar-featured__badge" aria-label="<?php esc_attr_e( 'Produit vedette', 'bvpp' ); ?>">
                            <?php esc_html_e( 'Vedette', 'bvpp' ); ?>
                        </div>

                        <!-- Product image -->
                        <?php if ( $product_img ) : ?>
                            <a href="<?php echo esc_url( $product_url ); ?>" class="sidebar-featured__image-link" tabindex="-1" aria-hidden="true">
                                <div class="sidebar-featured__image-wrap">
                                    <?php echo $product_img; // Already escaped via WP functions ?>
                                </div>
                            </a>
                        <?php endif; ?>

                        <!-- Product info -->
                        <div class="sidebar-featured__info">
                            <h3 class="sidebar-featured__title" id="sidebar-featured-title-<?php echo esc_attr( $product_id ); ?>">
                                <a href="<?php echo esc_url( $product_url ); ?>" class="sidebar-featured__title-link">
                                    <?php echo esc_html( $product_title ); ?>
                                </a>
                            </h3>

                            <?php if ( $product_desc ) : ?>
                                <p class="sidebar-featured__desc"><?php echo wp_kses_post( $product_desc ); ?></p>
                            <?php endif; ?>

                            <?php if ( $product_price ) : ?>
                                <div class="sidebar-featured__price" aria-label="<?php esc_attr_e( 'Prix', 'bvpp' ); ?>">
                                    <?php echo wp_kses_post( $product_price ); ?>
                                </div>
                            <?php endif; ?>

                            <a href="<?php echo esc_url( $product_url ); ?>" class="sidebar-featured__cta">
                                <?php esc_html_e( 'Voir le produit', 'bvpp' ); ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        </div><!-- /.sidebar-featured__info -->

                    </article><!-- /.sidebar-featured -->

                    <?php
                else :
                    // ── Placeholder / dev fallback ──
                    ?>
                    <article class="sidebar-featured sidebar-featured--placeholder" aria-label="<?php esc_attr_e( 'Exemple de produit vedette', 'bvpp' ); ?>">

                        <div class="sidebar-featured__badge" aria-label="<?php esc_attr_e( 'Produit vedette', 'bvpp' ); ?>">
                            <?php esc_html_e( 'Vedette', 'bvpp' ); ?>
                        </div>

                        <!-- Placeholder image / logo block -->
                        <div class="sidebar-featured__image-wrap sidebar-featured__image-wrap--placeholder" aria-hidden="true">
                            <div class="sidebar-featured__placeholder-graphic">
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <!-- Simplified bottle silhouette -->
                                    <path d="M10 2h4v3l2 3v10a2 2 0 01-2 2H10a2 2 0 01-2-2V8l2-3V2z"/>
                                    <line x1="8" y1="11" x2="16" y2="11"/>
                                </svg>
                                <span class="sidebar-featured__placeholder-brand">B<em>&amp;</em>V</span>
                            </div>
                        </div>

                        <div class="sidebar-featured__info">
                            <h3 class="sidebar-featured__title">
                                <a href="<?php echo esc_url( home_url( '/produits/authentic-punch/' ) ); ?>" class="sidebar-featured__title-link">
                                    <?php esc_html_e( 'Authentic Punch Signature', 'bvpp' ); ?>
                                </a>
                            </h3>

                            <p class="sidebar-featured__desc">
                                <?php esc_html_e( 'Notre cuvée phare — élaborée avec des fruits des Antilles, macérée pendant 6 mois dans le rhum vieux de Guadeloupe.', 'bvpp' ); ?>
                            </p>

                            <!-- Stars rating decoration -->
                            <div class="sidebar-featured__stars" aria-label="<?php esc_attr_e( '5 étoiles sur 5', 'bvpp' ); ?>">
                                <?php for ( $i = 0; $i < 5; $i++ ) : ?>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="#D4AF37" stroke="#D4AF37" stroke-width="1" aria-hidden="true" focusable="false">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                <?php endfor; ?>
                            </div>

                            <!-- Placeholder medal badge -->
                            <div class="sidebar-featured__medal" aria-label="<?php esc_attr_e( 'Médaille d\'Or', 'bvpp' ); ?>">
                                <span class="sidebar-featured__medal-icon" aria-hidden="true">&#127885;</span>
                                <span class="sidebar-featured__medal-text">
                                    <?php esc_html_e( 'Médaille d\'Or', 'bvpp' ); ?>
                                </span>
                            </div>

                            <a href="<?php echo esc_url( home_url( '/produits/authentic-punch/' ) ); ?>" class="sidebar-featured__cta">
                                <?php esc_html_e( 'Découvrir', 'bvpp' ); ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        </div><!-- /.sidebar-featured__info -->

                    </article><!-- /.sidebar-featured--placeholder -->

                <?php endif; /* end featured product check */ ?>

            </div><!-- /.sidebar-widget__body--featured -->

        </section><!-- /.sidebar-widget--featured -->


        <!-- ══════════════════════════════════════════════════════════
             WIDGET 4 — Responsible drinking reminder
             (Static, always shown — small brand trust element)
             ══════════════════════════════════════════════════════════ -->
        <aside
            class="sidebar-widget sidebar-widget--responsible animate-on-scroll"
            data-animation="fade-left"
            data-delay="300"
            role="note"
            aria-label="<?php esc_attr_e( 'Message de consommation responsable', 'bvpp' ); ?>"
        >
            <div class="sidebar-responsible">
                <!-- Leaf icon -->
                <svg class="sidebar-responsible__icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M11 20A7 7 0 014 13c0-5 5-9 9-11 4 2 9 6 9 11a7 7 0 01-7 7"/>
                    <path d="M11 20V9"/>
                </svg>
                <p class="sidebar-responsible__text">
                    <strong><?php esc_html_e( "L'abus d'alcool est dangereux pour la santé.", 'bvpp' ); ?></strong>
                    <?php esc_html_e( 'À consommer avec modération.', 'bvpp' ); ?>
                    <br>
                    <em><?php esc_html_e( 'Drink responsibly.', 'bvpp' ); ?></em>
                </p>
            </div>
        </aside><!-- /.sidebar-widget--responsible -->

    <?php endif; /* end fallback check */ ?>

</aside><!-- /.sidebar -->
