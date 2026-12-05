<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$sd_mode = isset( $args['mode'] ) && 'wins' === $args['mode'] ? 'wins' : 'notes';
$sd_wins = 'wins' === $sd_mode;
$sd_root = get_category_by_slug( 'diritto' );
$sd_archive_url = $sd_root ? get_category_link( $sd_root ) : '';
if ( is_wp_error( $sd_archive_url ) ) { $sd_archive_url = ''; }
?>
<main id="contenuto" class="sd-main sd-institutional">
    <?php while ( have_posts() ) : the_post(); ?>
        <header class="sd-page-banner">
            <div class="sd-wrap">
                <h1><?php the_title(); ?></h1>
            </div>
        </header>
        <div class="sd-wrap sd-page-body">
            <div class="sd-archive-list sd-collection">
                <?php if ( post_password_required() ) : ?>
                    <div class="sd-content"><?php the_content(); ?></div>
                <?php else :
                    $sd_page_id = get_the_ID();
                    $sd_page_url = get_permalink( $sd_page_id );
                    $sd_page_number = 1;
                    if ( isset( $_GET['sd_elenco'] ) && is_string( $_GET['sd_elenco'] ) && preg_match( '/^[1-9][0-9]{0,3}$/D', wp_unslash( $_GET['sd_elenco'] ) ) ) {
                        $sd_page_number = (int) $_GET['sd_elenco'];
                    }
                    $sd_ready = $sd_root && ! is_wp_error( $sd_root );
                    $sd_tax = array( 'relation' => 'AND' );
                    if ( $sd_ready ) {
                        $sd_tax[] = array( 'taxonomy' => 'category', 'field' => 'term_id', 'terms' => array( (int) $sd_root->term_id ), 'include_children' => true );
                        if ( $sd_wins ) {
                            $sd_term = get_term_by( 'slug', 'vittorie-dello-studio', 'post_tag' );
                            if ( ! $sd_term ) { $sd_ready = false; }
                            else { $sd_tax[] = array( 'taxonomy' => 'post_tag', 'field' => 'term_id', 'terms' => array( (int) $sd_term->term_id ) ); }
                        } else {
                            $sd_type_ids = array();
                            if ( taxonomy_exists( 'sd_pub_type' ) ) {
                                foreach ( array( 'massime', 'note-a-sentenza' ) as $sd_slug ) {
                                    $sd_term = get_term_by( 'slug', $sd_slug, 'sd_pub_type' );
                                    if ( $sd_term ) { $sd_type_ids[] = (int) $sd_term->term_id; }
                                }
                            }
                            if ( ! $sd_type_ids ) { $sd_ready = false; }
                            else { $sd_tax[] = array( 'taxonomy' => 'sd_pub_type', 'field' => 'term_id', 'terms' => $sd_type_ids, 'include_children' => false ); }
                        }
                    }
                    $sd_results = $sd_ready ? new WP_Query( array(
                        'post_type' => 'post', 'post_status' => 'publish', 'has_password' => false,
                        'posts_per_page' => 12, 'paged' => $sd_page_number, 'ignore_sticky_posts' => true,
                        'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ), 'tax_query' => $sd_tax,
                    ) ) : null;
                    ?>
                    <?php if ( trim( (string) get_post_field( 'post_content', $sd_page_id, 'raw' ) ) ) : ?>
                        <div class="sd-content sd-collection-intro"><?php the_content(); wp_link_pages(); ?></div>
                    <?php else : ?>
                        <p class="sd-collection-intro"><?php echo $sd_wins ? esc_html__( 'Una selezione di provvedimenti relativi alle attività professionali dello Studio.', 'sdanganelli' ) : esc_html__( 'Consulta le pubblicazioni classificate come massime giurisprudenziali e note a sentenza.', 'sdanganelli' ); ?></p>
                    <?php endif; ?>
                    <?php if ( $sd_archive_url ) : ?><p class="sd-collection-back"><a href="<?php echo esc_url( $sd_archive_url ); ?>"><?php esc_html_e( 'Consulta tutto l’archivio giuridico', 'sdanganelli' ); ?> →</a></p><?php endif; ?>
                    <?php if ( $sd_results && $sd_results->have_posts() ) : ?>
                        <p class="sd-archive-count"><?php $sd_total = (int) $sd_results->found_posts; echo esc_html( sprintf( _n( '%s pubblicazione', '%s pubblicazioni', $sd_total, 'sdanganelli' ), number_format_i18n( $sd_total ) ) ); ?></p>
                        <?php while ( $sd_results->have_posts() ) : $sd_results->the_post(); get_template_part( 'template-parts/entry-card' ); endwhile; wp_reset_postdata(); ?>
                        <?php if ( $sd_results->max_num_pages > 1 ) : ?>
                            <nav class="sd-collection-pagination" aria-label="<?php esc_attr_e( 'Pagine delle pubblicazioni', 'sdanganelli' ); ?>">
                                <?php if ( $sd_page_number > 1 ) : ?><a href="<?php echo esc_url( 2 === $sd_page_number ? $sd_page_url : add_query_arg( 'sd_elenco', $sd_page_number - 1, $sd_page_url ) ); ?>"><?php esc_html_e( 'Precedente', 'sdanganelli' ); ?></a><?php endif; ?>
                                <span><?php echo esc_html( sprintf( __( 'Pagina %1$d di %2$d', 'sdanganelli' ), $sd_page_number, (int) $sd_results->max_num_pages ) ); ?></span>
                                <?php if ( $sd_page_number < $sd_results->max_num_pages ) : ?><a href="<?php echo esc_url( add_query_arg( 'sd_elenco', $sd_page_number + 1, $sd_page_url ) ); ?>"><?php esc_html_e( 'Successiva', 'sdanganelli' ); ?></a><?php endif; ?>
                            </nav>
                        <?php endif; ?>
                    <?php else : ?>
                        <div class="sd-collection-empty">
                            <?php if ( $sd_page_number > 1 ) : ?>
                                <p><?php esc_html_e( 'Nessuna pubblicazione in questa pagina.', 'sdanganelli' ); ?></p>
                                <a href="<?php echo esc_url( $sd_page_url ); ?>"><?php esc_html_e( 'Torna alla prima pagina', 'sdanganelli' ); ?></a>
                            <?php else : ?>
                                <p><?php esc_html_e( 'Non sono ancora disponibili pubblicazioni in questa sezione.', 'sdanganelli' ); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</main>
