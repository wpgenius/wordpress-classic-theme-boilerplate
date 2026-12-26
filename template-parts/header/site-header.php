<?php
/**
 * The site header: the optional header image, the site title or logo, the
 * tagline and the primary menu. MyTheme_Layout prints it on mytheme_header.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>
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
