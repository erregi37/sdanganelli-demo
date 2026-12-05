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
