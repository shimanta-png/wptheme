<?php
/* Template Name: About Us */
get_header();

$page_id = get_the_ID();
?>

<?php get_template_part( 'template-parts/inner-banner' ); ?>

<!-- Introduction Section -->
<?php
$about_heading = get_field( 'about_heading', $page_id );
$about_content = get_field( 'about_content', $page_id );
$about_image   = get_field( 'about_image', $page_id );
?>
<section class="py-5">
	<div class="container">
		<div class="row align-items-center g-5">
			<div class="col-lg-5">
				<?php if ( $about_image ) echo wp_get_attachment_image( $about_image, 'full', false, array( 'class' => 'img-fluid rounded-3' ) ); ?>
			</div>
			<div class="col-lg-7">
				<h2><?php echo esc_html( $about_heading ); ?></h2>
				<?php echo wp_kses_post( $about_content ); ?>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<?php get_template_part( 'template-parts/faq' ); ?>

<?php get_footer(); ?>
