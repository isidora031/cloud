<?php
/**
 * side bar template
 *
 * @package Furniture Mart
 */
?>
<?php if ( ! is_active_sidebar( 'furniture-mart-woocommerce-sidebar' ) ) {	return; } ?>
<div class="col-lg-4 col-md-4 pl-lg-4 my-5 order-0">
	<div class="sidebar">
		<?php dynamic_sidebar('furniture-mart-woocommerce-sidebar'); ?>
	</div>
</div>