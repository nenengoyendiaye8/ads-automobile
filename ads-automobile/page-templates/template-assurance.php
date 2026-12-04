<?php
/**
 * Template Name: Assurance Auto
 */
get_header();
?>

<section class="ads-page-hero">
	<div class="ads-container">
		<span class="ads-eyebrow">Pôle Assurance Automobile</span>
		<h1>Protégez votre véhicule avec ADS Assurance</h1>
		<p>Souscrivez votre attestation automobile en toute simplicité : Tiers Simple, Tiers Complet ou Tous Risques avec dépôt de pièces en ligne et assistance 24/7.</p>
	</div>
</section>

<section class="ads-section">
	<div class="ads-container" style="display:grid; grid-template-columns:1.05fr 1fr; gap:32px; align-items:start;">
		<div style="background:#fff; border:1px solid var(--ads-border); border-radius:16px; padding:28px;">
			<h2 style="margin-top:0;">Simulateur &amp; Souscription Assurance</h2>
			<form id="ads-assurance-form" enctype="multipart/form-data" onsubmit="event.preventDefault(); ADSApp.submitServiceBooking('assurance');">
				<div class="ads-field" style="margin-bottom:12px;">
					<label>Formule de couverture</label>
					<select id="ins-formula" onchange="ADSApp.calcInsurance()">
						<option value="Tiers Simple">Tiers Simple (Responsabilité Civile)</option>
						<option value="Tiers Complet">Tiers Complet (Vol, Incendie, Bris de glace)</option>
						<option value="Tous Risques">Tous Risques Premium (Protection Intégrale)</option>
					</select>
				</div>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
					<div class="ads-field">
						<label>Puissance fiscale (CV)</label>
						<select id="ins-cv" onchange="ADSApp.calcInsurance()">
							<option value="1">7 à 10 CV (Citadine / Berline)</option>
							<option value="1.35">11 à 14 CV (SUV / 4x4)</option>
							<option value="1.7">15 CV et + (Prestige / V6)</option>
						</select>
					</div>
					<div class="ads-field">
						<label>Durée du contrat</label>
						<select id="ins-duration" onchange="ADSApp.calcInsurance()">
							<option value="3">3 mois</option>
							<option value="6">6 mois</option>
							<option value="12" selected>12 mois (Annuel -10%)</option>
						</select>
					</div>
				</div>
				<div class="ads-field" style="margin-bottom:12px;">
					<label>Marque, Modèle &amp; Année du véhicule</label>
					<input type="text" id="ins-vehicle" required placeholder="Ex: Toyota Prado 2022" />
				</div>
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
					<div class="ads-field">
						<label>Nom complet</label>
						<input type="text" id="ins-name" required placeholder="Votre nom" />
					</div>
					<div class="ads-field">
						<label>Téléphone / WhatsApp</label>
						<input type="tel" id="ins-phone" required placeholder="+221 77 ..." />
					</div>
				</div>

				<!-- Optional Document Uploads -->
				<div style="background:var(--ads-bg); padding:14px; border-radius:10px; margin-bottom:14px;">
					<div style="font-size:12px; font-weight:800; color:var(--ads-navy); margin-bottom:8px; text-transform:uppercase;">Pièces justificatives (facultatif — accélère l'édition)</div>
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
						<div class="ads-field">
							<label>Carte Grise (JPG/PNG/PDF)</label>
							<input type="file" id="ins-cg" accept=".jpg,.jpeg,.png,.pdf" />
						</div>
						<div class="ads-field">
							<label>CNI ou Permis (JPG/PNG/PDF)</label>
							<input type="file" id="ins-cni" accept=".jpg,.jpeg,.png,.pdf" />
						</div>
					</div>
				</div>

				<div class="ads-quote-box">
					<div class="ads-quote-row ads-quote-total" style="border-top:none; margin:0; padding:0;">
						<span>Prime estimée</span>
						<span id="ins-price-display" class="ads-num">97 200 FCFA</span>
					</div>
				</div>
				<div id="ins-feedback"></div>
				<button type="submit" class="ads-btn ads-btn-primary" style="width:100%;">Demander mon attestation</button>
			</form>
		</div>

		<div class="ads-pillars" style="grid-template-columns:1fr; gap:16px;">
			<div class="ads-pillar">
				<div class="ads-pillar-num">FORMULE 01 • TIERS SIMPLE</div>
				<h3>Couverture Obligatoire Rapide</h3>
				<p>Responsabilité civile, défense et recours. Idéal pour être en règle immédiatement avec carte brune CEDEAO.</p>
			</div>
			<div class="ads-pillar">
				<div class="ads-pillar-num">FORMULE 02 • TIERS COMPLET</div>
				<h3>Vol, Incendie &amp; Bris de Glace</h3>
				<p>Protection renforcée contre le vol de véhicule, l'incendie et le bris de pare-brise sans franchise excessive.</p>
			</div>
			<div class="ads-pillar">
				<div class="ads-pillar-num">FORMULE 03 • TOUS RISQUES</div>
				<h3>Sérénité Totale + Véhicule de Remplacement</h3>
				<p>Dommages tous accidents, assistance remorquage 24/7 partout au Sénégal et mise à disposition d'un véhicule ADS en cas d'immobilisation.</p>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
