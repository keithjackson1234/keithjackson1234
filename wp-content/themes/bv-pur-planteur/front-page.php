<?php
/**
 * Front Page Template — B&V Pur Planteur
 *
 * Homepage immersive avec hero, produits phares, histoire de marque,
 * aperçu gamme, presse, espace pro et newsletter.
 *
 * @package BV_Pur_Planteur
 * @since   1.0.0
 */

get_header();
?>

<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 1 — HERO PRINCIPAL
     Hauteur plein écran, overlay gradient, badge médaille, CTAs
     ═══════════════════════════════════════════════════════════════════ -->
<section
    class="hero hero--home"
    aria-label="<?php esc_attr_e( 'Bienvenue chez B&V Pur Planteur', 'bvpp' ); ?>"
    style="
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background-image:
            linear-gradient(135deg, rgba(26,10,0,0.75) 0%, rgba(200,97,10,0.4) 100%),
            url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-bg.jpg');
        background-size: cover;
        background-position: center center;
        background-attachment: fixed;
    "
>
    <!-- Overlay décoratif supérieur -->
    <div aria-hidden="true" style="
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 70% 50%, rgba(212,175,55,0.08) 0%, transparent 60%);
        pointer-events: none;
    "></div>

    <!-- Badge Médaille d'Or — coin supérieur droit -->
    <div
        class="hero__medal-badge"
        aria-label="<?php esc_attr_e( 'Médaille d\'Or', 'bvpp' ); ?>"
        style="
            position: absolute;
            top: 2rem;
            right: 2rem;
            background: linear-gradient(135deg, #D4AF37 0%, #C8A020 50%, #D4AF37 100%);
            color: #1A0A00;
            border-radius: 50%;
            width: 110px;
            height: 110px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-weight: 800;
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            box-shadow: 0 8px 32px rgba(212,175,55,0.5), 0 0 0 4px rgba(212,175,55,0.2);
            animation: medalPulse 2.5s ease-in-out infinite;
            z-index: 10;
        "
    >
        <span style="font-size: 1.8rem; line-height: 1;" aria-hidden="true">🥇</span>
        <span style="line-height: 1.2; margin-top: 4px;">MÉDAILLE<br>D'OR</span>
    </div>

    <!-- Contenu central du hero -->
    <div class="container" style="
        position: relative;
        z-index: 5;
        text-align: center;
        padding: 6rem 1.5rem;
        max-width: 900px;
        margin: 0 auto;
    ">
        <!-- Pré-titre décoratif -->
        <p style="
            color: #D4AF37;
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-size: 1.1rem;
            letter-spacing: 0.15em;
            margin-bottom: 1.2rem;
            text-shadow: 0 2px 8px rgba(0,0,0,0.4);
        ">
            <?php esc_html_e( 'Rhums Arrangés Artisanaux — Guadeloupe', 'bvpp' ); ?>
        </p>

        <!-- Titre principal -->
        <h1 style="
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(2.8rem, 7vw, 5.5rem);
            font-weight: 900;
            line-height: 1.1;
            color: #FFF8F0;
            margin: 0 0 1.5rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.5);
        ">
            <?php esc_html_e( "L'Authenticité de la Guadeloupe", 'bvpp' ); ?>
            <br>
            <em style="color: #D4AF37; font-style: italic;">
                <?php esc_html_e( 'dans chaque bouteille', 'bvpp' ); ?>
            </em>
        </h1>

        <!-- Sous-titre -->
        <p style="
            font-size: clamp(1rem, 2.5vw, 1.25rem);
            color: rgba(255,248,240,0.88);
            max-width: 640px;
            margin: 0 auto 2.8rem;
            line-height: 1.7;
            text-shadow: 0 2px 8px rgba(0,0,0,0.4);
            font-style: italic;
        ">
            <?php esc_html_e( 'Rhums arrangés & punchs artisanaux — Distillés avec passion depuis la plantation', 'bvpp' ); ?>
        </p>

        <!-- Boutons CTA -->
        <div style="
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 4rem;
        ">
            <a
                href="<?php echo esc_url( home_url( '/produits/' ) ); ?>"
                class="btn-primary"
                style="
                    display: inline-block;
                    padding: 1rem 2.2rem;
                    font-size: 1rem;
                    font-weight: 700;
                    letter-spacing: 0.06em;
                    text-transform: uppercase;
                    text-decoration: none;
                    border-radius: 4px;
                    background: #C8610A;
                    color: #FFF8F0;
                    border: 2px solid #C8610A;
                    transition: background 0.25s, transform 0.2s, box-shadow 0.25s;
                    box-shadow: 0 4px 20px rgba(200,97,10,0.5);
                "
                onmouseover="this.style.background='#b05508';this.style.transform='translateY(-2px)';"
                onmouseout="this.style.background='#C8610A';this.style.transform='translateY(0)';"
            >
                <?php esc_html_e( 'Découvrir nos rhums', 'bvpp' ); ?>
            </a>
            <a
                href="<?php echo esc_url( home_url( '/espace-pro/' ) ); ?>"
                class="btn-secondary"
                style="
                    display: inline-block;
                    padding: 1rem 2.2rem;
                    font-size: 1rem;
                    font-weight: 700;
                    letter-spacing: 0.06em;
                    text-transform: uppercase;
                    text-decoration: none;
                    border-radius: 4px;
                    background: transparent;
                    color: #FFF8F0;
                    border: 2px solid rgba(255,248,240,0.7);
                    transition: background 0.25s, border-color 0.25s, transform 0.2s;
                "
                onmouseover="this.style.background='rgba(255,248,240,0.12)';this.style.borderColor='#FFF8F0';this.style.transform='translateY(-2px)';"
                onmouseout="this.style.background='transparent';this.style.borderColor='rgba(255,248,240,0.7)';this.style.transform='translateY(0)';"
            >
                <?php esc_html_e( 'Espace Professionnels', 'bvpp' ); ?>
            </a>
        </div>

        <!-- Indicateur de défilement -->
        <div
            aria-hidden="true"
            style="
                display: flex;
                flex-direction: column;
                align-items: center;
                color: rgba(255,248,240,0.6);
                font-size: 0.75rem;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                animation: scrollBounce 2s ease-in-out infinite;
            "
        >
            <span style="margin-bottom: 6px;"><?php esc_html_e( 'Découvrir', 'bvpp' ); ?></span>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9l6 6 6-6"/>
            </svg>
        </div>
    </div><!-- /.container -->

    <!-- Styles d'animation hero -->
    <style>
        @keyframes medalPulse {
            0%, 100% { box-shadow: 0 8px 32px rgba(212,175,55,0.5), 0 0 0 4px rgba(212,175,55,0.2); transform: scale(1); }
            50%       { box-shadow: 0 8px 40px rgba(212,175,55,0.75), 0 0 0 8px rgba(212,175,55,0.12); transform: scale(1.04); }
        }
        @keyframes scrollBounce {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(8px); }
        }
        @media (max-width: 768px) {
            .hero__medal-badge { width: 80px !important; height: 80px !important; top: 1rem !important; right: 1rem !important; font-size: 0.6rem !important; }
            .hero__medal-badge span:first-child { font-size: 1.4rem !important; }
        }
    </style>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 2 — BRAND TEASER
     Compteurs animés, manifeste, lien "en savoir plus"
     ═══════════════════════════════════════════════════════════════════ -->
