<?php
get_header();

if ( is_home() ) {
	get_template_part( 'template-parts/content/loop' );
	get_footer();
	return;
}

$page_id = get_the_ID();
?>

<!-- Hero Section -->
<?php
$hero_title  = get_field( 'hero_title', $page_id );
$hero_text   = get_field( 'hero_text', $page_id );
$hero_button = get_field( 'hero_button', $page_id );
$hero_image  = get_field( 'hero_image', $page_id );
?>
<section class="py-5 bg-light">
	<div class="container py-4">
		<div class="row align-items-center g-5">
			<div class="col-lg-6">
				<h1 class="display-4 fw-bold"><?php echo esc_html( $hero_title ); ?></h1>
				<p class="lead"><?php echo esc_html( $hero_text ); ?></p>
				<?php if ( $hero_button ) : ?>
					<a class="btn btn-primary" href="<?php echo esc_url( $hero_button['url'] ); ?>"><?php echo esc_html( $hero_button['title'] ); ?></a>
				<?php endif; ?>
			</div>
			<div class="col-lg-6">
				<?php if ( $hero_image ) echo wp_get_attachment_image( $hero_image, 'full', false, array( 'class' => 'img-fluid rounded-3' ) ); ?>
			</div>
		</div>
	</div>
</section>

<!-- Features Section -->
<?php $features = get_field( 'home_features', $page_id ); ?>
<?php if ( $features ) : ?>
<section class="py-5">
	<div class="container">
		<div class="row g-4 text-center">
			<?php foreach ( $features as $feature ) : ?>
				<div class="col-md-4">
					<i class="<?php echo esc_attr( $feature['icon'] ); ?> display-5 text-primary"></i>
					<h2 class="h5 mt-3"><?php echo esc_html( $feature['title'] ); ?></h2>
					<p><?php echo esc_html( $feature['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<?php get_template_part( 'template-parts/faq' ); ?>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_footer(); ?>
