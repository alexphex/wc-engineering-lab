<?php
namespace WCEL;

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_email_order_meta_fields', function ( $fields, $sent_to_admin, $order ) {
	$note = $order->get_meta( '_wcel_delivery_note' );

	if ( $note ) {
		$fields['wcel_delivery_note'] = array(
			'label' => __( 'Delivery note', 'wc-engineering-lab' ),
			'value' => $note,
		);
	}

	return $fields;
}, 10, 3 );