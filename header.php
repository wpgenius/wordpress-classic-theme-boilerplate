<?php
/**
 * The header: <head>, the skip link, then the template hooks around the site
 * header (template-parts/header/site-header.php).
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<?php mytheme_html_before(); ?>
<html <?php language_attributes(); ?>>
<head>
	<?php mytheme_head_top(); ?>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<?php mytheme_head_bottom(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php mytheme_body_top(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'wordpress-classic-theme-boilerplate' ); ?></a>

<?php mytheme_header_before(); ?>
<?php mytheme_header(); ?>
<?php mytheme_header_after(); ?>

<?php mytheme_content_before(); ?>
<div id="content" class="site-content">
	<div class="site-content__inner">
		<?php mytheme_content_top(); ?>
