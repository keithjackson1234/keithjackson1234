<?php
/**
 * Footer Template — B&V Pur Planteur
 *
 * Closes the #main-content element opened in header.php, outputs the full
 * site footer (4-column grid, gold medal band, legal bar), then calls
 * wp_footer() before </body></html>.
 *
 * Inline <script> block at the bottom handles:
 *   - Scroll-triggered header class
 *   - Hamburger / mobile-menu toggle
 *   - Age-gate (sessionStorage + persistent cookie via "Remember me")
 *   - Cookie-consent banner
 *   - Animate-on-scroll IntersectionObserver
 *
 * @package BV_Pur_Planteur
 * @since   1.0.0
 */
?>

</main><!-- /#main-content -->


<!-- ═══════════════════════════════════════════════════════════════════
     SITE FOOTER
     ═══════════════════════════════════════════════════════════════════ -->
<footer class="site-footer" role="contentinfo" aria-label="<?php esc_attr_e( 'Pied de page du site', 'bvpp' ); ?>">

    <!-- ── MÉDAILLE D'OR BAND ───────────────────────────────────────── -->
    <div class="footer-medal-band" aria-label="<?php esc_attr_e( 'Récompense — Médaille d\'Or', 'bvpp' ); ?>">
        <div class="footer-medal-band__inner">
            <span class="footer-medal-band__icon" aria-hidden="true">&#127885;</span>
            <span class="footer-medal-band__text">
                <?php esc_html_e( 'Pur Planteur', 'bvpp' ); ?>
                <span class="footer-medal-band__sep" aria-hidden="true">—</span>
                <strong><?php esc_html_e( 'Médaille d\'Or', 'bvpp' ); ?></strong>
            </span>
            <span class="footer-medal-band__icon" aria-hidden="true">&#127885;</span>
            <span class="footer-medal-band__divider" aria-hidden="true">|</span>
            <span class="footer-medal-band__sub">
                <?php esc_html_e( 'Rhum Arrangé Artisanal de Guadeloupe — Antilles Françaises', 'bvpp' ); ?>
            </span>
        </div>
    </div><!-- /.footer-medal-band -->


    <!-- ── FOOTER MAIN GRID (4 columns) ────────────────────────────── -->
    <div class="footer-main">
        <div class="footer-main__inner">

            <!-- COL 1 — Logo + Brand description + Social icons -->
            <div class="footer-col footer-col--brand animate-on-scroll" data-animation="fade-up">

                <div class="footer-brand">
                    <?php
                    $logo_id = get_theme_mod( 'custom_logo' );
                    if ( $logo_id ) {
                        echo wp_get_attachment_image(
                            $logo_id,
                            'medium',
                            false,
                            array(
                                'class'  => 'footer-brand__logo-img',
                                'alt'    => 'B&V Pur Planteur',
                                'width'  => '120',
                                'height' => '120',
                                'loading' => 'lazy',
                            )
                        );
                    } else {
                        ?>
                        <div class="footer-brand__logo-fallback" aria-hidden="true">
                            <span class="footer-logo-bv">B<em>&amp;</em>V</span>
                            <span class="footer-logo-sub">PUR PLANTEUR</span>
                        </div>
                        <?php
                    }
                    ?>

                    <h2 class="footer-brand__name">
                        B<span class="amp">&amp;</span>V Pur Planteur
                    </h2>
                    <p class="footer-brand__tagline">
                        <?php esc_html_e( 'Rhums Arrangés Artisanaux', 'bvpp' ); ?>
                    </p>
                    <p class="footer-brand__description">
                        <?php esc_html_e( 'Élaborés avec passion au cœur de la Guadeloupe, nos rhums arrangés célèbrent les saveurs authentiques des Antilles françaises. Chaque bouteille raconte une histoire d\'exception.', 'bvpp' ); ?>
                    </p>
                    <p class="footer-brand__description footer-brand__description--en">
                        <em><?php esc_html_e( 'Crafted with passion in the heart of Guadeloupe, our artisanal arranged rums celebrate the authentic flavours of the French Antilles. Every bottle tells an exceptional story.', 'bvpp' ); ?></em>
                    </p>
                </div>

                <!-- Social Icons -->
                <div class="footer-social" role="navigation" aria-label="<?php esc_attr_e( 'Réseaux sociaux', 'bvpp' ); ?>">
                    <a
                        href="https://www.instagram.com/bvpurplanteur/"
                        class="footer-social__link footer-social__link--instagram"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="<?php esc_attr_e( 'B&V Pur Planteur sur Instagram', 'bvpp' ); ?>"
                    >
                        <!-- Instagram SVG icon -->
                        <svg class="footer-social__icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                        <span class="footer-social__label">Instagram</span>
                    </a>

                    <a
                        href="https://www.facebook.com/bvpurplanteur/"
                        class="footer-social__link footer-social__link--facebook"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="<?php esc_attr_e( 'B&V Pur Planteur sur Facebook', 'bvpp' ); ?>"
                    >
                        <!-- Facebook SVG icon -->
                        <svg class="footer-social__icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                        </svg>
                        <span class="footer-social__label">Facebook</span>
                    </a>

                    <a
                        href="https://www.linkedin.com/company/bv-pur-planteur/"
                        class="footer-social__link footer-social__link--linkedin"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="<?php esc_attr_e( 'B&V Pur Planteur sur LinkedIn', 'bvpp' ); ?>"
                    >
                        <!-- LinkedIn SVG icon -->
                        <svg class="footer-social__icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/>
                            <rect x="2" y="9" width="4" height="12"/>
                            <circle cx="4" cy="4" r="2"/>
                        </svg>
                        <span class="footer-social__label">LinkedIn</span>
                    </a>
                </div><!-- /.footer-social -->

            </div><!-- /.footer-col--brand -->


            <!-- COL 2 — Navigation links -->
            <div class="footer-col footer-col--nav animate-on-scroll" data-animation="fade-up" data-delay="100">

                <h3 class="footer-col__heading">
                    <?php esc_html_e( 'Navigation', 'bvpp' ); ?>
                </h3>
                <ul class="footer-nav" role="list">
                    <li class="footer-nav__item">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-nav__link">
                            <span class="footer-nav__arrow" aria-hidden="true">&#8250;</span>
                            <?php esc_html_e( 'Accueil', 'bvpp' ); ?>
                        </a>
                    </li>
                    <li class="footer-nav__item">
                        <a href="<?php echo esc_url( home_url( '/la-marque/' ) ); ?>" class="footer-nav__link">
                            <span class="footer-nav__arrow" aria-hidden="true">&#8250;</span>
                            <?php esc_html_e( 'La Marque', 'bvpp' ); ?>
                        </a>
                    </li>
                    <li class="footer-nav__item">
                        <a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/produits/' ) ); ?>" class="footer-nav__link">
                            <span class="footer-nav__arrow" aria-hidden="true">&#8250;</span>
                            <?php esc_html_e( 'Produits', 'bvpp' ); ?>
                        </a>
                    </li>
                    <li class="footer-nav__item">
                        <a href="<?php echo esc_url( home_url( '/espace-pro/' ) ); ?>" class="footer-nav__link">
                            <span class="footer-nav__arrow" aria-hidden="true">&#8250;</span>
                            <?php esc_html_e( 'Espace Pro', 'bvpp' ); ?>
                        </a>
                    </li>
                    <li class="footer-nav__item">
                        <a href="<?php echo esc_url( home_url( '/actualites/' ) ); ?>" class="footer-nav__link">
                            <span class="footer-nav__arrow" aria-hidden="true">&#8250;</span>
                            <?php esc_html_e( 'Actualités', 'bvpp' ); ?>
                        </a>
                    </li>
                    <li class="footer-nav__item">
                        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="footer-nav__link">
                            <span class="footer-nav__arrow" aria-hidden="true">&#8250;</span>
                            <?php esc_html_e( 'Contact', 'bvpp' ); ?>
                        </a>
                    </li>
                </ul>

                <!-- Gold decorative line -->
                <div class="footer-col__divider" aria-hidden="true"></div>

                <!-- Legal links sub-list -->
                <ul class="footer-nav footer-nav--legal" role="list">
                    <li class="footer-nav__item">
                        <a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>" class="footer-nav__link footer-nav__link--small">
                            <?php esc_html_e( 'Mentions légales', 'bvpp' ); ?>
                        </a>
                    </li>
                    <li class="footer-nav__item">
                        <a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/politique-de-confidentialite/' ) ); ?>" class="footer-nav__link footer-nav__link--small">
                            <?php esc_html_e( 'Confidentialité', 'bvpp' ); ?>
                        </a>
                    </li>
                </ul>

            </div><!-- /.footer-col--nav -->


            <!-- COL 3 — Nos Produits -->
            <div class="footer-col footer-col--products animate-on-scroll" data-animation="fade-up" data-delay="200">

                <h3 class="footer-col__heading">
                    <?php esc_html_e( 'Nos Produits', 'bvpp' ); ?>
                    <span class="footer-col__heading-sub">/ Our Products</span>
                </h3>

                <ul class="footer-products" role="list">
                    <li class="footer-products__item">
                        <a href="<?php echo esc_url( home_url( '/produits/authentic-punch/' ) ); ?>" class="footer-products__link">
                            <span class="footer-products__icon" aria-hidden="true">
                                <!-- Cocktail glass SVG -->
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <path d="M8 22h8M12 11v11M3 3h18l-9 9-9-9z"/>
                                </svg>
                            </span>
                            <span class="footer-products__text">
                                <strong><?php esc_html_e( 'Authentic Punch', 'bvpp' ); ?></strong>
                                <em><?php esc_html_e( 'Notre gamme signature', 'bvpp' ); ?></em>
                            </span>
                        </a>
                    </li>
                    <li class="footer-products__item">
                        <a href="<?php echo esc_url( home_url( '/produits/series-limitees/' ) ); ?>" class="footer-products__link">
                            <span class="footer-products__icon" aria-hidden="true">
                                <!-- Star SVG -->
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                </svg>
                            </span>
                            <span class="footer-products__text">
                                <strong><?php esc_html_e( 'Séries Limitées', 'bvpp' ); ?></strong>
                                <em><?php esc_html_e( 'Éditions exclusives', 'bvpp' ); ?></em>
                            </span>
                        </a>
                    </li>
                    <li class="footer-products__item">
                        <a href="<?php echo esc_url( home_url( '/produits/sans-alcool/' ) ); ?>" class="footer-products__link">
                            <span class="footer-products__icon" aria-hidden="true">
                                <!-- Leaf SVG -->
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <path d="M11 20A7 7 0 014 13c0-5 5-9 9-11 4 2 9 6 9 11a7 7 0 01-7 7"/>
                                    <path d="M11 20V9"/>
                                </svg>
                            </span>
                            <span class="footer-products__text">
                                <strong><?php esc_html_e( 'Sans Alcool', 'bvpp' ); ?></strong>
                                <em><?php esc_html_e( 'Nos mocktails artisanaux', 'bvpp' ); ?></em>
                            </span>
                        </a>
                    </li>
                </ul>

                <!-- Responsible drinking note -->
                <div class="footer-responsible" role="note">
                    <p class="footer-responsible__text">
                        <strong><?php esc_html_e( "L'abus d'alcool est dangereux pour la santé.", 'bvpp' ); ?></strong><br>
                        <?php esc_html_e( 'À consommer avec modération.', 'bvpp' ); ?><br>
                        <em><?php esc_html_e( 'Drink responsibly.', 'bvpp' ); ?></em>
                    </p>
                    <p class="footer-responsible__age">
                        <?php esc_html_e( 'Vente interdite aux mineurs de moins de 18 ans.', 'bvpp' ); ?><br>
                        <em><?php esc_html_e( 'Sale prohibited to persons under 18 years of age.', 'bvpp' ); ?></em>
                    </p>
                </div>

            </div><!-- /.footer-col--products -->


            <!-- COL 4 — Contact + Newsletter -->
            <div class="footer-col footer-col--contact animate-on-scroll" data-animation="fade-up" data-delay="300">

                <h3 class="footer-col__heading">
                    <?php esc_html_e( 'Contactez-nous', 'bvpp' ); ?>
                    <span class="footer-col__heading-sub">/ Get in Touch</span>
                </h3>

                <!-- Contact details -->
                <address class="footer-contact" role="group" aria-label="<?php esc_attr_e( 'Coordonnées', 'bvpp' ); ?>">

                    <div class="footer-contact__item">
                        <!-- Map pin SVG -->
                        <svg class="footer-contact__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span class="footer-contact__text">
                            Guadeloupe, Antilles Françaises<br>
                            <em>French West Indies</em>
                        </span>
                    </div>

                    <div class="footer-contact__item">
                        <!-- Mail SVG -->
                        <svg class="footer-contact__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <a href="mailto:contact@bvpurplanteur.com" class="footer-contact__link">
                            contact@bvpurplanteur.com
                        </a>
                    </div>

                    <div class="footer-contact__item">
                        <!-- Phone SVG -->
                        <svg class="footer-contact__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 01.08 1.18 2 2 0 012.07 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.91a16 16 0 006.08 6.08l1.27-.84a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                        </svg>
                        <a href="tel:+590000000000" class="footer-contact__link">
                            +590 (0)0 00 00 00
                        </a>
                    </div>

                </address><!-- /.footer-contact -->

                <!-- Divider -->
                <div class="footer-col__divider" aria-hidden="true"></div>

                <!-- Newsletter signup -->
                <div class="footer-newsletter">
                    <h4 class="footer-newsletter__heading">
                        <?php esc_html_e( 'Notre Newsletter', 'bvpp' ); ?>
                    </h4>
                    <p class="footer-newsletter__desc">
                        <?php esc_html_e( 'Recevez nos actualités, offres exclusives et nouveautés en avant-première.', 'bvpp' ); ?><br>
                        <em><?php esc_html_e( 'Be the first to receive news, exclusive offers and new arrivals.', 'bvpp' ); ?></em>
                    </p>

                    <form
                        class="footer-newsletter__form"
                        method="post"
                        action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
                        aria-label="<?php esc_attr_e( 'Inscription à la newsletter', 'bvpp' ); ?>"
                        novalidate
                    >
                        <?php wp_nonce_field( 'bvpp_newsletter_subscribe', 'bvpp_newsletter_nonce' ); ?>
                        <input type="hidden" name="action" value="bvpp_newsletter_subscribe">

                        <div class="footer-newsletter__field-group">
                            <label for="footer-newsletter-email" class="footer-newsletter__label screen-reader-text">
                                <?php esc_html_e( 'Votre adresse email', 'bvpp' ); ?>
                            </label>
                            <input
                                type="email"
                                id="footer-newsletter-email"
                                name="email"
                                class="footer-newsletter__input"
                                placeholder="<?php esc_attr_e( 'Votre email / Your email', 'bvpp' ); ?>"
                                required
                                autocomplete="email"
                                aria-required="true"
                            >
                            <button type="submit" class="footer-newsletter__submit">
                                <!-- Arrow right SVG -->
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                                <span class="screen-reader-text"><?php esc_html_e( "S'inscrire", 'bvpp' ); ?></span>
                            </button>
                        </div>

                        <p class="footer-newsletter__privacy">
                            <?php
                            printf(
                                /* translators: %s: link to privacy policy */
                                esc_html__( 'En vous inscrivant, vous acceptez notre %s.', 'bvpp' ),
                                '<a href="' . esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/politique-de-confidentialite/' ) ) . '" class="footer-newsletter__privacy-link">' . esc_html__( 'politique de confidentialité', 'bvpp' ) . '</a>'
                            );
                            ?>
                        </p>
                    </form>

                </div><!-- /.footer-newsletter -->

            </div><!-- /.footer-col--contact -->

        </div><!-- /.footer-main__inner -->
    </div><!-- /.footer-main -->


    <!-- ── FOOTER BOTTOM BAR ────────────────────────────────────────── -->
    <div class="footer-bottom" role="contentinfo">
        <div class="footer-bottom__inner">

            <p class="footer-bottom__copyright">
                &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
                <?php esc_html_e( 'B&V Pur Planteur', 'bvpp' ); ?>
                <span class="footer-bottom__sep" aria-hidden="true">&mdash;</span>
                <?php esc_html_e( 'Tous droits réservés', 'bvpp' ); ?>
                <span class="footer-bottom__sep--small" aria-hidden="true">|</span>
                <em><?php esc_html_e( 'All rights reserved', 'bvpp' ); ?></em>
            </p>

            <nav class="footer-bottom__nav" aria-label="<?php esc_attr_e( 'Liens légaux', 'bvpp' ); ?>">
                <a href="<?php echo esc_url( home_url( '/mentions-legales/' ) ); ?>" class="footer-bottom__link">
                    <?php esc_html_e( 'Mentions légales', 'bvpp' ); ?>
                </a>
                <span class="footer-bottom__sep" aria-hidden="true">|</span>
                <a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/politique-de-confidentialite/' ) ); ?>" class="footer-bottom__link">
                    <?php esc_html_e( 'Politique de confidentialité', 'bvpp' ); ?>
                </a>
                <span class="footer-bottom__sep" aria-hidden="true">|</span>
                <a href="<?php echo esc_url( home_url( '/cgv/' ) ); ?>" class="footer-bottom__link">
                    <?php esc_html_e( 'CGV', 'bvpp' ); ?>
                </a>
                <span class="footer-bottom__sep" aria-hidden="true">|</span>
                <a href="<?php echo esc_url( home_url( '/rgpd/' ) ); ?>" class="footer-bottom__link">
                    <?php esc_html_e( 'RGPD', 'bvpp' ); ?>
                </a>
            </nav>

            <p class="footer-bottom__made-with">
                <?php esc_html_e( 'Site réalisé avec', 'bvpp' ); ?>
                <span class="footer-bottom__heart" aria-label="<?php esc_attr_e( 'amour', 'bvpp' ); ?>">&#10084;</span>
                <?php esc_html_e( 'en Guadeloupe', 'bvpp' ); ?>
            </p>

        </div>
    </div><!-- /.footer-bottom -->

