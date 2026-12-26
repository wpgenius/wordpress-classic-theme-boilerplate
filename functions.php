<?php
/**
 * Theme functions: loads includes/theme-init.php, which loads the rest.
 *
 * Keep this file free of code. Add functionality as a file in includes/ and
 * require it from includes/theme-init.php.
 *
 * Every function, class, hook, handle and constant is prefixed with mytheme
 * (bin/rename.sh changes it to your own prefix).
 *
 * @package MyTheme
 */

defined( 'ABSPATH' ) || exit;

require get_template_directory() . '/includes/theme-init.php';
