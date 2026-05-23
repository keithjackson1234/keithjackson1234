<?php
/**
 * Single Post Template
 *
 * Single blog post layout for B&V Pur Planteur theme.
 *
 * @package BV_Pur_Planteur
 * @text-domain bvpp
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
    the_post();

    $post_id       = get_the_ID();
    $author_id     = get_the_author_meta( 'ID' );
    $author_name   = get_the_author_meta( 'display_name' );
    $author_bio    = get_the_author_meta( 'description' );
    $author_avatar = get_avatar_url( $author_id, array( 'size' => 80 ) );
    $has_thumb     = has_post_thumbnail();
    $thumb_url     = $has_thumb ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';
    $categories    = get_the_category();
    $post_url      = urlencode( get_permalink() );
    $post_title    = urlencode( get_the_title() );
?>

<!-- ============================================================
     BREADCRUMB
     ============================================================ -->
<nav class="breadcrumb-nav" aria-label="<?php esc_attr_e( 'Fil d\'Ariane', 'bvpp' ); ?>" style="background:#1A0A00; padding:12px 0;">
    <div class="container">
        <ol style="display:flex; align-items:center; gap:8px; list-style:none; margin:0; padding:0; font-size:0.82rem; color:rgba(255,248,240,0.7); flex-wrap:wrap;">
            <li>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#D4AF37; text-decoration:none; transition:opacity 0.2s;" onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'">
                    <?php esc_html_e( 'Accueil', 'bvpp' ); ?>
                </a>
            </li>
            <li aria-hidden="true" style="color:#C8610A;">&rsaquo;</li>
            <li>
                <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/actualites/' ) ); ?>" style="color:#D4AF37; text-decoration:none; transition:opacity 0.2s;" onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'">
                    <?php esc_html_e( 'Actualités', 'bvpp' ); ?>
                </a>
            </li>
            <li aria-hidden="true" style="color:#C8610A;">&rsaquo;</li>
            <li aria-current="page" style="color:#FFF8F0; font-weight:600;">
                <?php echo esc_html( wp_trim_words( get_the_title(), 8, '&hellip;' ) ); ?>
            </li>
        </ol>
    </div>
</nav>

<!-- ============================================================
     HERO: FEATURED IMAGE + TITLE OVERLAY
     ============================================================ -->
<header class="single-hero" style="position:relative; overflow:hidden; min-height:480px; display:flex; align-items:flex-end;">

    <!-- Background: featured image or gradient fallback -->
    <?php if ( $has_thumb ) : ?>
        <div class="single-hero__bg" style="
            position:absolute; inset:0;
            background: url('<?php echo esc_url( $thumb_url ); ?>') center center / cover no-repeat;
        "></div>
    <?php else : ?>
        <div class="single-hero__bg" style="
            position:absolute; inset:0;
            background: linear-gradient(135deg, #1B3A2D 0%, #C8610A 50%, #1A0A00 100%);
        "></div>
    <?php endif; ?>

    <!-- Dark overlay for text legibility -->
    <div style="position:absolute; inset:0; background:linear-gradient(to top, rgba(26,10,0,0.85) 0%, rgba(26,10,0,0.4) 50%, rgba(26,10,0,0.2) 100%);"></div>

    <!-- Hero Content -->
    <div class="container" style="position:relative; z-index:2; padding-bottom:48px; padding-top:80px; width:100%;">

        <!-- Category -->
        <?php if ( ! empty( $categories ) ) : ?>
            <a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>" style="
                display: inline-block;
                background: #C8610A;
                color: #FFF8F0;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                padding: 5px 12px;
                border-radius: 4px;
                text-decoration: none;
                margin-bottom: 16px;
            ">
                <?php echo esc_html( $categories[0]->name ); ?>
            </a>
        <?php endif; ?>

        <!-- Title -->
        <h1 style="
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4.5vw, 3.2rem);
            color: #FFF8F0;
            line-height: 1.2;
            margin: 0 0 20px;
            max-width: 800px;
            text-shadow: 0 2px 12px rgba(26,10,0,0.5);
        ">
            <?php the_title(); ?>
        </h1>

        <!-- Meta -->
        <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap; color:rgba(255,248,240,0.8); font-size:0.85rem;">
            <span style="display:flex; align-items:center; gap:8px;">
                <img src="<?php echo esc_url( $author_avatar ); ?>" alt="<?php echo esc_attr( $author_name ); ?>" style="width:32px; height:32px; border-radius:50%; border:2px solid #D4AF37;" loading="lazy">
                <?php echo esc_html( $author_name ); ?>
            </span>
            <span style="color:#D4AF37;">&bull;</span>
            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                <?php echo esc_html( get_the_date( 'j F Y' ) ); ?>
            </time>
            <span style="color:#D4AF37;">&bull;</span>
            <span>
                <?php
                $read_time = max( 1, (int) ceil( str_word_count( strip_tags( get_the_content() ) ) / 200 ) );
                /* translators: %d: reading time in minutes */
                printf( esc_html__( '%d min de lecture', 'bvpp' ), $read_time );
                ?>
            </span>
        </div>

    </div>
