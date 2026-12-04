<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ADS_REST_API {

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	public static function register_routes() {
		register_rest_route(
			'ads/v1',
			'/vehicles',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'get_vehicles' ),
					'permission_callback' => '__return_true',
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( __CLASS__, 'upsert_vehicle_from_erp' ),
					'permission_callback' => array( __CLASS__, 'verify_erp_key' ),
				),
			)
		);

		register_rest_route(
			'ads/v1',
			'/vehicles/(?P<id>\d+)',
			array(
				'methods'             => 'DELETE',
				'callback'            => array( __CLASS__, 'delete_vehicle_from_erp' ),
				'permission_callback' => array( __CLASS__, 'verify_erp_key' ),
			)
		);

		register_rest_route(
			'ads/v1',
			'/quote',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'get_quote' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'ads/v1',
			'/book',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'create_booking' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'ads/v1',
			'/bookings/status',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'update_booking_status_from_erp' ),
				'permission_callback' => array( __CLASS__, 'verify_erp_key' ),
			)
		);
	}

	public static function get_vehicles( WP_REST_Request $request ) {
		$mode         = sanitize_text_field( $request->get_param( 'mode' ) ?? '' );
		$category     = sanitize_text_field( $request->get_param( 'category' ) ?? '' );
		$brand        = sanitize_text_field( $request->get_param( 'brand' ) ?? '' );
		$transmission = sanitize_text_field( $request->get_param( 'transmission' ) ?? '' );
		$fuel         = sanitize_text_field( $request->get_param( 'fuel' ) ?? '' );
		$max_price    = (float) ( $request->get_param( 'max_price' ) ?? 0 );
		$start_date   = sanitize_text_field( $request->get_param( 'start_date' ) ?? '' );
		$end_date     = sanitize_text_field( $request->get_param( 'end_date' ) ?? '' );

		$args = array(
			'post_type'      => 'vehicule',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		);

		if ( $category ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'vehicule_cat',
					'field'    => 'slug',
					'terms'    => $category,
				),
			);
		}

		$posts  = get_posts( $args );
		$result = array();

		foreach ( $posts as $post ) {
			$meta = ads_get_vehicle_meta( $post->ID );

			if ( 'location' === $mode && ! in_array( $meta['mode'], array( 'location', 'location_vente' ), true ) ) {
				continue;
			}
			if ( 'vente' === $mode && ! in_array( $meta['mode'], array( 'vente', 'location_vente' ), true ) ) {
				continue;
			}
			if ( $brand && strtolower( $meta['brand'] ) !== strtolower( $brand ) ) {
				continue;
			}
			if ( $transmission && strtolower( $meta['transmission'] ) !== strtolower( $transmission ) ) {
				continue;
			}
			if ( $fuel && strtolower( $meta['fuel'] ) !== strtolower( $fuel ) ) {
				continue;
			}

			if ( $max_price > 0 ) {
				$price_to_check = ( 'vente' === $mode ) ? (float) $meta['sale_price'] : (float) $meta['daily_rate'];
				if ( $price_to_check > $max_price ) {
					continue;
				}
			}

			$date_available = true;
			if ( $start_date && $end_date && 'location' === $mode ) {
				$avail = ADS_Booking_Engine::check_availability( $post->ID, $start_date, $end_date );
				if ( is_wp_error( $avail ) ) {
					$date_available = false;
				}
			}

			$terms = wp_get_post_terms( $post->ID, 'vehicule_cat', array( 'fields' => 'names' ) );

			$result[] = array(
				'id'                   => $post->ID,
				'title'                => $post->post_title,
				'permalink'            => get_permalink( $post->ID ),
				'excerpt'              => wp_strip_all_tags( $post->post_excerpt ? $post->post_excerpt : wp_trim_words( $post->post_content, 20 ) ),
				'image'                => ads_get_vehicle_image_url( $post->ID ),
				'categories'           => is_wp_error( $terms ) ? array() : $terms,
				'meta'                 => $meta,
				'formatted_daily_rate' => ads_format_price( $meta['daily_rate'] ),
				'formatted_sale_price' => ads_format_price( $meta['sale_price'] ),
				'date_available'       => $date_available,
			);
		}

		return rest_ensure_response( $result );
	}

	public static function get_quote( WP_REST_Request $request ) {
		$params     = $request->get_json_params();
		if ( empty( $params ) ) {
			$params = $request->get_params();
		}
		$vehicle_id = absint( $params['vehicle_id'] ?? 0 );
		$start_date = sanitize_text_field( $params['start_date'] ?? '' );
		$end_date   = sanitize_text_field( $params['end_date'] ?? '' );

		$quote = ADS_Booking_Engine::calculate_rental_quote( $vehicle_id, $start_date, $end_date, $params );
		if ( is_wp_error( $quote ) ) {
			return new WP_REST_Response( array( 'message' => $quote->get_error_message() ), 400 );
		}

		return rest_ensure_response( $quote );
	}

	public static function create_booking( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( empty( $params ) ) {
			$params = $request->get_params();
		}

		$result = ADS_Booking_Engine::create_reservation( $params );
		if ( is_wp_error( $result ) ) {
			return new WP_REST_Response( array( 'message' => $result->get_error_message() ), 400 );
		}

		return rest_ensure_response( $result );
	}

	public static function verify_erp_key( WP_REST_Request $request ) {
		$expected = get_option( 'ads_erp_api_key', 'ADS-ERP-2026-KEY' );
		$provided = $request->get_header( 'X-ADS-ERP-Key' );
		if ( ! $provided || ! hash_equals( (string) $expected, (string) $provided ) ) {
			return new WP_Error( 'rest_forbidden', 'Clé API ERP invalide.', array( 'status' => 403 ) );
		}
		return true;
	}

	public static function upsert_vehicle_from_erp( WP_REST_Request $request ) {
		$p     = $request->get_json_params();
		$wp_id = absint( $p['wp_id'] ?? 0 );
		$title = sanitize_text_field( $p['title'] ?? '' );
		if ( ! $title ) {
			return new WP_REST_Response( array( 'message' => 'Titre véhicule requis.' ), 400 );
		}

		$post_data = array(
			'post_type'    => 'vehicule',
			'post_status'  => ( ! empty( $p['publish_on_site'] ) ? 'publish' : 'draft' ),
			'post_title'   => $title,
			'post_excerpt' => sanitize_textarea_field( $p['excerpt'] ?? '' ),
		);

		if ( $wp_id && get_post( $wp_id ) ) {
			$post_data['ID'] = $wp_id;
			$post_id         = wp_update_post( $post_data, true );
		} else {
			$post_id = wp_insert_post( $post_data, true );
		}

		if ( is_wp_error( $post_id ) ) {
			return new WP_REST_Response( array( 'message' => $post_id->get_error_message() ), 500 );
		}

		if ( ! empty( $p['category'] ) ) {
			wp_set_object_terms( $post_id, sanitize_text_field( $p['category'] ), 'vehicule_cat' );
		}

		$meta_fields = array(
			'mode', 'status', 'brand', 'model', 'year', 'daily_rate', 'sale_price',
			'deposit', 'transmission', 'fuel', 'mileage', 'seats', 'condition',
			'engine', 'color', 'featured', 'image_key',
		);
		foreach ( $meta_fields as $key ) {
			if ( isset( $p[ $key ] ) ) {
				update_post_meta( $post_id, '_ads_' . $key, sanitize_text_field( (string) $p[ $key ] ) );
			}
		}
		if ( ! empty( $p['image_url'] ) ) {
			update_post_meta( $post_id, '_ads_external_image_url', esc_url_raw( $p['image_url'] ) );
		}

		return rest_ensure_response(
			array(
				'ok'        => true,
				'wp_id'     => $post_id,
				'permalink' => get_permalink( $post_id ),
			)
		);
	}

	public static function delete_vehicle_from_erp( WP_REST_Request $request ) {
		$wp_id = absint( $request['id'] );
		if ( $wp_id && get_post( $wp_id ) ) {
			wp_trash_post( $wp_id );
		}
		return rest_ensure_response( array( 'ok' => true, 'wp_id' => $wp_id ) );
	}

	public static function update_booking_status_from_erp( WP_REST_Request $request ) {
		$p      = $request->get_json_params();
		$ref    = sanitize_text_field( $p['reference'] ?? '' );
		$status = sanitize_text_field( $p['status'] ?? '' );
		if ( ! $ref || ! $status ) {
			return new WP_REST_Response( array( 'message' => 'Référence et statut requis.' ), 400 );
		}

		$posts = get_posts(
			array(
				'post_type'      => 'ads_reservation',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'meta_key'       => '_ads_res_reference',
				'meta_value'     => $ref,
			)
		);

		if ( empty( $posts ) ) {
			return rest_ensure_response( array( 'ok' => false, 'message' => 'Réservation WP introuvable.' ) );
		}

		$res_id     = $posts[0]->ID;
		$vehicle_id = (int) get_post_meta( $res_id, '_ads_res_vehicle_id', true );
		update_post_meta( $res_id, '_ads_res_status', $status );

		if ( $vehicle_id ) {
			if ( 'en_cours' === $status ) {
				update_post_meta( $vehicle_id, '_ads_status', 'loue' );
			} elseif ( 'confirmee' === $status ) {
				update_post_meta( $vehicle_id, '_ads_status', 'reserve' );
			} elseif ( in_array( $status, array( 'terminee', 'annulee' ), true ) ) {
				update_post_meta( $vehicle_id, '_ads_status', 'disponible' );
			}
		}

		return rest_ensure_response(
			array(
				'ok'         => true,
				'res_id'     => $res_id,
				'reference'  => $ref,
				'status'     => $status,
				'vehicle_id' => $vehicle_id,
			)
		);
	}
}
