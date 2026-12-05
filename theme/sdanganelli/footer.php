<?php
$sd_footer_name = get_bloginfo( 'name' );
$sd_footer_legal = trim( (string) get_theme_mod( 'sd_footer_legal_details', '' ) );
$sd_footer_contacts_on = get_theme_mod( 'sd_contacts_enabled', false );
$sd_footer_address = $sd_footer_contacts_on ? trim( (string) get_theme_mod( 'sd_contacts_address_1', '' ) ) : '';
$sd_footer_phone = $sd_footer_contacts_on ? trim( (string) get_theme_mod( 'sd_contacts_phone', '' ) ) : '';
$sd_footer_tel = preg_replace( '/[^0-9+]/', '', $sd_footer_phone );
if ( ! preg_match( '/^\+?[0-9]{6,15}$/D', $sd_footer_tel ) ) { $sd_footer_tel = ''; }
$sd_footer_email = $sd_footer_contacts_on ? sanitize_email( (string) get_theme_mod( 'sd_contacts_email', '' ) ) : '';
$sd_footer_contact_url = sdanganelli_home_page_url( 'sd_home_contact_page' );
$sd_footer_pages = array();
foreach ( array( 'studio-legale-sdanganelli', 'i-professionisti', 'le-attivita' ) as $sd_slug ) {
    $sd_page = get_page_by_path( $sd_slug, OBJECT, 'page' );
    if ( $sd_page && 'publish' === $sd_page->post_status && empty( $sd_page->post_password ) ) {
        $sd_footer_pages[] = $sd_page;
    }
}
$sd_footer_privacy_id = absint( get_option( 'wp_page_for_privacy_policy' ) );
$sd_footer_privacy = $sd_footer_privacy_id ? get_post( $sd_footer_privacy_id ) : null;
$sd_footer_privacy_url = $sd_footer_privacy && 'page' === $sd_footer_privacy->post_type && 'publish' === $sd_footer_privacy->post_status && empty( $sd_footer_privacy->post_password ) ? get_privacy_policy_url() : '';
?>
<footer class="sd-footer">
    <div class="sd-wrap sd-footer-inner">
        <div>
            <p class="sd-footer-brand"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $sd_footer_name ); ?></a></p>
            <p class="sd-footer-subtitle"><?php esc_html_e( 'Studio legale', 'sdanganelli' ); ?></p>
        </div>
        <nav aria-label="<?php esc_attr_e( 'Navigazione del footer', 'sdanganelli' ); ?>">
            <h2><?php esc_html_e( 'Lo Studio', 'sdanganelli' ); ?></h2>
            <?php if ( has_nav_menu( 'footer' ) ) : ?>
                <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'sd-footer-links', 'fallback_cb' => false, 'depth' => 1 ) ); ?>
            <?php else : ?>
                <ul class="sd-footer-links">
                    <?php foreach ( $sd_footer_pages as $sd_page ) : ?>
                        <li><a href="<?php echo esc_url( get_permalink( $sd_page ) ); ?>"><?php echo esc_html( get_the_title( $sd_page ) ); ?></a></li>
                    <?php endforeach; ?>
                    <?php if ( $sd_footer_contact_url ) : ?><li><a href="<?php echo esc_url( $sd_footer_contact_url ); ?>"><?php esc_html_e( 'Contatti', 'sdanganelli' ); ?></a></li><?php endif; ?>
                </ul>
            <?php endif; ?>
        </nav>
        <?php if ( $sd_footer_address || $sd_footer_tel || is_email( $sd_footer_email ) || $sd_footer_contact_url ) : ?>
            <div class="sd-footer-contacts">
                <h2><?php esc_html_e( 'Contatti', 'sdanganelli' ); ?></h2>
                <?php if ( $sd_footer_address ) : ?><address><?php echo esc_html( $sd_footer_address ); ?></address><?php endif; ?>
                <?php if ( $sd_footer_tel ) : ?><a href="<?php echo esc_url( 'tel:' . $sd_footer_tel ); ?>"><?php echo esc_html( $sd_footer_phone ); ?></a><?php endif; ?>
                <?php if ( is_email( $sd_footer_email ) ) : ?><a href="<?php echo esc_url( 'mailto:' . $sd_footer_email ); ?>"><?php echo esc_html( $sd_footer_email ); ?></a><?php endif; ?>
                <?php if ( $sd_footer_contact_url ) : ?><a href="<?php echo esc_url( $sd_footer_contact_url ); ?>"><?php esc_html_e( 'Tutti i recapiti', 'sdanganelli' ); ?> →</a><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="sd-footer-bottom">
        <div class="sd-wrap sd-footer-bottom-inner">
            <p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $sd_footer_name ); ?><?php if ( $sd_footer_legal ) : ?> · <?php echo esc_html( $sd_footer_legal ); ?><?php endif; ?></p>
            <?php if ( $sd_footer_privacy_url ) : ?><a href="<?php echo esc_url( $sd_footer_privacy_url ); ?>"><?php esc_html_e( 'Privacy policy', 'sdanganelli' ); ?></a><?php endif; ?>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
