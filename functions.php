<?php

function vsp_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    // Elementor Support
    add_theme_support('elementor');
    add_theme_support('elementor-pro');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'vsp-tmt'),
    ));
}
add_action('after_setup_theme', 'vsp_theme_setup');


function vsp_enqueue_styles() {
    wp_enqueue_style('vsp-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'vsp_enqueue_styles');


/* ===============================
   REMOVE DEFAULT CONTENT WIDTH
   So Elementor can use full width
================================= */
function vsp_content_width() {
    $GLOBALS['content_width'] = apply_filters('vsp_content_width', 1200);
}
add_action('after_setup_theme', 'vsp_content_width', 0);


/* ===============================
   ADD BODY CLASS FOR ELEMENTOR
================================= */
function vsp_add_body_classes($classes) {
    $classes[] = 'vsp-theme';
    return $classes;
}
add_filter('body_class', 'vsp_add_body_classes');

?>
