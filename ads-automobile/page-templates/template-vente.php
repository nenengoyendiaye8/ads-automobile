<?php
/**
 * Template Name: Vente de Voitures (Showroom Complet)
 */
get_header();
?>

<section class="ads-page-hero">
	<div class="ads-container">
		<span class="ads-eyebrow">Showroom Vente Automobile • Stock Intégral</span>
		<h1>Toutes les Voitures en Vente</h1>
		<p>Découvrez l'ensemble des véhicules disponibles à l'achat chez ADS AUTOMOBILE. Chaque voiture est contrôlée sur 110 points, garantie et éligible au paiement échelonné.</p>
	</div>
</section>

<section class="ads-section">
	<div class="ads-container">
		<!-- Multi-Criteria Filter Bar -->
		<form class="ads-filters-panel" id="ads-vente-filter-form" onsubmit="event.preventDefault(); ADSApp.loadFilteredVehicles('vente');">
			<div class="ads-field">
				<label>Catégorie</label>
				<select id="vente-cat">
					<option value="">Toutes catégories</option>
					<option value="suv-4x4">SUV &amp; 4x4</option>
					<option value="berline-executive">Berline Executive</option>
					<option value="crossover">Crossover Urbain</option>
					<option value="pickup-utilitaire">Pick-up &amp; Utilitaire</option>
					<option value="prestige">Prestige &amp; VIP</option>
				</select>
			</div>
			<div class="ads-field">
				<label>Carburant</label>
				<select id="vente-fuel">
					<option value="">Tous</option>
					<option value="Diesel">Diesel</option>
					<option value="Essence">Essence</option>
					<option value="Hybride">Hybride</option>
				</select>
			</div>
			<div class="ads-field">
				<label>Boîte de vitesses</label>
				<select id="vente-trans">
					<option value="">Toutes</option>
					<option value="Automatique">Automatique</option>
					<option value="Manuelle">Manuelle</option>
				</select>
			</div>
			<div class="ads-field">
				<label>Budget Maximum (FCFA)</label>
				<select id="vente-max">
					<option value="0">Tous prix</option>
					<option value="25000000">Jusqu'à 25 000 000 FCFA</option>
					<option value="35000000">Jusqu'à 35 000 000 FCFA</option>
					<option value="50000000">Jusqu'à 50 000 000 FCFA</option>
				</select>
			</div>
			<button type="submit" class="ads-btn ads-btn-primary" style="height:44px;">Filtrer le showroom</button>
		</form>

		<!-- Full Sales Inventory Grid -->
		<div id="ads-vente-grid" class="ads-grid-3">
			<?php
			$sale_q = new WP_Query(
				array(
					'post_type'      => 'vehicule',
					'posts_per_page' => -1,
					'meta_query'     => array(
						array(
							'key'     => '_ads_mode',
							'value'   => array( 'vente', 'location_vente' ),
							'compare' => 'IN',
						),
					),
				)
			);
			if ( $sale_q->have_posts() ) :
				while ( $sale_q->have_posts() ) :
					$sale_q->the_post();
					get_template_part( 'template-parts/vehicle-card', null, array( 'card_mode' => 'vente' ) );
				endwhile;
				wp_reset_postdata();
			else :
				echo '<p>Aucun véhicule en vente actuellement.</p>';
			endif;
			?>
		</div>

		<!-- Interactive Financing Simulator -->
		<div class="ads-quote-box" style="background:#fff; margin-top:48px; padding:28px; border-radius:16px;">
			<div style="display:grid; grid-template-columns:1fr 1fr; gap:28px; align-items:center;">
				<div>
					<span class="ads-eyebrow">Financement &amp; Accompagnement</span>
					<h2 style="margin:0 0 10px; font-size:26px;">Simulateur de Mensualités</h2>
					<p style="color:var(--ads-muted); margin:0;">Estimez votre plan de financement sur 12 à 48 mois avec apport initial personnalisable.</p>
				</div>
				<div>
					<div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
						<div class="ads-field">
							<label>Prix véhicule (FCFA)</label>
							<input type="number" id="fin-price" value="30000000" oninput="ADSApp.calcFinancing()" />
						</div>
						<div class="ads-field">
							<label>Apport (%)</label>
							<input type="number" id="fin-down" value="30" min="10" max="80" oninput="ADSApp.calcFinancing()" />
						</div>
						<div class="ads-field">
							<label>Durée (mois)</label>
							<select id="fin-months" onchange="ADSApp.calcFinancing()">
								<option value="12">12 mois</option>
								<option value="24" selected>24 mois</option>
								<option value="36">36 mois</option>
								<option value="48">48 mois</option>
							</select>
						</div>
					</div>
					<div style="margin-top:16px; padding:14px 18px; background:var(--ads-navy); color:#fff; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
						<span>Mensualité estimée :</span>
						<strong id="fin-result" class="ads-num" style="font-size:22px; color:var(--ads-orange);">945 000 FCFA / mois</strong>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
