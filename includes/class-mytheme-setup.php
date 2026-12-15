<?php
/**
 * Theme setup: supports, menus, the editor style, the content width, the
 * widget area and body classes.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MyTheme_Setup' ) ) {

	/**
	 * Theme setup: supports, menus, the editor style, the content width, the
	 */
	class MyTheme_Setup {

		/**
		 * The single instance of the class.
		 *
		 * @var MyTheme_Setup|null
		 */
		protected static $instance = null;

		/**
		 * Creates the single instance, which adds the hooks.
		 *
		 * @return MyTheme_Setup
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
			add_action( 'after_setup_theme', array( $this, 'content_width' ), 0 );
			add_action( 'after_setup_theme', array( $this, 'setup' ) );
			add_action( 'widgets_init', array( $this, 'widgets_init' ) );
			add_filter( 'body_class', array( $this, 'body_classes' ) );
		}

		/**
		 * Registers theme supports, menus and the editor stylesheet.
		 *
		 * Runs on after_setup_theme, before init: some supports (post thumbnails)
		 * must be added that early.
		 *
		 * @return void
		 */
		public function setup() {
			// WordPress prints the <title> tag.
			add_theme_support( 'title-tag' );

			// RSS feed links in <head>.
			add_theme_support( 'automatic-feed-links' );

			// Featured images.
			add_theme_support( 'post-thumbnails' );

			// Valid HTML5 markup for these core outputs.
			add_theme_support(
				'html5',
				array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
			);

			add_theme_support(
				'custom-logo',
				array(
					'height'      => 128,
					'width'       => 384,
					'flex-height' => true,
					'flex-width'  => true,
				)
			);

			// An optional image across the top of every page (Appearance → Customize → Header Image).
			add_theme_support(
				'custom-header',
				array(
					'width'       => 1600,
					'height'      => 400,
					'flex-height' => true,
					'flex-width'  => true,
					'header-text' => false,
				)
			);

			add_theme_support( 'custom-background' );

			// Blocks: core block styles, wide and full alignments, embeds that scale.
			add_theme_support( 'wp-block-styles' );
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			// The editor loads assets/css/editor-style.css on top of theme.json's styles.
			add_theme_support( 'editor-styles' );
			add_editor_style( 'assets/css/editor-style.css' );

			register_nav_menus(
				array(
					'primary' => esc_html__( 'Primary menu', 'wordpress-classic-theme-boilerplate' ),
					'footer'  => esc_html__( 'Footer menu', 'wordpress-classic-theme-boilerplate' ),
				)
			);
		}

		/**
		 * Sets the content width for embeds and images, from theme.json's contentSize.
		 *
		 * @global int $content_width
		 * @return void
		 */
		public function content_width() {
			// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- $content_width is the core global themes are meant to set.
			$GLOBALS['content_width'] = apply_filters( 'mytheme_content_width', 720 );
		}

		/**
		 * Registers the widget area shown in sidebar.php.
		 *
		 * @return void
		 */
		public function widgets_init() {
			register_sidebar(
				array(
					'name'          => esc_html__( 'Sidebar', 'wordpress-classic-theme-boilerplate' ),
					'id'            => 'sidebar-1',
					'description'   => esc_html__( 'Shown next to posts and pages.', 'wordpress-classic-theme-boilerplate' ),
					'before_widget' => '<section id="%1$s" class="widget %2$s">',
					'after_widget'  => '</section>',
					'before_title'  => '<h2 class="widget-title">',
					'after_title'   => '</h2>',
				)
			);
		}

		/**
		 * Adds "has-sidebar" to the body classes when the sidebar has widgets, so the
		 * layout makes room for it only then.
		 *
		 * @param string[] $classes Body classes.
		 * @return string[]
		 */
		public function body_classes( $classes ) {
			if ( is_active_sidebar( 'sidebar-1' ) && ! is_404() ) {
				$classes[] = 'has-sidebar';
			}
			return $classes;
		}
	}

	MyTheme_Setup::init();
}
