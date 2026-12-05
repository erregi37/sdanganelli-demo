<?php get_header(); ?>
<main id="contenuto" class="sd-main sd-institutional">
    <header class="sd-page-banner">
        <div class="sd-wrap">
            <?php if ( is_category( 'diritto' ) ) : ?>
                <h1><?php esc_html_e( 'Archivio giuridico', 'sdanganelli' ); ?></h1>
                <p class="sd-archive-intro"><?php esc_html_e( 'Consulta le pubblicazioni dello Studio per materia, tipologia e anno.', 'sdanganelli' ); ?></p>
            <?php else : ?>
                <?php the_archive_title( '<h1>', '</h1>' ); ?>
            <?php endif; ?>
        </div>
    </header>
    <div class="sd-wrap sd-page-body">
        <div class="sd-archive-list">
            <?php if ( is_category( 'diritto' ) ) : ?>
                <?php get_template_part( 'template-parts/archive-filters' ); ?>
                <p class="sd-archive-count"><?php global $wp_query; $total = (int) $wp_query->found_posts; echo esc_html( sprintf( _n( '%s pubblicazione trovata', '%s pubblicazioni trovate', $total, 'sdanganelli' ), number_format_i18n( $total ) ) ); ?></p>
            <?php else : ?>
                <?php get_template_part( 'template-parts/editorial-search' ); ?>
            <?php endif; ?>
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/entry-card' ); endwhile; ?>
                <?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Precedente', 'sdanganelli' ), 'next_text' => __( 'Successiva', 'sdanganelli' ) ) ); ?>
            <?php else : ?>
                <p><?php esc_html_e( 'Nessuna pubblicazione trovata.', 'sdanganelli' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
