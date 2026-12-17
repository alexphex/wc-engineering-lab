<?php
namespace WCEL;

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'wcel-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );