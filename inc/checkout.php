<?php
namespace WCEL;

defined( 'ABSPATH' ) || exit;

// Add the field.
add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	$fields['order']['wcel_delivery_note'] = array(
		'type'  => 'text',
		'label' => __( 'Delivery note', 'wc-engineering-lab' ),
		'class' => array( 'form-row-wide' ),
	);
	return $fields;
} );

// Validate it.
add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	if ( mb_strlen( $data['wcel_delivery_note'] ?? '' ) > 100 ) {
		$errors->add( 'wcel_delivery_note', __( 'Delivery note: 100 characters maximum.', 'wc-engineering-lab' ) );
	}
}, 10, 2 );

// Save it (HPOS-safe; WooCommerce saves the order afterwards).
add_action( 'woocommerce_checkout_create_order', function ( $order, $data ) {
	if ( ! empty( $data['wcel_delivery_note'] ) ) {
		$order->update_meta_data( '_wcel_delivery_note', $data['wcel_delivery_note'] );
	}
}, 10, 2 );

// Show it in the admin order.
add_action( 'woocommerce_admin_order_data_after_shipping_address', function ( $order ) {
	$note = $order->get_meta( '_wcel_delivery_note' );
	if ( $note ) {
		echo '<p><strong>' . esc_html__( 'Delivery note', 'wc-engineering-lab' ) . ':</strong> ' . esc_html( $note ) . '</p>';
	}
} );