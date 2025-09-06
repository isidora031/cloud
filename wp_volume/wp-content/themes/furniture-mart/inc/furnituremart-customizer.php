<?php
/**
 * Furniture Mart Theme Customizer.
 *
 * @package Furniture Mart
 */

 if ( ! class_exists( 'furnituremart_Customizer' ) ) {

	/**
	 * Customizer Loader
	 *
	 * @since 1.0.0
	 */
	class furnituremart_Customizer {

		/**
		 * Instance
		 *
		 * @access private
		 * @var object
		 */
		private static $instance;

		/**
		 * Initiator
		 */
		public static function get_instance() {
			if ( ! isset( self::$instance ) ) {
				self::$instance = new self;
			}
			return self::$instance;
		}

		/**
		 * Constructor
		 */
		public function __construct() {
			/**
			 * Customizer
			 */
			add_action( 'customize_preview_init',                  array( $this, 'furnituremart_customize_preview_js' ) );
			add_action( 'customize_controls_enqueue_scripts', 	   array( $this, 'furnituremart_customizer_script' ) );
			add_action( 'customize_register',                      array( $this, 'furnituremart_customizer_register' ) );
			add_action( 'after_setup_theme',                       array( $this, 'furnituremart_customizer_settings' ) );
		}
		
		/**
		 * Add postMessage support for site title and description for the Theme Customizer.
		 *
		 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
		 */
		function furnituremart_customizer_register( $wp_customize ) {
			
			$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
			$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
			$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
			$wp_customize->get_setting( 'background_color' )->transport = 'postMessage';
			$wp_customize->get_setting('custom_logo')->transport = 'refresh';			
			
			/**
			 * Helper files
			 */
			require FURNITURE_MART_PARENT_INC_DIR . '/customizer/sanitization.php';
		}


	
		
		/**
		 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
		 */
		function furnituremart_customize_preview_js() {
			wp_enqueue_script( 'furnituremart-customizer', FURNITURE_MART_PARENT_INC_URI . '/customizer/assets/js/customizer-preview.js', array( 'customize-preview' ), '20151215', true );
		}
		
		
		function furnituremart_customizer_script() {
			 wp_enqueue_script( 'furnituremart-customizer-section', FURNITURE_MART_PARENT_INC_URI .'/customizer/assets/js/customizer-section.js', array("jquery"),'', true  );	
		}

		// Include customizer customizer settings.
			
		function furnituremart_customizer_settings() {	
			   require FURNITURE_MART_PARENT_INC_DIR . '/customizer/customizer-options/furnituremart-header.php';
			   require FURNITURE_MART_PARENT_INC_DIR . '/customizer/customizer-options/furnituremart-frontpage.php';
			   require FURNITURE_MART_PARENT_INC_DIR . '/customizer/customizer-options/furnituremart-footer.php';
			   require FURNITURE_MART_PARENT_INC_DIR . '/customizer/customizer-pro/class-customize.php';
		}

	}
}// End if().

/**
 *  Kicking this off by calling 'get_instance()' method
 */
furnituremart_Customizer::get_instance();