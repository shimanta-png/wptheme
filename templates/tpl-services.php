<?php
/* Template Name: Services */
get_header();
while ( have_posts() ) : the_post();
	wpt_section( 'inner-banner' );
	wpt_section( 'services-grid' );
	wpt_section( 'testimonials' );
	wpt_section( 'cta' );
endwhile;
get_footer();
