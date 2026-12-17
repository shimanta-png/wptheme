<?php
/* Template Name: Contact Us */
get_header();

$page_id = get_the_ID();
?>

<?php get_template_part( 'template-parts/inner-banner' ); ?>

<!-- Contact Section -->
<?php
$contact_heading = get_field( 'contact_heading', $page_id );
$form_shortcode  = get_field( 'contact_form_shortcode', $page_id );
$address         = get_field( 'contact_address', 'option' );
$phone           = get_field( 'contact_phone', 'option' );
$email           = get_field( 'contact_email', 'option' );
?>
<section class="py-5">
	<div class="container">
		<div class="row g-5">
			<div class="col-lg-5">
				<h2><?php echo esc_html( $contact_heading ); ?></h2>
				<ul class="list-unstyled mt-4">
					<?php if ( $address ) : ?>
						<li class="mb-3"><i class="bi bi-geo-alt text-primary me-2"></i><?php echo esc_html( $address ); ?></li>
					<?php endif; ?>
					<?php if ( $phone ) : ?>
						<li class="mb-3"><i class="bi bi-telephone text-primary me-2"></i><?php echo esc_html( $phone ); ?></li>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<li class="mb-3"><i class="bi bi-envelope text-primary me-2"></i><?php echo esc_html( $email ); ?></li>
					<?php endif; ?>
				</ul>
			</div>
			<div class="col-lg-7">
				<?php if ( $form_shortcode ) echo do_shortcode( $form_shortcode ); ?>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/faq' ); ?>

<?php get_footer(); ?>
