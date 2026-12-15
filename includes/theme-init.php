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

// Template hooks and template tags: plain functions, because templates call them directly.
require get_template_directory() . '/includes/theme-hooks.php';
require get_template_directory() . '/includes/template-tags.php';

// One class per job. Each file creates its class and adds its hooks.
require get_template_directory() . '/includes/class-mytheme-setup.php';
require get_template_directory() . '/includes/class-mytheme-enqueue.php';
require get_template_directory() . '/includes/class-mytheme-block-patterns.php';
require get_template_directory() . '/includes/class-mytheme-layout.php';
require get_template_directory() . '/includes/class-mytheme-loop.php';
