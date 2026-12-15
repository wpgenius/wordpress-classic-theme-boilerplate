<?php
/**
 * The header: <head>, the skip link, the site title or logo and the primary menu.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'wordpress-classic-theme-boilerplate' ); ?></a>

<?php if ( has_header_image() ) : ?>
	<div class="site-header__image">
		<?php the_header_image_tag( array( 'alt' => '' ) ); ?>
	</div>
<?php endif; ?>

<header id="masthead" class="site-header">
	<div class="site-header__inner">
		<div class="site-branding">
			<?php
			the_custom_logo();
			if ( is_front_page() && is_home() ) :
				?>
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
			<?php else : ?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php
			endif;

			$mytheme_description = get_bloginfo( 'description', 'display' );
			if ( $mytheme_description || is_customize_preview() ) :
				?>
				<p class="site-description"><?php echo esc_html( $mytheme_description ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'wordpress-classic-theme-boilerplate' ); ?>">
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Menu', 'wordpress-classic-theme-boilerplate' ); ?></button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'depth'          => 2,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</header>

<div id="content" class="site-content">
	<div class="site-content__inner">
