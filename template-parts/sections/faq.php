<?php
$items = wpt_rows( 'faq_items', 'option' );
if ( ! $items ) return;
?>
<section class="py-5">
	<div class="container" style="max-width:860px">
		<h2 class="text-center mb-4"><?php echo esc_html( wpt_option( 'faq_heading' ) ); ?></h2>
		<div class="accordion" id="wpt-faq">
			<?php foreach ( $items as $i => $row ) : ?>
				<div class="accordion-item">
					<h3 class="accordion-header">
						<button class="accordion-button<?php echo $i ? ' collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#wpt-faq-<?php echo (int) $i; ?>"><?php echo esc_html( $row['question'] ); ?></button>
					</h3>
					<div id="wpt-faq-<?php echo (int) $i; ?>" class="accordion-collapse collapse<?php echo $i ? '' : ' show'; ?>" data-bs-parent="#wpt-faq">
						<div class="accordion-body"><?php echo wp_kses_post( $row['answer'] ); ?></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
