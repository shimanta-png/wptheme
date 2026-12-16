<?php
$q = new WP_Query( array( 'post_type' => 'testimonial', 'posts_per_page' => 12, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
if ( ! $q->have_posts() ) return;
?>
<section class="py-5 bg-light">
	<div class="container" style="max-width:860px">
		<h2 class="text-center mb-4"><?php echo esc_html( wpt_option( 'testimonials_heading' ) ); ?></h2>
		<div class="owl-carousel testimonial-carousel">
			<?php while ( $q->have_posts() ) : $q->the_post(); ?>
				<div class="text-center px-3">
					<?php if ( has_post_thumbnail() ) the_post_thumbnail( 'thumbnail', array( 'class' => 'rounded-circle testimonial-photo mx-auto mb-3' ) ); ?>
					<div class="lead"><?php the_content(); ?></div>
					<h3 class="h6 mb-0"><?php the_title(); ?></h3>
					<small class="text-primary"><?php echo esc_html( wpt_field( 'testimonial_role' ) ); ?></small>
				</div>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
