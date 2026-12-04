<?php
/**
 * Plugin Name: ADS Automobile Core
 * Plugin URI:  https://adsauto.local
 * Description: Moteur métier complet pour ADS AUTOMOBILE : gestion de parc automobile (Location & Vente), moteur de réservation temps réel sans double-réservation, calculateur de transport VTC et simulateur d'assurance.
 * Version:     1.0.0
 * Author:      ADS AUTOMOBILE
 * Text Domain: ads-auto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ADS_CORE_VERSION', '1.0.0' );
define( 'ADS_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'ADS_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once ADS_CORE_PATH . 'includes/class-ads-post-types.php';
require_once ADS_CORE_PATH . 'includes/class-ads-booking-engine.php';
require_once ADS_CORE_PATH . 'includes/class-ads-rest-api.php';
require_once ADS_CORE_PATH . 'includes/class-ads-seeder.php';
require_once ADS_CORE_PATH . 'admin/class-ads-admin.php';

/**
 * Bootstrap plugin classes.
 */
function ads_core_init() {
	ADS_Post_Types::init();
	ADS_REST_API::init();
	if ( is_admin() ) {
		ADS_Admin::init();
	}
}
add_action( 'init', 'ads_core_init', 0 );

/**
 * Activation hook: register CPTs, seed demo fleet & pages, flush permalinks.
 */
function ads_core_activate() {
	ADS_Post_Types::register_post_types();
	ADS_Post_Types::register_taxonomies();
	ADS_Seeder::run();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ads_core_activate' );

/**
 * Deactivation hook.
 */
function ads_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'ads_core_deactivate' );

/**
 * Helper to format FCFA prices cleanly.
 */
function ads_format_price( $amount ) {
	$num = (float) $amount;
	return number_format( $num, 0, ',', ' ' ) . ' FCFA';
}

/**
 * Retrieve vehicle metadata with defaults.
 */
function ads_get_vehicle_meta( $post_id ) {
	$defaults = array(
		'mode'          => 'location_vente', // location | vente | location_vente
		'brand'         => '',
		'model'         => '',
		'year'          => date( 'Y' ),
		'transmission'  => 'Automatique',
		'fuel'          => 'Diesel',
		'seats'         => '5',
		'doors'         => '5',
		'mileage'       => '0',
		'condition'     => 'Occasion Certifiée',
		'daily_rate'    => '45000',
		'sale_price'    => '0',
		'deposit'       => '150000',
		'status'        => 'disponible', // disponible | loue | reserve | vendu
		'featured'      => '0',
		'image_key'     => 'car-suv-luxury.png',
		'color'         => 'Noir Obsidienne',
		'engine'        => '2.0L Turbo',
		'plate'         => '',
	);

	$meta = array();
	foreach ( $defaults as $key => $default ) {
		$val          = get_post_meta( $post_id, '_ads_' . $key, true );
		$meta[ $key ] = ( '' !== $val ) ? $val : $default;
	}

	return $meta;
}

/**
 * Get vehicle display image URL (custom featured image or bundled studio photo).
 */
function ads_get_vehicle_image_url( $post_id ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $url ) {
			return $url;
		}
	}

	$ext_url = get_post_meta( $post_id, '_ads_external_image_url', true );
	if ( $ext_url ) {
		return esc_url_raw( $ext_url );
	}

	$image_key = get_post_meta( $post_id, '_ads_image_key', true );
	if ( ! $image_key ) {
		$image_key = 'car-suv-luxury.png';
	}

	$theme_img = get_template_directory_uri() . '/assets/images/' . sanitize_file_name( $image_key );
	return $theme_img;
}
