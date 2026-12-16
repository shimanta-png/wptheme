<?php
/* Template Name: About Us */
get_header();
while ( have_posts() ) : the_post();
wpt_section( 'inner-banner' );
?>
<section class="py-5">
	<div class="container">
		<div class="row align-items-center g-5">
			<div class="col-lg-5"><?php wpt_image( wpt_field( 'about_image' ), 'img-fluid rounded-3', 'full' ); ?></div>
			<div class="col-lg-7">
				<h2><?php echo esc_html( wpt_field( 'about_heading' ) ); ?></h2>
				<?php echo wp_kses_post( wpt_field( 'about_content' ) ); ?>
			</div>
		</div>
	</div>
</section>
<?php
wpt_section( 'testimonials' );
wpt_section( 'faq' );
endwhile;
get_footer();
