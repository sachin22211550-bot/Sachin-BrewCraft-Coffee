<?php
if (!defined('ABSPATH')) { exit; }

define('BREWCRAFT_VERSION', '1.0.0');

require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/schema.php';
require_once get_template_directory() . '/inc/contact.php';

function brewcraft_setup() {
    load_theme_textdomain('brewcraft-coffee', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>80,'width'=>240,'flex-height'=>true,'flex-width'=>true));
    register_nav_menus(array('primary'=>__('Primary Menu','brewcraft-coffee')));
}
add_action('after_setup_theme','brewcraft_setup');

function brewcraft_assets() {
    wp_enqueue_style('brewcraft-style', get_stylesheet_uri(), array(), BREWCRAFT_VERSION);
    wp_enqueue_script('brewcraft-main', get_template_directory_uri() . '/assets/js/main.js', array(), BREWCRAFT_VERSION, true);
}
add_action('wp_enqueue_scripts','brewcraft_assets');

function brewcraft_fallback_menu() {
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home','brewcraft-coffee') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#about')) . '">' . esc_html__('About','brewcraft-coffee') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#products')) . '">' . esc_html__('Products','brewcraft-coffee') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/#contact')) . '">' . esc_html__('Contact','brewcraft-coffee') . '</a></li>';
    echo '</ul>';
}

function brewcraft_customize_register($wp_customize) {
    $wp_customize->add_section('brewcraft_business', array(
        'title'=>__('BrewCraft Business Details','brewcraft-coffee'),
        'priority'=>30
    ));
    $fields = array(
        'phone'=>array('label'=>'Phone','default'=>'+91 98765 43210'),
        'email'=>array('label'=>'Email','default'=>'hello@brewcraftcoffee.test'),
        'address'=>array('label'=>'Address','default'=>'12 Coffee Lane, Pune, Maharashtra 411001, India'),
    );
    foreach ($fields as $key=>$field) {
        $wp_customize->add_setting('brewcraft_'.$key, array(
            'default'=>$field['default'],
            'sanitize_callback'=>'sanitize_text_field',
        ));
        $wp_customize->add_control('brewcraft_'.$key, array(
            'label'=>$field['label'],
            'section'=>'brewcraft_business',
            'type'=>'text',
        ));
    }
}
add_action('customize_register','brewcraft_customize_register');

function brewcraft_business($key) {
    $defaults = array(
        'phone'=>'+91 98765 43210',
        'email'=>'hello@brewcraftcoffee.test',
        'address'=>'12 Coffee Lane, Pune, Maharashtra 411001, India',
    );
    return get_theme_mod('brewcraft_'.$key, $defaults[$key]);
}
