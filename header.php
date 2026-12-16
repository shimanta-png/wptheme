<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php wpt_section( 'topbar' ); ?>
<header class="container-fluid sticky-top bg-white shadow-sm">
	<div class="container">
		<nav class="navbar navbar-expand-lg navbar-light py-3">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand">
				<?php if ( $logo = wpt_option( 'header_logo' ) ) : wpt_image( $logo, 'site-logo', 'medium' ); else : ?>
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
				<?php wpt_link( wpt_option( 'header_cta' ), 'btn btn-primary ms-lg-3' ); ?>
			</div>
		</nav>
	</div>
</header>
<main id="primary">
