<?php
/**
 * Customizer
 * 
 * @package WordPress
 * @subpackage furniture-shop-blocks
 * @since furniture-shop-blocks 1.0
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function furniture_shop_blocks_customize_register( $wp_customize ) {
	$wp_customize->add_section( new Furniture_Shop_Blocks_Upsell_Section($wp_customize,'upsell_section',array(
		'title'            => __( 'Furniture Shop Blocks Pro', 'furniture-shop-blocks' ),
		'button_text'      => __( 'Upgrade Pro', 'furniture-shop-blocks' ),
		'url'              => 'https://www.wpradiant.net/products/furniture-shop-wordpress-theme',
		'priority'         => 0,
	)));
}
add_action( 'customize_register', 'furniture_shop_blocks_customize_register' );

/**
 * Enqueue script for custom customize control.
 */
function furniture_shop_blocks_custom_control_scripts() {
	wp_enqueue_script( 'furniture-shop-blocks-custom-controls-js', get_template_directory_uri() . '/assets/js/custom-controls.js', array( 'jquery', 'jquery-ui-core', 'jquery-ui-sortable' ), '1.0', true );
	wp_enqueue_style( 'furniture-shop-blocks-customize-controls', trailingslashit( get_template_directory_uri() ) . '/assets/css/customize-controls.css' );
}
add_action( 'customize_controls_enqueue_scripts', 'furniture_shop_blocks_custom_control_scripts' );