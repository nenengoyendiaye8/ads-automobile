<?php
/**
 * Template Name: Panier & Réservation
 */
get_header();
?>

<section class="ads-page-hero">
	<div class="ads-container">
		<span class="ads-eyebrow">Validation de Dossier • 1 Minute</span>
		<h1>Finaliser votre Réservation ou Achat</h1>
		<p>Aucun paiement carte requis en ligne : bloquez votre véhicule maintenant, déposez vos pièces si vous le souhaitez et confirmez avec votre conseiller (Acompte 50%).</p>
	</div>
</section>

<section class="ads-section">
	<div class="ads-container" id="ads-checkout-container">
		<div id="ads-hold-timer-banner" class="ads-hold-banner" style="display:none;">
			<span>Vos dates sont temporairement réservées pour vous pendant que vous finalisez :</span>
			<strong id="ads-hold-countdown" class="ads-num">10:00</strong>
		</div>

		<div style="display:grid; grid-template-columns:1fr 1.15fr; gap:32px; align-items:start;">
			<div style="background:#fff; border:1px solid var(--ads-border); border-radius:16px; padding:26px;">
				<h2 style="margin-top:0;">Votre Sélection</h2>
				<div id="ads-cart-items-list">
					<p style="color:var(--ads-muted);">Chargement de votre dossier...</p>
				</div>
				<div style="margin-top:16px;">
					<button type="button" class="ads-btn ads-btn-outline ads-btn-sm" onclick="ADSApp.clearCart()">Vider le dossier</button>
				</div>
			</div>

			<div style="background:#fff; border:1px solid var(--ads-border); border-radius:16px; padding:28px;">
				<h2 style="margin-top:0;">Coordonnées, Pièces &amp; Règlement</h2>
				<form id="ads-checkout-form" enctype="multipart/form-data" onsubmit="event.preventDefault(); ADSApp.submitCheckout();">
					<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
						<div class="ads-field">
							<label>Nom complet *</label>
							<input type="text" id="chk-name" required placeholder="Prénom &amp; Nom" />
						</div>
						<div class="ads-field">
							<label>Téléphone / WhatsApp *</label>
							<input type="tel" id="chk-phone" required placeholder="+221 77 ..." />
						</div>
					</div>
					<div class="ads-field" style="margin-bottom:12px;">
						<label>Adresse Email (facultatif)</label>
						<input type="email" id="chk-email" placeholder="client@exemple.com" />
					</div>
					<div class="ads-field" style="margin-bottom:12px;">
						<label>Mode de règlement souhaité (Acompte 50% à la confirmation)</label>
						<select id="chk-payment">
							<option value="Wave (+221 77 643 02 62)">Wave Sénégal (+221 77 643 02 62)</option>
							<option value="Orange Money (+221 77 643 02 62)">Orange Money (+221 77 643 02 62)</option>
							<option value="Espèces à l'agence / Remise des clés">Espèces à l'agence / Remise des clés</option>
							<option value="Virement Bancaire / Carte TPE">Virement Bancaire / Carte TPE</option>
						</select>
					</div>

					<!-- Optional Document Upload -->
					<details style="background:var(--ads-bg); padding:14px; border-radius:10px; margin-bottom:14px;">
						<summary style="font-weight:700; font-size:13px; color:var(--ads-navy); cursor:pointer;">
							Gagner du temps : envoyer mes pièces maintenant (facultatif)
						</summary>
						<div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:12px;">
							<div class="ads-field">
								<label>CNI ou Passeport (JPG/PNG/PDF)</label>
								<input type="file" id="chk-cni" accept=".jpg,.jpeg,.png,.pdf" />
							</div>
							<div class="ads-field">
								<label>Permis de conduire (JPG/PNG/PDF)</label>
								<input type="file" id="chk-permis" accept=".jpg,.jpeg,.png,.pdf" />
							</div>
						</div>
						<div style="font-size:12px; color:var(--ads-muted); margin-top:6px;">Vous pouvez aussi les envoyer plus tard directement sur WhatsApp.</div>
					</details>

					<div class="ads-field" style="margin-bottom:16px;">
						<label>Instructions complémentaires (vol, heure de livraison...)</label>
						<textarea id="chk-notes" rows="2" placeholder="Précisions utiles pour votre conseiller ADS..."></textarea>
					</div>
					<div id="chk-feedback"></div>
					<button type="submit" id="chk-submit-btn" class="ads-btn ads-btn-primary" style="width:100%; padding:14px;">Valider ma demande</button>
				</form>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