<section
    class="brand-teaser section-padding"
    aria-labelledby="brand-teaser-title"
    style="background: #FFF8F0; padding: 5rem 0;"
>
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem;">

        <!-- Compteurs statistiques -->
        <div style="
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 4rem;
            text-align: center;
        " class="stats-grid">
            <!-- Stat 1 : Saveurs -->
            <div class="stat-item" style="
                background: #fff;
                border-radius: 12px;
                padding: 2.5rem 1.5rem;
                box-shadow: 0 4px 24px rgba(26,10,0,0.07);
                border-top: 4px solid #C8610A;
                transition: transform 0.25s;
            "
            onmouseover="this.style.transform='translateY(-4px)';"
            onmouseout="this.style.transform='translateY(0)';"
            >
                <div style="
                    font-family: 'Playfair Display', Georgia, serif;
                    font-size: clamp(2.4rem, 5vw, 3.5rem);
                    font-weight: 900;
                    color: #C8610A;
                    line-height: 1;
                    margin-bottom: 0.5rem;
                ">
                    <span class="counter" data-target="9">9</span>+
                </div>
                <div style="
                    font-size: 1rem;
                    font-weight: 700;
                    color: #1A0A00;
                    text-transform: uppercase;
                    letter-spacing: 0.08em;
                ">
                    <?php esc_html_e( 'Saveurs', 'bvpp' ); ?>
                </div>
                <div style="font-size: 0.85rem; color: #666; margin-top: 0.4rem;">
                    <?php esc_html_e( 'références dans notre gamme', 'bvpp' ); ?>
                </div>
            </div>

            <!-- Stat 2 : Artisanal -->
            <div class="stat-item" style="
                background: #fff;
                border-radius: 12px;
                padding: 2.5rem 1.5rem;
                box-shadow: 0 4px 24px rgba(26,10,0,0.07);
                border-top: 4px solid #D4AF37;
                transition: transform 0.25s;
            "
            onmouseover="this.style.transform='translateY(-4px)';"
            onmouseout="this.style.transform='translateY(0)';"
            >
                <div style="
                    font-family: 'Playfair Display', Georgia, serif;
                    font-size: clamp(2.4rem, 5vw, 3.5rem);
                    font-weight: 900;
                    color: #D4AF37;
                    line-height: 1;
                    margin-bottom: 0.5rem;
                ">100%</div>
                <div style="
                    font-size: 1rem;
                    font-weight: 700;
                    color: #1A0A00;
                    text-transform: uppercase;
                    letter-spacing: 0.08em;
                ">
                    <?php esc_html_e( 'Artisanal', 'bvpp' ); ?>
                </div>
                <div style="font-size: 0.85rem; color: #666; margin-top: 0.4rem;">
                    <?php esc_html_e( 'fait main, sans compromis', 'bvpp' ); ?>
                </div>
            </div>

            <!-- Stat 3 : Médaille d'Or -->
            <div class="stat-item" style="
                background: #fff;
                border-radius: 12px;
                padding: 2.5rem 1.5rem;
                box-shadow: 0 4px 24px rgba(26,10,0,0.07);
                border-top: 4px solid #1B3A2D;
                transition: transform 0.25s;
            "
            onmouseover="this.style.transform='translateY(-4px)';"
            onmouseout="this.style.transform='translateY(0)';"
            >
                <div style="
                    font-size: clamp(2.4rem, 5vw, 3.5rem);
                    line-height: 1;
                    margin-bottom: 0.5rem;
                " aria-hidden="true">🥇</div>
                <div style="
                    font-size: 1rem;
                    font-weight: 700;
                    color: #1A0A00;
                    text-transform: uppercase;
                    letter-spacing: 0.08em;
                ">
                    <?php esc_html_e( 'Médaillé d\'Or', 'bvpp' ); ?>
                </div>
                <div style="font-size: 0.85rem; color: #666; margin-top: 0.4rem;">
                    <?php esc_html_e( 'concours international de spiritueux', 'bvpp' ); ?>
                </div>
            </div>
        </div><!-- /.stats-grid -->

        <!-- Manifeste de marque -->
        <div style="text-align: center; max-width: 760px; margin: 0 auto;">
            <h2
                id="brand-teaser-title"
                class="section-title"
                style="
                    font-family: 'Playfair Display', Georgia, serif;
                    font-size: clamp(1.6rem, 3.5vw, 2.4rem);
                    color: #1A0A00;
                    margin-bottom: 1.4rem;
                "
            >
                <?php esc_html_e( 'Une passion née sous le soleil des Antilles', 'bvpp' ); ?>
            </h2>
            <p style="
                font-size: 1.05rem;
                color: #3a2010;
                line-height: 1.85;
                margin-bottom: 2rem;
            ">
                <?php esc_html_e(
                    'B&V Pur Planteur est le fruit d\'un héritage guadeloupéen transmis de génération en génération. '
                    . 'Chaque bouteille naît d\'une macération lente de fruits tropicaux soigneusement sélectionnés, '
                    . 'd\'un rhum agricole d\'exception et d\'un savoir-faire artisanal qui refuse les raccourcis industriels. '
                    . 'Ici, le temps est notre ingrédient secret.',
                    'bvpp'
                ); ?>
            </p>
            <a
                href="<?php echo esc_url( home_url( '/la-marque/' ) ); ?>"
                style="
                    display: inline-flex;
                    align-items: center;
                    gap: 0.4rem;
                    color: #C8610A;
                    font-weight: 700;
                    font-size: 1rem;
                    text-decoration: none;
                    border-bottom: 2px solid transparent;
                    padding-bottom: 2px;
                    transition: border-color 0.2s;
                "
                onmouseover="this.style.borderColor='#C8610A';"
                onmouseout="this.style.borderColor='transparent';"
            >
                <?php esc_html_e( 'En savoir plus sur la marque', 'bvpp' ); ?>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div><!-- /.container -->

    <style>
        @media (max-width: 640px) {
            .stats-grid { grid-template-columns: 1fr !important; }
        }
        @media (min-width: 641px) and (max-width: 900px) {
            .stats-grid { grid-template-columns: repeat(3, 1fr) !important; }
        }
    </style>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 3 — PRODUITS PHARES
     4 cartes produits sur fond sombre, gold underline, CTA gamme
     ═══════════════════════════════════════════════════════════════════ -->
