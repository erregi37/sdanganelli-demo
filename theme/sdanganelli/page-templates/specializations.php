<?php
/**
 * Template Name: Aree di specializzazione
 * Template Post Type: page
 */
get_header();
?>
<main id="contenuto" class="sd-main sd-institutional">
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="sd-page-banner">
                <div class="sd-wrap">
                    <h1><?php the_title(); ?></h1>
                </div>
            </header>
            <div class="sd-wrap sd-page-body">
                <?php
                $sd_children = get_pages( array(
                    'parent' => get_the_ID(),
                    'post_status' => 'publish',
                    'sort_column' => 'menu_order,post_title',
                ) );
                $sd_children = array_filter( $sd_children, static function ( $page ) {
                    return empty( $page->post_password );
                } );
                ?>
                <?php if ( $sd_children && ! post_password_required() ) : ?>
                    <nav class="sd-practice-grid" aria-label="<?php esc_attr_e( 'Aree di specializzazione', 'sdanganelli' ); ?>">
                        <?php foreach ( $sd_children as $sd_child ) : ?>
                            <a class="sd-home-card sd-practice-card" href="<?php echo esc_url( get_permalink( $sd_child ) ); ?>">
                                <strong><?php echo esc_html( get_the_title( $sd_child ) ); ?></strong>
                                <?php if ( $sd_child->post_excerpt ) : ?>
                                    <span><?php echo esc_html( wp_strip_all_tags( $sd_child->post_excerpt ) ); ?></span>
                                <?php endif; ?>
                                <span class="sd-practice-more"><?php esc_html_e( 'Approfondisci', 'sdanganelli' ); ?> →</span>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                <?php endif; ?>
                <div class="sd-content sd-article">
                    <?php the_content(); wp_link_pages(); ?>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
