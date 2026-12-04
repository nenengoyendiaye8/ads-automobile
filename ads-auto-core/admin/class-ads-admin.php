<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ADS_Admin {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_post_ads_update_res_status', array( __CLASS__, 'handle_status_update' ) );
		add_action( 'admin_post_ads_reseed_data', array( __CLASS__, 'handle_reseed' ) );
	}

	public static function register_menu() {
		add_menu_page(
			'ADS AUTOMOBILE',
			'ADS Automobile',
			'manage_options',
			'ads-automobile-dashboard',
			array( __CLASS__, 'render_dashboard' ),
			'dashicons-performance',
			3
		);

		add_submenu_page(
			'ads-automobile-dashboard',
			'Tableau de bord ADS',
			'Tableau de bord',
			'manage_options',
			'ads-automobile-dashboard',
			array( __CLASS__, 'render_dashboard' )
		);

		add_submenu_page(
			'ads-automobile-dashboard',
			'Réservations & Commandes',
			'Réservations & Ventes',
			'manage_options',
			'edit.php?post_type=ads_reservation'
		);
	}

	public static function handle_status_update() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ads_res_status_nonce' ) ) {
			wp_die( 'Accès refusé.' );
		}
		$res_id = absint( $_POST['res_id'] ?? 0 );
		$status = sanitize_text_field( $_POST['new_status'] ?? 'en_attente' );
		if ( $res_id ) {
			update_post_meta( $res_id, '_ads_res_status', $status );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=ads-automobile-dashboard&updated=1' ) );
		exit;
	}

	public static function handle_reseed() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ads_reseed_nonce' ) ) {
			wp_die( 'Accès refusé.' );
		}
		ADS_Seeder::run();
		wp_safe_redirect( admin_url( 'admin.php?page=ads-automobile-dashboard&seeded=1' ) );
		exit;
	}

	public static function render_dashboard() {
		$vehicles     = get_posts( array( 'post_type' => 'vehicule', 'posts_per_page' => -1 ) );
		$reservations = get_posts( array( 'post_type' => 'ads_reservation', 'posts_per_page' => 25, 'orderby' => 'date', 'order' => 'DESC' ) );

		$avail_count = 0;
		foreach ( $vehicles as $v ) {
			if ( 'disponible' === get_post_meta( $v->ID, '_ads_status', true ) ) {
				$avail_count++;
			}
		}
		?>
		<div class="wrap" style="max-width: 1240px;">
			<div style="background: #061121; color: #fff; padding: 24px 28px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; margin: 16px 0 24px;">
				<div>
					<h1 style="color: #fff; margin: 0 0 6px; font-size: 24px;">ADS AUTOMOBILE — Centre de Contrôle</h1>
					<p style="margin: 0; color: #94a3b8;">Location, Vente de Voitures, Transport VIP &amp; Assurance Auto • +221 77 643 02 62</p>
				</div>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'ads_reseed_nonce' ); ?>
					<input type="hidden" name="action" value="ads_reseed_data" />
					<button type="submit" class="button button-primary" style="background: #F26522; border-color: #F26522; padding: 6px 16px; height: auto;">Vérifier / Initialiser Pages &amp; Parc</button>
				</form>
			</div>

			<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
				<div style="background:#fff; padding:20px; border-radius:8px; border:1px solid #e2e8f0;">
					<div style="color:#64748b; font-size:12px; text-transform:uppercase; font-weight:700;">Parc Total</div>
					<div style="font-size:28px; font-weight:800; color:#061121; margin-top:6px;"><?php echo count( $vehicles ); ?></div>
				</div>
				<div style="background:#fff; padding:20px; border-radius:8px; border:1px solid #e2e8f0;">
					<div style="color:#64748b; font-size:12px; text-transform:uppercase; font-weight:700;">Disponibles</div>
					<div style="font-size:28px; font-weight:800; color:#059669; margin-top:6px;"><?php echo (int) $avail_count; ?></div>
				</div>
				<div style="background:#fff; padding:20px; border-radius:8px; border:1px solid #e2e8f0;">
					<div style="color:#64748b; font-size:12px; text-transform:uppercase; font-weight:700;">Dossiers Clients</div>
					<div style="font-size:28px; font-weight:800; color:#0B4EA2; margin-top:6px;"><?php echo count( $reservations ); ?></div>
				</div>
				<div style="background:#fff; padding:20px; border-radius:8px; border:1px solid #e2e8f0;">
					<div style="color:#64748b; font-size:12px; text-transform:uppercase; font-weight:700;">Actions Rapides</div>
					<div style="margin-top:8px;">
						<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=vehicule' ) ); ?>" class="button">+ Ajouter un véhicule</a>
					</div>
				</div>
			</div>

			<div style="background:#fff; padding:20px; border-radius:8px; border:1px solid #e2e8f0;">
				<h2 style="margin-top:0;">Dernières Réservations, Ventes, Transports &amp; Assurances</h2>
				<?php if ( empty( $reservations ) ) : ?>
					<p style="color:#64748b;">Aucune demande enregistrée pour le moment. Les commandes passées sur le site apparaîtront ici instantanément.</p>
				<?php else : ?>
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th>Référence</th>
								<th>Type</th>
								<th>Client</th>
								<th>Détails &amp; Options</th>
								<th>Montant / Acompte</th>
								<th>Pièces</th>
								<th>Statut</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $reservations as $r ) :
								$ref      = get_post_meta( $r->ID, '_ads_res_reference', true );
								$type     = get_post_meta( $r->ID, '_ads_res_type', true );
								$cname    = get_post_meta( $r->ID, '_ads_res_customer_name', true );
								$cphone   = get_post_meta( $r->ID, '_ads_res_customer_phone', true );
								$summary  = get_post_meta( $r->ID, '_ads_res_summary', true );
								$total    = get_post_meta( $r->ID, '_ads_res_total', true );
								$acompte  = get_post_meta( $r->ID, '_ads_res_acompte', true );
								$status   = get_post_meta( $r->ID, '_ads_res_status', true );
								$cni      = get_post_meta( $r->ID, '_ads_res_cni_file', true );
								$permis   = get_post_meta( $r->ID, '_ads_res_permis_file', true );
								$cg       = get_post_meta( $r->ID, '_ads_res_carte_grise_file', true );
								$pickup   = get_post_meta( $r->ID, '_ads_res_pickup', true );
								$ret      = get_post_meta( $r->ID, '_ads_res_return', true );
								$driver   = get_post_meta( $r->ID, '_ads_res_driver', true );
								$dzone    = get_post_meta( $r->ID, '_ads_res_driver_zone', true );
							?>
								<tr>
									<td><strong><?php echo esc_html( $ref ); ?></strong></td>
									<td><?php echo esc_html( strtoupper( $type ) ); ?></td>
									<td><strong><?php echo esc_html( $cname ); ?></strong><br><small><?php echo esc_html( $cphone ); ?></small></td>
									<td>
										<?php echo esc_html( $summary ); ?>
										<?php if ( 'location' === $type ) : ?>
											<br><small>Retrait: <?php echo esc_html( $pickup ); ?> → Retour: <?php echo esc_html( $ret ); ?> | Chauffeur: <?php echo esc_html( $driver ); ?> (<?php echo esc_html( $dzone ); ?>)</small>
										<?php endif; ?>
									</td>
									<td>
										<strong><?php echo esc_html( ads_format_price( $total ) ); ?></strong>
										<?php if ( (float) $acompte > 0 ) : ?>
											<br><small>Acompte 50%: <?php echo esc_html( ads_format_price( $acompte ) ); ?></small>
										<?php endif; ?>
									</td>
									<td>
										<?php if ( $cni ) : ?><a href="<?php echo esc_url( $cni ); ?>" target="_blank">CNI</a> <?php endif; ?>
										<?php if ( $permis ) : ?><a href="<?php echo esc_url( $permis ); ?>" target="_blank">Permis</a> <?php endif; ?>
										<?php if ( $cg ) : ?><a href="<?php echo esc_url( $cg ); ?>" target="_blank">Carte Grise</a><?php endif; ?>
										<?php if ( ! $cni && ! $permis && ! $cg ) : ?>—<?php endif; ?>
									</td>
									<td>
										<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex; gap:6px;">
											<?php wp_nonce_field( 'ads_res_status_nonce' ); ?>
											<input type="hidden" name="action" value="ads_update_res_status" />
											<input type="hidden" name="res_id" value="<?php echo (int) $r->ID; ?>" />
											<select name="new_status">
												<option value="en_attente" <?php selected( $status, 'en_attente' ); ?>>En attente</option>
												<option value="confirmee" <?php selected( $status, 'confirmee' ); ?>>Confirmée</option>
												<option value="en_cours" <?php selected( $status, 'en_cours' ); ?>>En cours</option>
												<option value="terminee" <?php selected( $status, 'terminee' ); ?>>Terminée</option>
												<option value="annulee" <?php selected( $status, 'annulee' ); ?>>Annulée</option>
											</select>
											<button type="submit" class="button button-small">OK</button>
										</form>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