</header>

<!-- ============================================================
     ARTICLE BODY: 8-col content + 4-col sidebar
     ============================================================ -->
<div class="single-wrapper section-padding" style="background:#FFF8F0;">
    <div class="container">
        <div class="single-layout" style="display:flex; gap:48px; align-items:flex-start;">

            <!-- Main Content: 8 columns (~66%) -->
            <div class="single-content" style="flex:2; min-width:0;">

                <!-- Post Content -->
                <article class="entry-content bvpp-post-content">

                    <style>
                    /* Styled typography for post content */
                    .bvpp-post-content p {
                        color: #2c1a0e;
                        font-size: 1.02rem;
                        line-height: 1.8;
                        margin: 0 0 1.4em;
                    }
                    .bvpp-post-content h2 {
                        font-family: 'Playfair Display', serif;
                        font-size: 1.65rem;
                        color: #C8610A;
                        margin: 2em 0 0.7em;
                        line-height: 1.25;
                    }
                    .bvpp-post-content h3 {
                        font-family: 'Playfair Display', serif;
                        font-size: 1.3rem;
                        color: #1A0A00;
                        margin: 1.6em 0 0.6em;
                    }
                    .bvpp-post-content h4 {
                        font-size: 1.1rem;
                        color: #1B3A2D;
                        font-weight: 700;
                        margin: 1.4em 0 0.5em;
                    }
                    .bvpp-post-content blockquote {
                        border-left: 4px solid #C8610A;
                        margin: 2em 0;
                        padding: 16px 24px;
                        background: rgba(200,97,10,0.06);
                        border-radius: 0 8px 8px 0;
                        font-style: italic;
                        font-size: 1.1rem;
                        color: #4a2a10;
                        line-height: 1.7;
                    }
                    .bvpp-post-content blockquote cite {
                        display: block;
                        margin-top: 10px;
                        font-style: normal;
                        font-size: 0.82rem;
                        color: #C8610A;
                        font-weight: 700;
                        letter-spacing: 0.06em;
                        text-transform: uppercase;
                    }
                    .bvpp-post-content ul,
                    .bvpp-post-content ol {
                        margin: 0 0 1.4em 1.4em;
                        color: #2c1a0e;
                        line-height: 1.75;
                    }
                    .bvpp-post-content ul li {
                        list-style: none;
                        padding-left: 1.4em;
                        position: relative;
                        margin-bottom: 0.4em;
                    }
                    .bvpp-post-content ul li::before {
                        content: '';
                        position: absolute;
                        left: 0;
                        top: 0.65em;
                        width: 8px;
                        height: 8px;
                        background: #C8610A;
                        border-radius: 50%;
                    }
                    .bvpp-post-content a {
                        color: #C8610A;
                        text-decoration: underline;
                        text-underline-offset: 3px;
                        transition: color 0.2s;
                    }
                    .bvpp-post-content a:hover {
                        color: #D4AF37;
                    }
                    .bvpp-post-content img {
                        max-width: 100%;
                        height: auto;
                        border-radius: 8px;
                        margin: 1.5em 0;
                    }
                    .bvpp-post-content figure {
                        margin: 2em 0;
                    }
                    .bvpp-post-content figcaption {
                        text-align: center;
                        font-size: 0.82rem;
                        color: #7a5a3a;
                        margin-top: 8px;
                        font-style: italic;
                    }
                    .bvpp-post-content table {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 1.5em 0;
                        font-size: 0.9rem;
                    }
                    .bvpp-post-content table th {
                        background: #1A0A00;
                        color: #D4AF37;
                        padding: 10px 14px;
                        text-align: left;
                        font-weight: 700;
                    }
                    .bvpp-post-content table td {
                        padding: 10px 14px;
                        border-bottom: 1px solid rgba(200,97,10,0.15);
                        color: #2c1a0e;
                    }
                    .bvpp-post-content table tr:nth-child(even) td {
                        background: rgba(200,97,10,0.04);
                    }
                    </style>

                    <?php the_content(); ?>

                    <!-- Page Links (for paginated posts) -->
                    <?php
                    wp_link_pages( array(
                        'before'      => '<div class="page-links" style="margin:2em 0; font-weight:700; color:#1A0A00;">' . esc_html__( 'Pages :', 'bvpp' ) . ' ',
                        'after'       => '</div>',
                        'link_before' => '<span style="display:inline-block; padding:4px 10px; border:2px solid #C8610A; border-radius:4px; color:#C8610A; text-decoration:none; margin:2px;">',
                        'link_after'  => '</span>',
                    ) );
                    ?>

                    <!-- Tags -->
                    <?php
                    $tags = get_the_tags();
                    if ( $tags ) :
                    ?>
                        <div class="post-tags" style="margin-top:32px; padding-top:24px; border-top:1px solid rgba(200,97,10,0.2);">
                            <span style="font-weight:700; color:#1A0A00; font-size:0.85rem; text-transform:uppercase; letter-spacing:0.08em; margin-right:10px;">
                                <?php esc_html_e( 'Mots-clés :', 'bvpp' ); ?>
                            </span>
                            <?php foreach ( $tags as $tag ) : ?>
                                <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" style="
                                    display: inline-block;
                                    padding: 4px 12px;
                                    background: rgba(200,97,10,0.1);
                                    color: #C8610A;
                                    border-radius: 20px;
                                    font-size: 0.8rem;
                                    text-decoration: none;
                                    margin: 3px;
                                    transition: background 0.2s;
                                " onmouseover="this.style.background='#C8610A'; this.style.color='#FFF8F0';" onmouseout="this.style.background='rgba(200,97,10,0.1)'; this.style.color='#C8610A';">
                                    #<?php echo esc_html( $tag->name ); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </article>

                <!-- ============================================================
                     SHARE BUTTONS (no JS tracking, plain links)
                     ============================================================ -->
                <div class="share-buttons" style="margin:40px 0; padding:28px; background:#fff; border-radius:10px; box-shadow:0 2px 16px rgba(26,10,0,0.06);">
                    <p style="font-family:'Playfair Display',serif; font-weight:700; color:#1A0A00; margin:0 0 16px; font-size:1rem;">
                        <?php esc_html_e( 'Partager cet article', 'bvpp' ); ?>
                    </p>
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">

                        <!-- Facebook -->
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $post_url; ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?php esc_attr_e( 'Partager sur Facebook', 'bvpp' ); ?>"
                           style="display:inline-flex; align-items:center; gap:8px; padding:10px 18px; background:#1877f2; color:#fff; border-radius:6px; text-decoration:none; font-size:0.87rem; font-weight:600; transition:opacity 0.2s;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            Facebook
                        </a>

                        <!-- Twitter / X -->
                        <a href="https://twitter.com/intent/tweet?url=<?php echo $post_url; ?>&text=<?php echo $post_title; ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?php esc_attr_e( 'Partager sur X (Twitter)', 'bvpp' ); ?>"
                           style="display:inline-flex; align-items:center; gap:8px; padding:10px 18px; background:#000; color:#fff; border-radius:6px; text-decoration:none; font-size:0.87rem; font-weight:600; transition:opacity 0.2s;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            X (Twitter)
                        </a>

                        <!-- WhatsApp -->
                        <a href="https://wa.me/?text=<?php echo $post_title . '%20' . $post_url; ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?php esc_attr_e( 'Partager sur WhatsApp', 'bvpp' ); ?>"
                           style="display:inline-flex; align-items:center; gap:8px; padding:10px 18px; background:#25D366; color:#fff; border-radius:6px; text-decoration:none; font-size:0.87rem; font-weight:600; transition:opacity 0.2s;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            WhatsApp
                        </a>

                        <!-- Email -->
                        <a href="mailto:?subject=<?php echo $post_title; ?>&body=<?php echo esc_attr__( 'Je vous partage cet article : ', 'bvpp' ) . rawurldecode( $post_url ); ?>"
                           aria-label="<?php esc_attr_e( 'Partager par e-mail', 'bvpp' ); ?>"
                           style="display:inline-flex; align-items:center; gap:8px; padding:10px 18px; background:#C8610A; color:#fff; border-radius:6px; text-decoration:none; font-size:0.87rem; font-weight:600; transition:opacity 0.2s;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                            E-mail
                        </a>

                    </div>
                </div><!-- /.share-buttons -->

                <!-- ============================================================
                     AUTHOR BOX
                     ============================================================ -->
                <div class="author-box" style="
                    display: flex;
                    gap: 24px;
                    padding: 32px;
                    background: #fff;
                    border-radius: 12px;
                    border-left: 4px solid #D4AF37;
                    box-shadow: 0 2px 16px rgba(26,10,0,0.06);
                    margin-bottom: 48px;
                    align-items: flex-start;
                ">
                    <img
                        src="<?php echo esc_url( $author_avatar ); ?>"
                        alt="<?php echo esc_attr( $author_name ); ?>"
                        style="width:80px; height:80px; border-radius:50%; border:3px solid #D4AF37; flex-shrink:0; object-fit:cover;"
                        loading="lazy"
                    >
                    <div>
                        <div style="font-size:0.72rem; letter-spacing:0.14em; text-transform:uppercase; color:#C8610A; font-weight:700; margin-bottom:4px;">
                            <?php esc_html_e( 'À propos de l\'auteur', 'bvpp' ); ?>
                        </div>
                        <h3 style="font-family:'Playfair Display',serif; font-size:1.25rem; color:#1A0A00; margin:0 0 8px;">
                            <?php echo esc_html( $author_name ); ?>
                        </h3>
                        <?php if ( $author_bio ) : ?>
                            <p style="color:#4a3728; font-size:0.92rem; line-height:1.65; margin:0 0 12px;">
                                <?php echo esc_html( $author_bio ); ?>
                            </p>
                        <?php else : ?>
                            <p style="color:#4a3728; font-size:0.92rem; line-height:1.65; margin:0 0 12px;">
                                <?php esc_html_e( 'Passionné de rhum agricole et de culture antillaise, membre de l\'équipe B&V Pur Planteur.', 'bvpp' ); ?>
                            </p>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" style="color:#C8610A; font-size:0.85rem; font-weight:700; text-decoration:none;">
                            <?php esc_html_e( 'Voir tous ses articles', 'bvpp' ); ?> &rarr;
                        </a>
                    </div>
                </div><!-- /.author-box -->

                <!-- ============================================================
                     POST NAVIGATION
                     ============================================================ -->
                <nav class="post-navigation" aria-label="<?php esc_attr_e( 'Navigation entre articles', 'bvpp' ); ?>" style="margin-bottom:48px;">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

                        <?php
                        $prev_post = get_previous_post();
                        $next_post = get_next_post();
                        ?>

                        <!-- Previous Post -->
                        <div class="nav-prev" style="background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 12px rgba(26,10,0,0.06);">
                            <?php if ( $prev_post ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" style="display:block; padding:20px; text-decoration:none; transition:background 0.2s;" onmouseover="this.style.background='rgba(200,97,10,0.04)'" onmouseout="this.style.background='transparent'">
                                    <span style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.12em; color:#C8610A; font-weight:700; display:block; margin-bottom:6px;">
                                        &larr; <?php esc_html_e( 'Article précédent', 'bvpp' ); ?>
                                    </span>
                                    <span style="color:#1A0A00; font-weight:600; font-size:0.92rem; line-height:1.4; display:block;">
                                        <?php echo esc_html( wp_trim_words( get_the_title( $prev_post ), 8, '&hellip;' ) ); ?>
                                    </span>
                                </a>
                            <?php else : ?>
                                <div style="padding:20px; color:#aaa; font-size:0.85rem;">
                                    <?php esc_html_e( 'Pas d\'article précédent', 'bvpp' ); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Next Post -->
                        <div class="nav-next" style="background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 12px rgba(26,10,0,0.06); text-align:right;">
                            <?php if ( $next_post ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" style="display:block; padding:20px; text-decoration:none; transition:background 0.2s;" onmouseover="this.style.background='rgba(200,97,10,0.04)'" onmouseout="this.style.background='transparent'">
                                    <span style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.12em; color:#C8610A; font-weight:700; display:block; margin-bottom:6px;">
                                        <?php esc_html_e( 'Article suivant', 'bvpp' ); ?> &rarr;
                                    </span>
                                    <span style="color:#1A0A00; font-weight:600; font-size:0.92rem; line-height:1.4; display:block;">
                                        <?php echo esc_html( wp_trim_words( get_the_title( $next_post ), 8, '&hellip;' ) ); ?>
                                    </span>
                                </a>
                            <?php else : ?>
                                <div style="padding:20px; color:#aaa; font-size:0.85rem;">
                                    <?php esc_html_e( 'Pas d\'article suivant', 'bvpp' ); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                </nav><!-- /.post-navigation -->

                <!-- ============================================================
                     RELATED POSTS (same category, 3 cards)
                     ============================================================ -->
                <?php
                $related_cat_ids = ! empty( $categories ) ? array( $categories[0]->term_id ) : array();
                if ( ! empty( $related_cat_ids ) ) :
                    $related_query = new WP_Query( array(
                        'cat'            => $related_cat_ids[0],
                        'posts_per_page' => 3,
                        'post__not_in'   => array( $post_id ),
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                        'no_found_rows'  => true,
                    ) );

                    if ( $related_query->have_posts() ) :
                ?>
                <section class="related-posts" style="margin-bottom:48px;">
                    <h2 style="font-family:'Playfair Display',serif; font-size:1.6rem; color:#1A0A00; margin:0 0 24px; padding-bottom:14px; border-bottom:2px solid #C8610A; display:inline-block;">
                        <?php esc_html_e( 'Articles similaires', 'bvpp' ); ?>
                    </h2>
                    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px;">
                        <?php
                        while ( $related_query->have_posts() ) :
                            $related_query->the_post();
                            $rel_thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'medium' ) : '';
                        ?>
                        <article class="product-card" style="background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 12px rgba(26,10,0,0.07);">
                            <a href="<?php the_permalink(); ?>" style="display:block; aspect-ratio:3/2; overflow:hidden;">
                                <?php if ( $rel_thumb ) : ?>
                                    <img src="<?php echo esc_url( $rel_thumb ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;" loading="lazy">
                                <?php else : ?>
                                    <div style="width:100%; height:100%; background:linear-gradient(135deg,#1B3A2D,#C8610A);"></div>
                                <?php endif; ?>
                            </a>
                            <div style="padding:16px;">
                                <h3 style="font-family:'Playfair Display',serif; font-size:1rem; color:#1A0A00; margin:0 0 8px; line-height:1.35;">
                                    <a href="<?php the_permalink(); ?>" style="text-decoration:none; color:inherit;"><?php the_title(); ?></a>
                                </h3>
                                <time style="font-size:0.78rem; color:#8a6a50;"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
                            </div>
                        </article>
                        <?php
                        endwhile;
                        wp_reset_postdata();
                        ?>
                    </div>
                </section>
                <?php
                    endif;
                endif;
                ?>

                <!-- ============================================================
                     COMMENTS SECTION
                     ============================================================ -->
                <?php if ( comments_open() || get_comments_number() ) : ?>
                    <div class="comments-section">
                        <style>
                        /* Brand-styled comments */
                        #comments { margin-top: 0; }
                        #comments h2,
                        #comments .comments-title {
                            font-family: 'Playfair Display', serif;
                            font-size: 1.6rem;
                            color: #1A0A00;
                            margin: 0 0 28px;
                            padding-bottom: 14px;
                            border-bottom: 2px solid #C8610A;
                        }
                        .comment-list { list-style: none; margin: 0; padding: 0; }
                        .comment-list .comment {
                            padding: 20px;
                            background: #fff;
                            border-radius: 10px;
                            margin-bottom: 16px;
                            box-shadow: 0 2px 10px rgba(26,10,0,0.05);
                        }
                        .comment-list .comment-meta { font-size: 0.82rem; color: #8a6a50; margin-bottom: 8px; }
                        .comment-list .comment-author .fn { color: #1A0A00; font-weight: 700; }
                        .comment-list .comment-content p { color: #2c1a0e; line-height: 1.7; }
                        .comment-list .reply a {
                            color: #C8610A;
                            font-size: 0.82rem;
                            font-weight: 700;
                            text-decoration: none;
                        }
                        /* Comment Form */
                        #respond { background: #fff; border-radius: 12px; padding: 32px; box-shadow: 0 2px 16px rgba(26,10,0,0.06); margin-top: 32px; }
                        #respond h3,
                        #respond .comment-reply-title {
                            font-family: 'Playfair Display', serif;
                            font-size: 1.4rem;
                            color: #1A0A00;
                            margin: 0 0 24px;
                        }
                        #respond .comment-form label {
                            display: block;
                            font-size: 0.83rem;
                            font-weight: 700;
                            text-transform: uppercase;
                            letter-spacing: 0.08em;
                            color: #1A0A00;
                            margin-bottom: 6px;
                        }
                        #respond .comment-form input[type="text"],
                        #respond .comment-form input[type="email"],
                        #respond .comment-form input[type="url"],
                        #respond .comment-form textarea {
                            width: 100%;
                            box-sizing: border-box;
                            padding: 12px 16px;
                            border: 2px solid rgba(200,97,10,0.25);
                            border-radius: 8px;
                            font-size: 0.95rem;
                            color: #1A0A00;
                            background: #FFF8F0;
                            transition: border-color 0.2s;
                            margin-bottom: 18px;
                            font-family: inherit;
                        }
                        #respond .comment-form input:focus,
                        #respond .comment-form textarea:focus {
                            outline: none;
                            border-color: #C8610A;
                        }
                        #respond .comment-form textarea { min-height: 140px; resize: vertical; }
                        #respond .form-submit input[type="submit"] {
                            background: #C8610A;
                            color: #FFF8F0;
                            border: none;
                            padding: 14px 32px;
                            border-radius: 8px;
                            font-size: 0.95rem;
                            font-weight: 700;
                            cursor: pointer;
                            letter-spacing: 0.04em;
                            transition: background 0.2s;
                        }
                        #respond .form-submit input[type="submit"]:hover {
                            background: #D4AF37;
                            color: #1A0A00;
                        }
                        </style>
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>

            </div><!-- /.single-content -->

            <!-- Sidebar: 4 columns (~33%) -->
            <aside class="single-sidebar" style="width:300px; flex-shrink:0; position:sticky; top:100px;">
                <?php get_sidebar(); ?>
            </aside>

        </div><!-- /.single-layout -->
    </div><!-- /.container -->
</div>

<!-- Responsive single layout -->
<style>
@media (max-width: 960px) {
    .single-layout {
        flex-direction: column !important;
    }
    .single-sidebar {
        width: 100% !important;
        position: static !important;
    }
}
@media (max-width: 640px) {
    .related-posts > div {
        grid-template-columns: 1fr !important;
    }
    .post-navigation > div {
        grid-template-columns: 1fr !important;
    }
    .author-box {
        flex-direction: column !important;
    }
}
</style>

<?php endwhile; ?>

<?php get_footer(); ?>
