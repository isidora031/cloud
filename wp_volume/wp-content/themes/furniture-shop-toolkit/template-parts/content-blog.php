<?php
/*
*
* The file for display blog content for shop kit theme
*
*/
$furniture_shop_toolkit_blog_style = get_theme_mod('furniture_shop_toolkit_blog_style', 'style3');
$furniture_shop_toolkit_blogdate = get_theme_mod('shop_toolkit_blogdate', 1);
$furniture_shop_toolkit_blogauthor = get_theme_mod('shop_toolkit_blogauthor', 1);
$furniture_shop_toolkit_blog_readmore = get_theme_mod('shop_toolkit_blog_readmore', esc_html__('Read More', 'furniture-shop-toolkit'));


if ($furniture_shop_toolkit_blog_style == 'style1') {
	$furniture_shop_toolkit_stclass = 'xskit-list-flex';
} else {
	$furniture_shop_toolkit_stclass = 'xskit-simple-list';
}

if ($furniture_shop_toolkit_blog_style != 'style3') :
?>
	<div class="xskit-blog-list">
		<?php if (has_post_thumbnail()) : ?>
			<div class="<?php echo esc_attr($furniture_shop_toolkit_stclass); ?> hasimg">
				<div class="shop-toolkit-blog-img">
					<?php shop_toolkit_post_thumbnail(); ?>
				</div>
			<?php else : ?>
				<div class="<?php echo esc_attr($furniture_shop_toolkit_stclass); ?> no-img">
				<?php endif; ?>

				<div class="shop-toolkit-blog-text">
					<div class="shop-toolkit-btext">
						<header class="entry-header">
							<?php
							the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');

							if ('post' === get_post_type() && (!empty($furniture_shop_toolkit_blogdate) || !empty($furniture_shop_toolkit_blogauthor))) :
							?>
								<div class="entry-meta">
									<?php
									if ($furniture_shop_toolkit_blogdate) {
										shop_toolkit_posted_on();
									}
									if ($furniture_shop_toolkit_blogauthor) {
										shop_toolkit_posted_by();
									}
									?>
								</div><!-- .entry-meta -->
							<?php endif; ?>
						</header><!-- .entry-header -->
						<div class="entry-content">
							<?php
							the_excerpt();
							?>
						</div><!-- .entry-content -->

					</div>

				</div>
				</div>
			</div>
		<?php else : ?>
			<div class="xskit-single-list classic-style mb-5">
				<header class="entry-header text-center mb-5">
					<?php
					the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');

					if ('post' === get_post_type() && (!empty($furniture_shop_toolkit_blogdate) || !empty($furniture_shop_toolkit_blogauthor))) :
					?>
						<div class="entry-meta">
							<?php
							if ($furniture_shop_toolkit_blogdate) {
								shop_toolkit_posted_on();
							}
							if ($furniture_shop_toolkit_blogauthor) {
								shop_toolkit_posted_by();
							}
							?>
						</div><!-- .entry-meta -->
					<?php endif; ?>
				</header><!-- .entry-header -->

				<?php shop_toolkit_post_thumbnail(); ?>

				<div class="entry-content">
					<?php
					the_excerpt();
					?>
					<a href="<?php the_permalink(); ?>" class="readmore"><?php echo esc_html($furniture_shop_toolkit_blog_readmore); ?></a>
				</div><!-- .entry-content -->


			</div>
		<?php endif; ?>