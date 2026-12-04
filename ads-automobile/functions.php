<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ads_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );

	register_nav_menus(
		array(
			'primary' => 'Menu Principal ADS AUTOMOBILE',
		)
	);
}
add_action( 'after_setup_theme', 'ads_theme_setup' );

function ads_enqueue_assets() {
	wp_enqueue_style( 'ads-style', get_stylesheet_uri(), array(), '1.0.0' );
	wp_enqueue_script( 'ads-app', get_template_directory_uri() . '/assets/js/ads-app.js', array(), '1.0.0', true );

	wp_localize_script(
		'ads-app',
		'ADS_CONFIG',
		array(
			'restUrl'     => esc_url_raw( rest_url( 'ads/v1/' ) ),
			'nonce'       => wp_create_nonce( 'wp_rest' ),
			'phone'       => '+221 77 643 02 62',
			'whatsappUrl' => 'https://wa.me/221776430262',
			'commandeUrl' => esc_url( home_url( '/commande/' ) ),
			'locationUrl' => esc_url( home_url( '/location/' ) ),
			'venteUrl'    => esc_url( home_url( '/vente-voitures/' ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ads_enqueue_assets' );

/**
 * Fallback helper if plugin is temporarily inactive.
 */
function ads_theme_format_price( $amount ) {
	if ( function_exists( 'ads_format_price' ) ) {
		return ads_format_price( $amount );
	}
	return number_format( (float) $amount, 0, ',', ' ' ) . ' FCFA';
}
