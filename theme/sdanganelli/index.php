<?php get_header(); ?>
<main id="contenuto" class="sd-main sd-wrap">
    <?php if ( ! is_singular() ) : ?>
        <?php if ( is_archive() ) : ?>
            <?php the_archive_title( '<h1>', '</h1>' ); ?>
        <?php elseif ( is_search() ) : ?>
            <h1><?php esc_html_e( 'Risultati di ricerca', 'sdanganelli' ); ?></h1>
        <?php else : ?>
            <h1><?php esc_html_e( 'Pubblicazioni', 'sdanganelli' ); ?></h1>
        <?php endif; ?>
        <?php get_search_form(); ?>
    <?php endif; ?>
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( is_singular() ? 'sd-article' : 'sd-entry' ); ?>>
                <?php if ( is_singular() ) : ?>
                    <h1><?php the_title(); ?></h1>
                    <?php if ( 'post' === get_post_type() ) : ?>
                        <p><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time> · <?php the_author_posts_link(); ?></p>
                    <?php endif; ?>
                    <div class="sd-content"><?php the_content(); wp_link_pages(); ?></div>
                <?php else : ?>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
        <?php if ( ! is_singular() ) { the_posts_pagination(); } ?>
    <?php else : ?>
        <?php if ( is_404() ) : ?>
            <h1><?php esc_html_e( 'Pagina non trovata', 'sdanganelli' ); ?></h1>
            <?php get_search_form(); ?>
        <?php else : ?>
            <p><?php esc_html_e( 'Nessun contenuto trovato.', 'sdanganelli' ); ?></p>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
