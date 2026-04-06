<?php

function add_scripts()
{
	if (!is_admin())
		wp_enqueue_style('style', get_stylesheet_directory_uri() . '/style.css', array(), '');
	wp_enqueue_script('script-js', get_stylesheet_directory_uri() . '/js/script.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'add_scripts');

function style_setup()
{
	add_theme_support('custom-logo', array(
		'height' => 100,
		'width' => 400,
		'flex-height' => true,
		'flex-width' => true,
		'header-text' => array('site-title', 'site-description'),
	));
}
add_action('after_setup_theme', 'style_setup');
function style_the_custom_logo()
{
	if (function_exists('the_custom_logo')) {
		the_custom_logo();
	}
}

add_theme_support('post-thumbnails');

register_nav_menus(array(
	'main_menu' => 'Main menu'
));

register_sidebar(array(
	'name' => __('Header-right (cart position)', 'styleme'),
	'description' => __('Add content', 'styleme'),
	'id' => 'hright',
	'before_widget' => '<aside class="widget">',
	'after_widget' => '</aside>',
	'before_title' => '<div class="widget-title">',
	'after_title' => '</div>',
));


register_sidebar(array(
	'name' => __('Footer Wdget 1', 'styleme'),
	'description' => __('Add content', 'styleme'),
	'id' => 'footer-1',
	'before_widget' => '<aside class="widget">',
	'after_widget' => '</aside>',
	'before_title' => '<h3 class="widget-title">',
	'after_title' => '</h3>',
));

register_sidebar(array(
	'name' => __('Footer Wdget 2', 'styleme'),
	'description' => __('Add content', 'styleme'),
	'id' => 'footer-2',
	'before_widget' => '<aside class="widget">',
	'after_widget' => '</aside>',
	'before_title' => '<h3 class="widget-title">',
	'after_title' => '</h3>',
));

register_sidebar(array(
	'name' => __('Footer Wdget 3', 'styleme'),
	'description' => __('Add content', 'styleme'),
	'id' => 'footer-3',
	'before_widget' => '<aside class="widget">',
	'after_widget' => '</aside>',
	'before_title' => '<h3 class="widget-title">',
	'after_title' => '</h3>',
));




































?>