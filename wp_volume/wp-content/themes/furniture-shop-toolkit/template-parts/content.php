<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package furniture shop toolkit 
 */
$furniture_shop_toolkit_blog_style = get_theme_mod('furniture_shop_toolkit_blog_style', 'style3');
if ($furniture_shop_toolkit_blog_style == 'grid' && !is_single()) :
	get_template_part('template-parts/content', 'grid');
else :
?>

	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<?php if (is_single() || is_sticky()) : ?>
			<?php get_template_part('template-parts/content', 'single');
			?>
		<?php else : ?>
			<?php get_template_part('template-parts/content', 'blog'); ?>
		<?php endif; ?>

	</article><!-- #post-<?php the_ID(); ?> -->
<?php endif; ?>