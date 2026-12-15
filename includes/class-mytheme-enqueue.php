<?php
/**
 * Scripts and styles: everything the theme enqueues on the front end.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MyTheme_Enqueue' ) ) {

	/**
	 * Scripts and styles: everything the theme enqueues on the front end.
	 */
	class MyTheme_Enqueue {

		/**
		 * The single instance of the class.
		 *
		 * @var MyTheme_Enqueue|null
		 */
		protected static $instance = null;

		/**
		 * Creates the single instance, which adds the hooks.
		 *
		 * @return MyTheme_Enqueue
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
			add_action( 'wp_enqueue_scripts', array( $this, 'scripts' ) );
		}

		/**
		 * Enqueues the stylesheet, the menu script and the comment reply script.
		 *
		 * @return void
		 */
		public function scripts() {
			wp_enqueue_style( 'mytheme-style', get_template_directory_uri() . '/assets/css/style.css', array(), MYTHEME_VERSION );

			wp_enqueue_script(
				'mytheme-navigation',
				get_template_directory_uri() . '/assets/js/navigation.js',
				array(),
				MYTHEME_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);

			if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
				wp_enqueue_script( 'comment-reply' );
			}
		}
	}

	MyTheme_Enqueue::init();
}
