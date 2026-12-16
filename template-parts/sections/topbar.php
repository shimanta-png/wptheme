<?php
$phone   = wpt_option( 'contact_phone' );
$email   = wpt_option( 'contact_email' );
$socials = wpt_rows( 'social_links', 'option' );
if ( ! $phone && ! $email && ! $socials ) return;
?>
<div class="border-bottom py-2 d-none d-lg-block">
	<div class="container d-flex justify-content-between small">
		<div>
			<?php if ( $phone ) : ?><a class="text-body text-decoration-none me-3" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><i class="bi bi-telephone me-2"></i><?php echo esc_html( $phone ); ?></a><?php endif; ?>
			<?php if ( $email ) : ?><a class="text-body text-decoration-none" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><i class="bi bi-envelope me-2"></i><?php echo esc_html( $email ); ?></a><?php endif; ?>
		</div>
		<div>
			<?php foreach ( $socials as $s ) : if ( empty( $s['url'] ) ) continue; ?>
				<a class="text-body ms-3" href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener"><i class="<?php echo esc_attr( $s['icon'] ); ?>"></i></a>
			<?php endforeach; ?>
		</div>
	</div>
</div>
