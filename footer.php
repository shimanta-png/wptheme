</main>
<footer class="bg-dark text-white-50 pt-5 pb-3 mt-5">
	<div class="container">
		<div class="row g-4">
			<div class="col-md-5">
				<?php if ( $logo = wpt_option( 'footer_logo' ) ) : wpt_image( $logo, 'site-logo mb-3', 'medium' ); else : ?>
					<h5 class="text-white text-uppercase"><?php bloginfo( 'name' ); ?></h5>
				<?php endif; ?>
				<p><?php echo nl2br( esc_html( wpt_option( 'footer_description' ) ) ); ?></p>
			</div>
			<div class="col-md-3">
				<h5 class="text-white"><?php echo esc_html( wpt_option( 'footer_menu_title', 'Quick Links' ) ); ?></h5>
				<?php wp_nav_menu( array( 'theme_location' => 'footer_menu', 'container' => false, 'menu_class' => 'nav flex-column footer-menu', 'fallback_cb' => false ) ); ?>
			</div>
			<div class="col-md-4">
				<h5 class="text-white">Contact</h5>
				<?php if ( $v = wpt_option( 'contact_address' ) ) : ?><p><i class="bi bi-geo-alt me-2"></i><?php echo esc_html( $v ); ?></p><?php endif; ?>
				<?php if ( $v = wpt_option( 'contact_phone' ) ) : ?><p><i class="bi bi-telephone me-2"></i><?php echo esc_html( $v ); ?></p><?php endif; ?>
				<?php if ( $v = wpt_option( 'contact_email' ) ) : ?><p><i class="bi bi-envelope me-2"></i><?php echo esc_html( $v ); ?></p><?php endif; ?>
			</div>
		</div>
		<div class="d-flex flex-column flex-md-row justify-content-between border-top border-secondary pt-3 mt-4">
			<p class="mb-0"><?php echo esc_html( str_replace( '{year}', wp_date( 'Y' ), wpt_option( 'footer_copyright', '© {year} ' . get_bloginfo( 'name' ) ) ) ); ?></p>
			<?php wp_nav_menu( array( 'theme_location' => 'copyright_menu', 'container' => false, 'menu_class' => 'nav', 'fallback_cb' => false ) ); ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
