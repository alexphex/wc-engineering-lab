<?php
namespace WCEL;

defined( 'ABSPATH' ) || exit;

// Create WebP versions of JPEG and PNG uploads.
add_filter( 'image_editor_output_format', function ( $formats ) {
	$formats['image/jpeg'] = 'image/webp';
	$formats['image/png']  = 'image/webp';
	return $formats;
} );