</footer><!-- /.site-footer -->


<?php wp_footer(); ?>


<!-- ═══════════════════════════════════════════════════════════════════
     INLINE JAVASCRIPT
     Handles: scroll header, hamburger, age-gate, cookie consent, AOS
     ═══════════════════════════════════════════════════════════════════ -->
<script>
/* global document, window, sessionStorage, navigator */
(function () {
    'use strict';

    /* ── Helpers ─────────────────────────────────────────────────── */

    /**
     * Set a cookie.
     * @param {string} name
     * @param {string} value
     * @param {number} days  0 = session cookie
     */
    function setCookie(name, value, days) {
        var expires = '';
        if (days) {
            var d = new Date();
            d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
            expires = '; expires=' + d.toUTCString();
        }
        document.cookie = name + '=' + encodeURIComponent(value) + expires + '; path=/; SameSite=Lax';
    }

    /**
     * Read a cookie value.
     * @param {string} name
     * @returns {string|null}
     */
    function getCookie(name) {
        var nameEQ = name + '=';
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i].trim();
            if (c.indexOf(nameEQ) === 0) {
                return decodeURIComponent(c.substring(nameEQ.length));
            }
        }
        return null;
    }

    /**
     * Trap keyboard focus inside a given element (for modals).
     * @param {HTMLElement} el
     */
    function trapFocus(el) {
        var focusable = el.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        );
        if (!focusable.length) { return; }
        var first = focusable[0];
        var last  = focusable[focusable.length - 1];
        el.addEventListener('keydown', function (e) {
            if (e.key !== 'Tab') { return; }
            if (e.shiftKey) {
                if (document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });
    }


    /* ── 1. SCROLL HEADER EFFECT ──────────────────────────────────── */
    var siteHeader = document.getElementById('site-header');

    function onScroll() {
        if (!siteHeader) { return; }
        if (window.scrollY > 60) {
            siteHeader.classList.add('scrolled');
        } else {
            siteHeader.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // run once on load in case of reload mid-page


    /* ── 2. HAMBURGER / MOBILE MENU ───────────────────────────────── */
    var hamburger  = document.getElementById('hamburger-toggle');
    var mobileMenu = document.getElementById('mobile-menu');

    if (hamburger && mobileMenu) {

        hamburger.addEventListener('click', function () {
            var isOpen = hamburger.getAttribute('aria-expanded') === 'true';
            hamburger.setAttribute('aria-expanded', String(!isOpen));
            mobileMenu.setAttribute('aria-hidden', String(isOpen));
            hamburger.classList.toggle('hamburger--open', !isOpen);
            mobileMenu.classList.toggle('mobile-menu--open', !isOpen);
            document.body.classList.toggle('menu-open', !isOpen);

            if (!isOpen) {
                trapFocus(mobileMenu);
                mobileMenu.querySelector('a, button') && mobileMenu.querySelector('a, button').focus();
            }
        });

        // Close on Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && hamburger.getAttribute('aria-expanded') === 'true') {
                hamburger.setAttribute('aria-expanded', 'false');
                mobileMenu.setAttribute('aria-hidden', 'true');
                hamburger.classList.remove('hamburger--open');
                mobileMenu.classList.remove('mobile-menu--open');
                document.body.classList.remove('menu-open');
                hamburger.focus();
            }
        });

        // Mobile submenu toggles
        var subToggles = mobileMenu.querySelectorAll('.mobile-menu__link--toggle');
        subToggles.forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                var expanded = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!expanded));
                var sub = toggle.nextElementSibling;
                if (sub) {
                    sub.setAttribute('aria-hidden', String(expanded));
                    sub.classList.toggle('mobile-menu__sub--open', !expanded);
                }
            });
        });
    }


    /* ── 3. AGE GATE ──────────────────────────────────────────────── */
    var ageGate        = document.getElementById('age-gate');
    var ageEnterBtn    = document.getElementById('age-gate-enter');
    var ageLeaveBtn    = document.getElementById('age-gate-leave');
    var ageRemember    = document.getElementById('age-gate-remember');

    var AGE_COOKIE_KEY   = 'bvpp_age_verified';
    var AGE_SESSION_KEY  = 'bvpp_age_verified';
    var AGE_COOKIE_DAYS  = 30;

    function hideAgeGate() {
        if (!ageGate) { return; }
        ageGate.classList.add('age-gate--hiding');
        setTimeout(function () {
            ageGate.style.display = 'none';
            ageGate.classList.remove('age-gate--hiding');
            document.body.classList.remove('age-gate-open');
            // Trigger cookie banner after age gate
            triggerCookieBanner();
        }, 500);
    }

    function showAgeGate() {
        if (!ageGate) { return; }
        ageGate.style.display = 'flex';
        document.body.classList.add('age-gate-open');
        trapFocus(ageGate);
        // Focus first button
        if (ageEnterBtn) { ageEnterBtn.focus(); }
    }

    function isAgeVerified() {
        // Check persistent cookie first
        if (getCookie(AGE_COOKIE_KEY) === '1') { return true; }
        // Fallback to sessionStorage (no "remember me")
        try {
            if (sessionStorage.getItem(AGE_SESSION_KEY) === '1') { return true; }
        } catch (e) {
            // sessionStorage may be blocked in private browsing
        }
        return false;
    }

    if (ageGate) {
        if (!isAgeVerified()) {
            showAgeGate();
        }

        if (ageEnterBtn) {
            ageEnterBtn.addEventListener('click', function () {
                var remember = ageRemember && ageRemember.checked;
                if (remember) {
                    setCookie(AGE_COOKIE_KEY, '1', AGE_COOKIE_DAYS);
                } else {
                    try {
                        sessionStorage.setItem(AGE_SESSION_KEY, '1');
                    } catch (e) { /* ignore */ }
                }
                hideAgeGate();
            });
        }

        if (ageLeaveBtn) {
            ageLeaveBtn.addEventListener('click', function () {
                window.location.href = 'https://www.google.com';
            });
        }
    }


    /* ── 4. COOKIE CONSENT BANNER ─────────────────────────────────── */
    var cookieBanner        = document.getElementById('cookie-banner');
    var cookieAcceptAll     = document.getElementById('cookie-accept-all');
    var cookieAcceptEss     = document.getElementById('cookie-accept-essential');
    var cookieCustomize     = document.getElementById('cookie-customize');
    var cookieCustomPanel   = document.getElementById('cookie-customize-panel');
    var cookieSavePref      = document.getElementById('cookie-save-preferences');

    var CONSENT_COOKIE_KEY  = 'bvpp_cookie_consent';
    var CONSENT_COOKIE_DAYS = 365;

    function hideCookieBanner() {
        if (!cookieBanner) { return; }
        cookieBanner.classList.add('cookie-banner--hiding');
        setTimeout(function () {
            cookieBanner.style.display = 'none';
            cookieBanner.classList.remove('cookie-banner--hiding');
        }, 400);
    }

    function triggerCookieBanner() {
        if (!cookieBanner) { return; }
        if (getCookie(CONSENT_COOKIE_KEY)) { return; }
        setTimeout(function () {
            cookieBanner.style.display = 'block';
            cookieBanner.classList.add('cookie-banner--visible');
        }, 800);
    }

    if (cookieBanner) {
        // Only show cookie banner if age gate is not blocking
        if (isAgeVerified() && !getCookie(CONSENT_COOKIE_KEY)) {
            triggerCookieBanner();
        }

        if (cookieAcceptAll) {
            cookieAcceptAll.addEventListener('click', function () {
                setCookie(CONSENT_COOKIE_KEY, 'all', CONSENT_COOKIE_DAYS);
                hideCookieBanner();
                // Fire analytics / marketing scripts here
                document.dispatchEvent(new CustomEvent('bvpp_cookies_accepted', { detail: { level: 'all' } }));
            });
        }

        if (cookieAcceptEss) {
            cookieAcceptEss.addEventListener('click', function () {
                setCookie(CONSENT_COOKIE_KEY, 'essential', CONSENT_COOKIE_DAYS);
                hideCookieBanner();
                document.dispatchEvent(new CustomEvent('bvpp_cookies_accepted', { detail: { level: 'essential' } }));
            });
        }

        if (cookieCustomize) {
            cookieCustomize.addEventListener('click', function () {
                if (!cookieCustomPanel) { return; }
                var isHidden = cookieCustomPanel.getAttribute('aria-hidden') !== 'false';
                cookieCustomPanel.style.display = isHidden ? 'block' : 'none';
                cookieCustomPanel.setAttribute('aria-hidden', String(!isHidden));
                cookieCustomize.setAttribute('aria-expanded', String(isHidden));
            });
        }

        if (cookieSavePref) {
            cookieSavePref.addEventListener('click', function () {
                var analyticsEl  = document.getElementById('cookie-analytics');
                var marketingEl  = document.getElementById('cookie-marketing');
                var analytics  = analyticsEl  && analyticsEl.checked;
                var marketing  = marketingEl  && marketingEl.checked;
                var level = 'essential';
                if (analytics && marketing) { level = 'all'; }
                else if (analytics)          { level = 'analytics'; }
                else if (marketing)          { level = 'marketing'; }
                setCookie(CONSENT_COOKIE_KEY, level, CONSENT_COOKIE_DAYS);
                hideCookieBanner();
                document.dispatchEvent(new CustomEvent('bvpp_cookies_accepted', { detail: { level: level, analytics: analytics, marketing: marketing } }));
            });
        }
    }


    /* ── 5. ANIMATE ON SCROLL (IntersectionObserver) ──────────────── */
    if ('IntersectionObserver' in window) {
        var animTargets = document.querySelectorAll('.animate-on-scroll');

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var el    = entry.target;
                    var delay = el.getAttribute('data-delay') || '0';
                    var anim  = el.getAttribute('data-animation') || 'fade-up';

                    setTimeout(function () {
                        el.classList.add('animated', 'anim-' + anim);
                    }, parseInt(delay, 10));

                    observer.unobserve(el);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -60px 0px'
        });

        animTargets.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        // Fallback: show all immediately for older browsers
        var fallbackTargets = document.querySelectorAll('.animate-on-scroll');
        fallbackTargets.forEach(function (el) {
            el.classList.add('animated');
        });
    }

}());
</script>

</body>
</html>
