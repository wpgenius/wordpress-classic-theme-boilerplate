<?php
/**
 * The posts in <main>: the title above a list, the loop, and the pagination.
 * Used by index.php, single.php, page.php, archive.php and search.php.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MyTheme_Loop' ) ) {

	/**
	 * The posts in <main>: the title above a list, the loop, and the pagination.
	 */
	class MyTheme_Loop {

		/**
		 * The single instance of the class.
		 *
		 * @var MyTheme_Loop|null
		 */
		protected static $instance = null;

		/**
		 * Creates the single instance, which adds the hooks.
		 *
		 * @return MyTheme_Loop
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
			add_action( 'mytheme_primary_content_top', array( $this, 'page_header' ) );
			add_action( 'mytheme_content_loop', array( $this, 'loop' ) );
			add_action( 'mytheme_pagination', array( $this, 'pagination' ) );
		}

		/**
		 * Prints the title above a list of posts (template-parts/page-header.php).
		 *
		 * @return void
		 */
		public function page_header() {
			get_template_part( 'template-parts/page-header' );
		}

		/**
		 * Prints each post with its template part from template-parts/, or
		 * content-none.php when nothing was found. A single post adds links to
		 * the previous and next post; posts and pages add their comments.
		 *
		 * @return void
		 */
		public function loop() {
			if ( ! have_posts() ) {
				get_template_part( 'template-parts/content', 'none' );
				return;
			}

			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content', $this->content_slug() );

				if ( ! is_singular() ) {
					continue;
				}

				if ( ! is_page() ) {
					the_post_navigation(
						array(
							'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'wordpress-classic-theme-boilerplate' ) . '</span> <span class="nav-title">%title</span>',
							'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'wordpress-classic-theme-boilerplate' ) . '</span> <span class="nav-title">%title</span>',
						)
					);
				}

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			}
		}

		/**
		 * Prints the page links under a list of posts.
		 *
		 * @return void
		 */
		public function pagination() {
			if ( ! is_singular() ) {
				the_posts_pagination();
			}
		}

		/**
		 * The template part for the current view: content-page.php,
		 * content-single.php, content-search.php, or content-{post type}.php
		 * (falling back to content.php) in lists.
		 *
		 * @return string
		 */
		private function content_slug() {
			if ( is_page() ) {
				return 'page';
			}
			if ( is_singular() ) {
				return 'single';
			}
			if ( is_search() ) {
				return 'search';
			}
			return (string) get_post_type();
		}
	}

	MyTheme_Loop::init();
}
