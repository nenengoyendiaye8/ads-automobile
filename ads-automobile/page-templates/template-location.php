<?php
/**
 * Template Name: Location de Véhicules
 */
get_header();

$start_date = sanitize_text_field( $_GET['start_date'] ?? gmdate( 'Y-m-d', strtotime( '+1 day' ) ) );
$end_date   = sanitize_text_field( $_GET['end_date'] ?? gmdate( 'Y-m-d', strtotime( '+4 days' ) ) );
$category   = sanitize_text_field( $_GET['category'] ?? '' );
?>

<section class="ads-page-hero">
	<div class="ads-container">
		<span class="ads-eyebrow">Location Courte &amp; Longue Durée</span>
		<h1>Parc de Location ADS AUTOMOBILE</h1>
		<p>Vérifiez la disponibilité en temps réel selon vos dates. Aucune double-réservation possible : nos disponibilités sont calculées instantanément.</p>
	</div>
</section>

<section class="ads-section">
	<div class="ads-container">
		<form class="ads-filters-panel" id="ads-location-filter-form" onsubmit="event.preventDefault(); ADSApp.loadFilteredVehicles('location');">
			<div class="ads-field">
				<label>Date de départ</label>
				<input type="date" id="loc-start" value="<?php echo esc_attr( $start_date ); ?>" />
			</div>
			<div class="ads-field">
				<label>Date de retour</label>
				<input type="date" id="loc-end" value="<?php echo esc_attr( $end_date ); ?>" />
			</div>
			<div class="ads-field">
				<label>Catégorie</label>
				<select id="loc-cat">
					<option value="">Toutes</option>
					<option value="suv-4x4" <?php selected( $category, 'suv-4x4' ); ?>>SUV &amp; 4x4</option>
					<option value="berline-executive" <?php selected( $category, 'berline-executive' ); ?>>Berline Executive</option>
					<option value="crossover" <?php selected( $category, 'crossover' ); ?>>Crossover Urbain</option>
					<option value="pickup-utilitaire" <?php selected( $category, 'pickup-utilitaire' ); ?>>Pick-up &amp; Utilitaire</option>
					<option value="prestige" <?php selected( $category, 'prestige' ); ?>>Prestige &amp; VIP</option>
				</select>
			</div>
			<div class="ads-field">
				<label>Boîte</label>
				<select id="loc-trans">
					<option value="">Toutes</option>
					<option value="Automatique">Automatique</option>
					<option value="Manuelle">Manuelle</option>
				</select>
			</div>
			<div class="ads-field">
				<label>Budget Max / Jour</label>
				<select id="loc-max">
					<option value="0">Tous budgets</option>
					<option value="60000">Jusqu'à 60 000 FCFA</option>
					<option value="100000">Jusqu'à 100 000 FCFA</option>
					<option value="150000">Jusqu'à 150 000 FCFA</option>
				</select>
			</div>
			<button type="submit" class="ads-btn ads-btn-primary" style="height:44px;">Actualiser le parc</button>
		</form>

		<div id="ads-location-grid" class="ads-grid-3">
			<?php
			$args = array(
				'post_type'      => 'vehicule',
				'posts_per_page' => -1,
				'meta_query'     => array(
					array(
						'key'     => '_ads_mode',
						'value'   => array( 'location', 'location_vente' ),
						'compare' => 'IN',
					),
				),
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
			$q = new WP_Query( $args );
			if ( $q->have_posts() ) :
				while ( $q->have_posts() ) :
					$q->the_post();
					get_template_part( 'template-parts/vehicle-card', null, array( 'card_mode' => 'location' ) );
				endwhile;
				wp_reset_postdata();
			else :
				echo '<p>Aucun véhicule trouvé.</p>';
			endif;
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
