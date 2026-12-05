<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Public, read-only faceted search on the historical diritto category. */
function sdanganelli_archive_terms() {
    static $data = null;
    if ( null !== $data ) { return $data; }
    $root = get_category_by_slug( 'diritto' );
    $data = array( 'root' => $root, 'categories' => array(), 'types' => array() );
    if ( ! $root || is_wp_error( $root ) ) { return $data; }
    $categories = get_terms( array( 'taxonomy' => 'category', 'child_of' => (int) $root->term_id, 'hide_empty' => false, 'orderby' => 'name' ) );
    if ( ! is_wp_error( $categories ) ) {
        foreach ( $categories as $term ) { $data['categories'][ $term->slug ] = $term; }
    }
    if ( taxonomy_exists( 'sd_pub_type' ) ) {
        $types = get_terms( array( 'taxonomy' => 'sd_pub_type', 'hide_empty' => false, 'orderby' => 'name' ) );
        if ( ! is_wp_error( $types ) ) {
            foreach ( $types as $term ) { $data['types'][ $term->slug ] = $term; }
        }
    }
    return $data;
}

function sdanganelli_archive_input( $key ) {
    // Public GET search only; no state change, so no nonce is needed.
    if ( ! isset( $_GET[ $key ] ) || ! is_string( $_GET[ $key ] ) ) { return ''; }
    return sanitize_text_field( wp_unslash( $_GET[ $key ] ) );
}

function sdanganelli_archive_filters() {
    $data = sdanganelli_archive_terms();
    $q = wp_html_excerpt( sdanganelli_archive_input( 'sd_q' ), 160, '' );
    $matter = sdanganelli_archive_input( 'sd_materia' );
    $type = sdanganelli_archive_input( 'sd_tipo' );
    $year = sdanganelli_archive_input( 'sd_anno' );
    $order = sdanganelli_archive_input( 'sd_ordine' );
    $invalid = false;
    foreach ( array( 'sd_q', 'sd_materia', 'sd_tipo', 'sd_anno', 'sd_ordine' ) as $key ) {
        if ( isset( $_GET[ $key ] ) && ! is_string( $_GET[ $key ] ) ) { $invalid = true; }
    }
    if ( '' !== $matter && 'generale' !== $matter && ! isset( $data['categories'][ $matter ] ) ) { $matter = ''; $invalid = true; }
    if ( '' !== $type && ! ( taxonomy_exists( 'sd_pub_type' ) && ( 'non-classificata' === $type || isset( $data['types'][ $type ] ) ) ) ) { $type = ''; $invalid = true; }
    if ( '' !== $year && ( ! preg_match( '/^[0-9]{4}$/D', $year ) || (int) $year < 1000 || (int) $year > 9999 ) ) { $year = ''; $invalid = true; }
    if ( '' !== $order && ! in_array( $order, array( 'recenti', 'meno-recenti' ), true ) ) { $order = ''; $invalid = true; }
    return array( 'q' => $q, 'matter' => $matter, 'type' => $type, 'year' => $year, 'order' => $order ?: 'recenti', 'invalid' => $invalid );
}

