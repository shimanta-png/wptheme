<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** Safe get_field(): no fatal error if ACF is deactivated. */
function wpt_field( $name, $post_id = false, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) return $default;
	$value = get_field( $name, $post_id );
	return ( $value === null || $value === false || $value === '' ) ? $default : $value;
}

/** Field from Theme Options. */
function wpt_option( $name, $default = '' ) {
	return wpt_field( $name, 'option', $default );
}

/** Repeater rows, always an array. */
function wpt_rows( $name, $post_id = false ) {
	$rows = wpt_field( $name, $post_id, array() );
	return is_array( $rows ) ? $rows : array();
}

/** Attachment ID of the shared default image (created by WPTheme Data Uploader). 0 if not available. */
function wpt_placeholder_id() {
	$id = (int) get_option( 'wptheme_placeholder_id' );
	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/** The given image ID if it exists, otherwise the shared default image. */
function wpt_image_id( $id ) {
	return ( $id && wp_attachment_is_image( (int) $id ) ) ? (int) $id : wpt_placeholder_id();
}

/** Print an <img> from an attachment ID, falling back to the default image. */
function wpt_image( $id, $class = 'img-fluid', $size = 'large' ) {
	$id = wpt_image_id( $id );
	if ( $id ) echo wp_get_attachment_image( $id, $size, false, array( 'class' => $class ) );
}

/** Print an <a> from an ACF link field (return format: array). */
function wpt_link( $link, $class = 'btn btn-primary' ) {
	if ( empty( $link['url'] ) ) return;
	$target = ! empty( $link['target'] ) ? $link['target'] : '_self';
	printf(
		'<a class="%s" href="%s" target="%s"%s>%s</a>',
		esc_attr( $class ), esc_url( $link['url'] ), esc_attr( $target ),
		$target === '_blank' ? ' rel="noopener"' : '',
		esc_html( $link['title'] ?? '' )
	);
}

/** Load template-parts/sections/{name}.php */
function wpt_section( $name, $args = array() ) {
	get_template_part( 'template-parts/sections/' . $name, null, $args );
}
