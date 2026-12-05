<article id="post-<?php the_ID(); ?>" <?php post_class( 'sd-entry sd-archive-entry' ); ?>>
    <p class="sd-entry-meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></p>
    <?php
    $sd_categories = get_the_category();
    $sd_labels = array();
    foreach ( $sd_categories as $sd_category ) {
        if ( 'diritto' !== $sd_category->slug && in_array( 'diritto', array_map( static function ( $term ) { return $term->slug; }, $sd_categories ), true ) ) { $sd_labels[] = $sd_category->name; }
    }
    if ( taxonomy_exists( 'sd_pub_type' ) ) {
        $sd_types = get_the_terms( get_the_ID(), 'sd_pub_type' );
        if ( $sd_types && ! is_wp_error( $sd_types ) ) { foreach ( $sd_types as $sd_type ) { $sd_labels[] = $sd_type->name; } }
    }
    ?>
    <?php if ( $sd_labels ) : ?><p class="sd-archive-taxonomy"><?php foreach ( $sd_labels as $sd_label ) : ?><span><?php echo esc_html( $sd_label ); ?></span><?php endforeach; ?></p><?php endif; ?>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <div class="sd-entry-summary"><?php the_excerpt(); ?></div>
    <a class="sd-read-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Leggi: %s', 'sdanganelli' ), wp_strip_all_tags( get_the_title() ) ) ); ?>"><?php esc_html_e( 'Leggi la pubblicazione', 'sdanganelli' ); ?> →</a>
</article>
