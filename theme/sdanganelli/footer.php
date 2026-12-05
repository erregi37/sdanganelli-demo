<footer class="sd-footer">
    <div class="sd-wrap sd-footer-inner">
        <p><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
        <?php if ( has_nav_menu( 'footer' ) ) : ?>
            <nav aria-label="<?php esc_attr_e( 'Menu footer', 'sdanganelli' ); ?>">
                <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'sd-menu', 'fallback_cb' => false, 'depth' => 1 ) ); ?>
            </nav>
        <?php else : ?>
            <?php the_privacy_policy_link(); ?>
        <?php endif; ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
