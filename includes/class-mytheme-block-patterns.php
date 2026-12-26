<?php
/**
 * Block patterns and block styles for the editor.
 *
 * Patterns can also live as files in patterns/ (WordPress registers those
 * itself); this class shows the PHP way and registers a block style.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MyTheme_Block_Patterns' ) ) {

	/**
	 * Block patterns and block styles for the editor.
	 */
	class MyTheme_Block_Patterns {

		/**
		 * The single instance of the class.
		 *
		 * @var MyTheme_Block_Patterns|null
		 */
		protected static $instance = null;

		/**
		 * Creates the single instance, which adds the hooks.
		 *
		 * @return MyTheme_Block_Patterns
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
			add_action( 'init', array( $this, 'register' ) );
		}

		/**
		 * Registers the theme's pattern category, a pattern and a block style.
		 *
		 * @return void
		 */
		public function register() {
			register_block_pattern_category(
				'mytheme',
				array( 'label' => esc_html__( 'WordPress Classic Theme Boilerplate', 'wordpress-classic-theme-boilerplate' ) )
			);

			register_block_pattern(
				'mytheme/call-to-action',
				array(
					'title'       => esc_html__( 'Call to action', 'wordpress-classic-theme-boilerplate' ),
					'description' => esc_html__( 'A heading, a sentence and a button.', 'wordpress-classic-theme-boilerplate' ),
					'categories'  => array( 'mytheme', 'call-to-action' ),
					'content'     => '<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
		<div class="wp-block-group alignwide"><!-- wp:heading -->
		<h2 class="wp-block-heading">' . esc_html__( 'Ready to get started?', 'wordpress-classic-theme-boilerplate' ) . '</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>' . esc_html__( 'Tell your visitors what to do next, in one sentence.', 'wordpress-classic-theme-boilerplate' ) . '</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons"><!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Contact us', 'wordpress-classic-theme-boilerplate' ) . '</a></div>
		<!-- /wp:button --></div>
		<!-- /wp:buttons --></div>
		<!-- /wp:group -->',
				)
			);

			// Styled in assets/css/style.css and assets/css/editor-style.css (.is-style-mytheme-highlight).
			register_block_style(
				'core/quote',
				array(
					'name'  => 'mytheme-highlight',
					'label' => esc_html__( 'Highlight', 'wordpress-classic-theme-boilerplate' ),
				)
			);
		}
	}

	MyTheme_Block_Patterns::init();
}
