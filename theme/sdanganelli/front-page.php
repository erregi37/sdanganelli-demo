<?php
get_header();
$contact = sdanganelli_home_page_url( 'sd_home_contact_page' );
$practice = sdanganelli_home_page_url( 'sd_home_practice_page' );
$cases = sdanganelli_home_page_url( 'sd_home_cases_page' );
$archive = sdanganelli_home_page_url( 'sd_home_archive_page' );
$massime = $archive;
$archive = '';
$sd_archive_term = get_category_by_slug( 'diritto' );
if ( $sd_archive_term ) {
    $sd_category_url = get_category_link( $sd_archive_term );
    if ( ! is_wp_error( $sd_category_url ) ) { $archive = $sd_category_url; }
}
?>
<main id="contenuto" class="sd-home">
    <section class="sd-hero" aria-labelledby="sd-home-title">
        <div class="sd-wrap sd-hero-inner">
            <div>
                <p class="sd-kicker"><?php esc_html_e( 'Sdanganelli & Associati · Studio legale', 'sdanganelli' ); ?></p>
                <h1 id="sd-home-title"><?php echo esc_html( get_theme_mod( 'sd_home_heading', 'Competenza giuridica. Visione concreta.' ) ); ?></h1>
                <p class="sd-hero-copy"><?php echo esc_html( get_theme_mod( 'sd_home_intro', 'Assistenza legale per privati e aziende, con particolare attenzione al diritto amministrativo e al diritto del lavoro.' ) ); ?></p>
                <?php if ( $contact || $practice ) : ?>
                    <div class="sd-actions">
                        <?php if ( $contact ) : ?><a class="sd-button" href="<?php echo esc_url( $contact ); ?>"><?php esc_html_e( 'Richiedi un appuntamento', 'sdanganelli' ); ?></a><?php endif; ?>
                        <?php if ( $practice ) : ?><a class="sd-button sd-button-secondary" href="<?php echo esc_url( $practice ); ?>"><?php esc_html_e( 'Le specializzazioni', 'sdanganelli' ); ?></a><?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="sd-hero-mark" aria-hidden="true">§</div>
        </div>
    </section>
    <?php if ( $cases || $archive || $massime ) : ?>
        <nav class="sd-wrap sd-home-links" aria-label="<?php esc_attr_e( 'Consulta le pubblicazioni', 'sdanganelli' ); ?>">
            <div class="sd-home-grid">
                <?php if ( $cases ) : ?><a class="sd-home-card" href="<?php echo esc_url( $cases ); ?>"><strong><?php esc_html_e( 'Sentenze e vittorie dello Studio', 'sdanganelli' ); ?></strong><span><?php esc_html_e( 'Consulta i casi dello Studio', 'sdanganelli' ); ?> →</span></a><?php endif; ?>
                <?php if ( $archive ) : ?><a class="sd-home-card" href="<?php echo esc_url( $archive ); ?>"><strong><?php esc_html_e( 'Archivio giuridico', 'sdanganelli' ); ?></strong><span><?php esc_html_e( 'Consulta l’archivio giuridico', 'sdanganelli' ); ?> →</span></a><?php endif; ?>
                <?php if ( $massime ) : ?><a class="sd-home-card" href="<?php echo esc_url( $massime ); ?>"><strong><?php esc_html_e( 'Massime e note a sentenza', 'sdanganelli' ); ?></strong><span><?php esc_html_e( 'Consulta i contributi giurisprudenziali selezionati per tipologia', 'sdanganelli' ); ?> →</span></a><?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