function sdanganelli_archive_query( $query ) {
    if ( is_admin() || ! $query->is_main_query() || ! $query->is_category( 'diritto' ) || $query->is_feed() ) { return; }
    $data = sdanganelli_archive_terms();
    if ( ! $data['root'] || is_wp_error( $data['root'] ) ) { return; }
    $filters = sdanganelli_archive_filters();
    $query->set( 'post_type', 'post' );
    $query->set( 'post_status', 'publish' );
    $query->set( 'has_password', false );
    $query->set( 'posts_per_page', 12 );
    $query->set( 'ignore_sticky_posts', true );
    $query->set( 'orderby', array( 'date' => 'meno-recenti' === $filters['order'] ? 'ASC' : 'DESC', 'ID' => 'meno-recenti' === $filters['order'] ? 'ASC' : 'DESC' ) );
    if ( '' !== $filters['q'] ) { $query->set( 's', $filters['q'] ); }
    if ( '' !== $filters['year'] ) {
        $query->set( 'date_query', array( array( 'year' => (int) $filters['year'], 'column' => 'post_date' ) ) );
    }
    $tax = array( 'relation' => 'AND' );
    // The native category query remains in force. Do not replace the historical category.
    $existing = $query->get( 'tax_query' );
    if ( is_array( $existing ) && ! empty( $existing ) ) { $tax[] = $existing; }
    if ( 'generale' === $filters['matter'] && $data['categories'] ) {
        $tax[] = array( 'taxonomy' => 'category', 'field' => 'term_id', 'terms' => array_map( static function ( $term ) { return (int) $term->term_id; }, array_values( $data['categories'] ) ), 'operator' => 'NOT IN', 'include_children' => false );
    } elseif ( isset( $data['categories'][ $filters['matter'] ] ) ) {
        $tax[] = array( 'taxonomy' => 'category', 'field' => 'term_id', 'terms' => array( (int) $data['categories'][ $filters['matter'] ]->term_id ), 'include_children' => true );
    }
    if ( 'non-classificata' === $filters['type'] ) {
        $tax[] = array( 'taxonomy' => 'sd_pub_type', 'operator' => 'NOT EXISTS' );
    } elseif ( isset( $data['types'][ $filters['type'] ] ) ) {
        $tax[] = array( 'taxonomy' => 'sd_pub_type', 'field' => 'term_id', 'terms' => array( (int) $data['types'][ $filters['type'] ]->term_id ), 'include_children' => false );
    }
    if ( count( $tax ) > 1 ) { $query->set( 'tax_query', $tax ); }
}
add_action( 'pre_get_posts', 'sdanganelli_archive_query', 20 );

/** Actual publication years in the historical archive, not judgment dates. */
function sdanganelli_archive_years() {
    global $wpdb;
    $data = sdanganelli_archive_terms();
    if ( ! $data['root'] || is_wp_error( $data['root'] ) ) { return array(); }
    $ids = array( (int) $data['root']->term_id );
    foreach ( $data['categories'] as $term ) { $ids[] = (int) $term->term_id; }
    $in = implode( ',', array_map( 'absint', $ids ) );
    // All interpolated identifiers are trusted WP table names; IN contains integers only.
    $years = $wpdb->get_col( "SELECT DISTINCT YEAR(p.post_date) FROM {$wpdb->posts} p INNER JOIN {$wpdb->term_relationships} r ON r.object_id=p.ID INNER JOIN {$wpdb->term_taxonomy} t ON t.term_taxonomy_id=r.term_taxonomy_id WHERE p.post_type='post' AND p.post_status='publish' AND p.post_password='' AND t.taxonomy='category' AND t.term_id IN ($in) ORDER BY YEAR(p.post_date) DESC" );
    return array_values( array_filter( array_map( 'intval', (array) $years ), static function ( $year ) { return $year >= 1000 && $year <= 9999; } ) );
}

function sdanganelli_archive_category_options( $parent, $categories, $selected, $depth = 0 ) {
    foreach ( $categories as $term ) {
        if ( (int) $term->parent !== (int) $parent ) { continue; }
        printf( '<option value="%s"%s>%s</option>', esc_attr( $term->slug ), selected( $selected, $term->slug, false ), esc_html( str_repeat( '— ', $depth ) . $term->name ) );
        if ( $depth < 20 ) { sdanganelli_archive_category_options( $term->term_id, $categories, $selected, $depth + 1 ); }
    }
}

function sdanganelli_archive_robots( $robots ) {
    if ( is_category( 'diritto' ) ) {
        foreach ( array( 'sd_q', 'sd_materia', 'sd_tipo', 'sd_anno', 'sd_ordine' ) as $key ) {
            if ( isset( $_GET[ $key ] ) ) { $robots['noindex'] = true; break; }
        }
    }
    return $robots;
}
add_filter( 'wp_robots', 'sdanganelli_archive_robots' );
