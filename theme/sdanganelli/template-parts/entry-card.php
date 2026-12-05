<article id="post-<?php the_ID(); ?>" <?php post_class( 'sd-entry sd-archive-entry' ); ?>>
    <p class="sd-entry-meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></p>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <div class="sd-entry-summary"><?php the_excerpt(); ?></div>
    <a class="sd-read-link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Leggi: %s', 'sdanganelli' ), wp_strip_all_tags( get_the_title() ) ) ); ?>"><?php esc_html_e( 'Leggi la pubblicazione', 'sdanganelli' ); ?> →</a>
</article>
