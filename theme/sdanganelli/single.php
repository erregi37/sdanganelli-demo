<?php get_header(); ?>
<main id="contenuto" class="sd-main sd-wrap">
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'sd-article sd-legal-article' ); ?>>
            <?php
            $sd_archive = get_category_by_slug( 'diritto' );
            if ( $sd_archive ) :
                $sd_archive_url = get_category_link( $sd_archive );
                if ( ! is_wp_error( $sd_archive_url ) ) :
            ?>
                <p class="sd-kicker"><a href="<?php echo esc_url( $sd_archive_url ); ?>"><?php esc_html_e( 'Archivio giuridico', 'sdanganelli' ); ?></a></p>
            <?php endif; endif; ?>
            <header class="sd-article-heading">
                <h1><?php the_title(); ?></h1>
                <p class="sd-entry-meta"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time> · <?php the_author_posts_link(); ?></p>
            </header>
            <?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
                <div class="sd-featured"><?php the_post_thumbnail( 'large' ); ?></div>
            <?php endif; ?>
            <div class="sd-content"><?php the_content(); wp_link_pages(); ?></div>
            <?php if ( ! post_password_required() ) : ?>
                <?php
                $sd_tags = get_the_tags();
                if ( $sd_tags ) :
                ?>
                    <nav class="sd-tag-list" aria-label="<?php esc_attr_e( 'Argomenti', 'sdanganelli' ); ?>">
                        <?php foreach ( array_slice( $sd_tags, 0, 6 ) as $sd_tag ) :
                            $sd_tag_url = get_tag_link( $sd_tag->term_id );
                            if ( is_wp_error( $sd_tag_url ) ) { continue; }
                        ?>
                            <a href="<?php echo esc_url( $sd_tag_url ); ?>"><?php echo esc_html( $sd_tag->name ); ?></a>
                        <?php endforeach; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
            <?php the_post_navigation( array( 'in_same_term' => true, 'prev_text' => '<span>' . esc_html__( 'Articolo precedente', 'sdanganelli' ) . '</span><br>%title', 'next_text' => '<span>' . esc_html__( 'Articolo successivo', 'sdanganelli' ) . '</span><br>%title' ) ); ?>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
