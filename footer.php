<?php
/**
 * The footer: closes the content area, then the template hooks around the
 * site footer (template-parts/footer/site-footer.php).
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;
?>
		<?php mytheme_content_bottom(); ?>
	</div><!-- .site-content__inner -->
</div><!-- #content -->
<?php mytheme_content_after(); ?>

<?php mytheme_footer_before(); ?>
<?php mytheme_footer(); ?>
<?php mytheme_footer_after(); ?>
<?php mytheme_body_bottom(); ?>
<?php wp_footer(); ?>
</body>
</html>
