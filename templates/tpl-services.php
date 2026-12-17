<?php
/* Template Name: Services */
get_header();
?>

<?php get_template_part( 'template-parts/inner-banner' ); ?>

<!-- Services Section -->
<?php
$services = get_posts( array(
	'post_type'   => 'service',
	'numberposts' => 12,
	'orderby'     => 'menu_order',
	'order'       => 'ASC',
) );
?>
<?php if ( $services ) : ?>
<section class="py-5">
	<div class="container">
		<div class="row g-4">
			<?php foreach ( $services as $service ) : ?>
				<?php
				$service_icon  = get_field( 'service_icon', $service->ID );
				$service_terms = get_the_terms( $service->ID, 'service_category' );
				?>
				<div class="col-md-6 col-lg-4">
					<div class="card h-100 border-0 shadow-sm text-center p-4">
						<?php if ( $service_icon ) : ?>
							<i class="<?php echo esc_attr( $service_icon ); ?> display-5 text-primary mb-3"></i>
						<?php endif; ?>
						<h3 class="h5"><a class="stretched-link text-body text-decoration-none" href="<?php echo esc_url( get_permalink( $service->ID ) ); ?>"><?php echo esc_html( get_the_title( $service->ID ) ); ?></a></h3>
						<p class="mb-0"><?php echo esc_html( get_the_excerpt( $service->ID ) ); ?></p>
						<?php if ( $service_terms && ! is_wp_error( $service_terms ) ) : ?>
							<div class="mt-3"><span class="badge bg-light text-primary"><?php echo esc_html( implode( ', ', wp_list_pluck( $service_terms, 'name' ) ) ); ?></span></div>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/testimonials' ); ?>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php get_footer(); ?>
