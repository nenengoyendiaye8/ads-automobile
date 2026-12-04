<?php
/**
 * Template Name: Transport & Chauffeur VIP
 */
get_header();

$routes = array(
	array( 'route' => 'Dakar ↔ Aéroport AIBD', 'berline' => 30000, 'suv' => 45000, 'vip' => 60000 ),
	array( 'route' => 'Dakar ↔ Lac Rose', 'berline' => 30000, 'suv' => 45000, 'vip' => 60000 ),
	array( 'route' => 'Dakar ↔ Saly / Somone', 'berline' => 45000, 'suv' => 65000, 'vip' => 85000 ),
	array( 'route' => 'Dakar ↔ Mbour / Thiès', 'berline' => 60000, 'suv' => 80000, 'vip' => 95000 ),
	array( 'route' => 'Dakar ↔ Touba', 'berline' => 120000, 'suv' => 150000, 'vip' => 180000 ),
	array( 'route' => 'Dakar ↔ Kaolack', 'berline' => 125000, 'suv' => 155000, 'vip' => 185000 ),
	array( 'route' => 'Dakar ↔ Saint-Louis', 'berline' => 180000, 'suv' => 220000, 'vip' => 260000 ),
);
?>

<section class="ads-page-hero">
	<div class="ads-container">
		<span class="ads-eyebrow">Pôle Transport • Chauffeurs Professionnels</span>
		<h1>Transport VIP, Transferts AIBD &amp; Trajets à Prix Fixes</h1>
		<p>Ponctualité absolue, chauffeurs bilingues et tarifs fixes garantis sans surprise entre Dakar, l'Aéroport AIBD et les grandes villes du Sénégal.</p>
	</div>
</section>

<section class="ads-section">
	<div class="ads-container">
		<!-- Fixed-Price Route Matrix -->
		<div style="margin-bottom:44px;">
			<div class="ads-section-head" style="margin-bottom:20px;">
				<div>
					<span class="ads-eyebrow">Grille Tarifaire Transparente</span>
					<h2>Matrice des Trajets à Prix Fixes</h2>
				</div>
			</div>
			<div style="overflow-x:auto;">
				<table class="ads-route-table">
					<thead>
						<tr>
							<th>Trajet (Aller simple)</th>
							<th>Berline Confort</th>
							<th>SUV / 4x4</th>
							<th>Prestige VIP</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $routes as $r ) : ?>
							<tr>
								<td><strong><?php echo esc_html( $r['route'] ); ?></strong></td>
								<td class="ads-num"><?php echo esc_html( ads_theme_format_price( $r['berline'] ) ); ?></td>
								<td class="ads-num"><?php echo esc_html( ads_theme_format_price( $r['suv'] ) ); ?></td>
								<td class="ads-num"><strong><?php echo esc_html( ads_theme_format_price( $r['vip'] ) ); ?></strong></td>
								<td>
									<button type="button" class="ads-btn ads-btn-primary ads-btn-sm" onclick="ADSApp.selectFixedRoute('<?php echo esc_js( $r['route'] ); ?>', <?php echo (int) $r['berline']; ?>)">
										Réserver ce trajet
									</button>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<div style="display:grid; grid-template-columns:1.05fr 1fr; gap:32px; align-items:start;">
			<div class="ads-pillars" style="grid-template-columns:1fr; gap:16px;">
				<div class="ads-pillar">
					<div class="ads-pillar-num">TRANSFERT AÉROPORT AIBD</div>
					<h3>Accueil Pancarte &amp; Suivi de Vol</h3>
					<p>Prise en charge directe à l'Aéroport International Blaise Diagne vers Dakar, Diamniadio ou Saly avec suivi en temps réel de votre vol.</p>
				</div>
				<div class="ads-pillar">
					<div class="ads-pillar-num">MISE À DISPOSITION DIRIGEANT</div>
					<h3>Chauffeur Privé à la Journée</h3>
					<p>Berline Executive ou SUV 4x4 avec chauffeur dédié pour vos journées de séminaires, délégations et rendez-vous protocolaires.</p>
				</div>
				<div class="ads-pillar">
					<div class="ads-pillar-num">MISSIONS &amp; LOGISTIQUE ENTREPRISE</div>
					<h3>Transport Personnel &amp; Convois</h3>
					<p>Flotte de pick-up 4x4 et minibus pour chantiers, ONG et entreprises sur l'ensemble du territoire sénégalais.</p>
				</div>
			</div>

			<div id="ads-transport-box" style="background:#fff; border:1px solid var(--ads-border); border-radius:16px; padding:28px;">
				<h2 style="margin-top:0;">Réserver un Transport</h2>
				<form id="ads-transport-form" onsubmit="event.preventDefault(); ADSApp.submitServiceBooking('transport');">
					<div class="ads-field" style="margin-bottom:12px;">
						<label>Type de prestation / Trajet</label>
						<select id="tr-tier" onchange="ADSApp.updateTransportPrice()">
							<option value="Dakar ↔ Aéroport AIBD (Berline)" data-price="30000">Dakar ↔ Aéroport AIBD — Berline (30 000 FCFA)</option>
							<option value="Dakar ↔ Aéroport AIBD (SUV 4x4)" data-price="45000">Dakar ↔ Aéroport AIBD — SUV 4x4 (45 000 FCFA)</option>
							<option value="Dakar ↔ Saly / Somone (Berline)" data-price="45000">Dakar ↔ Saly / Somone — Berline (45 000 FCFA)</option>
							<option value="Dakar ↔ Mbour / Thiès" data-price="60000">Dakar ↔ Mbour / Thiès (60 000 FCFA)</option>
							<option value="Dakar ↔ Touba" data-price="120000">Dakar ↔ Touba (120 000 FCFA)</option>
							<option value="Dakar ↔ Saint-Louis" data-price="180000">Dakar ↔ Saint-Louis (180 000 FCFA)</option>
							<option value="Mise à disposition Journée Dakar" data-price="75000">Mise à disposition Journée Dakar (75 000 FCFA)</option>
						</select>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
						<div class="ads-field">
							<label>Point de départ</label>
							<input type="text" id="tr-origin" value="Aéroport AIBD" required />
						</div>
						<div class="ads-field">
							<label>Destination</label>
							<input type="text" id="tr-dest" value="Dakar Plateau" required />
						</div>
					</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
						<div class="ads-field">
							<label>Nom complet</label>
							<input type="text" id="tr-name" required placeholder="Votre nom" />
						</div>
						<div class="ads-field">
							<label>Téléphone / WhatsApp</label>
							<input type="tel" id="tr-phone" required placeholder="+221 77 ..." />
						</div>
					</div>
					<div class="ads-field" style="margin-bottom:12px;">
						<label>Date, heure &amp; numéro de vol (optionnel)</label>
						<textarea id="tr-notes" rows="2" placeholder="Ex: 15/12 à 18h30, Vol AF718"></textarea>
					</div>
					<div class="ads-quote-box">
						<div class="ads-quote-row ads-quote-total" style="border-top:none; margin:0; padding:0;">
							<span>Tarif fixe estimé</span>
							<span id="tr-price-display" class="ads-num">30 000 FCFA</span>
						</div>
					</div>
					<div id="tr-feedback"></div>
					<button type="submit" class="ads-btn ads-btn-primary" style="width:100%;">Confirmer le trajet</button>
				</form>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
