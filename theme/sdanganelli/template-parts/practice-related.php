<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Match the existing institutional page slugs, never titles or guessed keywords.
$sd_practice_page = get_post( get_the_ID() );
if ( ! $sd_practice_page || 'page' !== $sd_practice_page->post_type || ! empty( $sd_practice_page->post_password ) ) { return; }
$sd_practice_parent = get_post( $sd_practice_page->post_parent );
if ( ! $sd_practice_parent || 'page' !== $sd_practice_parent->post_type || 'le-attivita' !== $sd_practice_parent->post_name ) { return; }
$sd_practice_map = array(
    'diritto-amministrativo' => 'diritto-amministrativo',
    'appalti-pubblici' => 'appalti-pubblici',
    'urbanistica-edilizia' => 'urbanistica-edilizia',
    'concorsi-pubblici' => 'concorsi-pubblici',
    'pubblico-impiego' => 'pubblico-impiego',
    'diritto-del-lavoro' => 'diritto-del-lavoro',
    'contenzioso-lavoro' => 'diritto-del-lavoro',
    'ricorsi-tar-consiglio-stato' => 'giustizia-amministrativa',
);
$sd_matter_slug = $sd_practice_map[ $sd_practice_page->post_name ] ?? '';
if ( ! $sd_matter_slug ) { return; }
$sd_root = get_category_by_slug( 'diritto' );
$sd_matter = get_category_by_slug( $sd_matter_slug );
if ( ! $sd_root || is_wp_error( $sd_root ) || ! $sd_matter || is_wp_error( $sd_matter ) || ! in_array( (int) $sd_root->term_id, get_ancestors( (int) $sd_matter->term_id, 'category' ), true ) ) { return; }
$sd_archive_url = get_category_link( $sd_root );
if ( is_wp_error( $sd_archive_url ) || ! $sd_archive_url ) { return; }
$sd_filtered_url = add_query_arg( 'sd_materia', $sd_matter->slug, $sd_archive_url );

// Use precisely the same descendant-category scope as the archive's matter filter.
// No global post mutation, no total-count query, no extra plugin.
$sd_related = new WP_Query( array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'has_password' => false,
    'posts_per_page' => 3,
    'ignore_sticky_posts' => true,
    'no_found_rows' => true,
    'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ),
    'tax_query' => array(
        'relation' => 'AND',
        array( 'taxonomy' => 'category', 'field' => 'term_id', 'terms' => array( (int) $sd_root->term_id ), 'include_children' => true ),
        array( 'taxonomy' => 'category', 'field' => 'term_id', 'terms' => array( (int) $sd_matter->term_id ), 'include_children' => true ),
    ),
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
) );
if ( ! $sd_related->posts ) { return; }
?>
<section class="sd-practice-related" aria-labelledby="sd-practice-related-heading">
    <h2 id="sd-practice-related-heading"><?php esc_html_e( 'Pubblicazioni correlate', 'sdanganelli' ); ?></h2>
    <p class="sd-related-intro"><?php echo esc_html( sprintf( __( 'Dall’archivio giuridico: %s.', 'sdanganelli' ), $sd_matter->name ) ); ?></p>
    <ul class="sd-related-list">
        <?php foreach ( $sd_related->posts as $sd_related_post ) : ?>
            <li>
                <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $sd_related_post ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y', $sd_related_post ) ); ?></time>
                <h3><a href="<?php echo esc_url( get_permalink( $sd_related_post ) ); ?>"><?php echo esc_html( get_the_title( $sd_related_post ) ?: __( 'Pubblicazione senza titolo', 'sdanganelli' ) ); ?></a></h3>
            </li>
        <?php endforeach; ?>
    </ul>
    <a class="sd-related-all" href="<?php echo esc_url( $sd_filtered_url ); ?>"><?php echo esc_html( sprintf( __( 'Tutte le pubblicazioni: %s', 'sdanganelli' ), $sd_matter->name ) ); ?> →</a>
</section>
