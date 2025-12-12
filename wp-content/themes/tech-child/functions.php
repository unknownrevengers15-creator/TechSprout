<?php





//For Css :

function add_footer_styles()

{

	wp_enqueue_style('responsive-style', get_stylesheet_directory_uri() . '/responsive.css');

	wp_enqueue_style('all-style', 'https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css');

	wp_enqueue_style('sharp-thin-style', 'https://site-assets.fontawesome.com/releases/v6.5.1/css/sharp-thin.css');

	wp_enqueue_style('sharp-solid-style', 'https://site-assets.fontawesome.com/releases/v6.5.1/css/sharp-solid.css');

	wp_enqueue_style('sharp-regular-style', 'https://site-assets.fontawesome.com/releases/v6.5.1/css/sharp-regular.css');

	wp_enqueue_style('sharp-light-style', 'https://site-assets.fontawesome.com/releases/v6.5.1/css/sharp-light.css');

	wp_enqueue_style('bootstrap-min-style', get_stylesheet_directory_uri() . '/css/bootstrap.min.css');
};

add_action('get_footer', 'add_footer_styles');





//For Js :

function wp_schools_enqueue_scripts()

{

	wp_enqueue_script('jquery-min', 'https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js', '', false, true);

	wp_enqueue_script('bootstrap-min-js', get_stylesheet_directory_uri() . '/js/bootstrap.min.js', '', false, true);

	wp_enqueue_script('component', get_stylesheet_directory_uri() . '/js/component.js', '', false, true);

	wp_enqueue_script('edit', get_stylesheet_directory_uri() . '/js/edit-js.js', '', false, true);
}

add_action('wp_enqueue_scripts', 'wp_schools_enqueue_scripts', 11);





//For Croping Image :

add_action('after_setup_theme', 'my_custom_image_sizes');

function my_custom_image_sizes()
{



	add_image_size('custom-crop-size', 1146, 616, true);

	add_image_size('custom-size', 342, 380, true);

	add_image_size('blog-custom-size', 256, 268, true);

	add_image_size('career-custom-size', 348, 386, true);
}





function gsdu()

{

	return get_stylesheet_directory_uri();
}


add_filter('nav_menu_css_class', 'special_nav_class', 10, 2);
function special_nav_class($classes, $item)
{
	if (in_array('current-menu-item', $classes)) {
		$classes[] = 'active ';
	}

	return $classes;
}

function register_my_menus()
{
	register_nav_menus(
		array(
			'header-menu' => __('Header Menu'),
			'footer-menu' => __('Footer Menu'),
			'footer-second-menu' => __('Footer Second Menu'),
		)
	);
}
add_action('init', 'register_my_menus');
