<?php
/**
 * 404 Template — B&V Pur Planteur
 *
 * Displayed when WordPress cannot find the requested page or post.
 * Features a large gold "404", bilingual messaging, helpful navigation
 * links, a search form, and a pointer to the contact page.
 *
 * @package BV_Pur_Planteur
 * @since   1.0.0
 */

get_header();

// Attempt to get the WooCommerce shop URL gracefully.
$shop_url = function_exists( 'wc_get_page_permalink' )
    ? wc_get_page_permalink( 'shop' )
    : home_url( '/produits/' );

// Contact page URL.
$contact_url = home_url( '/contact/' );
?>

<div class="container">
    <div class="page-not-found" role="main" aria-labelledby="not-found-heading">

        <!-- ── Decorative background number ─────────────────────────── -->
        <div class="not-found__bg-number" aria-hidden="true">404</div>


        <!-- ── Icon / Visual ────────────────────────────────────────── -->
        <div class="not-found__icon animate-on-scroll" data-animation="fade-up" aria-hidden="true">
            <!-- Compass / lost SVG -->
            <svg
                width="100"
                height="100"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
                focusable="false"
                class="not-found__icon-svg"
            >
                <circle cx="12" cy="12" r="10"/>
                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
            </svg>
        </div>


        <!-- ── 404 Heading ──────────────────────────────────────────── -->
        <div class="not-found__number animate-on-scroll" data-animation="fade-up" data-delay="80" aria-hidden="true">
            <span class="not-found__number-4 not-found__number-4--left">4</span>
            <span class="not-found__number-0">0</span>
            <span class="not-found__number-4 not-found__number-4--right">4</span>
        </div>


        <!-- ── Main message ─────────────────────────────────────────── -->
        <div class="not-found__content animate-on-scroll" data-animation="fade-up" data-delay="150">

            <h1 class="not-found__title" id="not-found-heading">
                <?php esc_html_e( 'Page introuvable', 'bvpp' ); ?>
                <span class="not-found__title-sep" aria-hidden="true"> / </span>
                <span class="not-found__title-en"><?php esc_html_e( 'Page Not Found', 'bvpp' ); ?></span>
            </h1>

            <!-- Gold decorative bar -->
            <div class="not-found__bar" aria-hidden="true"></div>

            <!-- French message -->
            <p class="not-found__message">
                <?php esc_html_e( 'Oups ! La page que vous recherchez semble avoir été perdue quelque part dans les Antilles. Elle a peut-être été déplacée, renommée ou n\'existe tout simplement plus.', 'bvpp' ); ?>
            </p>

            <!-- English message -->
            <p class="not-found__message not-found__message--en">
                <em>
                    <?php esc_html_e( 'Oops! The page you are looking for seems to have been lost somewhere in the Antilles. It may have been moved, renamed, or simply no longer exists.', 'bvpp' ); ?>
                </em>
            </p>

            <!-- Amber divider -->
            <div class="not-found__divider" aria-hidden="true">
                <span class="not-found__divider-leaf">&#10022;</span>
            </div>

            <!-- Suggestions -->
            <p class="not-found__suggestion">
                <?php esc_html_e( 'Voici quelques pistes pour retrouver votre chemin :', 'bvpp' ); ?>
                <em>&nbsp;<?php esc_html_e( '/ Here are some helpful links:', 'bvpp' ); ?></em>
            </p>

        </div><!-- /.not-found__content -->


        <!-- ── Navigation links ─────────────────────────────────────── -->
        <nav class="not-found__nav animate-on-scroll" data-animation="fade-up" data-delay="220" aria-label="<?php esc_attr_e( 'Liens utiles sur la page 404', 'bvpp' ); ?>">

            <!-- Home -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="not-found__nav-btn not-found__nav-btn--primary">
                <!-- Home icon -->
                <svg class="not-found__nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span class="not-found__nav-text">
                    <strong><?php esc_html_e( 'Accueil', 'bvpp' ); ?></strong>
                    <em><?php esc_html_e( 'Home', 'bvpp' ); ?></em>
                </span>
            </a>

            <!-- Products -->
            <a href="<?php echo esc_url( $shop_url ); ?>" class="not-found__nav-btn not-found__nav-btn--secondary">
                <!-- Bottle / bag icon -->
                <svg class="not-found__nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
                <span class="not-found__nav-text">
                    <strong><?php esc_html_e( 'Nos Produits', 'bvpp' ); ?></strong>
                    <em><?php esc_html_e( 'Our Products', 'bvpp' ); ?></em>
                </span>
            </a>

            <!-- La Marque -->
            <a href="<?php echo esc_url( home_url( '/la-marque/' ) ); ?>" class="not-found__nav-btn not-found__nav-btn--outline">
                <!-- Info icon -->
                <svg class="not-found__nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span class="not-found__nav-text">
                    <strong><?php esc_html_e( 'La Marque', 'bvpp' ); ?></strong>
                    <em><?php esc_html_e( 'About Us', 'bvpp' ); ?></em>
                </span>
            </a>

            <!-- Contact -->
            <a href="<?php echo esc_url( $contact_url ); ?>" class="not-found__nav-btn not-found__nav-btn--outline">
                <!-- Message icon -->
                <svg class="not-found__nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                </svg>
                <span class="not-found__nav-text">
                    <strong><?php esc_html_e( 'Contact', 'bvpp' ); ?></strong>
                    <em><?php esc_html_e( 'Get in Touch', 'bvpp' ); ?></em>
                </span>
            </a>

        </nav><!-- /.not-found__nav -->


        <!-- ── Search form ──────────────────────────────────────────── -->
        <div class="not-found__search animate-on-scroll" data-animation="fade-up" data-delay="300">
            <h2 class="not-found__search-heading">
                <?php esc_html_e( 'Rechercher sur le site', 'bvpp' ); ?>
                <span class="not-found__search-heading-en">/ Search the site</span>
            </h2>

            <form
                method="get"
                action="<?php echo esc_url( home_url( '/' ) ); ?>"
                class="not-found__search-form"
                role="search"
                aria-label="<?php esc_attr_e( 'Recherche sur le site', 'bvpp' ); ?>"
            >
                <div class="not-found__search-field-group">
                    <label for="not-found-search" class="screen-reader-text">
                        <?php esc_html_e( 'Rechercher', 'bvpp' ); ?>
                    </label>
                    <input
                        type="search"
                        id="not-found-search"
                        name="s"
                        class="not-found__search-input"
                        value="<?php echo esc_attr( get_search_query() ); ?>"
                        placeholder="<?php esc_attr_e( 'Que recherchez-vous ? / What are you looking for?', 'bvpp' ); ?>"
                        autocomplete="off"
                        aria-label="<?php esc_attr_e( 'Terme de recherche', 'bvpp' ); ?>"
                    >
                    <button type="submit" class="not-found__search-submit">
                        <!-- Search icon -->
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <span class="screen-reader-text"><?php esc_html_e( 'Rechercher', 'bvpp' ); ?></span>
                    </button>
                </div>
            </form>
        </div><!-- /.not-found__search -->


        <!-- ── Contact suggestion ───────────────────────────────────── -->
        <div class="not-found__contact-cta animate-on-scroll" data-animation="fade-up" data-delay="380">
            <div class="not-found__contact-cta__inner">

                <!-- Envelope icon -->
                <div class="not-found__contact-cta__icon" aria-hidden="true">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>

                <div class="not-found__contact-cta__text">
                    <h3 class="not-found__contact-cta__heading">
                        <?php esc_html_e( 'Besoin d\'aide ?', 'bvpp' ); ?>
                        <em>&nbsp;/ Need Help?</em>
                    </h3>
                    <p class="not-found__contact-cta__desc">
                        <?php esc_html_e( 'Notre équipe est disponible pour répondre à toutes vos questions. N\'hésitez pas à nous contacter via notre formulaire de contact.', 'bvpp' ); ?>
                    </p>
                    <p class="not-found__contact-cta__desc not-found__contact-cta__desc--en">
                        <em><?php esc_html_e( 'Our team is available to answer all your questions. Feel free to reach us via our contact form.', 'bvpp' ); ?></em>
                    </p>
                </div>

                <a href="<?php echo esc_url( $contact_url ); ?>" class="not-found__contact-cta__btn">
                    <?php esc_html_e( 'Nous contacter', 'bvpp' ); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </a>

            </div>
        </div><!-- /.not-found__contact-cta -->


        <!-- ── Brand tagline at the bottom ──────────────────────────── -->
        <div class="not-found__brand-note animate-on-scroll" data-animation="fade-up" data-delay="450" aria-hidden="true">
            <div class="not-found__brand-divider"></div>
            <p class="not-found__brand-tagline">
                B<span class="not-found__amp">&amp;</span>V Pur Planteur
                <span class="not-found__brand-sep">&mdash;</span>
                <?php esc_html_e( 'Rhums Arrangés Artisanaux de Guadeloupe', 'bvpp' ); ?>
            </p>
        </div>

    </div><!-- /.page-not-found -->
</div><!-- /.container -->

<?php get_footer(); ?>
