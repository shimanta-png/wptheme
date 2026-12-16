<?php
/**
 * Bootstrap file only. Put logic in /inc. Post types and taxonomies are ACF JSON files in /acf-json.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

foreach ( array( 'setup', 'enqueue', 'helpers', 'acf' ) as $wpt_file ) {
	require_once get_template_directory() . "/inc/{$wpt_file}.php";
}
