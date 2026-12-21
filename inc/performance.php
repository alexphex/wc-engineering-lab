<?php
namespace WCEL;

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return;
	}

	// Keep everything on shop, cart, checkout and account pages.
	if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		return;
	}

	$styles  = array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style' );
	$scripts = array( 'woocommerce', 'wc-add-to-cart', 'wc-order-attribution', 'sourcebuster-js' );

	array_map( 'wp_dequeue_style', $styles );
	array_map( 'wp_dequeue_script', $scripts );
}, 99 );