<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ADS_Post_Types {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_types' ), 5 );
		add_action( 'init', array( __CLASS__, 'register_taxonomies' ), 5 );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post_vehicule', array( __CLASS__, 'save_vehicle_meta' ) );
	}

	public static function register_post_types() {
		register_post_type(
			'vehicule',
			array(
				'labels'       => array(
					'name'               => 'Véhicules',
					'singular_name'      => 'Véhicule',
					'add_new'            => 'Ajouter un véhicule',
					'add_new_item'       => 'Ajouter un nouveau véhicule',
					'edit_item'          => 'Modifier le véhicule',
					'all_items'          => 'Tous les véhicules',
					'search_items'       => 'Rechercher un véhicule',
					'not_found'          => 'Aucun véhicule trouvé.',
				),
				'public'       => true,
				'has_archive'  => true,
				'menu_icon'    => 'dashicons-car',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'rewrite'      => array( 'slug' => 'vehicule' ),
				'show_in_rest' => true,
			)
		);

		register_post_type(
			'ads_reservation',
			array(
				'labels'       => array(
					'name'          => 'Réservations & Commandes',
					'singular_name' => 'Réservation',
					'all_items'     => 'Toutes les réservations',
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => false,
				'supports'     => array( 'title' ),
			)
		);
	}

	public static function register_taxonomies() {
		register_taxonomy(
			'vehicule_cat',
			'vehicule',
			array(
				'labels'       => array(
					'name'          => 'Catégories de Véhicules',
					'singular_name' => 'Catégorie',
				),
				'hierarchical' => true,
				'public'       => true,
				'rewrite'      => array( 'slug' => 'categorie-vehicule' ),
				'show_in_rest' => true,
			)
		);
	}

	public static function add_meta_boxes() {
		add_meta_box(
			'ads_vehicle_specs',
			'Caractéristiques & Tarification ADS AUTOMOBILE',
			array( __CLASS__, 'render_vehicle_meta_box' ),
			'vehicule',
			'normal',
			'high'
		);
	}

	public static function render_vehicle_meta_box( $post ) {
		wp_nonce_field( 'ads_save_vehicle_meta', 'ads_vehicle_nonce' );
		$meta = ads_get_vehicle_meta( $post->ID );
		?>
		<style>
			.ads-metabox-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; padding: 8px 0; }
			.ads-metabox-field label { display: block; font-weight: 600; margin-bottom: 4px; font-size: 12px; color: #1e293b; }
			.ads-metabox-field input, .ads-metabox-field select { width: 100%; padding: 6px 8px; border: 1px solid #cbd5e1; border-radius: 4px; }
		</style>
		<div class="ads-metabox-grid">
			<div class="ads-metabox-field">
				<label for="ads_mode">Type d'offre</label>
				<select name="ads_mode" id="ads_mode">
					<option value="location" <?php selected( $meta['mode'], 'location' ); ?>>Location uniquement</option>
					<option value="vente" <?php selected( $meta['mode'], 'vente' ); ?>>Vente uniquement</option>
					<option value="location_vente" <?php selected( $meta['mode'], 'location_vente' ); ?>>Location &amp; Vente</option>
				</select>
			</div>
			<div class="ads-metabox-field">
				<label for="ads_status">Statut du véhicule</label>
				<select name="ads_status" id="ads_status">
					<option value="disponible" <?php selected( $meta['status'], 'disponible' ); ?>>Disponible</option>
					<option value="loue" <?php selected( $meta['status'], 'loue' ); ?>>Actuellement Loué</option>
					<option value="reserve" <?php selected( $meta['status'], 'reserve' ); ?>>Réservé</option>
					<option value="vendu" <?php selected( $meta['status'], 'vendu' ); ?>>Vendu</option>
				</select>
			</div>
			<div class="ads-metabox-field">
				<label for="ads_featured">Mise en avant</label>
				<select name="ads_featured" id="ads_featured">
					<option value="0" <?php selected( $meta['featured'], '0' ); ?>>Standard</option>
					<option value="1" <?php selected( $meta['featured'], '1' ); ?>>Véhicule Vedette (Accueil)</option>
				</select>
			</div>
			<div class="ads-metabox-field">
				<label for="ads_brand">Marque</label>
				<input type="text" name="ads_brand" id="ads_brand" value="<?php echo esc_attr( $meta['brand'] ); ?>" placeholder="ex: Toyota, Mercedes-Benz" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_model">Modèle</label>
				<input type="text" name="ads_model" id="ads_model" value="<?php echo esc_attr( $meta['model'] ); ?>" placeholder="ex: Land Cruiser Prado" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_year">Année</label>
				<input type="number" name="ads_year" id="ads_year" value="<?php echo esc_attr( $meta['year'] ); ?>" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_daily_rate">Tarif Location / Jour (FCFA)</label>
				<input type="number" name="ads_daily_rate" id="ads_daily_rate" value="<?php echo esc_attr( $meta['daily_rate'] ); ?>" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_sale_price">Prix de Vente (FCFA)</label>
				<input type="number" name="ads_sale_price" id="ads_sale_price" value="<?php echo esc_attr( $meta['sale_price'] ); ?>" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_deposit">Caution Location (FCFA)</label>
				<input type="number" name="ads_deposit" id="ads_deposit" value="<?php echo esc_attr( $meta['deposit'] ); ?>" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_transmission">Boîte de vitesses</label>
				<select name="ads_transmission" id="ads_transmission">
					<option value="Automatique" <?php selected( $meta['transmission'], 'Automatique' ); ?>>Automatique</option>
					<option value="Manuelle" <?php selected( $meta['transmission'], 'Manuelle' ); ?>>Manuelle</option>
				</select>
			</div>
			<div class="ads-metabox-field">
				<label for="ads_fuel">Carburant</label>
				<select name="ads_fuel" id="ads_fuel">
					<option value="Diesel" <?php selected( $meta['fuel'], 'Diesel' ); ?>>Diesel</option>
					<option value="Essence" <?php selected( $meta['fuel'], 'Essence' ); ?>>Essence</option>
					<option value="Hybride" <?php selected( $meta['fuel'], 'Hybride' ); ?>>Hybride</option>
					<option value="Électrique" <?php selected( $meta['fuel'], 'Électrique' ); ?>>Électrique</option>
				</select>
			</div>
			<div class="ads-metabox-field">
				<label for="ads_mileage">Kilométrage (km)</label>
				<input type="number" name="ads_mileage" id="ads_mileage" value="<?php echo esc_attr( $meta['mileage'] ); ?>" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_seats">Places</label>
				<input type="number" name="ads_seats" id="ads_seats" value="<?php echo esc_attr( $meta['seats'] ); ?>" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_condition">État (Vente)</label>
				<select name="ads_condition" id="ads_condition">
					<option value="Neuf (0 km)" <?php selected( $meta['condition'], 'Neuf (0 km)' ); ?>>Neuf (0 km)</option>
					<option value="Occasion Certifiée" <?php selected( $meta['condition'], 'Occasion Certifiée' ); ?>>Occasion Certifiée</option>
					<option value="Import Europe / Dubaï" <?php selected( $meta['condition'], 'Import Europe / Dubaï' ); ?>>Import Europe / Dubaï</option>
				</select>
			</div>
			<div class="ads-metabox-field">
				<label for="ads_engine">Motorisation</label>
				<input type="text" name="ads_engine" id="ads_engine" value="<?php echo esc_attr( $meta['engine'] ); ?>" />
			</div>
			<div class="ads-metabox-field">
				<label for="ads_color">Couleur</label>
				<input type="text" name="ads_color" id="ads_color" value="<?php echo esc_attr( $meta['color'] ); ?>" />
			</div>
		</div>
		<?php
	}

	public static function save_vehicle_meta( $post_id ) {
		if ( ! isset( $_POST['ads_vehicle_nonce'] ) || ! wp_verify_nonce( $_POST['ads_vehicle_nonce'], 'ads_save_vehicle_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = array(
			'mode',
			'status',
			'featured',
			'brand',
			'model',
			'year',
			'daily_rate',
			'sale_price',
			'deposit',
			'transmission',
			'fuel',
			'mileage',
			'seats',
			'condition',
			'engine',
			'color',
		);

		foreach ( $fields as $field ) {
			if ( isset( $_POST[ 'ads_' . $field ] ) ) {
				update_post_meta( $post_id, '_ads_' . $field, sanitize_text_field( wp_unslash( $_POST[ 'ads_' . $field ] ) ) );
			}
		}
	}
}
