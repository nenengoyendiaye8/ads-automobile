<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ADS_Seeder {

	public static function run() {
		self::seed_categories();
		self::seed_vehicles();
		self::seed_pages();
	}

	private static function seed_categories() {
		$cats = array(
			'suv-4x4'          => 'SUV & 4x4',
			'berline-executive'=> 'Berline Executive',
			'crossover'        => 'Crossover Urbain',
			'pickup-utilitaire'=> 'Pick-up & Utilitaire',
			'prestige'         => 'Prestige & VIP',
		);

		foreach ( $cats as $slug => $name ) {
			if ( ! term_exists( $slug, 'vehicule_cat' ) ) {
				wp_insert_term( $name, 'vehicule_cat', array( 'slug' => $slug ) );
			}
		}
	}

	public static function seed_vehicles() {
		$existing = get_posts(
			array(
				'post_type'      => 'vehicule',
				'post_status'    => 'any',
				'posts_per_page' => 1,
			)
		);
		if ( ! empty( $existing ) ) {
			return;
		}

		$vehicles = array(
			array(
				'title'      => 'Range Rover Velar R-Dynamic',
				'cat'        => 'prestige',
				'excerpt'    => 'Alliance parfaite entre raffinement britannique, confort acoustique et prestance sur les axes de Dakar.',
				'mode'       => 'location_vente',
				'brand'      => 'Land Rover',
				'model'      => 'Range Rover Velar',
				'year'       => '2024',
				'daily_rate' => '135000',
				'sale_price' => '48500000',
				'deposit'    => '500000',
				'transmission'=> 'Automatique',
				'fuel'       => 'Diesel',
				'mileage'    => '14500',
				'seats'      => '5',
				'condition'  => 'Occasion Certifiée',
				'engine'     => '2.0L D200 MHEV',
				'color'      => 'Blanc Nacré',
				'featured'   => '1',
				'image_key'  => 'car-suv-luxury.jpg',
			),
			array(
				'title'      => 'Mercedes-Benz Classe C 220d AMG Line',
				'cat'        => 'berline-executive',
				'excerpt'    => 'Berline de direction par excellence : intérieur cuir, écran MBUX et conduite souple avec ou sans chauffeur.',
				'mode'       => 'location_vente',
				'brand'      => 'Mercedes-Benz',
				'model'      => 'Classe C 220d',
				'year'       => '2023',
				'daily_rate' => '95000',
				'sale_price' => '34900000',
				'deposit'    => '350000',
				'transmission'=> 'Automatique',
				'fuel'       => 'Diesel',
				'mileage'    => '22000',
				'seats'      => '5',
				'condition'  => 'Occasion Certifiée',
				'engine'     => '2.0L Turbo 200 ch',
				'color'      => 'Noir Obsidienne',
				'featured'   => '1',
				'image_key'  => 'car-sedan-exec.jpg',
			),
			array(
				'title'      => 'Toyota Land Cruiser Prado TX-L',
				'cat'        => 'suv-4x4',
				'excerpt'    => 'La référence absolue au Sénégal : 7 places, robustesse tout-terrain et fiabilité irréprochable.',
				'mode'       => 'location_vente',
				'brand'      => 'Toyota',
				'model'      => 'Land Cruiser Prado',
				'year'       => '2024',
				'daily_rate' => '110000',
				'sale_price' => '46000000',
				'deposit'    => '400000',
				'transmission'=> 'Automatique',
				'fuel'       => 'Diesel',
				'mileage'    => '18000',
				'seats'      => '7',
				'condition'  => 'Neuf (0 km)',
				'engine'     => '2.8L D-4D 4x4',
				'color'      => 'Gris Argent',
				'featured'   => '1',
				'image_key'  => 'car-4x4-prado.jpg',
			),
			array(
				'title'      => 'Peugeot 3008 GT Pack',
				'cat'        => 'crossover',
				'excerpt'    => 'SUV urbain agile et économique, idéal pour vos déplacements professionnels à Dakar, Diamniadio et Saly.',
				'mode'       => 'location_vente',
				'brand'      => 'Peugeot',
				'model'      => '3008 GT',
				'year'       => '2023',
				'daily_rate' => '55000',
				'sale_price' => '21500000',
				'deposit'    => '200000',
				'transmission'=> 'Automatique',
				'fuel'       => 'Essence',
				'mileage'    => '28500',
				'seats'      => '5',
				'condition'  => 'Occasion Certifiée',
				'engine'     => '1.6L PureTech 180',
				'color'      => 'Bleu Célèbes',
				'featured'   => '1',
				'image_key'  => 'car-compact-suv.jpg',
			),
			array(
				'title'      => 'Toyota Hilux Double Cabine 4x4',
				'cat'        => 'pickup-utilitaire',
				'excerpt'    => 'Conçu pour les chantiers, missions terrain et entreprises exigeantes. Climatisé, 4x4 intégral.',
				'mode'       => 'location_vente',
				'brand'      => 'Toyota',
				'model'      => 'Hilux Revo',
				'year'       => '2024',
				'daily_rate' => '75000',
				'sale_price' => '28900000',
				'deposit'    => '250000',
				'transmission'=> 'Manuelle',
				'fuel'       => 'Diesel',
				'mileage'    => '12000',
				'seats'      => '5',
				'condition'  => 'Occasion Certifiée',
				'engine'     => '2.4L D-4D 4WD',
				'color'      => 'Gris Graphite',
				'featured'   => '0',
				'image_key'  => 'car-pickup-hilux.jpg',
			),
			array(
				'title'      => 'Hyundai Tucson Hybrid N-Line',
				'cat'        => 'crossover',
				'excerpt'    => 'Design affûté, faible consommation hybride et équipements sécurité dernière génération.',
				'mode'       => 'vente',
				'brand'      => 'Hyundai',
				'model'      => 'Tucson',
				'year'       => '2025',
				'daily_rate' => '65000',
				'sale_price' => '26500000',
				'deposit'    => '200000',
				'transmission'=> 'Automatique',
				'fuel'       => 'Hybride',
				'mileage'    => '0',
				'seats'      => '5',
				'condition'  => 'Neuf (0 km)',
				'engine'     => '1.6L T-GDi Hybrid',
				'color'      => 'Bleu Nuit',
				'featured'   => '0',
				'image_key'  => 'car-compact-suv.jpg',
			),
			array(
				'title'      => 'Audi Q7 S-Line Quattro',
				'cat'        => 'prestige',
				'excerpt'    => 'Grand SUV 7 places d’exception disponible à la vente avec historique complet et garantie ADS.',
				'mode'       => 'vente',
				'brand'      => 'Audi',
				'model'      => 'Q7 S-Line',
				'year'       => '2023',
				'daily_rate' => '145000',
				'sale_price' => '52000000',
				'deposit'    => '500000',
				'transmission'=> 'Automatique',
				'fuel'       => 'Diesel',
				'mileage'    => '31000',
				'seats'      => '7',
				'condition'  => 'Import Europe / Dubaï',
				'engine'     => '3.0L V6 TDI',
				'color'      => 'Blanc Glacier',
				'featured'   => '0',
				'image_key'  => 'car-suv-luxury.jpg',
			),
			array(
				'title'      => 'BMW Série 5 530i Executive',
				'cat'        => 'berline-executive',
				'excerpt'    => 'Berline statutaire importée, finitions cuir Dakota, toit ouvrant et caméra 360°.',
				'mode'       => 'vente',
				'brand'      => 'BMW',
				'model'      => 'Série 5',
				'year'       => '2022',
				'daily_rate' => '90000',
				'sale_price' => '31500000',
				'deposit'    => '350000',
				'transmission'=> 'Automatique',
				'fuel'       => 'Essence',
				'mileage'    => '38000',
				'seats'      => '5',
				'condition'  => 'Import Europe / Dubaï',
				'engine'     => '2.0L TwinPower Turbo',
				'color'      => 'Noir Saphir',
				'featured'   => '0',
				'image_key'  => 'car-sedan-exec.jpg',
			),
		);

		foreach ( $vehicles as $v ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => 'vehicule',
					'post_status'  => 'publish',
					'post_title'   => $v['title'],
					'post_excerpt' => $v['excerpt'],
					'post_content' => $v['excerpt'] . "\n\nVéhicule inspecté sur 110 points de contrôle par les ateliers ADS AUTOMOBILE. Disponible immédiatement à Dakar avec possibilité d'assurance tous risques et d'entretien suivi.",
				)
			);

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				wp_set_object_terms( $post_id, $v['cat'], 'vehicule_cat' );
				$meta_keys = array( 'mode', 'brand', 'model', 'year', 'daily_rate', 'sale_price', 'deposit', 'transmission', 'fuel', 'mileage', 'seats', 'condition', 'engine', 'color', 'featured', 'image_key' );
				foreach ( $meta_keys as $k ) {
					update_post_meta( $post_id, '_ads_' . $k, $v[ $k ] );
				}
				update_post_meta( $post_id, '_ads_status', 'disponible' );
			}
		}
	}

	public static function seed_pages() {
		$pages = array(
			'accueil' => array(
				'title'    => 'Accueil',
				'template' => '',
			),
			'location' => array(
				'title'    => 'Location de Véhicules',
				'template' => 'page-templates/template-location.php',
			),
			'vente-voitures' => array(
				'title'    => 'Vente de Voitures',
				'template' => 'page-templates/template-vente.php',
			),
			'transport' => array(
				'title'    => 'Transport & Chauffeur',
				'template' => 'page-templates/template-transport.php',
			),
			'assurance' => array(
				'title'    => 'Assurance Auto',
				'template' => 'page-templates/template-assurance.php',
			),
			'commande' => array(
				'title'    => 'Panier & Réservation',
				'template' => 'page-templates/template-commande.php',
			),
			'contact' => array(
				'title'    => 'Contact & Agence',
				'template' => 'page-templates/template-contact.php',
			),
		);

		$created_ids = array();

		foreach ( $pages as $slug => $cfg ) {
			$existing = get_page_by_path( $slug );
			if ( $existing ) {
				$pid = $existing->ID;
			} else {
				$pid = wp_insert_post(
					array(
						'post_type'   => 'page',
						'post_status' => 'publish',
						'post_title'  => $cfg['title'],
						'post_name'   => $slug,
					)
				);
			}

			if ( $pid && ! is_wp_error( $pid ) ) {
				if ( ! empty( $cfg['template'] ) ) {
					update_post_meta( $pid, '_wp_page_template', $cfg['template'] );
				}
				$created_ids[ $slug ] = $pid;
			}
		}

		if ( ! empty( $created_ids['accueil'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $created_ids['accueil'] );
		}

		// Create primary navigation menu if not set.
		$menu_name = 'Menu Principal ADS';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			$order   = array(
				'accueil'        => 'Accueil',
				'location'       => 'Location',
				'vente-voitures' => 'Vente Voitures',
				'transport'      => 'Transport',
				'assurance'      => 'Assurance',
				'contact'        => 'Contact',
			);
			foreach ( $order as $slug => $label ) {
				if ( ! empty( $created_ids[ $slug ] ) ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'     => $label,
							'menu-item-object-id' => $created_ids[ $slug ],
							'menu-item-object'    => 'page',
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
					);
				}
			}
			$locations            = get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}
}
