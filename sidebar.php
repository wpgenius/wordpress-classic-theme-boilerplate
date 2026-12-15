<?php
/**
 * The sidebar: the "Sidebar" widget area, shown only when it has widgets.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'wordpress-classic-theme-boilerplate' ); ?>">
	<?php mytheme_sidebars_before(); ?>
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php mytheme_sidebars_after(); ?>
</aside>
