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
}
add_action( 'wp_enqueue_scripts', 'sdanganelli_enqueue_assets' );
