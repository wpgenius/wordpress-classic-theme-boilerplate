<?php
/**
 * Theme setup: supports, menus, the widget area and the scripts and styles.
 *
 * Every function, hook, handle and constant is prefixed with mytheme
 * (bin/rename.sh changes it to your own prefix).
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

// The version in style.css (written there by the release workflow), used to bust caches.
define( 'MYTHEME_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/block-patterns.php';

/**
 * Registers theme supports, menus and the editor stylesheet.
 *
 * Runs on after_setup_theme, before init: some supports (post thumbnails)
 * must be added that early.
 *
 * @return void
 */
function mytheme_setup() {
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
add_action( 'after_setup_theme', 'mytheme_setup' );

/**
 * Sets the content width for embeds and images, from theme.json's contentSize.
 *
 * @global int $content_width
 * @return void
 */
function mytheme_content_width() {
	// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- $content_width is the core global themes are meant to set.
	$GLOBALS['content_width'] = apply_filters( 'mytheme_content_width', 720 );
}
add_action( 'after_setup_theme', 'mytheme_content_width', 0 );

/**
 * Registers the widget area shown in sidebar.php.
 *
 * @return void
 */
function mytheme_widgets_init() {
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
add_action( 'widgets_init', 'mytheme_widgets_init' );

/**
 * Enqueues the stylesheet, the menu script and the comment reply script.
 *
 * @return void
 */
function mytheme_scripts() {
	wp_enqueue_style( 'mytheme-style', get_stylesheet_uri(), array(), MYTHEME_VERSION );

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
add_action( 'wp_enqueue_scripts', 'mytheme_scripts' );

/**
 * Adds "has-sidebar" to the body classes when the sidebar has widgets, so the
 * layout makes room for it only then.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function mytheme_body_classes( $classes ) {
	if ( is_active_sidebar( 'sidebar-1' ) && ! is_404() ) {
		$classes[] = 'has-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'mytheme_body_classes' );
