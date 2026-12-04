<footer class="ads-footer">
	<div class="ads-container">
		<div class="ads-footer-grid">
			<div>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-ads.jpg' ); ?>" alt="ADS AUTOMOBILE" style="height:56px; border-radius:8px; margin-bottom:16px;" />
				<p style="font-size:14px; line-height:1.7; margin:0 0 14px;">
					<strong>ADS AUTOMOBILE</strong> accompagne particuliers, dirigeants et entreprises au Sénégal : location de véhicules avec ou sans chauffeur, vente de voitures certifiées, transport VIP et assurance automobile.
				</p>
				<div style="color:#fff; font-weight:700; font-size:16px;">+221 77 643 02 62</div>
			</div>
			<div>
				<h4>Nos Pôles d'Expertise</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/location/' ) ); ?>">Location de Véhicules</a></li>
					<li><a href="<?php echo esc_url( home_url( '/vente-voitures/' ) ); ?>">Vente de Voitures (Showroom)</a></li>
					<li><a href="<?php echo esc_url( home_url( '/transport/' ) ); ?>">Transport &amp; Chauffeur VIP</a></li>
					<li><a href="<?php echo esc_url( home_url( '/assurance/' ) ); ?>">Assurance Automobile</a></li>
				</ul>
			</div>
			<div>
				<h4>Accès Rapide</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/commande/' ) ); ?>">Mon Panier / Réservation</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Prendre Rendez-vous</a></li>
					<li><a href="https://wa.me/221776430262" target="_blank" rel="noopener">Assistance WhatsApp 24/7</a></li>
				</ul>
			</div>
			<div>
				<h4>Agence &amp; Livraison</h4>
				<p style="font-size:14px; margin:0 0 10px;">Dakar Plateau • Almadies • Aéroport International Blaise Diagne (AIBD)</p>
				<p style="font-size:13px; color:#94a3b8; margin:0;">Paiements acceptés : Wave, Orange Money, Carte Bancaire, Virement &amp; Espèces à l'agence (Acompte 50% à la confirmation).</p>
			</div>
		</div>
		<div class="ads-footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> ADS AUTOMOBILE — Tous droits réservés.</span>
			<span>Transport • Location • Vente Voiture • Assurance</span>
		</div>
	</div>
</footer>

<!-- Floating WhatsApp Widget -->
<a class="ads-wa-float" href="https://wa.me/221776430262?text=<?php echo rawurlencode( 'Bonjour ADS AUTOMOBILE, je souhaite des informations pour une location / achat de véhicule.' ); ?>" target="_blank" rel="noopener">
	<span>WhatsApp • +221 77 643 02 62</span>
</a>

