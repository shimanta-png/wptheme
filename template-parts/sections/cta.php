<?php
$heading = wpt_field( 'cta_heading' );
if ( ! $heading ) return;
?>
<section class="py-5">
	<div class="container">
		<div class="bg-primary text-white text-center rounded-3 p-5">
			<h2><?php echo esc_html( $heading ); ?></h2>
			<?php if ( $t = wpt_field( 'cta_text' ) ) : ?><p class="lead"><?php echo esc_html( $t ); ?></p><?php endif; ?>
			<?php wpt_link( wpt_field( 'cta_button' ), 'btn btn-light' ); ?>
		</div>
	</div>
</section>
