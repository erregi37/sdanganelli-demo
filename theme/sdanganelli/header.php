<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sd-skip" href="#contenuto"><?php esc_html_e( 'Vai al contenuto', 'sdanganelli' ); ?></a>
<header class="sd-header">
    <div class="sd-wrap sd-header-inner">
        <?php if ( has_custom_logo() ) : ?>
            <?php the_custom_logo(); ?>
        <?php else : ?>
            <a class="sd-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
                <small><?php esc_html_e( 'Studio legale', 'sdanganelli' ); ?></small>
            </a>
        <?php endif; ?>
        <?php if ( has_nav_menu( 'primary' ) ) : ?>
            <button type="button" class="sd-menu-toggle" aria-controls="sd-primary-navigation" aria-expanded="false" hidden><?php esc_html_e( 'Menu', 'sdanganelli' ); ?></button>
            <nav id="sd-primary-navigation" class="sd-primary-nav" aria-label="<?php esc_attr_e( 'Menu principale', 'sdanganelli' ); ?>">
                <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'sd-menu', 'fallback_cb' => false, 'depth' => 2 ) ); ?>
            </nav>
        <?php endif; ?>
    </div>
</header>
