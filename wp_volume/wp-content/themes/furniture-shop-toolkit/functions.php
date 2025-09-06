<?php
/*This file is part of shop kit child theme.

All functions of this file will be loaded before of parent theme functions.
Learn more at https://codex.wordpress.org/Child_Themes.

Note: this function loads the parent stylesheet before, then child theme stylesheet
(leave it in place unless you know what you are doing.)
*/

$furniture_shop_toolkit_theme = wp_get_theme();
$furniture_shop_toolkit_version = $furniture_shop_toolkit_theme->get('Version');
if (!defined('FURNITURE_SHOP_TOOLKIT_VERSION')) {
	// Replace the version number of the theme on each release.
	define('FURNITURE_SHOP_TOOLKIT_VERSION', $furniture_shop_toolkit_version);
}



function furniture_shop_toolkit_fonts_url()
{
	$fonts_url = '';

	$font_families = array();

	$font_families[] = 'Roboto:400,500,600,700';
	$font_families[] = 'Noto Serif:400,500,500i,700,700i';

	$query_args = array(
		'family' => urlencode(implode('|', $font_families)),
		'subset' => urlencode('latin,latin-ext'),
	);

	$fonts_url = add_query_arg($query_args, 'https://fonts.googleapis.com/css');


	return esc_url_raw($fonts_url);
}


function furniture_shop_toolkit_enqueue_child_styles()
{
	wp_enqueue_style('furniture-shop-toolkit-google-font', furniture_shop_toolkit_fonts_url(), array(), null);
	wp_enqueue_style('wp-block-library');
	wp_enqueue_style('furniture-shop-toolkit-parent-style', get_template_directory_uri() . '/style.css', array('shop-toolkit-main', 'bootstrap', 'shop-toolkit-google-font', 'shop-toolkit-default', 'wp-block-library', 'shop-toolkit-woocommerce-style'), '', 'all');

	wp_enqueue_script('masonry');
}
add_action('wp_enqueue_scripts', 'furniture_shop_toolkit_enqueue_child_styles');



function furniture_shop_toolkit_excerpt_more($more)
{
	if (is_admin()) {
		return $more;
	}
	return '';
}
add_filter('excerpt_more', 'furniture_shop_toolkit_excerpt_more', 9999);


function furniture_shop_toolkit_posts_author_meta()
{

	$author_avatar = get_avatar(get_the_author_meta('user_email'), 30);
	$author_name = get_the_author();
	$post_date = get_the_date();

	$allowed_tags = array(
		'img' => array(
			'src' => true,
			'alt' => true,
			'class' => true,
			'width' => true,
			'height' => true,
		),
	);
?>

	<div class="bslite-ameta">
		<div class="ameta-img">
			<?php echo wp_kses($author_avatar, $allowed_tags); ?>
		</div>
		<div class="ameta-name-date">
			<span><?php echo esc_html($author_name); ?></span>
			<span><?php echo esc_html($post_date); ?></span>
		</div>

	</div>
<?php
}
