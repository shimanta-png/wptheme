<div class="col-md-6 col-lg-4">
	<article <?php post_class( 'card h-100 border-0 shadow-sm' ); ?>>
		<?php wpt_image( get_post_thumbnail_id(), 'card-img-top', 'medium_large' ); ?>
		<div class="card-body">
			<h2 class="h5"><a class="text-body text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
		</div>
	</article>
</div>
