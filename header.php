<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<?php
	wp_nav_menu( array(
		'theme_location'  => 'primary',
		'container'       => 'nav',
		'container_class' => 'site-nav',
		'fallback_cb'     => false,
	) );
	?>

	<!-- cart -->
	<?php if ( function_exists( 'WC' ) && WC()->cart ) : ?>
		<a class="wcel-cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
			<?php esc_html_e( 'Cart', 'wc-engineering-lab' ); ?>
			(<span class="wcel-cart-count"><?php echo (int) WC()->cart->get_cart_contents_count(); ?></span>)
		</a>
	<?php endif; ?>
</header>

<main>