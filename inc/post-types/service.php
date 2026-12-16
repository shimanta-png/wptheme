<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {
	register_post_type( 'service', array(
		'labels'       => array( 'name' => 'Services', 'singular_name' => 'Service', 'add_new_item' => 'Add New Service', 'edit_item' => 'Edit Service' ),
		'public'       => true,
		'show_ui'      => true,
		'show_in_rest' => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-hammer',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		'rewrite'      => array( 'slug' => 'services-item' ),
	) );
} );
