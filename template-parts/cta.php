<?php
$page_id     = get_the_ID();
$cta_heading = get_field( 'cta_heading', $page_id );
$cta_text    = get_field( 'cta_text', $page_id );
$cta_button  = get_field( 'cta_button', $page_id );

if ( ! $cta_heading ) return;
?>
<section class="py-5">
	<div class="container">
		<div class="bg-primary text-white text-center rounded-3 p-5">
			<h2><?php echo esc_html( $cta_heading ); ?></h2>
			<?php if ( $cta_text ) : ?>
				<p class="lead"><?php echo esc_html( $cta_text ); ?></p>
			<?php endif; ?>
			<?php if ( $cta_button ) : ?>
				<a class="btn btn-light" href="<?php echo esc_url( $cta_button['url'] ); ?>"><?php echo esc_html( $cta_button['title'] ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
