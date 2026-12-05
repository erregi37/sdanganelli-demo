<?php
/**
 * Template Name: Curriculum professionale
 * Template Post Type: page
 */
get_header();
?>
<main id="contenuto" class="sd-main sd-institutional">
    <?php while ( have_posts() ) : the_post();
        $sd_contact_url = sdanganelli_home_page_url( 'sd_home_contact_page' );
        $sd_directory = get_page_by_path( 'i-professionisti', OBJECT, 'page' );
        $sd_directory_url = $sd_directory && 'publish' === $sd_directory->post_status && empty( $sd_directory->post_password ) && (int) $sd_directory->ID !== get_the_ID() ? get_permalink( $sd_directory ) : '';
        $sd_photo = has_post_thumbnail();
        $sd_has_aside = $sd_contact_url || $sd_directory_url || $sd_photo;
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="sd-page-banner sd-practice-banner"><div class="sd-wrap">
                <p class="sd-kicker"><?php esc_html_e( 'Profilo professionale', 'sdanganelli' ); ?></p>
                <h1><?php the_title(); ?></h1>
            </div></header>
            <div class="sd-wrap sd-page-body">
                <?php if ( post_password_required() ) : ?>
                    <div class="sd-content sd-article"><?php the_content(); ?></div>
                <?php else : ?>
                    <div class="<?php echo $sd_has_aside ? 'sd-cv-layout' : 'sd-article'; ?>">
                        <div class="sd-cv-copy">
                            <nav class="sd-cv-index" aria-label="<?php esc_attr_e( 'Indice del curriculum', 'sdanganelli' ); ?>" hidden>
                                <p><?php esc_html_e( 'In questa pagina', 'sdanganelli' ); ?></p>
                                <ul></ul>
                            </nav>
                            <div class="sd-content"><?php the_content(); wp_link_pages(); ?></div>
                        </div>
                        <?php if ( $sd_has_aside ) : ?>
                            <aside class="sd-cv-aside" aria-label="<?php esc_attr_e( 'Profilo e contatti', 'sdanganelli' ); ?>">
                                <?php if ( $sd_photo ) : ?>
                                    <figure class="sd-cv-photo">
                                        <?php the_post_thumbnail( 'large' ); ?>
                                        <?php $sd_caption = get_the_post_thumbnail_caption(); if ( $sd_caption ) : ?>
                                            <figcaption><?php echo esc_html( $sd_caption ); ?></figcaption>
                                        <?php endif; ?>
                                    </figure>
                                <?php endif; ?>
                                <?php if ( $sd_contact_url ) : ?>
                                    <section class="sd-practice-contact">
                                        <h2><?php esc_html_e( 'Contatti', 'sdanganelli' ); ?></h2>
                                        <p><?php esc_html_e( 'Per informazioni o per richiedere un colloquio.', 'sdanganelli' ); ?></p>
                                        <a class="sd-button" href="<?php echo esc_url( $sd_contact_url ); ?>"><?php esc_html_e( 'Contatta lo Studio', 'sdanganelli' ); ?></a>
                                    </section>
                                <?php endif; ?>
                                <?php if ( $sd_directory_url ) : ?>
                                    <nav class="sd-practice-resources" aria-label="<?php esc_attr_e( 'Professionisti', 'sdanganelli' ); ?>">
                                        <a href="<?php echo esc_url( $sd_directory_url ); ?>"><?php esc_html_e( 'Tutti i professionisti', 'sdanganelli' ); ?> →</a>
                                    </nav>
                                <?php endif; ?>
                            </aside>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
