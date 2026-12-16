<?php
$q = new WP_Query( array( 'post_type' => 'service', 'posts_per_page' => $args['count'] ?? 12, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
if ( ! $q->have_posts() ) return;
?>
<section class="py-5">
	<div class="container">
		<div class="row g-4">
			<?php while ( $q->have_posts() ) : $q->the_post(); ?>
				<div class="col-md-6 col-lg-4">
					<div class="card h-100 border-0 shadow-sm text-center p-4">
						<?php if ( $icon = wpt_field( 'service_icon' ) ) : ?><i class="<?php echo esc_attr( $icon ); ?> display-5 text-primary mb-3"></i><?php endif; ?>
						<h3 class="h5"><a class="stretched-link text-body text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="mb-0"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php $terms = get_the_terms( get_the_ID(), 'service_category' );
						if ( $terms && ! is_wp_error( $terms ) ) : ?>
							<div class="mt-3"><span class="badge bg-light text-primary"><?php echo esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ); ?></span></div>
						<?php endif; ?>
					</div>
				</div>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
