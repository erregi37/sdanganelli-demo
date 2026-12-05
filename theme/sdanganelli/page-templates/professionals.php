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
                <?php
                $sd_people = post_password_required() ? array() : sdanganelli_get_roster( get_the_ID() );
                if ( $sd_people ) :
                    $sd_intro = trim( (string) get_theme_mod( 'sd_roster_intro', '' ) );
                ?>
                    <?php if ( '' !== $sd_intro ) : ?>
                        <div class="sd-roster-intro"><?php echo wpautop( esc_html( $sd_intro ) ); ?></div>
                    <?php endif; ?>
                    <div class="sd-roster">
                        <?php foreach ( $sd_people as $sd_person ) : ?>
                            <section class="sd-person">
                                <?php if ( $sd_person['photo'] ) : ?>
                                    <?php echo wp_get_attachment_image( $sd_person['photo'], 'medium_large', false, array( 'class' => 'sd-person-image' ) ); ?>
                                <?php endif; ?>
                                <div class="sd-person-body">
                                    <p class="sd-person-role"><?php esc_html_e( 'Avvocato', 'sdanganelli' ); ?></p>
                                    <h2><?php echo esc_html( $sd_person['name'] ); ?></h2>
                                    <?php if ( $sd_person['url'] ) : ?>
                                        <a class="sd-person-link" href="<?php echo esc_url( $sd_person['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Curriculum di %s', 'sdanganelli' ), $sd_person['name'] ) ); ?>"><?php esc_html_e( 'Consulta il curriculum', 'sdanganelli' ); ?> →</a>
                                    <?php endif; ?>
                                </div>
                            </section>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <div class="sd-content sd-article"><?php the_content(); wp_link_pages(); ?></div>
                    <?php if ( ! post_password_required() ) :
                        $sd_profiles = get_pages( array( 'parent' => get_the_ID(), 'post_status' => 'publish', 'sort_column' => 'menu_order,post_title' ) );
                        $sd_profiles = array_filter( $sd_profiles, static function ( $page ) { return empty( $page->post_password ); } );
                        if ( $sd_profiles ) : ?>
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
                        <?php endif;
                    endif; ?>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
