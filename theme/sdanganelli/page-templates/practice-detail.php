<?php
/**
 * Template Name: Scheda specializzazione
 * Template Post Type: page
 */
get_header();
?>
<main id="contenuto" class="sd-main sd-institutional">
    <?php while ( have_posts() ) : the_post();
        $sd_parent = get_post( wp_get_post_parent_id( get_the_ID() ) );
        $sd_parent_url = $sd_parent && 'page' === $sd_parent->post_type && 'publish' === $sd_parent->post_status && empty( $sd_parent->post_password ) ? get_permalink( $sd_parent ) : '';
        $sd_contact_url = sdanganelli_home_page_url( 'sd_home_contact_page' );
        $sd_archive_term = get_category_by_slug( 'diritto' );
        $sd_archive_url = $sd_archive_term ? get_category_link( $sd_archive_term ) : '';
        if ( is_wp_error( $sd_archive_url ) ) { $sd_archive_url = ''; }
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="sd-page-banner sd-practice-banner">
                <div class="sd-wrap">
                    <?php if ( $sd_parent_url ) : ?>
                        <p class="sd-kicker"><a href="<?php echo esc_url( $sd_parent_url ); ?>"><?php echo esc_html( get_the_title( $sd_parent ) ); ?></a></p>
                    <?php endif; ?>
                    <h1><?php the_title(); ?></h1>
                </div>
            </header>
            <div class="sd-wrap sd-page-body">
                <?php if ( post_password_required() ) : ?>
                    <div class="sd-content sd-article"><?php the_content(); ?></div>
                <?php else : ?>
                    <div class="sd-practice-detail">
                        <div>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <figure class="sd-practice-photo">
                                    <?php the_post_thumbnail( 'large' ); ?>
                                    <?php $sd_caption = get_the_post_thumbnail_caption(); if ( $sd_caption ) : ?>
                                        <figcaption><?php echo esc_html( $sd_caption ); ?></figcaption>
                                    <?php endif; ?>
                                </figure>
                            <?php endif; ?>
                            <div class="sd-content"><?php the_content(); wp_link_pages(); ?></div>
                            <?php get_template_part( 'template-parts/practice-related' ); ?>
                        </div>
                        <aside class="sd-practice-aside" aria-label="<?php esc_attr_e( 'Contatti e risorse', 'sdanganelli' ); ?>">
                            <?php if ( $sd_contact_url ) : ?>
                                <section class="sd-practice-contact">
                                    <h2><?php esc_html_e( 'Parliamo della tua situazione', 'sdanganelli' ); ?></h2>
                                    <p><?php esc_html_e( 'Contatta lo Studio per richiedere un colloquio.', 'sdanganelli' ); ?></p>
                                    <a class="sd-button" href="<?php echo esc_url( $sd_contact_url ); ?>"><?php esc_html_e( 'Contatta lo Studio', 'sdanganelli' ); ?></a>
                                </section>
                            <?php endif; ?>
                            <?php if ( $sd_archive_url || $sd_parent_url ) : ?>
                                <nav class="sd-practice-resources" aria-label="<?php esc_attr_e( 'Altre risorse', 'sdanganelli' ); ?>">
                                    <h2><?php esc_html_e( 'Approfondimenti', 'sdanganelli' ); ?></h2>
                                    <?php if ( $sd_archive_url ) : ?><a href="<?php echo esc_url( $sd_archive_url ); ?>"><?php esc_html_e( 'Consulta l’archivio giuridico', 'sdanganelli' ); ?> →</a><?php endif; ?>
                                    <?php if ( $sd_parent_url ) : ?><a href="<?php echo esc_url( $sd_parent_url ); ?>"><?php esc_html_e( 'Tutte le specializzazioni', 'sdanganelli' ); ?> →</a><?php endif; ?>
                                </nav>
                            <?php endif; ?>
                        </aside>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
