<?php
namespace WCEL;

defined( 'ABSPATH' ) || exit;

// Load the script only on the cart page.
add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}

	wp_enqueue_script(
		'wcel-cart',
		get_theme_file_uri( 'assets/js/cart.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	wp_localize_script( 'wcel-cart', 'wcelCart', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'wcel_cart' ),
	) );
} );

// AJAX handler: set an absolute quantity for one cart item.
function update_quantity() {
	check_ajax_referer( 'wcel_cart', 'nonce' );

	if ( null === WC()->cart ) {
		wc_load_cart();
	}

	$key  = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$qty  = isset( $_POST['qty'] ) ? absint( $_POST['qty'] ) : 0;
	$cart = WC()->cart;
	$item = $cart->get_cart_item( $key );

	if ( ! $item ) {
		wp_send_json_error( array( 'message' => 'Item not found.' ), 404 );
	}

	$product = $item['data'];
	$max     = $product->get_max_purchase_quantity();

	if ( $qty > 0 && ( ( $max > 0 && $qty > $max ) || ! $product->has_enough_stock( $qty ) ) ) {
		wp_send_json_error( array( 'message' => 'Not enough stock.' ), 409 );
	}

	$cart->set_quantity( $key, $qty, true );

	ob_start();
	woocommerce_cart_totals();
	$totals_html = ob_get_clean();

	wp_send_json_success( array(
		'empty'        => $cart->is_empty(),
		'removed'      => 0 === $qty,
		'lineSubtotal' => $qty ? $cart->get_product_subtotal( $product, $qty ) : '',
		'totalsHtml'   => $totals_html,
		'count'        => $cart->get_cart_contents_count(),
	) );
}
add_action( 'wp_ajax_wcel_update_qty', __NAMESPACE__ . '\update_quantity' );
add_action( 'wp_ajax_nopriv_wcel_update_qty', __NAMESPACE__ . '\update_quantity' );

// Keep the header counter fresh after "Add to cart".
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['span.wcel-cart-count'] = '<span class="wcel-cart-count">' . (int) WC()->cart->get_cart_contents_count() . '</span>';
	return $fragments;
} );