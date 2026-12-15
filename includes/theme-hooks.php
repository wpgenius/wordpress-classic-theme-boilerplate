<?php
/**
 * Template hooks: each function fires the action of the same name, at a fixed
 * point in the templates (as in Astra). Add, move or remove markup with
 * add_action() and remove_action() instead of copying template files.
 *
 * Example: add_action( 'mytheme_header_before', 'myplugin_announcement_bar' );
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fires right after the doctype, before the <html> tag.
 *
 * @return void
 */
function mytheme_html_before() {
	do_action( 'mytheme_html_before' );
}

/**
 * Fires at the top of <head>.
 *
 * @return void
 */
function mytheme_head_top() {
	do_action( 'mytheme_head_top' );
}

/**
 * Fires at the bottom of <head>, after wp_head().
 *
 * @return void
 */
function mytheme_head_bottom() {
	do_action( 'mytheme_head_bottom' );
}

/**
 * Fires at the top of <body>, after wp_body_open().
 *
 * @return void
 */
function mytheme_body_top() {
	do_action( 'mytheme_body_top' );
}

/**
 * Fires before the site header.
 *
 * @return void
 */
function mytheme_header_before() {
	do_action( 'mytheme_header_before' );
}

/**
 * Prints the site header. MyTheme_Layout adds template-parts/header/site-header.php here.
 *
 * @return void
 */
function mytheme_header() {
	do_action( 'mytheme_header' );
}

/**
 * Fires after the site header.
 *
 * @return void
 */
function mytheme_header_after() {
	do_action( 'mytheme_header_after' );
}

/**
 * Fires before the #content wrapper.
 *
 * @return void
 */
function mytheme_content_before() {
	do_action( 'mytheme_content_before' );
}

/**
 * Fires at the top of the #content wrapper.
 *
 * @return void
 */
function mytheme_content_top() {
	do_action( 'mytheme_content_top' );
}

/**
 * Fires at the top of <main>. MyTheme_Loop adds template-parts/page-header.php here.
 *
 * @return void
 */
function mytheme_primary_content_top() {
	do_action( 'mytheme_primary_content_top' );
}

/**
 * Prints the posts. MyTheme_Loop adds the loop here.
 *
 * @return void
 */
function mytheme_content_loop() {
	do_action( 'mytheme_content_loop' );
}

/**
 * Prints the pagination of a list of posts. MyTheme_Loop adds it here.
 *
 * @return void
 */
function mytheme_pagination() {
	do_action( 'mytheme_pagination' );
}

/**
 * Fires at the bottom of <main>.
 *
 * @return void
 */
function mytheme_primary_content_bottom() {
	do_action( 'mytheme_primary_content_bottom' );
}

/**
 * Fires inside the sidebar, before its widgets.
 *
 * @return void
 */
function mytheme_sidebars_before() {
	do_action( 'mytheme_sidebars_before' );
}

/**
 * Fires inside the sidebar, after its widgets.
 *
 * @return void
 */
function mytheme_sidebars_after() {
	do_action( 'mytheme_sidebars_after' );
}

/**
 * Fires at the bottom of the #content wrapper.
 *
 * @return void
 */
function mytheme_content_bottom() {
	do_action( 'mytheme_content_bottom' );
}

/**
 * Fires after the #content wrapper.
 *
 * @return void
 */
function mytheme_content_after() {
	do_action( 'mytheme_content_after' );
}

/**
 * Fires before the site footer.
 *
 * @return void
 */
function mytheme_footer_before() {
	do_action( 'mytheme_footer_before' );
}

/**
 * Prints the site footer. MyTheme_Layout adds template-parts/footer/site-footer.php here.
 *
 * @return void
 */
function mytheme_footer() {
	do_action( 'mytheme_footer' );
}

/**
 * Fires after the site footer.
 *
 * @return void
 */
function mytheme_footer_after() {
	do_action( 'mytheme_footer_after' );
}

/**
 * Fires at the bottom of <body>, before wp_footer().
 *
 * @return void
 */
function mytheme_body_bottom() {
	do_action( 'mytheme_body_bottom' );
}
