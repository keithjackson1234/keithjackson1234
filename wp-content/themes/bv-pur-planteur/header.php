<?php
/**
 * Header Template — B&V Pur Planteur
 *
 * @package BV_Pur_Planteur
 * @since   1.0.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> lang="fr">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'B&V Pur Planteur — Rhums Arrangés Artisanaux de Guadeloupe. Découvrez nos rhums d\'exception élaborés avec passion dans les Antilles françaises.', 'bvpp' ) ); ?>">
    <meta name="theme-color" content="#C8610A">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="B&V Pur Planteur">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:locale:alternate" content="en_US">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ═══════════════════════════════════════════════
     AGE GATE OVERLAY
     Shown via JS if 'bvpp_age_verified' cookie is not set
     ═══════════════════════════════════════════════ -->
<div id="age-gate" class="age-gate" role="dialog" aria-modal="true" aria-labelledby="age-gate-title" style="display:none;">
    <div class="age-gate__overlay"></div>
    <div class="age-gate__inner">

        <!-- Logo -->
        <div class="age-gate__logo">
            <?php
            $logo_id = get_theme_mod( 'custom_logo' );
            if ( $logo_id ) {
                echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'age-gate__logo-img', 'alt' => 'B&V Pur Planteur' ) );
            } else {
                ?>
                <div class="age-gate__logo-fallback">
                    <span class="age-gate__logo-bv">B<span>&amp;</span>V</span>
                    <span class="age-gate__logo-sub">PUR PLANTEUR</span>
                </div>
                <?php
            }
            ?>
        </div>

        <!-- Gold decorative line -->
        <div class="age-gate__divider"></div>

        <!-- Main message -->
        <p class="age-gate__title" id="age-gate-title">
            <?php esc_html_e( 'Bienvenue / Welcome', 'bvpp' ); ?>
        </p>
        <p class="age-gate__message">
            <?php esc_html_e( "Ce site contient de l'alcool.", 'bvpp' ); ?><br>
            <?php esc_html_e( 'This site contains alcohol.', 'bvpp' ); ?>
        </p>
        <p class="age-gate__legal">
            <?php esc_html_e( "L'abus d'alcool est dangereux pour la santé. À consommer avec modération.", 'bvpp' ); ?><br>
            <em><?php esc_html_e( 'Alcohol abuse is dangerous for your health. Drink responsibly.', 'bvpp' ); ?></em>
        </p>

        <!-- Action buttons -->
        <div class="age-gate__buttons">
            <button
                id="age-gate-enter"
                class="age-gate__btn age-gate__btn--confirm"
                type="button"
                aria-label="<?php esc_attr_e( "Confirmer que j'ai 18 ans et plus", 'bvpp' ); ?>"
            >
                <?php esc_html_e( "J'ai 18 ans et plus", 'bvpp' ); ?><br>
                <small><?php esc_html_e( 'I am 18+', 'bvpp' ); ?></small>
            </button>
            <button
                id="age-gate-leave"
                class="age-gate__btn age-gate__btn--leave"
                type="button"
                aria-label="<?php esc_attr_e( 'Quitter ce site', 'bvpp' ); ?>"
            >
                <?php esc_html_e( 'Quitter', 'bvpp' ); ?><br>
                <small><?php esc_html_e( 'Leave', 'bvpp' ); ?></small>
            </button>
        </div>

        <!-- Remember me checkbox -->
        <div class="age-gate__remember">
            <label for="age-gate-remember" class="age-gate__remember-label">
                <input
                    type="checkbox"
                    id="age-gate-remember"
                    name="age_gate_remember"
                    class="age-gate__checkbox"
                    checked
                >
                <span class="age-gate__checkbox-custom" aria-hidden="true"></span>
                <?php esc_html_e( 'Se souvenir de moi / Remember me', 'bvpp' ); ?>
            </label>
        </div>

        <!-- Footer note -->
        <p class="age-gate__footnote">
            <?php esc_html_e( 'En entrant sur ce site, vous confirmez avoir l\'âge légal requis pour consommer de l\'alcool dans votre pays de résidence.', 'bvpp' ); ?><br>
            <em><?php esc_html_e( 'By entering this site, you confirm you are of legal drinking age in your country of residence.', 'bvpp' ); ?></em>
        </p>

    </div><!-- /.age-gate__inner -->
</div><!-- /#age-gate -->


<!-- ═══════════════════════════════════════════════
     COOKIE CONSENT BANNER
     Shown via JS if 'bvpp_cookie_consent' cookie is not set
     ═══════════════════════════════════════════════ -->
<div id="cookie-banner" class="cookie-banner" role="region" aria-label="<?php esc_attr_e( 'Gestion des cookies', 'bvpp' ); ?>" style="display:none;">
    <div class="cookie-banner__inner">
        <div class="cookie-banner__icon" aria-hidden="true">🍪</div>
        <div class="cookie-banner__content">
            <p class="cookie-banner__text">
                <strong><?php esc_html_e( 'Nous utilisons des cookies.', 'bvpp' ); ?></strong>
                <?php esc_html_e( 'Conformément au RGPD (Règlement Général sur la Protection des Données) et à la directive ePrivacy, nous utilisons des cookies pour améliorer votre expérience de navigation, analyser le trafic et personnaliser le contenu. Vous pouvez accepter tous les cookies, n\'accepter que les cookies essentiels ou personnaliser vos préférences.', 'bvpp' ); ?><br>
                <em><?php esc_html_e( 'We use cookies to enhance your browsing experience, analyse traffic, and personalise content. You may accept all, essential only, or customise your preferences.', 'bvpp' ); ?></em>
                <a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/politique-de-confidentialite/' ) ); ?>" class="cookie-banner__link">
                    <?php esc_html_e( 'Politique de confidentialité', 'bvpp' ); ?>
                </a>
            </p>
        </div>
        <div class="cookie-banner__actions">
            <button id="cookie-accept-all" class="cookie-banner__btn cookie-banner__btn--primary" type="button">
                <?php esc_html_e( 'Tout accepter', 'bvpp' ); ?><br><small><?php esc_html_e( 'Accept All', 'bvpp' ); ?></small>
            </button>
            <button id="cookie-accept-essential" class="cookie-banner__btn cookie-banner__btn--secondary" type="button">
                <?php esc_html_e( 'Essentiels uniquement', 'bvpp' ); ?><br><small><?php esc_html_e( 'Essential Only', 'bvpp' ); ?></small>
            </button>
            <button id="cookie-customize" class="cookie-banner__btn cookie-banner__btn--outline" type="button">
                <?php esc_html_e( 'Personnaliser', 'bvpp' ); ?><br><small><?php esc_html_e( 'Customise', 'bvpp' ); ?></small>
            </button>
        </div>
    </div>

    <!-- Cookie customization panel (hidden by default) -->
    <div id="cookie-customize-panel" class="cookie-customize-panel" style="display:none;" aria-hidden="true">
        <div class="cookie-customize-panel__inner">
            <h3><?php esc_html_e( 'Gérer mes préférences de cookies / Manage Cookie Preferences', 'bvpp' ); ?></h3>
            <ul class="cookie-categories">
                <li class="cookie-category">
                    <label class="cookie-category__label">
                        <input type="checkbox" checked disabled class="cookie-category__toggle">
                        <strong><?php esc_html_e( 'Cookies essentiels / Essential Cookies', 'bvpp' ); ?></strong>
                    </label>
                    <p><?php esc_html_e( 'Nécessaires au fonctionnement du site. Toujours actifs.', 'bvpp' ); ?></p>
                </li>
                <li class="cookie-category">
                    <label class="cookie-category__label">
                        <input type="checkbox" id="cookie-analytics" class="cookie-category__toggle">
                        <strong><?php esc_html_e( 'Cookies analytiques / Analytics Cookies', 'bvpp' ); ?></strong>
                    </label>
                    <p><?php esc_html_e( 'Nous aident à comprendre comment vous interagissez avec le site (Google Analytics, etc.).', 'bvpp' ); ?></p>
                </li>
                <li class="cookie-category">
                    <label class="cookie-category__label">
                        <input type="checkbox" id="cookie-marketing" class="cookie-category__toggle">
                        <strong><?php esc_html_e( 'Cookies marketing / Marketing Cookies', 'bvpp' ); ?></strong>
                    </label>
                    <p><?php esc_html_e( 'Utilisés pour vous proposer des publicités pertinentes (Facebook Pixel, etc.).', 'bvpp' ); ?></p>
                </li>
            </ul>
            <button id="cookie-save-preferences" class="cookie-banner__btn cookie-banner__btn--primary" type="button">
                <?php esc_html_e( 'Sauvegarder mes préférences / Save Preferences', 'bvpp' ); ?>
            </button>
        </div>
    </div>
</div><!-- /#cookie-banner -->


<!-- ═══════════════════════════════════════════════
     FIXED NAVIGATION HEADER
     ═══════════════════════════════════════════════ -->
<nav id="site-header" class="site-header" role="navigation" aria-label="<?php esc_attr_e( 'Navigation principale', 'bvpp' ); ?>">
    <div class="site-header__inner">

        <!-- LEFT: Logo + Brand Name -->
        <div class="site-header__brand">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__logo-link" rel="home" aria-label="<?php esc_attr_e( 'B&V Pur Planteur — Accueil', 'bvpp' ); ?>">
                <?php
                $logo_id = get_theme_mod( 'custom_logo' );
                if ( $logo_id ) {
                    echo wp_get_attachment_image(
                        $logo_id,
                        'full',
                        false,
                        array(
                            'class'  => 'site-header__logo-img',
                            'alt'    => 'B&V Pur Planteur',
                            'width'  => '60',
                            'height' => '60',
                        )
                    );
                } else {
                    ?>
                    <div class="site-header__logo-fallback" aria-hidden="true">
                        <span class="logo-bv">B<em>&amp;</em>V</span>
                    </div>
                    <?php
                }
                ?>
                <div class="site-header__brand-text">
                    <span class="site-header__brand-name">B<span class="amp">&amp;</span>V Pur Planteur</span>
                    <span class="site-header__brand-tagline"><?php esc_html_e( 'Rhums Arrangés Artisanaux', 'bvpp' ); ?></span>
                </div>
            </a>
        </div><!-- /.site-header__brand -->

        <!-- CENTER: Primary Navigation Menu -->
        <div class="site-header__nav">
            <ul class="nav-menu" role="menubar">

                <!-- Accueil -->
                <li class="nav-menu__item <?php echo is_front_page() ? 'nav-menu__item--active' : ''; ?>" role="none">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-menu__link" role="menuitem">
                        <?php esc_html_e( 'Accueil', 'bvpp' ); ?>
                    </a>
                </li>

                <!-- La Marque -->
                <li class="nav-menu__item <?php echo is_page( 'la-marque' ) ? 'nav-menu__item--active' : ''; ?>" role="none">
                    <a href="<?php echo esc_url( home_url( '/la-marque/' ) ); ?>" class="nav-menu__link" role="menuitem">
                        <?php esc_html_e( 'La Marque', 'bvpp' ); ?>
                    </a>
                </li>

                <!-- Les Produits (with dropdown) -->
                <li class="nav-menu__item nav-menu__item--has-dropdown <?php echo ( is_shop() || is_product_category() || is_product() ) ? 'nav-menu__item--active' : ''; ?>" role="none">
                    <a
                        href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/produits/' ) ); ?>"
                        class="nav-menu__link nav-menu__link--parent"
                        role="menuitem"
                        aria-haspopup="true"
                        aria-expanded="false"
                        id="menu-produits-btn"
                    >
                        <?php esc_html_e( 'Les Produits', 'bvpp' ); ?>
                        <svg class="nav-menu__chevron" width="10" height="6" viewBox="0 0 10 6" aria-hidden="true" focusable="false">
                            <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <ul class="nav-menu__dropdown" role="menu" aria-labelledby="menu-produits-btn">
                        <li class="nav-menu__dropdown-item" role="none">
                            <a href="<?php echo esc_url( home_url( '/produits/authentic-punch/' ) ); ?>" class="nav-menu__dropdown-link" role="menuitem">
                                <span class="dropdown-icon" aria-hidden="true">🍹</span>
                                <span class="dropdown-text">
                                    <strong><?php esc_html_e( 'Authentic Punch', 'bvpp' ); ?></strong>
                                    <em><?php esc_html_e( 'Notre gamme signature', 'bvpp' ); ?></em>
                                </span>
                            </a>
                        </li>
                        <li class="nav-menu__dropdown-item" role="none">
                            <a href="<?php echo esc_url( home_url( '/produits/series-limitees/' ) ); ?>" class="nav-menu__dropdown-link" role="menuitem">
                                <span class="dropdown-icon" aria-hidden="true">✨</span>
                                <span class="dropdown-text">
                                    <strong><?php esc_html_e( 'Séries Limitées', 'bvpp' ); ?></strong>
                                    <em><?php esc_html_e( 'Éditions exclusives', 'bvpp' ); ?></em>
                                </span>
                            </a>
                        </li>
                        <li class="nav-menu__dropdown-item" role="none">
                            <a href="<?php echo esc_url( home_url( '/produits/sans-alcool/' ) ); ?>" class="nav-menu__dropdown-link" role="menuitem">
                                <span class="dropdown-icon" aria-hidden="true">🌿</span>
                                <span class="dropdown-text">
                                    <strong><?php esc_html_e( 'Sans Alcool', 'bvpp' ); ?></strong>
                                    <em><?php esc_html_e( 'Nos mocktails artisanaux', 'bvpp' ); ?></em>
                                </span>
                            </a>
                        </li>
                        <li class="nav-menu__dropdown-item nav-menu__dropdown-item--all" role="none">
                            <a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/produits/' ) ); ?>" class="nav-menu__dropdown-link nav-menu__dropdown-link--all" role="menuitem">
                                <?php esc_html_e( 'Tous les Produits →', 'bvpp' ); ?>
                            </a>
                        </li>
                    </ul>
                </li><!-- /.nav-menu__item--has-dropdown -->

                <!-- Espace Pro -->
                <li class="nav-menu__item <?php echo is_page( 'espace-pro' ) ? 'nav-menu__item--active' : ''; ?>" role="none">
                    <a href="<?php echo esc_url( home_url( '/espace-pro/' ) ); ?>" class="nav-menu__link" role="menuitem">
                        <?php esc_html_e( 'Espace Pro', 'bvpp' ); ?>
                    </a>
                </li>

                <!-- Actualités -->
                <li class="nav-menu__item <?php echo ( is_home() || is_single() || is_category() || is_tag() || is_archive() ) && ! is_front_page() && ! is_post_type_archive( 'product' ) ? 'nav-menu__item--active' : ''; ?>" role="none">
                    <a href="<?php echo esc_url( home_url( '/actualites/' ) ); ?>" class="nav-menu__link" role="menuitem">
                        <?php esc_html_e( 'Actualités', 'bvpp' ); ?>
                    </a>
                </li>

                <!-- Contact -->
                <li class="nav-menu__item <?php echo is_page( 'contact' ) ? 'nav-menu__item--active' : ''; ?>" role="none">
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="nav-menu__link" role="menuitem">
                        <?php esc_html_e( 'Contact', 'bvpp' ); ?>
                    </a>
                </li>

            </ul><!-- /.nav-menu -->
        </div><!-- /.site-header__nav -->

        <!-- RIGHT: Language switcher + Cart + CTA + Hamburger -->
        <div class="site-header__tools">

            <!-- Language Switcher -->
            <div class="lang-switcher" role="navigation" aria-label="<?php esc_attr_e( 'Sélection de la langue', 'bvpp' ); ?>">
                <?php
                // Polylang / WPML integration with graceful fallback
                if ( function_exists( 'pll_the_languages' ) ) {
                    pll_the_languages( array( 'show_flags' => 0, 'show_names' => 1 ) );
                } elseif ( function_exists( 'icl_get_languages' ) ) {
                    $languages = icl_get_languages( 'skip_missing=0&orderby=code' );
                    if ( ! empty( $languages ) ) {
                        foreach ( $languages as $l ) {
                            $active_class = $l['active'] ? 'lang-switcher__link--active' : '';
                            printf(
                                '<a href="%s" class="lang-switcher__link %s" lang="%s" hreflang="%s">%s</a>',
                                esc_url( $l['url'] ),
                                esc_attr( $active_class ),
                                esc_attr( $l['language_code'] ),
                                esc_attr( $l['language_code'] ),
                                esc_html( strtoupper( $l['language_code'] ) )
                            );
                            if ( next( $languages ) ) {
                                echo '<span class="lang-switcher__sep" aria-hidden="true">|</span>';
                            }
                        }
                    }
                } else {
                    // Static fallback
                    $current_lang = isset( $_GET['lang'] ) ? sanitize_text_field( wp_unslash( $_GET['lang'] ) ) : 'fr';
                    ?>
                    <a href="<?php echo esc_url( home_url( '/?lang=fr' ) ); ?>" class="lang-switcher__link <?php echo 'fr' === $current_lang ? 'lang-switcher__link--active' : ''; ?>" lang="fr" hreflang="fr">FR</a>
                    <span class="lang-switcher__sep" aria-hidden="true">|</span>
                    <a href="<?php echo esc_url( home_url( '/?lang=en' ) ); ?>" class="lang-switcher__link <?php echo 'en' === $current_lang ? 'lang-switcher__link--active' : ''; ?>" lang="en" hreflang="en">EN</a>
                    <?php
                }
                ?>
            </div><!-- /.lang-switcher -->

            <!-- WooCommerce Cart Icon -->
            <?php if ( function_exists( 'WC' ) ) : ?>
            <a
                href="<?php echo esc_url( wc_get_cart_url() ); ?>"
                class="site-header__cart"
                aria-label="<?php
                    $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
                    /* translators: %d: number of items in cart */
                    echo esc_attr( sprintf( _n( 'Panier — %d article', 'Panier — %d articles', $cart_count, 'bvpp' ), $cart_count ) );
                ?>"
            >
                <svg class="cart-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 01-8 0"/>
                </svg>
                <?php if ( WC()->cart && WC()->cart->get_cart_contents_count() > 0 ) : ?>
                <span class="cart-count" aria-hidden="true"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>

            <!-- CTA Button: Espace Pro -->
            <a href="<?php echo esc_url( home_url( '/espace-pro/' ) ); ?>" class="site-header__cta" role="button">
                <?php esc_html_e( 'Espace Pro', 'bvpp' ); ?>
            </a>

            <!-- Hamburger Button (mobile) -->
            <button
                id="hamburger-toggle"
                class="hamburger"
                type="button"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="<?php esc_attr_e( 'Ouvrir le menu / Open menu', 'bvpp' ); ?>"
            >
                <span class="hamburger__line hamburger__line--top"></span>
                <span class="hamburger__line hamburger__line--middle"></span>
                <span class="hamburger__line hamburger__line--bottom"></span>
            </button>

        </div><!-- /.site-header__tools -->

    </div><!-- /.site-header__inner -->

    <!-- Mobile Menu Panel -->
    <div id="mobile-menu" class="mobile-menu" aria-hidden="true" role="dialog" aria-label="<?php esc_attr_e( 'Menu mobile', 'bvpp' ); ?>">
        <div class="mobile-menu__inner">
            <ul class="mobile-menu__list">
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-menu__link"><?php esc_html_e( 'Accueil', 'bvpp' ); ?></a></li>
                <li><a href="<?php echo esc_url( home_url( '/la-marque/' ) ); ?>" class="mobile-menu__link"><?php esc_html_e( 'La Marque', 'bvpp' ); ?></a></li>
                <li class="mobile-menu__has-sub">
                    <button class="mobile-menu__link mobile-menu__link--toggle" aria-expanded="false">
                        <?php esc_html_e( 'Les Produits', 'bvpp' ); ?>
                        <svg width="10" height="6" viewBox="0 0 10 6" aria-hidden="true" focusable="false"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <ul class="mobile-menu__sub" aria-hidden="true">
                        <li><a href="<?php echo esc_url( home_url( '/produits/authentic-punch/' ) ); ?>" class="mobile-menu__sub-link"><?php esc_html_e( 'Authentic Punch', 'bvpp' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/produits/series-limitees/' ) ); ?>" class="mobile-menu__sub-link"><?php esc_html_e( 'Séries Limitées', 'bvpp' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/produits/sans-alcool/' ) ); ?>" class="mobile-menu__sub-link"><?php esc_html_e( 'Sans Alcool', 'bvpp' ); ?></a></li>
                        <li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/produits/' ) ); ?>" class="mobile-menu__sub-link mobile-menu__sub-link--all"><?php esc_html_e( 'Tous les Produits', 'bvpp' ); ?></a></li>
                    </ul>
                </li>
                <li><a href="<?php echo esc_url( home_url( '/espace-pro/' ) ); ?>" class="mobile-menu__link"><?php esc_html_e( 'Espace Pro', 'bvpp' ); ?></a></li>
                <li><a href="<?php echo esc_url( home_url( '/actualites/' ) ); ?>" class="mobile-menu__link"><?php esc_html_e( 'Actualités', 'bvpp' ); ?></a></li>
                <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="mobile-menu__link"><?php esc_html_e( 'Contact', 'bvpp' ); ?></a></li>
            </ul>

            <!-- Mobile language switcher -->
            <div class="mobile-menu__lang">
                <a href="<?php echo esc_url( home_url( '/?lang=fr' ) ); ?>" class="mobile-lang-link" lang="fr" hreflang="fr">FR</a>
                <span aria-hidden="true">|</span>
                <a href="<?php echo esc_url( home_url( '/?lang=en' ) ); ?>" class="mobile-lang-link" lang="en" hreflang="en">EN</a>
            </div>

            <!-- Mobile CTA -->
            <a href="<?php echo esc_url( home_url( '/espace-pro/' ) ); ?>" class="mobile-menu__cta">
                <?php esc_html_e( 'Espace Pro', 'bvpp' ); ?>
            </a>
        </div>
    </div><!-- /#mobile-menu -->

</nav><!-- /#site-header -->

<!-- Skip to main content (accessibility) -->
<a class="skip-link screen-reader-text" href="#main-content">
    <?php esc_html_e( 'Aller au contenu principal / Skip to main content', 'bvpp' ); ?>
</a>

<main id="main-content" class="site-main" role="main">
