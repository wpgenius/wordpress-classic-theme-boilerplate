<?php
/**
 * The footer: closes the content area, then the footer menu and the credits.
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>
	</div><!-- .site-content__inner -->
</div><!-- #content -->

<footer id="colophon" class="site-footer">
	<div class="site-footer__inner">
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer', 'wordpress-classic-theme-boilerplate' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<p class="site-info">
			<?php
			printf(
				/* translators: %s: WordPress, linked to wordpress.org. */
				esc_html__( 'Proudly powered by %s', 'wordpress-classic-theme-boilerplate' ),
				'<a href="' . esc_url( __( 'https://wordpress.org/', 'wordpress-classic-theme-boilerplate' ) ) . '">WordPress</a>'
			);
			?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
