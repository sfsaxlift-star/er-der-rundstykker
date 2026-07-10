<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function erdr_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'er-der-rundstykker' ),
    ) );
}
add_action( 'after_setup_theme', 'erdr_setup' );

function erdr_enqueue_assets() {
    wp_enqueue_style( 'erdr-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'erdr_enqueue_assets' );
