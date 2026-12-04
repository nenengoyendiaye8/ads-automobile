<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ADS_Booking_Engine {

	/**
	 * Check whether a vehicle is available for a given date range.
	 */
	public static function check_availability( $vehicle_id, $start_date, $end_date ) {
		$vehicle = get_post( $vehicle_id );
		if ( ! $vehicle || 'vehicule' !== $vehicle->post_type ) {
			return new WP_Error( 'invalid_vehicle', 'Véhicule introuvable.' );
		}

		$status = get_post_meta( $vehicle_id, '_ads_status', true );
		if ( 'vendu' === $status ) {
			return new WP_Error( 'vehicle_sold', 'Ce véhicule a déjà été vendu.' );
		}

		$start_ts = strtotime( $start_date );
		$end_ts   = strtotime( $end_date );

		if ( ! $start_ts || ! $end_ts || $end_ts <= $start_ts ) {
			return new WP_Error( 'invalid_dates', 'La date de retour doit être postérieure à la date de départ.' );
		}

		$existing = get_posts(
			array(
				'post_type'      => 'ads_reservation',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'meta_query'     => array(
					'relation' => 'AND',
					array(
						'key'   => '_ads_res_vehicle_id',
						'value' => (int) $vehicle_id,
					),
					array(
						'key'   => '_ads_res_type',
						'value' => 'location',
					),
					array(
						'key'     => '_ads_res_status',
						'value'   => array( 'en_attente', 'confirmee', 'en_cours' ),
						'compare' => 'IN',
					),
				),
			)
		);

		foreach ( $existing as $res ) {
			$res_start = strtotime( get_post_meta( $res->ID, '_ads_res_start_date', true ) );
			$res_end   = strtotime( get_post_meta( $res->ID, '_ads_res_end_date', true ) );
			if ( $res_start && $res_end ) {
				if ( $start_ts < $res_end && $end_ts > $res_start ) {
					return new WP_Error(
						'date_conflict',
						sprintf(
							'Ce véhicule est déjà réservé du %s au %s. Veuillez choisir d’autres dates ou un autre véhicule.',
							date_i18n( 'd/m/Y', $res_start ),
							date_i18n( 'd/m/Y', $res_end )
						)
					);
				}
			}
		}

		return true;
	}

	/**
	 * Calculate rental pricing breakdown with tiered discounts, pickup/return, chauffeur zone & 50% acompte.
	 */
	public static function calculate_rental_quote( $vehicle_id, $start_date, $end_date, $options = array() ) {
		$avail = self::check_availability( $vehicle_id, $start_date, $end_date );
		if ( is_wp_error( $avail ) ) {
			return $avail;
		}

		$meta       = ads_get_vehicle_meta( $vehicle_id );
		$daily_rate = (float) $meta['daily_rate'];
		$deposit    = (float) $meta['deposit'];

		$start_ts = strtotime( $start_date );
		$end_ts   = strtotime( $end_date );
		$days     = max( 1, (int) ceil( ( $end_ts - $start_ts ) / DAY_IN_SECONDS ) );

		$base_subtotal = $days * $daily_rate;

		// Tiered duration discount.
		$discount_rate = 0;
		if ( $days >= 21 ) {
			$discount_rate = 0.20;
		} elseif ( $days >= 7 ) {
			$discount_rate = 0.10;
		}
		$discount_amount = round( $base_subtotal * $discount_rate );

		// Chauffeur option.
		$with_driver = ! empty( $options['driver'] ) && 'false' !== $options['driver'];
		$driver_fee  = $with_driver ? ( $days * 25000 ) : 0;

		// Insurance option.
		$insurance = isset( $options['insurance'] ) ? sanitize_text_field( $options['insurance'] ) : 'tiers';
		$ins_daily = 0;
		if ( 'confort' === $insurance ) {
			$ins_daily = 10000;
		} elseif ( 'tous_risques' === $insurance ) {
			$ins_daily = 18000;
		}
		$insurance_fee = $days * $ins_daily;

		// Pickup & Return locations.
		$pickup_loc  = isset( $options['pickup_location'] ) ? sanitize_text_field( $options['pickup_location'] ) : 'Agence Dakar Plateau';
		$return_loc  = isset( $options['return_location'] ) ? sanitize_text_field( $options['return_location'] ) : $pickup_loc;
		$aibd_pickup = ( false !== stripos( $pickup_loc, 'AIBD' ) ) ? 25000 : 0;
		$aibd_return = ( false !== stripos( $return_loc, 'AIBD' ) ) ? 25000 : 0;
		$aibd_fee    = $aibd_pickup + $aibd_return;

		$gps_fee       = ( ! empty( $options['gps'] ) && 'false' !== $options['gps'] ) ? ( $days * 5000 ) : 0;
		$baby_seat_fee = ( ! empty( $options['baby_seat'] ) && 'false' !== $options['baby_seat'] ) ? ( $days * 5000 ) : 0;

		$total      = $base_subtotal - $discount_amount + $driver_fee + $insurance_fee + $aibd_fee + $gps_fee + $baby_seat_fee;
		$acompte_50 = round( $total * 0.5 );
		$solde      = $total - $acompte_50;

		return array(
			'available'           => true,
			'days'                => $days,
			'daily_rate'          => $daily_rate,
			'base_subtotal'       => $base_subtotal,
			'discount_rate'       => $discount_rate * 100,
			'discount_amount'     => $discount_amount,
			'driver_fee'          => $driver_fee,
			'insurance_fee'       => $insurance_fee,
			'aibd_fee'            => $aibd_fee,
			'gps_fee'             => $gps_fee,
			'baby_seat_fee'       => $baby_seat_fee,
			'deposit'             => $deposit,
			'total'               => $total,
			'acompte_50'          => $acompte_50,
			'solde_restant'       => $solde,
			'formatted_total'     => ads_format_price( $total ),
			'formatted_acompte'   => ads_format_price( $acompte_50 ),
			'formatted_solde'     => ads_format_price( $solde ),
			'tier_week_total'     => ads_format_price( round( $daily_rate * 7 * 0.9 ) ),
			'tier_week_saving'    => ads_format_price( round( $daily_rate * 7 * 0.1 ) ),
			'tier_month_total'    => ads_format_price( round( $daily_rate * 30 * 0.8 ) ),
			'tier_month_saving'   => ads_format_price( round( $daily_rate * 30 * 0.2 ) ),
		);
	}

	/**
	 * Handle optional uploaded documents securely.
	 */
	private static function handle_uploaded_docs( $post_id ) {
		if ( empty( $_FILES ) ) {
			return;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		$doc_keys = array( 'cni_file', 'permis_file', 'carte_grise_file' );
		$allowed  = array( 'image/jpeg', 'image/png', 'application/pdf' );

		foreach ( $doc_keys as $key ) {
			if ( ! empty( $_FILES[ $key ]['name'] ) && 0 === (int) $_FILES[ $key ]['error'] ) {
				if ( $_FILES[ $key ]['size'] > 8 * 1024 * 1024 ) {
					continue;
				}
				$uploaded = wp_handle_upload(
					$_FILES[ $key ],
					array(
						'test_form' => false,
						'mimes'     => array(
							'jpg|jpeg|jpe' => 'image/jpeg',
							'png'          => 'image/png',
							'pdf'          => 'application/pdf',
						),
					)
				);
				if ( ! empty( $uploaded['url'] ) && empty( $uploaded['error'] ) ) {
					update_post_meta( $post_id, '_ads_res_' . $key, esc_url_raw( $uploaded['url'] ) );
				}
			}
		}
	}

	/**
	 * Create a reservation / purchase order / transport / insurance request.
	 */
	public static function create_reservation( $data ) {
		$type = isset( $data['type'] ) ? sanitize_text_field( $data['type'] ) : 'location';

		$customer_name  = sanitize_text_field( $data['customer_name'] ?? '' );
		$customer_phone = sanitize_text_field( $data['customer_phone'] ?? '' );
		$customer_email = sanitize_email( $data['customer_email'] ?? '' );

		if ( empty( $customer_name ) || empty( $customer_phone ) ) {
			return new WP_Error( 'missing_customer', 'Veuillez renseigner votre nom complet et votre numéro de téléphone.' );
		}

		$vehicle_id = isset( $data['vehicle_id'] ) ? absint( $data['vehicle_id'] ) : 0;
		$total      = 0;
		$summary    = '';
		$acompte    = 0;

		if ( 'location' === $type ) {
			$start_date = sanitize_text_field( $data['start_date'] ?? '' );
			$end_date   = sanitize_text_field( $data['end_date'] ?? '' );
			$quote      = self::calculate_rental_quote( $vehicle_id, $start_date, $end_date, $data );
			if ( is_wp_error( $quote ) ) {
				return $quote;
			}
			$total   = $quote['total'];
			$acompte = $quote['acompte_50'];
			$st_time = sanitize_text_field( $data['start_time'] ?? '09:00' );
			$en_time = sanitize_text_field( $data['end_time'] ?? '09:00' );
			$summary = sprintf(
				'Location %s (%d jours : %s %s au %s %s)',
				get_the_title( $vehicle_id ),
				$quote['days'],
				$start_date,
				$st_time,
				$end_date,
				$en_time
			);
		} elseif ( 'vente' === $type ) {
			if ( ! $vehicle_id || 'vehicule' !== get_post_type( $vehicle_id ) ) {
				return new WP_Error( 'invalid_vehicle', 'Véhicule introuvable.' );
			}
			$meta    = ads_get_vehicle_meta( $vehicle_id );
			$total   = (float) $meta['sale_price'];
			$summary = sprintf( 'Achat / Réservation Vente : %s', get_the_title( $vehicle_id ) );
		} elseif ( 'transport' === $type ) {
			$total   = (float) ( $data['estimated_price'] ?? 35000 );
			$summary = sprintf(
				'Transport %s : %s → %s',
				sanitize_text_field( $data['service_tier'] ?? 'Transfert VIP' ),
				sanitize_text_field( $data['origin'] ?? 'Dakar' ),
				sanitize_text_field( $data['destination'] ?? 'AIBD' )
			);
		} elseif ( 'assurance' === $type ) {
			$total   = (float) ( $data['estimated_price'] ?? 0 );
			$summary = sprintf(
				'Devis Assurance Auto (%s) — %s',
				sanitize_text_field( $data['formula'] ?? 'Tous Risques' ),
				sanitize_text_field( $data['vehicle_info'] ?? 'Véhicule particulier' )
			);
		}

		$reference = 'ADS-' . gmdate( 'Y' ) . '-' . strtoupper( wp_generate_password( 5, false, false ) );

		$post_id = wp_insert_post(
			array(
				'post_type'   => 'ads_reservation',
				'post_status' => 'publish',
				'post_title'  => $reference . ' — ' . $customer_name,
			)
		);

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		update_post_meta( $post_id, '_ads_res_reference', $reference );
		update_post_meta( $post_id, '_ads_res_type', $type );
		update_post_meta( $post_id, '_ads_res_status', 'en_attente' );
		update_post_meta( $post_id, '_ads_res_vehicle_id', $vehicle_id );
		update_post_meta( $post_id, '_ads_res_customer_name', $customer_name );
		update_post_meta( $post_id, '_ads_res_customer_phone', $customer_phone );
		update_post_meta( $post_id, '_ads_res_customer_email', $customer_email );
		update_post_meta( $post_id, '_ads_res_total', $total );
		update_post_meta( $post_id, '_ads_res_acompte', $acompte );
		update_post_meta( $post_id, '_ads_res_summary', $summary );
		update_post_meta( $post_id, '_ads_res_payment_method', sanitize_text_field( $data['payment_method'] ?? 'Wave / Orange Money / Agence' ) );
		update_post_meta( $post_id, '_ads_res_notes', sanitize_textarea_field( $data['notes'] ?? '' ) );

		if ( 'location' === $type ) {
			update_post_meta( $post_id, '_ads_res_start_date', sanitize_text_field( $data['start_date'] ) );
			update_post_meta( $post_id, '_ads_res_end_date', sanitize_text_field( $data['end_date'] ) );
			update_post_meta( $post_id, '_ads_res_start_time', sanitize_text_field( $data['start_time'] ?? '09:00' ) );
			update_post_meta( $post_id, '_ads_res_end_time', sanitize_text_field( $data['end_time'] ?? '09:00' ) );
			update_post_meta( $post_id, '_ads_res_pickup', sanitize_text_field( $data['pickup_location'] ?? 'Agence Dakar Plateau' ) );
			update_post_meta( $post_id, '_ads_res_return', sanitize_text_field( $data['return_location'] ?? 'Agence Dakar Plateau' ) );
			update_post_meta( $post_id, '_ads_res_pickup_address', sanitize_text_field( $data['pickup_address'] ?? '' ) );
			update_post_meta( $post_id, '_ads_res_driver', ( ! empty( $data['driver'] ) && 'false' !== $data['driver'] ) ? 'Oui' : 'Non' );
			update_post_meta( $post_id, '_ads_res_driver_zone', sanitize_text_field( $data['driver_zone'] ?? 'dakar' ) );
			update_post_meta( $post_id, '_ads_res_driver_lodging', sanitize_text_field( $data['driver_lodging'] ?? 'client' ) );
			update_post_meta( $post_id, '_ads_res_insurance', sanitize_text_field( $data['insurance'] ?? 'tiers' ) );
		}

		self::handle_uploaded_docs( $post_id );

		// Push reservation in real time to ADS AUTOMOBILE ERP.
		$erp_url = get_option( 'ads_erp_webhook_url', 'http://localhost:3400/api/webhooks/wp-booking' );
		$erp_key = get_option( 'ads_erp_api_key', 'ADS-ERP-2026-KEY' );
		if ( $erp_url ) {
			wp_remote_post(
				$erp_url,
				array(
					'timeout'  => 4,
					'blocking' => true,
					'headers'  => array(
						'Content-Type'  => 'application/json',
						'X-ADS-ERP-Key' => $erp_key,
					),
					'body'     => wp_json_encode(
						array(
							'wp_reservation_id' => $post_id,
							'reference'         => $reference,
							'type'              => $type,
							'vehicle_wp_id'     => $vehicle_id,
							'vehicle_title'     => $vehicle_id ? get_the_title( $vehicle_id ) : '',
							'customer_name'     => $customer_name,
							'customer_phone'    => $customer_phone,
							'customer_email'    => $customer_email,
							'start_date'        => sanitize_text_field( $data['start_date'] ?? '' ),
							'end_date'          => sanitize_text_field( $data['end_date'] ?? '' ),
							'start_time'        => sanitize_text_field( $data['start_time'] ?? '09:00' ),
							'end_time'          => sanitize_text_field( $data['end_time'] ?? '18:00' ),
							'pickup_location'   => sanitize_text_field( $data['pickup_location'] ?? 'Agence Dakar Plateau' ),
							'return_location'   => sanitize_text_field( $data['return_location'] ?? 'Agence Dakar Plateau' ),
							'with_driver'       => ( ! empty( $data['driver'] ) && 'false' !== $data['driver'] ),
							'insurance_plan'    => sanitize_text_field( $data['insurance'] ?? 'tiers' ),
							'total'             => $total,
							'acompte'           => $acompte,
							'payment_method'    => sanitize_text_field( $data['payment_method'] ?? 'Wave' ),
							'notes'             => sanitize_textarea_field( $data['notes'] ?? '' ),
						)
					),
				)
			);
		}

		return array(
			'id'                => $post_id,
			'reference'         => $reference,
			'type'              => $type,
			'summary'           => $summary,
			'total'             => $total,
			'acompte_50'        => $acompte,
			'formatted_total'   => ads_format_price( $total ),
			'formatted_acompte' => ads_format_price( $acompte ),
			'status'            => 'en_attente',
			'customer_name'     => $customer_name,
			'customer_phone'    => $customer_phone,
			'created_at'        => current_time( 'd/m/Y H:i' ),
		);
	}
}
