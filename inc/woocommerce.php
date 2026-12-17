<?php
namespace WCEL;

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	// Remove the result counter and the missing sidebar.
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
} );

// Add a stock label under each product title.
add_action( 'woocommerce_after_shop_loop_item_title', function () {
	global $product;

	if ( $product && $product->is_in_stock() ) {
		echo '<p class="wcel-stock">' . esc_html__( 'In stock', 'wc-engineering-lab' ) . '</p>';
	}
}, 15 );