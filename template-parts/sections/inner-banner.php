<?php
$title = wpt_field( 'banner_title', false, get_the_title() );
$img   = wpt_image_id( wpt_field( 'banner_image' ) );
$url   = $img ? wp_get_attachment_image_url( $img, 'full' ) : '';
?>
<section class="inner-banner text-white text-center py-5 bg-primary"<?php if ( $url ) echo ' style="background-image:url(' . esc_url( $url ) . ')"'; ?>>
	<div class="container py-5">
		<h1 class="display-5 fw-bold"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $t = wpt_field( 'banner_text' ) ) : ?><p class="lead mb-0"><?php echo esc_html( $t ); ?></p><?php endif; ?>
	</div>
</section>
