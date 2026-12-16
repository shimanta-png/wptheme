<?php
/* Template Name: Contact Us */
get_header();
while ( have_posts() ) : the_post();
wpt_section( 'inner-banner' );
?>
<section class="py-5">
	<div class="container">
		<div class="row g-5">
			<div class="col-lg-5">
				<h2><?php echo esc_html( wpt_field( 'contact_heading' ) ); ?></h2>
				<ul class="list-unstyled mt-4">
					<?php foreach ( array( 'contact_address' => 'bi-geo-alt', 'contact_phone' => 'bi-telephone', 'contact_email' => 'bi-envelope' ) as $key => $icon ) :
						if ( $v = wpt_option( $key ) ) : ?>
						<li class="mb-3"><i class="bi <?php echo esc_attr( $icon ); ?> text-primary me-2"></i><?php echo esc_html( $v ); ?></li>
					<?php endif; endforeach; ?>
				</ul>
			</div>
			<div class="col-lg-7">
				<?php
				$shortcode = wpt_field( 'contact_form_shortcode' );
				echo $shortcode ? do_shortcode( $shortcode ) : '<p class="text-muted">Add your form shortcode in this page\'s fields.</p>';
				?>
			</div>
		</div>
	</div>
</section>
<?php
wpt_section( 'faq' );
endwhile;
get_footer();
