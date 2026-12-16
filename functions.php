<?php
/**
 * Bootstrap file only. Put logic in /inc, post types in /inc/post-types.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

foreach ( array( 'setup', 'enqueue', 'helpers', 'acf' ) as $wpt_file ) {
	require_once get_template_directory() . "/inc/{$wpt_file}.php";
}
foreach ( glob( get_template_directory() . '/inc/post-types/*.php' ) as $wpt_file ) {
	require_once $wpt_file;
}
