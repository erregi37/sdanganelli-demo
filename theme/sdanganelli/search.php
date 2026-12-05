<?php get_header(); ?>
<main id="contenuto" class="sd-main sd-institutional">
    <header class="sd-page-banner"><div class="sd-wrap">
        <h1><?php esc_html_e( 'Risultati di ricerca', 'sdanganelli' ); ?></h1>
        <p class="sd-archive-intro"><?php echo esc_html( get_search_query( false ) ); ?></p>
    </div></header>
    <div class="sd-wrap sd-page-body"><div class="sd-archive-list">
        <?php get_template_part( 'template-parts/editorial-search' ); ?>
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/entry-card' ); endwhile; ?>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <p><?php esc_html_e( 'Nessun risultato. Prova con un’altra parola chiave.', 'sdanganelli' ); ?></p>
        <?php endif; ?>
    </div></div>
</main>
<?php get_footer(); ?>
