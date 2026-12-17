<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Topbar -->
<div class="border-bottom py-2 d-none d-lg-block">
	<div class="container d-flex justify-content-between small">
		<div>
			<?php $phone = get_field( 'contact_phone', 'option' ); ?>
			<?php if ( $phone ) : ?>
				<a class="text-body text-decoration-none me-3" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><i class="bi bi-telephone me-2"></i><?php echo esc_html( $phone ); ?></a>
			<?php endif; ?>

			<?php $email = get_field( 'contact_email', 'option' ); ?>
			<?php if ( $email ) : ?>
				<a class="text-body text-decoration-none" href="mailto:<?php echo esc_attr( $email ); ?>"><i class="bi bi-envelope me-2"></i><?php echo esc_html( $email ); ?></a>
			<?php endif; ?>
		</div>
		<div>
			<?php $social_links = get_field( 'social_links', 'option' ); ?>
			<?php if ( $social_links ) : foreach ( $social_links as $social ) : ?>
				<a class="text-body ms-3" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener"><i class="<?php echo esc_attr( $social['icon'] ); ?>"></i></a>
			<?php endforeach; endif; ?>
		</div>
	</div>
</div>

<!-- Header -->
<header class="container-fluid sticky-top bg-white shadow-sm">
	<div class="container">
		<nav class="navbar navbar-expand-lg navbar-light py-3">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand">
				<?php $header_logo = get_field( 'header_logo', 'option' ); ?>
				<?php if ( $header_logo ) : ?>
					<?php echo wp_get_attachment_image( $header_logo, 'medium', false, array( 'class' => 'site-logo' ) ); ?>
				<?php else : ?>
					<span class="h3 m-0 text-uppercase text-primary"><?php bloginfo( 'name' ); ?></span>
				<?php endif; ?>
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Menu">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarCollapse">
				<?php wp_nav_menu( array(
					'theme_location' => 'primary_menu',
					'container'      => false,
					'menu_class'     => 'navbar-nav ms-auto align-items-lg-center',
					'fallback_cb'    => false,
				) ); ?>
				<?php $header_cta = get_field( 'header_cta', 'option' ); ?>
				<?php if ( $header_cta ) : ?>
					<a class="btn btn-primary ms-lg-3" href="<?php echo esc_url( $header_cta['url'] ); ?>"><?php echo esc_html( $header_cta['title'] ); ?></a>
				<?php endif; ?>
			</div>
		</nav>
	</div>
</header>

<main id="primary">