<section
    class="featured-products section-padding"
    aria-labelledby="featured-products-title"
    style="background: #1A0A00; padding: 5rem 0;"
>
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;">

        <!-- En-tête de section -->
        <div style="text-align: center; margin-bottom: 3.5rem;">
            <p style="
                color: #D4AF37;
                font-family: 'Playfair Display', Georgia, serif;
                font-style: italic;
                font-size: 1rem;
                letter-spacing: 0.1em;
                margin-bottom: 0.8rem;
            ">
                <?php esc_html_e( 'Notre sélection', 'bvpp' ); ?>
            </p>
            <h2
                id="featured-products-title"
                class="section-title"
                style="
                    font-family: 'Playfair Display', Georgia, serif;
                    font-size: clamp(1.8rem, 4vw, 2.8rem);
                    color: #FFF8F0;
                    margin-bottom: 1rem;
                    position: relative;
                    display: inline-block;
                "
            >
                <?php esc_html_e( 'Nos Rhums Phares', 'bvpp' ); ?>
            </h2>
            <!-- Underline dorée -->
            <div aria-hidden="true" style="
                width: 80px;
                height: 3px;
                background: linear-gradient(90deg, transparent, #D4AF37, transparent);
                margin: 0 auto 1rem;
                border-radius: 2px;
            "></div>
            <p style="color: rgba(255,248,240,0.6); font-size: 1rem; max-width: 560px; margin: 0 auto;">
                <?php esc_html_e( 'Découvrez les bouteilles qui ont conquis les amateurs et les jurys', 'bvpp' ); ?>
            </p>
        </div>

        <?php
        // Définition des 4 produits phares (hardcodés)
        $featured_products = array(
            array(
                'slug'        => 'pur-planteur-original',
                'name'        => __( 'Pur Planteur Original', 'bvpp' ),
                'gamme'       => __( 'Authentic Punch', 'bvpp' ),
                'gamme_color' => '#C8610A',
                'badge'       => __( 'Médaille d\'Or', 'bvpp' ),
                'badge_color' => '#D4AF37',
                'badge_text'  => '#1A0A00',
                'alcool'      => '25%',
                'volume'      => '70cl',
                'desc'        => __( 'Notre rhum signature, macéré lentement avec les meilleurs fruits tropicaux de Guadeloupe. Un équilibre parfait entre puissance et rondeur.', 'bvpp' ),
            ),
            array(
                'slug'        => 'punch-bois-bande',
                'name'        => __( 'Punch Bois Bandé', 'bvpp' ),
                'gamme'       => __( 'Authentic Punch', 'bvpp' ),
                'gamme_color' => '#C8610A',
                'badge'       => '',
                'badge_color' => '',
                'badge_text'  => '',
                'alcool'      => '20%',
                'volume'      => '70cl',
                'desc'        => __( 'Notes épicées et boisées, avec ce légendaire bois aux vertus aphrodisiaques. Un classique des Antilles revisité avec raffinement.', 'bvpp' ),
            ),
            array(
                'slug'        => 'punch-ananas',
                'name'        => __( 'Punch Ananas', 'bvpp' ),
                'gamme'       => __( 'Authentic Punch', 'bvpp' ),
                'gamme_color' => '#C8610A',
                'badge'       => '',
                'badge_color' => '',
                'badge_text'  => '',
                'alcool'      => '18%',
                'volume'      => '70cl',
                'desc'        => __( 'La douceur tropicale à l\'état pur. Ananas frais de Guadeloupe macéré dans un rhum agricole d\'exception pour un résultat solaire et désaltérant.', 'bvpp' ),
            ),
            array(
                'slug'        => 'edition-zikak',
                'name'        => __( 'Édition Zikak', 'bvpp' ),
                'gamme'       => __( 'Séries Limitées', 'bvpp' ),
                'gamme_color' => '#1B3A2D',
                'badge'       => __( 'Série Limitée', 'bvpp' ),
                'badge_color' => '#1B3A2D',
                'badge_text'  => '#FFF8F0',
                'alcool'      => '25%',
                'volume'      => '70cl',
                'desc'        => __( 'Une édition rare à base de cactus Zikak de Guadeloupe. Florale, complexe, exclusive. Pour les collectionneurs et les amateurs éclairés.', 'bvpp' ),
            ),
        );
        ?>

        <!-- Grille de produits 4 colonnes -->
        <div class="featured-products-grid" style="
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 3rem;
        ">
            <?php foreach ( $featured_products as $product ) : ?>
            <article
                class="product-card"
                style="
                    background: #2a1200;
                    border-radius: 12px;
                    overflow: hidden;
                    border: 1px solid rgba(212,175,55,0.15);
                    transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
                    display: flex;
                    flex-direction: column;
                "
                onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 48px rgba(200,97,10,0.3)';this.style.borderColor='rgba(212,175,55,0.4)';"
                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='rgba(212,175,55,0.15)';"
            >
                <!-- Image produit -->
                <div style="
                    position: relative;
                    background: linear-gradient(180deg, #2a1200 0%, #3d1a00 100%);
                    padding: 2rem 1.5rem 1rem;
                    text-align: center;
                    min-height: 220px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                ">
                    <img
                        src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/products/' . $product['slug'] . '.jpg' ); ?>"
                        alt="<?php echo esc_attr( $product['name'] ); ?>"
                        width="160"
                        height="200"
                        loading="lazy"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        style="max-height: 190px; width: auto; object-fit: contain; filter: drop-shadow(0 8px 24px rgba(0,0,0,0.6));"
                    >
                    <!-- Placeholder si image manquante -->
                    <div style="
                        display: none;
                        width: 120px;
                        height: 190px;
                        background: linear-gradient(180deg, rgba(212,175,55,0.15), rgba(200,97,10,0.1));
                        border-radius: 60px 60px 20px 20px;
                        border: 2px dashed rgba(212,175,55,0.3);
                        align-items: center;
                        justify-content: center;
                        color: rgba(212,175,55,0.5);
                        font-size: 2.5rem;
                        flex-direction: column;
                        gap: 0.5rem;
                    " aria-hidden="true">
                        🍾
                    </div>

                    <!-- Badge -->
                    <?php if ( $product['badge'] ) : ?>
                    <div style="
                        position: absolute;
                        top: 0.75rem;
                        right: 0.75rem;
                        background: <?php echo esc_attr( $product['badge_color'] ); ?>;
                        color: <?php echo esc_attr( $product['badge_text'] ); ?>;
                        font-size: 0.65rem;
                        font-weight: 800;
                        text-transform: uppercase;
                        letter-spacing: 0.06em;
                        padding: 0.3rem 0.6rem;
                        border-radius: 4px;
                        white-space: nowrap;
                    ">
                        <?php if ( '#D4AF37' === $product['badge_color'] ) : ?>🥇 <?php endif; ?>
                        <?php echo esc_html( $product['badge'] ); ?>
                    </div>
                    <?php endif; ?>
                </div><!-- /image -->

                <!-- Corps de la carte -->
                <div style="
                    padding: 1.25rem;
                    flex: 1;
                    display: flex;
                    flex-direction: column;
                ">
                    <!-- Gamme badge -->
                    <span style="
                        display: inline-block;
                        background: <?php echo esc_attr( $product['gamme_color'] ); ?>;
                        color: #FFF8F0;
                        font-size: 0.65rem;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.08em;
                        padding: 0.25rem 0.6rem;
                        border-radius: 3px;
                        margin-bottom: 0.75rem;
                        align-self: flex-start;
                    ">
                        <?php echo esc_html( $product['gamme'] ); ?>
                    </span>

                    <!-- Nom produit -->
                    <h3 style="
                        font-family: 'Playfair Display', Georgia, serif;
                        font-size: 1.15rem;
                        color: #FFF8F0;
                        margin: 0 0 0.4rem;
                        line-height: 1.3;
                    ">
                        <?php echo esc_html( $product['name'] ); ?>
                    </h3>

                    <!-- Alcool + Volume -->
                    <div style="
                        display: flex;
                        gap: 0.5rem;
                        margin-bottom: 0.75rem;
                    ">
                        <span style="
                            background: rgba(200,97,10,0.2);
                            color: #D4AF37;
                            font-size: 0.7rem;
                            font-weight: 600;
                            padding: 0.2rem 0.5rem;
                            border-radius: 3px;
                        "><?php echo esc_html( $product['alcool'] ); ?></span>
                        <span style="
                            background: rgba(255,255,255,0.08);
                            color: rgba(255,248,240,0.6);
                            font-size: 0.7rem;
                            font-weight: 600;
                            padding: 0.2rem 0.5rem;
                            border-radius: 3px;
                        "><?php echo esc_html( $product['volume'] ); ?></span>
                    </div>

                    <!-- Description courte -->
                    <p style="
                        font-size: 0.875rem;
                        color: rgba(255,248,240,0.65);
                        line-height: 1.6;
                        margin-bottom: 1.25rem;
                        flex: 1;
                    ">
                        <?php echo esc_html( $product['desc'] ); ?>
                    </p>

                    <!-- CTA -->
                    <a
                        href="<?php echo esc_url( home_url( '/produits/' . $product['slug'] . '/' ) ); ?>"
                        style="
                            display: block;
                            text-align: center;
                            padding: 0.7rem 1rem;
                            background: transparent;
                            color: #D4AF37;
                            border: 1px solid #D4AF37;
                            border-radius: 4px;
                            font-size: 0.85rem;
                            font-weight: 700;
                            text-decoration: none;
                            letter-spacing: 0.05em;
                            text-transform: uppercase;
                            transition: background 0.2s, color 0.2s;
                            margin-top: auto;
                        "
                        onmouseover="this.style.background='#D4AF37';this.style.color='#1A0A00';"
                        onmouseout="this.style.background='transparent';this.style.color='#D4AF37';"
                    >
                        <?php esc_html_e( 'Voir la fiche', 'bvpp' ); ?>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div><!-- /.featured-products-grid -->

        <!-- CTA voir toute la gamme -->
        <div style="text-align: center;">
            <a
                href="<?php echo esc_url( home_url( '/produits/' ) ); ?>"
                class="btn-gold"
                style="
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding: 1rem 2.5rem;
                    background: linear-gradient(135deg, #D4AF37 0%, #C8A020 100%);
                    color: #1A0A00;
                    font-weight: 800;
                    font-size: 1rem;
                    letter-spacing: 0.06em;
                    text-transform: uppercase;
                    text-decoration: none;
                    border-radius: 4px;
                    box-shadow: 0 4px 20px rgba(212,175,55,0.35);
                    transition: box-shadow 0.25s, transform 0.2s;
                "
                onmouseover="this.style.boxShadow='0 8px 32px rgba(212,175,55,0.55)';this.style.transform='translateY(-2px)';"
                onmouseout="this.style.boxShadow='0 4px 20px rgba(212,175,55,0.35)';this.style.transform='translateY(0)';"
            >
                <?php esc_html_e( 'Voir toute la gamme', 'bvpp' ); ?>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div><!-- /.container -->

    <style>
        @media (max-width: 900px) {
            .featured-products-grid { grid-template-columns: repeat(2, 1fr) !important; }
        }
        @media (max-width: 560px) {
            .featured-products-grid { grid-template-columns: 1fr !important; }
        }
    </style>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 4 — NOTRE HISTOIRE (TEASER)
     Deux colonnes : image + texte, stats, CTA
     ═══════════════════════════════════════════════════════════════════ -->
<section
    class="story-teaser section-padding"
    aria-labelledby="story-title"
    style="background: #FFF8F0; padding: 5rem 0;"
>
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem;">
        <div class="story-inner" style="
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        ">
            <!-- Colonne gauche : image -->
            <div class="story-image-col">
                <div style="position: relative; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(26,10,0,0.2);">
                    <img
                        src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/brand-story.jpg"
                        alt="<?php esc_attr_e( 'L\'histoire de B&V Pur Planteur — Plantation en Guadeloupe', 'bvpp' ); ?>"
                        width="540"
                        height="620"
                        loading="lazy"
                        style="width: 100%; height: auto; display: block; object-fit: cover;"
                        onerror="this.parentElement.style.background='linear-gradient(135deg, #1B3A2D 0%, #2d5c40 100%)';this.style.display='none';"
                    >
                    <!-- Overlay et tag décoratifs -->
                    <div style="
                        position: absolute;
                        bottom: 1.5rem;
                        left: 1.5rem;
                        background: rgba(26,10,0,0.8);
                        backdrop-filter: blur(6px);
                        border-left: 3px solid #D4AF37;
                        padding: 0.75rem 1rem;
                        border-radius: 0 6px 6px 0;
                    ">
                        <div style="color: #D4AF37; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">
                            <?php esc_html_e( 'Guadeloupe, Antilles françaises', 'bvpp' ); ?>
                        </div>
                        <div style="color: #FFF8F0; font-size: 0.85rem; font-style: italic; margin-top: 2px;">
                            <?php esc_html_e( 'Fabriqué à la main', 'bvpp' ); ?>
                        </div>
                    </div>
                </div>
            </div><!-- /.story-image-col -->

            <!-- Colonne droite : texte -->
            <div class="story-text-col">
                <p style="
                    color: #C8610A;
                    font-family: 'Playfair Display', Georgia, serif;
                    font-style: italic;
                    font-size: 1rem;
                    letter-spacing: 0.1em;
                    margin-bottom: 0.8rem;
                ">
                    <?php esc_html_e( 'Notre histoire', 'bvpp' ); ?>
                </p>
                <h2
                    id="story-title"
                    style="
                        font-family: 'Playfair Display', Georgia, serif;
                        font-size: clamp(1.6rem, 3.5vw, 2.4rem);
                        color: #1A0A00;
                        margin-bottom: 1.5rem;
                        line-height: 1.25;
                    "
                >
                    <?php esc_html_e( 'Nés en Guadeloupe,', 'bvpp' ); ?>
                    <br>
                    <em style="color: #C8610A;"><?php esc_html_e( 'faits à la main', 'bvpp' ); ?></em>
                </h2>
                <p style="color: #3a2010; line-height: 1.85; margin-bottom: 1.25rem; font-size: 1rem;">
                    <?php esc_html_e(
                        'Le nom "Pur Planteur" évoque directement l\'âme de notre démarche : '
                        . 'un rhum pur, issu de la plantation, fidèle aux traditions ancestrales des Antilles françaises. '
                        . 'Ici, pas d\'arômes artificiels, pas de colorants — uniquement des fruits tropicaux cueillis à maturité, '
                        . 'une canne à sucre cultivée localement et un rhum agricole de Guadeloupe.',
                        'bvpp'
                    ); ?>
                </p>
                <p style="color: #3a2010; line-height: 1.85; margin-bottom: 2rem; font-size: 1rem;">
                    <?php esc_html_e(
                        'La macération lente est notre credo. Chaque préparation repose plusieurs semaines, '
                        . 'laissant les saveurs se fondre harmonieusement jusqu\'à atteindre l\'équilibre parfait. '
                        . 'C\'est cette patience, cette rigueur et cet amour du terroir qui ont valu à notre rhum '
                        . 'la reconnaissance d\'un jury international avec la Médaille d\'Or.',
                        'bvpp'
                    ); ?>
                </p>

                <!-- Statistiques de marque -->
                <div class="story-stats" style="
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 1rem;
                    margin-bottom: 2rem;
                    padding: 1.5rem;
                    background: rgba(200,97,10,0.06);
                    border-radius: 10px;
                    border: 1px solid rgba(200,97,10,0.15);
                ">
                    <div style="text-align: center;">
                        <div style="
                            font-family: 'Playfair Display', Georgia, serif;
                            font-size: 1.8rem;
                            font-weight: 900;
                            color: #C8610A;
                            line-height: 1;
                        ">5+</div>
                        <div style="font-size: 0.75rem; color: #666; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.05em;">
                            <?php esc_html_e( 'Années d\'expérience', 'bvpp' ); ?>
                        </div>
                    </div>
                    <div style="text-align: center; border-left: 1px solid rgba(200,97,10,0.2); border-right: 1px solid rgba(200,97,10,0.2);">
                        <div style="
                            font-family: 'Playfair Display', Georgia, serif;
                            font-size: 1.8rem;
                            font-weight: 900;
                            color: #C8610A;
                            line-height: 1;
                        ">50+</div>
                        <div style="font-size: 0.75rem; color: #666; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.05em;">
                            <?php esc_html_e( 'Référencements', 'bvpp' ); ?>
                        </div>
                    </div>
                    <div style="text-align: center;">
                        <div style="
                            font-family: 'Playfair Display', Georgia, serif;
                            font-size: 1.8rem;
                            font-weight: 900;
                            color: #C8610A;
                            line-height: 1;
                        ">3</div>
                        <div style="font-size: 0.75rem; color: #666; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.05em;">
                            <?php esc_html_e( 'Pays', 'bvpp' ); ?>
                        </div>
                    </div>
                </div><!-- /.story-stats -->

                <a
                    href="<?php echo esc_url( home_url( '/la-marque/' ) ); ?>"
                    class="btn-secondary"
                    style="
                        display: inline-flex;
                        align-items: center;
                        gap: 0.5rem;
                        padding: 0.875rem 2rem;
                        background: transparent;
                        color: #1A0A00;
                        border: 2px solid #1A0A00;
                        border-radius: 4px;
                        font-weight: 700;
                        font-size: 0.9rem;
                        letter-spacing: 0.06em;
                        text-transform: uppercase;
                        text-decoration: none;
                        transition: background 0.25s, color 0.25s;
                    "
                    onmouseover="this.style.background='#1A0A00';this.style.color='#FFF8F0';"
                    onmouseout="this.style.background='transparent';this.style.color='#1A0A00';"
                >
                    <?php esc_html_e( 'Découvrir notre histoire', 'bvpp' ); ?>
                    <span aria-hidden="true">→</span>
                </a>
            </div><!-- /.story-text-col -->
        </div><!-- /.story-inner -->
    </div><!-- /.container -->

    <style>
        @media (max-width: 800px) {
            .story-inner { grid-template-columns: 1fr !important; gap: 2.5rem !important; }
            .story-image-col { order: -1; }
            .story-stats { grid-template-columns: repeat(3, 1fr) !important; }
        }
        @media (max-width: 480px) {
            .story-stats { grid-template-columns: 1fr !important; }
        }
    </style>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 5 — APERÇU DE LA GAMME
     3 cartes sur fond ambre dégradé : Authentic Punch / Séries Limitées / Sans Alcool
     ═══════════════════════════════════════════════════════════════════ -->
<section
    class="gamme-overview section-padding"
    aria-labelledby="gamme-title"
    style="
        background: linear-gradient(135deg, #C8610A 0%, #a04d06 50%, #7a3a04 100%);
        padding: 5rem 0;
    "
>
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem;">

        <!-- En-tête -->
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2
                id="gamme-title"
                style="
                    font-family: 'Playfair Display', Georgia, serif;
                    font-size: clamp(1.8rem, 4vw, 2.6rem);
                    color: #FFF8F0;
                    margin-bottom: 0.75rem;
                "
            >
                <?php esc_html_e( 'Notre Gamme Complète', 'bvpp' ); ?>
            </h2>
            <div aria-hidden="true" style="
                width: 60px;
                height: 2px;
                background: rgba(255,248,240,0.5);
                margin: 0 auto;
            "></div>
        </div>

        <?php
        $gammes = array(
            array(
                'icon'   => '🍹',
                'title'  => __( 'Authentic Punch', 'bvpp' ),
                'desc'   => __( 'Notre gamme signature — 5 saveurs tropicales soigneusement élaborées à partir des meilleurs fruits de Guadeloupe. Bois Bandé, Schrubb, Ananas, Goyave, Orange.', 'bvpp' ),
                'count'  => __( '5 références', 'bvpp' ),
                'link'   => home_url( '/produits/?gamme=authentic-punch' ),
                'cta'    => __( 'Voir les Authentic Punch', 'bvpp' ),
            ),
            array(
                'icon'   => '⭐',
                'title'  => __( 'Séries Limitées', 'bvpp' ),
                'desc'   => __( 'Des éditions exclusives aux fruits rares de Guadeloupe. Zikak, Surette, Cythère, Pommerose — à déguster avant qu\'elles disparaissent.', 'bvpp' ),
                'count'  => __( '4 références', 'bvpp' ),
                'link'   => home_url( '/produits/?gamme=series-limitees' ),
                'cta'    => __( 'Voir les Séries Limitées', 'bvpp' ),
            ),
            array(
                'icon'   => '🌿',
                'title'  => __( 'Sans Alcool', 'bvpp' ),
                'desc'   => __( 'Pour ceux qui souhaitent profiter de l\'essence du terroir guadeloupéen sans alcool. Notre Sirop Bois Bandé est 100% naturel, zéro degré, 100% saveur.', 'bvpp' ),
                'count'  => __( '1 référence', 'bvpp' ),
                'link'   => home_url( '/produits/?gamme=sans-alcool' ),
                'cta'    => __( 'Voir les Sans Alcool', 'bvpp' ),
            ),
        );
        ?>

        <div class="gamme-grid" style="
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        ">
            <?php foreach ( $gammes as $gamme ) : ?>
            <div style="
                background: rgba(255,248,240,0.1);
                backdrop-filter: blur(8px);
                border: 1px solid rgba(255,248,240,0.2);
                border-radius: 14px;
                padding: 2.5rem 2rem;
                text-align: center;
                transition: background 0.3s, transform 0.25s;
                display: flex;
                flex-direction: column;
            "
            onmouseover="this.style.background='rgba(255,248,240,0.18)';this.style.transform='translateY(-4px)';"
            onmouseout="this.style.background='rgba(255,248,240,0.1)';this.style.transform='translateY(0)';"
            >
                <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true"><?php echo $gamme['icon']; ?></div>
                <h3 style="
                    font-family: 'Playfair Display', Georgia, serif;
                    font-size: 1.4rem;
                    color: #FFF8F0;
                    margin-bottom: 0.75rem;
                ">
                    <?php echo esc_html( $gamme['title'] ); ?>
                </h3>
                <p style="
                    color: rgba(255,248,240,0.8);
                    font-size: 0.9rem;
                    line-height: 1.7;
                    margin-bottom: 1.25rem;
                    flex: 1;
                ">
                    <?php echo esc_html( $gamme['desc'] ); ?>
                </p>
                <div style="
                    display: inline-block;
                    background: rgba(255,248,240,0.15);
                    color: #FFF8F0;
                    font-size: 0.75rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.08em;
                    padding: 0.3rem 0.8rem;
                    border-radius: 20px;
                    margin-bottom: 1.5rem;
                    align-self: center;
                ">
                    <?php echo esc_html( $gamme['count'] ); ?>
                </div>
                <a
                    href="<?php echo esc_url( $gamme['link'] ); ?>"
                    style="
                        display: block;
                        padding: 0.75rem 1.25rem;
                        background: #FFF8F0;
                        color: #C8610A;
                        font-weight: 700;
                        font-size: 0.85rem;
                        letter-spacing: 0.05em;
                        text-transform: uppercase;
                        text-decoration: none;
                        border-radius: 4px;
                        transition: background 0.2s, color 0.2s;
                        margin-top: auto;
                    "
                    onmouseover="this.style.background='#1A0A00';this.style.color='#D4AF37';"
                    onmouseout="this.style.background='#FFF8F0';this.style.color='#C8610A';"
                >
                    <?php echo esc_html( $gamme['cta'] ); ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div><!-- /.gamme-grid -->
    </div><!-- /.container -->

    <style>
        @media (max-width: 760px) {
            .gamme-grid { grid-template-columns: 1fr !important; }
        }
    </style>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 6 — TÉMOIGNAGES & PRESSE
     3 cartes de citations presse sur fond crème
     ═══════════════════════════════════════════════════════════════════ -->
<section
    class="press section-padding"
    aria-labelledby="press-title"
    style="background: #FFF8F0; padding: 5rem 0;"
>
    <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem;">

        <!-- En-tête -->
        <div style="text-align: center; margin-bottom: 3.5rem;">
            <p style="
                color: #C8610A;
                font-family: 'Playfair Display', Georgia, serif;
                font-style: italic;
                font-size: 1rem;
                letter-spacing: 0.1em;
                margin-bottom: 0.5rem;
            ">
                <?php esc_html_e( 'Presse & Partenaires', 'bvpp' ); ?>
            </p>
            <h2
                id="press-title"
                style="
                    font-family: 'Playfair Display', Georgia, serif;
                    font-size: clamp(1.8rem, 4vw, 2.4rem);
                    color: #1A0A00;
                    margin-bottom: 1rem;
                "
            >
                <?php esc_html_e( 'Ils parlent de nous', 'bvpp' ); ?>
            </h2>
            <div aria-hidden="true" style="
                width: 60px;
                height: 3px;
                background: linear-gradient(90deg, transparent, #D4AF37, transparent);
                margin: 0 auto;
            "></div>
        </div>

        <?php
        $press_quotes = array(
            array(
                'quote'   => __( '"Une gamme qui redéfinit le punch antillais. Le Bois Bandé de B&V Pur Planteur est tout simplement exceptionnel — des arômes profonds, une macération parfaite. Nous en avons fait notre incontournable en épicerie fine."', 'bvpp' ),
                'author'  => __( 'Jean-Pierre Moreau', 'bvpp' ),
                'role'    => __( 'Caviste — La Cave des Tropiques, Paris', 'bvpp' ),
                'logo'    => 'press-logo-1.jpg',
                'logo_alt'=> __( 'La Cave des Tropiques', 'bvpp' ),
                'stars'   => 5,
            ),
            array(
                'quote'   => __( '"B&V Pur Planteur s\'inscrit dans la nouvelle vague des spiritueux artisanaux des Antilles. L\'Édition Zikak est une révélation — une complexité florale unique qui n\'a aucun équivalent sur le marché."', 'bvpp' ),
                'author'  => __( 'Sophie Delacroix', 'bvpp' ),
                'role'    => __( 'Rédactrice — Rhum & Spiritueux Magazine', 'bvpp' ),
                'logo'    => 'press-logo-2.jpg',
                'logo_alt'=> __( 'Rhum & Spiritueux Magazine', 'bvpp' ),
                'stars'   => 5,
            ),
            array(
                'quote'   => __( '"Nous proposons le Punch Ananas B&V Pur Planteur à notre carte depuis six mois et c\'est devenu l\'un de nos cocktails les plus demandés. Une qualité irréprochable, un terroir authentique."', 'bvpp' ),
                'author'  => __( 'Marc-Antoine Beausoleil', 'bvpp' ),
                'role'    => __( 'Directeur — Restaurant Gastronomique La Plantation, Lyon', 'bvpp' ),
                'logo'    => 'press-logo-3.jpg',
                'logo_alt'=> __( 'Restaurant La Plantation', 'bvpp' ),
                'stars'   => 5,
            ),
        );
        ?>

        <div class="press-grid" style="
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        ">
            <?php foreach ( $press_quotes as $item ) : ?>
            <blockquote style="
                background: #fff;
                border-radius: 14px;
                padding: 2rem;
                box-shadow: 0 4px 24px rgba(26,10,0,0.08);
                border-top: 4px solid #D4AF37;
                margin: 0;
                display: flex;
                flex-direction: column;
                transition: transform 0.25s, box-shadow 0.25s;
            "
            onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(26,10,0,0.14)';"
            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 24px rgba(26,10,0,0.08)';"
            >
                <!-- Étoiles -->
                <div style="color: #D4AF37; font-size: 1rem; margin-bottom: 1rem;" aria-label="<?php echo esc_attr( $item['stars'] ); ?>/5 étoiles">
                    <?php echo str_repeat( '★', $item['stars'] ); ?>
                </div>

                <!-- Guillemet décoratif -->
                <div aria-hidden="true" style="
                    font-family: 'Playfair Display', Georgia, serif;
                    font-size: 4rem;
                    color: rgba(212,175,55,0.25);
                    line-height: 0.5;
                    margin-bottom: 0.5rem;
                ">"</div>

                <!-- Citation -->
                <p style="
                    font-size: 0.9rem;
                    color: #3a2010;
                    line-height: 1.75;
                    font-style: italic;
                    flex: 1;
                    margin-bottom: 1.5rem;
                ">
                    <?php echo esc_html( $item['quote'] ); ?>
                </p>

                <!-- Auteur + logo -->
                <footer style="display: flex; align-items: center; gap: 1rem;">
                    <!-- Logo placeholder -->
                    <div style="
                        width: 48px;
                        height: 48px;
                        border-radius: 50%;
                        background: linear-gradient(135deg, rgba(200,97,10,0.15), rgba(212,175,55,0.15));
                        border: 2px solid rgba(212,175,55,0.3);
                        flex-shrink: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: #D4AF37;
                        font-size: 1.2rem;
                    " aria-hidden="true">✦</div>
                    <div>
                        <cite style="
                            font-style: normal;
                            font-weight: 700;
                            color: #1A0A00;
                            font-size: 0.875rem;
                            display: block;
                        ">
                            <?php echo esc_html( $item['author'] ); ?>
                        </cite>
                        <span style="
                            font-size: 0.75rem;
                            color: #888;
                            display: block;
                            margin-top: 2px;
                        ">
                            <?php echo esc_html( $item['role'] ); ?>
                        </span>
                    </div>
                </footer>
            </blockquote>
            <?php endforeach; ?>
        </div><!-- /.press-grid -->
    </div><!-- /.container -->

    <style>
        @media (max-width: 900px) {
            .press-grid { grid-template-columns: 1fr !important; max-width: 520px; margin-left: auto; margin-right: auto; }
        }
        @media (min-width: 560px) and (max-width: 900px) {
            .press-grid { grid-template-columns: repeat(2, 1fr) !important; max-width: none; }
        }
    </style>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 7 — BANDEAU PRO CTA
     Pleine largeur, fond ambre, CTA grand format
     ═══════════════════════════════════════════════════════════════════ -->
<section
    class="pro-cta-band"
    aria-labelledby="pro-cta-title"
    style="
        background: linear-gradient(135deg, #1A0A00 0%, #2a1200 50%, #1A0A00 100%);
        padding: 4.5rem 0;
        position: relative;
        overflow: hidden;
    "
>
    <!-- Motif décoratif fond -->
    <div aria-hidden="true" style="
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 20% 50%, rgba(212,175,55,0.06) 0%, transparent 50%),
                          radial-gradient(circle at 80% 50%, rgba(200,97,10,0.08) 0%, transparent 50%);
        pointer-events: none;
    "></div>

    <div class="container" style="
        max-width: 900px;
        margin: 0 auto;
        padding: 0 1.5rem;
        text-align: center;
        position: relative;
        z-index: 2;
    ">
        <!-- Icône -->
        <div style="
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: rgba(212,175,55,0.12);
            border: 2px solid rgba(212,175,55,0.3);
            border-radius: 50%;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        " aria-hidden="true">💼</div>

        <h2
            id="pro-cta-title"
            style="
                font-family: 'Playfair Display', Georgia, serif;
                font-size: clamp(1.8rem, 4vw, 2.6rem);
                color: #FFF8F0;
                margin-bottom: 0.75rem;
                line-height: 1.25;
            "
        >
            <?php esc_html_e( 'Vous êtes professionnel ?', 'bvpp' ); ?>
        </h2>
        <p style="
            color: #D4AF37;
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-size: 1.15rem;
            margin-bottom: 1rem;
        ">
            <?php esc_html_e( 'Caviste, CHR, Distributeur ?', 'bvpp' ); ?>
        </p>
        <p style="
            color: rgba(255,248,240,0.75);
            font-size: 1rem;
            max-width: 580px;
            margin: 0 auto 2.5rem;
            line-height: 1.7;
        ">
            <?php esc_html_e( 'Accédez à nos conditions professionnelles exclusives, nos fiches techniques détaillées et demandez un devis personnalisé. Un interlocuteur dédié vous répond sous 48h.', 'bvpp' ); ?>
        </p>
        <a
            href="<?php echo esc_url( home_url( '/espace-pro/' ) ); ?>"
            class="btn-gold"
            style="
                display: inline-flex;
                align-items: center;
                gap: 0.6rem;
                padding: 1.1rem 2.8rem;
                background: linear-gradient(135deg, #D4AF37 0%, #C8A020 100%);
                color: #1A0A00;
                font-weight: 800;
                font-size: 1.05rem;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                text-decoration: none;
                border-radius: 4px;
                box-shadow: 0 6px 28px rgba(212,175,55,0.4);
                transition: box-shadow 0.25s, transform 0.2s;
            "
            onmouseover="this.style.boxShadow='0 10px 40px rgba(212,175,55,0.65)';this.style.transform='translateY(-3px)';"
            onmouseout="this.style.boxShadow='0 6px 28px rgba(212,175,55,0.4)';this.style.transform='translateY(0)';"
        >
            <span aria-hidden="true">🔑</span>
            <?php esc_html_e( 'Accéder à l\'Espace Pro', 'bvpp' ); ?>
            <span aria-hidden="true">→</span>
        </a>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════════════════
     SECTION 8 — NEWSLETTER
     Fond sombre, formulaire email, RGPD, nonce WP
     ═══════════════════════════════════════════════════════════════════ -->
<section
    class="newsletter section-padding"
    aria-labelledby="newsletter-title"
    style="background: #1B3A2D; padding: 5rem 0;"
>
    <div class="container" style="max-width: 660px; margin: 0 auto; padding: 0 1.5rem; text-align: center;">

        <!-- Icône décorative -->
        <div style="font-size: 2.5rem; margin-bottom: 1rem;" aria-hidden="true">✉️</div>

        <h2
            id="newsletter-title"
            style="
                font-family: 'Playfair Display', Georgia, serif;
                font-size: clamp(1.8rem, 4vw, 2.4rem);
                color: #FFF8F0;
                margin-bottom: 0.75rem;
            "
        >
            <?php esc_html_e( 'Restez informé', 'bvpp' ); ?>
        </h2>
        <p style="
            color: rgba(255,248,240,0.7);
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 2.5rem;
        ">
            <?php esc_html_e( 'Recevez en avant-première nos nouvelles éditions limitées, nos actualités de la plantation et nos offres exclusives. Aucun spam, désinscription en un clic.', 'bvpp' ); ?>
        </p>

        <form
            id="newsletter-form"
            class="newsletter-form"
            method="post"
            action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
            novalidate
            aria-label="<?php esc_attr_e( 'Formulaire d\'inscription à la newsletter', 'bvpp' ); ?>"
        >
            <?php wp_nonce_field( 'bvpp_newsletter_subscribe', 'bvpp_newsletter_nonce' ); ?>
            <input type="hidden" name="action" value="bvpp_newsletter_subscribe">

            <!-- Champ email + bouton -->
            <div style="
                display: flex;
                gap: 0;
                max-width: 480px;
                margin: 0 auto 1.25rem;
                border-radius: 6px;
                overflow: hidden;
                box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            " class="newsletter-input-group">
                <label for="newsletter-email" class="screen-reader-text">
                    <?php esc_html_e( 'Votre adresse email', 'bvpp' ); ?>
                </label>
                <input
                    type="email"
                    id="newsletter-email"
                    name="email"
                    placeholder="<?php esc_attr_e( 'votre@email.com', 'bvpp' ); ?>"
                    required
                    autocomplete="email"
                    style="
                        flex: 1;
                        padding: 1rem 1.25rem;
                        border: none;
                        background: rgba(255,248,240,0.95);
                        color: #1A0A00;
                        font-size: 1rem;
                        outline: none;
                        min-width: 0;
                    "
                >
                <button
                    type="submit"
                    style="
                        padding: 1rem 1.75rem;
                        background: linear-gradient(135deg, #C8610A 0%, #a04d06 100%);
                        color: #FFF8F0;
                        border: none;
                        font-weight: 700;
                        font-size: 0.9rem;
                        letter-spacing: 0.05em;
                        text-transform: uppercase;
                        cursor: pointer;
                        white-space: nowrap;
                        transition: background 0.2s;
                        flex-shrink: 0;
                    "
                    onmouseover="this.style.background='linear-gradient(135deg, #b05508 0%, #903f04 100%)';"
                    onmouseout="this.style.background='linear-gradient(135deg, #C8610A 0%, #a04d06 100%)';"
                >
                    <?php esc_html_e( "S'inscrire", 'bvpp' ); ?>
                </button>
            </div>

            <!-- Case à cocher RGPD -->
            <div style="
                display: flex;
                align-items: flex-start;
                gap: 0.75rem;
                max-width: 480px;
                margin: 0 auto;
                text-align: left;
            ">
                <input
                    type="checkbox"
                    id="newsletter-rgpd"
                    name="rgpd_consent"
                    value="1"
                    required
                    style="
                        width: 18px;
                        height: 18px;
                        min-width: 18px;
                        margin-top: 2px;
                        accent-color: #C8610A;
                        cursor: pointer;
                    "
                >
                <label
                    for="newsletter-rgpd"
                    style="
                        color: rgba(255,248,240,0.6);
                        font-size: 0.8rem;
                        line-height: 1.5;
                        cursor: pointer;
                    "
                >
                    <?php
                    printf(
                        wp_kses(
                            /* translators: %s: URL de la politique de confidentialité */
                            __( "J'accepte de recevoir la newsletter de B&V Pur Planteur et je consens au traitement de mes données conformément à notre <a href='%s' style='color:#D4AF37;text-decoration:underline;'>politique de confidentialité</a> (RGPD).", 'bvpp' ),
                            array( 'a' => array( 'href' => array(), 'style' => array() ) )
                        ),
                        esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/mentions-legales/' ) )
                    );
                    ?>
                </label>
            </div>

            <!-- Message de succès / erreur (ARIA live region) -->
            <div
                id="newsletter-message"
                role="status"
                aria-live="polite"
                style="margin-top: 1rem; font-size: 0.875rem; min-height: 1.4em;"
            ></div>
        </form>
    </div><!-- /.container -->

    <style>
        @media (max-width: 480px) {
            .newsletter-input-group { flex-direction: column !important; border-radius: 6px !important; }
            .newsletter-input-group input, .newsletter-input-group button { border-radius: 0 !important; }
        }
    </style>
</section>

<?php get_footer(); ?>
