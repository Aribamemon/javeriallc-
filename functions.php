<?php

function javeriasllc_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'javeriasllc_theme_setup');


function javeriasllc_scripts() {

    // Main Style
    wp_enqueue_style('main-style', get_stylesheet_uri());

    // Swiper CSS
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css');

    // Font Awesome
    wp_enqueue_style('fa-css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');

    // Swiper JS
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js', array(), null, true);

    // Custom JS
    wp_enqueue_script('main-js', get_template_directory_uri() . '/js/main.js', array(), null, true);

}
add_action('wp_enqueue_scripts', 'javeriasllc_scripts');

?>
