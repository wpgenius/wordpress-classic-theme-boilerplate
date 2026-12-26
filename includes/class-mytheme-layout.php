<?php
/**
 * Site header and footer: prints template-parts/header/site-header.php on
 * mytheme_header and template-parts/footer/site-footer.php on mytheme_footer.
 * Remove either with remove_action() to replace it.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MyTheme_Layout' ) ) {

	/**
	 * Site header and footer: prints template-parts/header/site-header.php on
	 */
	class MyTheme_Layout {

		/**
		 * The single instance of the class.
		 *
		 * @var MyTheme_Layout|null
		 */
		protected static $instance = null;

		/**
		 * Creates the single instance, which adds the hooks.
		 *
		 * @return MyTheme_Layout
		 */
		public static function init() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Adds the hooks.
		 */
		private function __construct() {
			add_action( 'mytheme_header', array( $this, 'site_header' ) );
			add_action( 'mytheme_footer', array( $this, 'site_footer' ) );
		}

		/**
		 * Prints the site header.
		 *
		 * @return void
		 */
		public function site_header() {
			get_template_part( 'template-parts/header/site-header' );
		}

		/**
		 * Prints the site footer.
		 *
		 * @return void
		 */
		public function site_footer() {
			get_template_part( 'template-parts/footer/site-footer' );
		}
	}

	MyTheme_Layout::init();
}
