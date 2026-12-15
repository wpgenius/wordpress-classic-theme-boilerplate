<?php
/**
 * Loads the theme: defines its constants and requires every file in includes/,
 * one line per file.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

// The version in style.css (written there by the release workflow), used to bust caches.
define( 'MYTHEME_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require get_template_directory() . '/includes/theme-setup.php';
require get_template_directory() . '/includes/template-tags.php';
require get_template_directory() . '/includes/block-patterns.php';
