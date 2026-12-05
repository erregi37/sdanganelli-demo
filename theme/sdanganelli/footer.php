<footer class="sd-footer">
    <div class="sd-wrap">
        <p><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
        <?php if ( has_nav_menu( 'footer' ) ) : ?>
            <nav aria-label="<?php esc_attr_e( 'Menu footer', 'sdanganelli' ); ?>">
                <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'sd-menu', 'fallback_cb' => false ) ); ?>
            </nav>
        <?php endif; ?>
        <?php the_privacy_policy_link(); ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
