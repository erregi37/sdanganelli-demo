<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
function sdanganelli_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );
    add_theme_support( 'custom-logo' );
    register_nav_menus( array( 'primary' => __( 'Menu principale', 'sdanganelli' ), 'footer' => __( 'Menu footer', 'sdanganelli' ) ) );
}
add_action( 'after_setup_theme', 'sdanganelli_setup' );

function sdanganelli_enqueue_assets() {
    wp_enqueue_style( 'sdanganelli', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
    wp_enqueue_script( 'sdanganelli-navigation', get_theme_file_uri( '/assets/navigation.js' ), array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'sdanganelli_enqueue_assets' );

/** Return a URL only for a public, published WordPress page selected by the administrator. */
function sdanganelli_home_page_url( $setting ) {
    $id = absint( get_theme_mod( $setting, 0 ) );
    $page = $id ? get_post( $id ) : null;
    if ( ! $page || 'page' !== $page->post_type || 'publish' !== $page->post_status || ! empty( $page->post_password ) ) {
        return '';
    }
    return get_permalink( $page );
}

/** Content and page destinations are editable through the native Customizer. */
function sdanganelli_customize_home( $customize ) {
    $customize->add_section( 'sd_home', array( 'title' => __( 'Homepage istituzionale', 'sdanganelli' ), 'priority' => 35 ) );
    $fields = array(
        'sd_home_heading' => array( 'label' => __( 'Titolo homepage', 'sdanganelli' ), 'default' => 'Competenza giuridica. Visione concreta.', 'type' => 'text', 'sanitize' => 'sanitize_text_field' ),
        'sd_home_intro' => array( 'label' => __( 'Presentazione breve', 'sdanganelli' ), 'default' => 'Assistenza legale per privati e aziende, con particolare attenzione al diritto amministrativo e al diritto del lavoro.', 'type' => 'textarea', 'sanitize' => 'sanitize_textarea_field' ),
    );
    foreach ( $fields as $key => $field ) {
        $customize->add_setting( $key, array( 'default' => $field['default'], 'sanitize_callback' => $field['sanitize'] ) );
        $customize->add_control( $key, array( 'section' => 'sd_home', 'label' => $field['label'], 'type' => $field['type'] ) );
    }
    $pages = array(
        'sd_home_contact_page' => __( 'Pagina contatti e appuntamenti', 'sdanganelli' ),
        'sd_home_practice_page' => __( 'Pagina specializzazioni', 'sdanganelli' ),
        'sd_home_cases_page' => __( 'Pagina sentenze e vittorie', 'sdanganelli' ),
        'sd_home_archive_page' => __( 'Pagina massime e note', 'sdanganelli' ),
    );
    foreach ( $pages as $key => $label ) {
        $customize->add_setting( $key, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
        $customize->add_control( $key, array( 'section' => 'sd_home', 'label' => $label, 'type' => 'dropdown-pages' ) );
    }
}
add_action( 'customize_register', 'sdanganelli_customize_home' );

/** The roster is presentation configuration; existing page content is retained. */
function sdanganelli_customize_roster( $customize ) {
    $customize->add_section( 'sd_roster', array( 'title' => __( 'Professionisti dello Studio', 'sdanganelli' ), 'priority' => 36 ) );
    $customize->add_setting( 'sd_roster_intro', array( 'default' => '', 'sanitize_callback' => 'sanitize_textarea_field' ) );
    $customize->add_control( 'sd_roster_intro', array( 'section' => 'sd_roster', 'type' => 'textarea', 'label' => __( 'Presentazione dei professionisti', 'sdanganelli' ), 'description' => __( 'Quando le schede sono configurate, questo testo sostituisce visivamente il contenuto storico, che resta salvato nella pagina.', 'sdanganelli' ) ) );
    for ( $i = 1; $i <= 4; $i++ ) {
        $base = 'sd_roster_' . $i;
        $customize->add_setting( $base . '_name', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
        $customize->add_control( $base . '_name', array( 'section' => 'sd_roster', 'label' => sprintf( __( 'Professionista %d — nome', 'sdanganelli' ), $i ), 'type' => 'text' ) );
        $customize->add_setting( $base . '_page', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
        $customize->add_control( $base . '_page', array( 'section' => 'sd_roster', 'label' => sprintf( __( 'Professionista %d — pagina curriculum', 'sdanganelli' ), $i ), 'type' => 'dropdown-pages' ) );
        $customize->add_setting( $base . '_photo', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
        $customize->add_control( new WP_Customize_Media_Control( $customize, $base . '_photo', array(
            'section' => 'sd_roster', 'label' => sprintf( __( 'Professionista %d — ritratto ufficiale', 'sdanganelli' ), $i ), 'mime_type' => 'image',
        ) ) );
    }
}
add_action( 'customize_register', 'sdanganelli_customize_roster' );

function sdanganelli_get_roster( $directory_id ) {
    $people = array();
    for ( $i = 1; $i <= 4; $i++ ) {
        $base = 'sd_roster_' . $i;
        $name = trim( (string) get_theme_mod( $base . '_name', '' ) );
        if ( '' === $name ) { continue; }
        $id = absint( get_theme_mod( $base . '_page', 0 ) );
        $url = $id && $id !== (int) $directory_id ? sdanganelli_home_page_url( $base . '_page' ) : '';
        $photo = absint( get_theme_mod( $base . '_photo', 0 ) );
        if ( $photo && ! wp_attachment_is_image( $photo ) ) { $photo = 0; }
        $people[] = array( 'name' => $name, 'url' => $url, 'photo' => $photo );
    }
    return $people;
}
