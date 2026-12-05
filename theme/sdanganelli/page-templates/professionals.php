<?php
/**
 * Template Name: Gli avvocati
 * Template Post Type: page
 */
get_header();
?>
<main id="contenuto" class="sd-main sd-institutional">
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="sd-page-banner"><div class="sd-wrap"><h1><?php the_title(); ?></h1></div></header>
            <div class="sd-wrap sd-page-body">
                <div class="sd-content sd-article"><?php the_content(); wp_link_pages(); ?></div>
                <?php
                $sd_profiles = get_pages( array(
                    'parent' => get_the_ID(),
                    'post_status' => 'publish',
                    'sort_column' => 'menu_order,post_title',
                ) );
                $sd_profiles = array_filter( $sd_profiles, static function ( $page ) {
                    return empty( $page->post_password );
                } );
                ?>
                <?php if ( $sd_profiles && ! post_password_required() ) : ?>
                    <div class="sd-practice-grid sd-profile-grid">
                        <?php foreach ( $sd_profiles as $sd_profile ) : ?>
                            <a class="sd-home-card" href="<?php echo esc_url( get_permalink( $sd_profile ) ); ?>">
                                <?php if ( has_post_thumbnail( $sd_profile ) ) : ?>
                                    <?php echo get_the_post_thumbnail( $sd_profile, 'medium_large', array( 'loading' => 'lazy', 'class' => 'sd-profile-photo' ) ); ?>
                                <?php endif; ?>
                                <strong><?php echo esc_html( get_the_title( $sd_profile ) ); ?></strong>
                                <span><?php esc_html_e( 'Profilo professionale', 'sdanganelli' ); ?> →</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
