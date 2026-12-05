<?php
/**
 * Template Name: Contatti e appuntamenti
 * Template Post Type: page
 */
get_header();
?>
<main id="contenuto" class="sd-main sd-institutional">
    <?php while ( have_posts() ) : the_post();
        $sd_intro = trim( (string) get_theme_mod( 'sd_contacts_intro', '' ) );
        $sd_addresses = array(
            trim( (string) get_theme_mod( 'sd_contacts_address_1', '' ) ),
            trim( (string) get_theme_mod( 'sd_contacts_address_2', '' ) ),
        );
        $sd_phone = trim( (string) get_theme_mod( 'sd_contacts_phone', '' ) );
        $sd_tel = preg_replace( '/[^0-9+]/', '', $sd_phone );
        if ( ! preg_match( '/^\+?[0-9]{6,15}$/D', $sd_tel ) ) { $sd_tel = ''; }
        $sd_emails = array();
        foreach ( array( 'email' => __( 'Email', 'sdanganelli' ), 'email_2' => __( 'Email aggiuntiva', 'sdanganelli' ), 'pec' => __( 'PEC', 'sdanganelli' ) ) as $sd_key => $sd_label ) {
            $sd_email = sanitize_email( (string) get_theme_mod( 'sd_contacts_' . $sd_key, '' ) );
            if ( is_email( $sd_email ) ) { $sd_emails[ $sd_key ] = array( 'label' => $sd_label, 'email' => $sd_email ); }
        }
        $sd_directions = get_page_by_path( 'come-raggiungerci', OBJECT, 'page' );
        $sd_directions_url = $sd_directions && 'publish' === $sd_directions->post_status && empty( $sd_directions->post_password ) && (int) $sd_directions->ID !== get_the_ID() ? get_permalink( $sd_directions ) : '';
        $sd_ready = ! post_password_required() && get_theme_mod( 'sd_contacts_enabled', false ) && ( $sd_tel || $sd_emails );
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="sd-page-banner"><div class="sd-wrap">
                <h1><?php the_title(); ?></h1>
                <?php if ( $sd_ready && $sd_intro ) : ?><p class="sd-studio-lead"><?php echo esc_html( $sd_intro ); ?></p><?php endif; ?>
            </div></header>
            <div class="sd-wrap sd-page-body">
                <?php if ( ! $sd_ready ) : ?>
                    <div class="sd-content sd-article"><?php the_content(); wp_link_pages(); ?></div>
                <?php else : ?>
                    <div class="sd-contact-layout">
                        <div class="sd-contact-stack">
                            <?php foreach ( $sd_addresses as $sd_i => $sd_address ) : ?>
                                <?php if ( '' !== $sd_address ) : ?>
                                    <section class="sd-contact-card">
                                        <h2><?php echo 0 === $sd_i ? esc_html__( 'Sede principale', 'sdanganelli' ) : esc_html__( 'Seconda sede', 'sdanganelli' ); ?></h2>
                                        <address><?php echo esc_html( $sd_address ); ?></address>
                                        <?php if ( 0 === $sd_i && $sd_directions_url ) : ?>
                                            <p><a href="<?php echo esc_url( $sd_directions_url ); ?>"><?php esc_html_e( 'Come raggiungerci', 'sdanganelli' ); ?> →</a></p>
                                        <?php endif; ?>
                                    </section>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <figure class="sd-contact-photo">
                                    <?php the_post_thumbnail( 'large' ); ?>
                                    <?php $sd_caption = get_the_post_thumbnail_caption(); if ( $sd_caption ) : ?><figcaption><?php echo esc_html( $sd_caption ); ?></figcaption><?php endif; ?>
                                </figure>
                            <?php endif; ?>
                        </div>
                        <div class="sd-contact-stack">
                            <section class="sd-contact-card">
                                <h2><?php esc_html_e( 'Recapiti', 'sdanganelli' ); ?></h2>
                                <dl>
                                    <?php if ( $sd_tel ) : ?><dt><?php esc_html_e( 'Telefono', 'sdanganelli' ); ?></dt><dd><a href="<?php echo esc_url( 'tel:' . $sd_tel ); ?>"><?php echo esc_html( $sd_phone ); ?></a></dd><?php endif; ?>
                                    <?php foreach ( $sd_emails as $sd_entry ) : ?><dt><?php echo esc_html( $sd_entry['label'] ); ?></dt><dd><a href="<?php echo esc_url( 'mailto:' . $sd_entry['email'] ); ?>"><?php echo esc_html( $sd_entry['email'] ); ?></a></dd><?php endforeach; ?>
                                </dl>
                                <?php if ( $sd_tel || isset( $sd_emails['email'] ) ) : ?><div class="sd-contact-actions">
                                    <?php if ( $sd_tel ) : ?><a href="<?php echo esc_url( 'tel:' . $sd_tel ); ?>"><?php esc_html_e( 'Chiama lo Studio', 'sdanganelli' ); ?></a><?php endif; ?>
                                    <?php if ( isset( $sd_emails['email'] ) ) : ?><a href="<?php echo esc_url( 'mailto:' . $sd_emails['email']['email'] ); ?>"><?php esc_html_e( 'Scrivi allo Studio', 'sdanganelli' ); ?></a><?php endif; ?>
                                </div><?php endif; ?>
                            </section>
                            <section class="sd-contact-card sd-contact-note">
                                <h2><?php esc_html_e( 'Richiedi un appuntamento', 'sdanganelli' ); ?></h2>
                                <p><?php esc_html_e( 'Utilizza i recapiti dello Studio per concordare un colloquio. Nel primo messaggio evita di inviare documenti o informazioni riservate.', 'sdanganelli' ); ?></p>
                            </section>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
