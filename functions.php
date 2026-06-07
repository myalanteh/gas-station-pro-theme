<?php
if (!defined('ABSPATH')) { exit; }

define('GSP_THEME_VERSION', '1.0.0');

function gsp_setup() {
    load_theme_textdomain('gas-station-pro', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    register_nav_menus(array('primary' => __('Primary Menu', 'gas-station-pro'), 'footer' => __('Footer Menu', 'gas-station-pro')));
}
add_action('after_setup_theme', 'gsp_setup');

function gsp_assets() {
    wp_enqueue_style('gsp-style', get_stylesheet_uri(), array(), GSP_THEME_VERSION);
    wp_enqueue_script('gsp-main', get_template_directory_uri() . '/assets/js/main.js', array(), GSP_THEME_VERSION, true);
}
add_action('wp_enqueue_scripts', 'gsp_assets');

function gsp_widgets_init() {
    register_sidebar(array('name' => __('Sidebar', 'gas-station-pro'), 'id' => 'sidebar-1', 'description' => __('Main sidebar area', 'gas-station-pro'), 'before_widget' => '<section class="widget">', 'after_widget' => '</section>', 'before_title' => '<h3>', 'after_title' => '</h3>'));
    register_sidebar(array('name' => __('Footer Widgets', 'gas-station-pro'), 'id' => 'footer-1', 'description' => __('Footer widget area', 'gas-station-pro'), 'before_widget' => '<div class="footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h4>', 'after_title' => '</h4>'));
}
add_action('widgets_init', 'gsp_widgets_init');

function gsp_excerpt_length($length) { return 24; }
add_filter('excerpt_length', 'gsp_excerpt_length');
