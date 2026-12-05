<?php get_header(); ?>
<main id="contenuto" class="sd-main sd-wrap">
    <h1><?php esc_html_e( 'Pagina non trovata', 'sdanganelli' ); ?></h1>
    <p><?php esc_html_e( 'Il contenuto richiesto non è disponibile. Puoi cercarlo nell’archivio o tornare alla homepage.', 'sdanganelli' ); ?></p>
    <?php get_template_part( 'template-parts/editorial-search' ); ?>
    <p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Torna alla homepage', 'sdanganelli' ); ?></a></p>
</main>
<?php get_footer(); ?>
