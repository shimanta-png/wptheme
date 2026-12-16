<?php
get_header();
if ( is_home() ) { get_template_part( 'template-parts/content/loop' ); get_footer(); return; }
while ( have_posts() ) : the_post();
?>
<section class="py-5 bg-light">
	<div class="container py-4">
		<div class="row align-items-center g-5">
			<div class="col-lg-6">
				<h1 class="display-4 fw-bold"><?php echo esc_html( wpt_field( 'hero_title', false, get_the_title() ) ); ?></h1>
				<p class="lead"><?php echo esc_html( wpt_field( 'hero_text' ) ); ?></p>
				<?php wpt_link( wpt_field( 'hero_button' ) ); ?>
			</div>
			<div class="col-lg-6"><?php wpt_image( wpt_field( 'hero_image' ), 'img-fluid rounded-3', 'full' ); ?></div>
		</div>
	</div>
</section>
<?php if ( $features = wpt_rows( 'home_features' ) ) : ?>
<section class="py-5">
	<div class="container">
		<div class="row g-4 text-center">
			<?php foreach ( $features as $f ) : ?>
				<div class="col-md-4">
					<i class="<?php echo esc_attr( $f['icon'] ); ?> display-5 text-primary"></i>
					<h2 class="h5 mt-3"><?php echo esc_html( $f['title'] ); ?></h2>
					<p><?php echo esc_html( $f['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif;
wpt_section( 'testimonials' );
wpt_section( 'faq' );
wpt_section( 'cta' );
endwhile;
get_footer();