<!-- Upgraded Quick Rental Modal -->
<div class="ads-modal-backdrop" id="ads-rental-modal">
	<div class="ads-modal">
		<div class="ads-modal-head">
			<div>
				<span style="font-size:11px; text-transform:uppercase; font-weight:800; color:var(--ads-orange);">Réservation Express • Sans paiement en ligne</span>
				<h3 id="ads-modal-vehicle-title" style="margin:2px 0 0; font-size:20px;">Véhicule</h3>
			</div>
			<button class="ads-modal-close" type="button" onclick="ADSApp.closeRentalModal()">&times;</button>
		</div>
		<form id="ads-modal-quote-form">
			<input type="hidden" id="ads-m-vehicle-id" name="vehicle_id" />

			<!-- Tiered Pricing Preview -->
			<div class="ads-tier-grid" id="ads-m-tiers" style="display:none;">
				<div class="ads-tier-box"><span>1 Jour</span><strong id="tier-1d">—</strong></div>
				<div class="ads-tier-box"><span>1 Semaine</span><strong id="tier-7d">—</strong><span class="ads-tier-save" id="tier-7d-save">-10%</span></div>
				<div class="ads-tier-box"><span>1 Mois</span><strong id="tier-30d">—</strong><span class="ads-tier-save" id="tier-30d-save">-20%</span></div>
			</div>

			<!-- Quick Date Pills -->
			<div class="ads-quick-pills">
				<button type="button" class="ads-pill-btn" onclick="ADSApp.setQuickDates(1)">Demain · 1 jour</button>
				<button type="button" class="ads-pill-btn" onclick="ADSApp.setQuickDates(3)">Week-end · 3 jours</button>
				<button type="button" class="ads-pill-btn" onclick="ADSApp.setQuickDates(7)">1 semaine (-10%)</button>
				<button type="button" class="ads-pill-btn" onclick="ADSApp.setQuickDates(21)">Longue durée (-20%)</button>
			</div>

			<div style="display:grid; grid-template-columns:1.3fr 1fr 1.3fr 1fr; gap:8px;">
				<div class="ads-field">
					<label>Départ</label>
					<input type="date" id="ads-m-start" name="start_date" required />
				</div>
				<div class="ads-field">
					<label>Heure</label>
					<select id="ads-m-start-time" name="start_time">
						<?php
						for ( $h = 7; $h <= 21; $h++ ) {
							foreach ( array( '00', '30' ) as $m ) {
								$t = sprintf( '%02d:%s', $h, $m );
								echo '<option value="' . esc_attr( $t ) . '"' . selected( $t, '09:00', false ) . '>' . esc_html( $t ) . '</option>';
							}
						}
						?>
					</select>
				</div>
				<div class="ads-field">
					<label>Retour</label>
					<input type="date" id="ads-m-end" name="end_date" required />
				</div>
				<div class="ads-field">
					<label>Heure</label>
					<select id="ads-m-end-time" name="end_time">
						<?php
						for ( $h = 7; $h <= 21; $h++ ) {
							foreach ( array( '00', '30' ) as $m ) {
								$t = sprintf( '%02d:%s', $h, $m );
								echo '<option value="' . esc_attr( $t ) . '"' . selected( $t, '09:00', false ) . '>' . esc_html( $t ) . '</option>';
							}
						}
						?>
					</select>
				</div>
			</div>

			<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:12px;">
				<div class="ads-field">
					<label>Lieu de retrait / livraison</label>
					<select id="ads-m-pickup" name="pickup_location" onchange="ADSApp.toggleCustomAddress()">
						<option value="Agence Dakar Plateau">Agence Dakar Plateau (Gratuit)</option>
						<option value="Aéroport AIBD">Aéroport AIBD (+25 000 FCFA)</option>
						<option value="Adresse personnalisée à Dakar">Adresse personnalisée à Dakar</option>
					</select>
				</div>
				<div class="ads-field">
					<label>Lieu de restitution</label>
					<select id="ads-m-return" name="return_location">
						<option value="Agence Dakar Plateau">Agence Dakar Plateau (Gratuit)</option>
						<option value="Aéroport AIBD">Aéroport AIBD (+25 000 FCFA)</option>
						<option value="Adresse personnalisée à Dakar">Adresse personnalisée à Dakar</option>
					</select>
				</div>
			</div>

			<div id="ads-m-custom-addr-wrap" style="display:none; margin-top:10px;">
				<div class="ads-field">
					<label>Adresse exacte de livraison &amp; repère à Dakar</label>
					<input type="text" id="ads-m-pickup-address" placeholder="Ex: Almadies, près de l'hôtel King Fahd Palace" />
				</div>
			</div>

			<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:12px;">
				<div class="ads-field">
					<label>Formule Assurance</label>
					<select id="ads-m-insurance" name="insurance">
						<option value="tiers">Tiers Simple (Incluse)</option>
						<option value="confort">Confort (+10 000 FCFA/j)</option>
						<option value="tous_risques">Tous Risques (+18 000 FCFA/j)</option>
					</select>
				</div>
				<div class="ads-field">
					<label>Conduite</label>
					<select id="ads-m-driver-sel" onchange="ADSApp.toggleDriverOptions()">
						<option value="0">Sans chauffeur</option>
						<option value="1">Avec chauffeur (+25 000 FCFA/j)</option>
					</select>
				</div>
			</div>

			<div id="ads-m-driver-zone-wrap" style="display:none; margin-top:10px; padding:12px; background:var(--ads-bg); border-radius:8px;">
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
					<div class="ads-field">
						<label>Zone du trajet</label>
						<select id="ads-m-driver-zone" onchange="ADSApp.toggleDriverLodging()">
							<option value="dakar">Reste à Dakar</option>
							<option value="hors_dakar">En dehors de Dakar</option>
						</select>
					</div>
					<div class="ads-field" id="ads-m-lodging-wrap" style="display:none;">
						<label>Hébergement chauffeur</label>
						<select id="ads-m-driver-lodging">
							<option value="client">Pris en charge par le client (0 FCFA)</option>
							<option value="agency">Organisé par ADS Automobile (à confirmer)</option>
						</select>
					</div>
				</div>
			</div>

			<div style="display:flex; gap:18px; flex-wrap:wrap; margin-top:12px; font-size:13px; font-weight:600;">
				<label><input type="checkbox" id="ads-m-gps" name="gps" /> GPS (+5 000 FCFA/j)</label>
				<label><input type="checkbox" id="ads-m-baby" name="baby_seat" /> Siège Bébé (+5 000 FCFA/j)</label>
			</div>

			<div id="ads-m-quote-result" class="ads-quote-box" style="display:none;"></div>
			<div id="ads-m-quote-error" class="ads-alert ads-alert-error" style="display:none;"></div>

			<div style="display:flex; gap:10px; justify-content:flex-end; margin-top:16px;">
				<button type="button" class="ads-btn ads-btn-outline" onclick="ADSApp.closeRentalModal()">Fermer</button>
				<button type="button" class="ads-btn ads-btn-primary" id="ads-m-proceed-btn" onclick="ADSApp.proceedRentalToCheckout()">Valider ces dates &rarr;</button>
			</div>
		</form>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
