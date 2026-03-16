<?php
function enqueue_my_child_theme_styles() {
    // Load Parent Theme CSS
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');

    // Load Child Theme CSS from assets folder
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/assets/css/style.css', array('parent-style'));

    // Load Child Theme JS
    wp_enqueue_script('child-js', get_stylesheet_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'enqueue_my_child_theme_styles');