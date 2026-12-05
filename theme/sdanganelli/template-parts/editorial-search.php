<?php $sd_legal_category = get_category_by_slug( 'diritto' ); ?>
<form class="sd-editorial-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label for="sd-editorial-search"><?php esc_html_e( 'Cerca nell’archivio giuridico', 'sdanganelli' ); ?></label>
    <div class="sd-search-row">
        <input id="sd-editorial-search" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Parola chiave, titolo o argomento', 'sdanganelli' ); ?>" required>
        <input type="hidden" name="post_type" value="post">
        <?php if ( $sd_legal_category ) : ?><input type="hidden" name="cat" value="<?php echo esc_attr( $sd_legal_category->term_id ); ?>"><?php endif; ?>
        <button type="submit"><?php esc_html_e( 'Cerca', 'sdanganelli' ); ?></button>
    </div>
</form>
