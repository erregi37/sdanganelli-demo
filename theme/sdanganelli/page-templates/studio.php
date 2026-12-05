<?php
/**
 * Template Name: Lo Studio
 * Template Post Type: page
 */
get_header();
?>
<main id="contenuto" class="sd-main sd-institutional">
    <?php while ( have_posts() ) : the_post();
        $sd_studio_id = get_the_ID();
        $sd_studio_contact = sdanganelli_home_page_url( 'sd_home_contact_page' );
        $sd_studio_practice = sdanganelli_home_page_url( 'sd_home_practice_page' );
        $sd_studio_people = get_page_by_path( 'i-professionisti', OBJECT, 'page' );
        $sd_studio_people_url = $sd_studio_people && 'publish' === $sd_studio_people->post_status && empty( $sd_studio_people->post_password ) ? get_permalink( $sd_studio_people ) : '';
        $sd_studio_protected = post_password_required();
        $sd_studio_excerpt = get_post_field( 'post_excerpt', $sd_studio_id, 'raw' );
        $sd_studio_has_photo = has_post_thumbnail();
        $sd_studio_has_aside = $sd_studio_has_photo || $sd_studio_people_url || $sd_studio_practice;
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="sd-page-banner sd-studio-banner">
                <div class="sd-wrap">
                    <p class="sd-kicker"><?php esc_html_e( 'Identità e metodo', 'sdanganelli' ); ?></p>
                    <h1><?php the_title(); ?></h1>
                    <?php if ( ! $sd_studio_protected && $sd_studio_excerpt ) : ?>
                        <p class="sd-studio-lead"><?php echo esc_html( wp_strip_all_tags( $sd_studio_excerpt ) ); ?></p>
                    <?php endif; ?>
                </div>
            </header>
            <div class="sd-wrap sd-page-body">
                <?php if ( $sd_studio_protected ) : ?>
                    <div class="sd-content sd-article"><?php the_content(); ?></div>
                <?php else : ?>
                    <div class="<?php echo $sd_studio_has_aside ? 'sd-studio-layout' : 'sd-article'; ?>">
                        <div class="sd-studio-copy">
                            <div class="sd-content"><?php the_content(); wp_link_pages(); ?></div>
                            <?php if ( $sd_studio_contact ) : ?>
                                <p class="sd-studio-cta"><a href="<?php echo esc_url( $sd_studio_contact ); ?>"><?php esc_html_e( 'Contatta lo Studio', 'sdanganelli' ); ?></a></p>
                            <?php endif; ?>
                        </div>
                        <?php if ( $sd_studio_has_aside ) : ?>
                            <aside class="sd-studio-aside" aria-label="<?php esc_attr_e( 'Lo Studio e le sue attività', 'sdanganelli' ); ?>">
                                <?php if ( $sd_studio_has_photo ) : ?>
                                    <figure class="sd-studio-photo">
                                        <?php the_post_thumbnail( 'large' ); ?>
                                        <?php $sd_studio_caption = get_the_post_thumbnail_caption(); if ( $sd_studio_caption ) : ?>
                                            <figcaption><?php echo esc_html( $sd_studio_caption ); ?></figcaption>
                                        <?php endif; ?>
                                    </figure>
                                <?php endif; ?>
                                <?php if ( $sd_studio_people_url || $sd_studio_practice ) : ?>
                                    <nav class="sd-studio-links" aria-label="<?php esc_attr_e( 'Scopri lo Studio', 'sdanganelli' ); ?>">
                                        <h2><?php esc_html_e( 'Scopri lo Studio', 'sdanganelli' ); ?></h2>
                                        <ul>
                                            <?php if ( $sd_studio_people_url ) : ?><li><a href="<?php echo esc_url( $sd_studio_people_url ); ?>"><?php esc_html_e( 'Gli avvocati', 'sdanganelli' ); ?> →</a></li><?php endif; ?>
                                            <?php if ( $sd_studio_practice ) : ?><li><a href="<?php echo esc_url( $sd_studio_practice ); ?>"><?php esc_html_e( 'Aree di specializzazione', 'sdanganelli' ); ?> →</a></li><?php endif; ?>
                                        </ul>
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
