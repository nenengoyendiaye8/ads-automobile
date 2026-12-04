<?php
/**
 * Template Name: Contact & Agence
 */
get_header();
?>

<section class="ads-page-hero">
	<div class="ads-container">
		<span class="ads-eyebrow">Service Client &amp; Conciergerie</span>
		<h1>Contacter ADS AUTOMOBILE</h1>
		<p>Une question sur un véhicule en vente, une location longue durée entreprise ou un transfert urgent ? Notre équipe vous répond 7j/7.</p>
	</div>
</section>

<section class="ads-section">
	<div class="ads-container" style="display:grid; grid-template-columns:1fr 1.2fr; gap:32px; align-items:start;">
		<div style="background:#061121; color:#fff; border-radius:16px; padding:32px;">
			<h2 style="margin-top:0;">Coordonnées Directes</h2>
			<p style="color:#cbd5e1;">Disponible 24h/24 pour les urgences location, arrivées AIBD et assistance.</p>
			<div style="margin:24px 0; font-size:22px; font-weight:800; color:#F26522;">+221 77 643 02 62</div>
			<p><strong>Showroom &amp; Agence :</strong> Dakar, Sénégal</p>
			<p><strong>Services :</strong> Transport • Location • Vente Voiture • Assurance</p>
			<p><strong>Horaires :</strong> Lun - Sam : 08h00 - 20h00 • Dimanche sur rendez-vous</p>
			<div style="margin-top:24px;">
				<a href="https://wa.me/221776430262" target="_blank" rel="noopener" class="ads-btn ads-btn-primary">Écrire sur WhatsApp</a>
			</div>
		</div>

		<div style="background:#fff; border:1px solid var(--ads-border); border-radius:16px; padding:28px;">
			<h2 style="margin-top:0;">Envoyer une demande directe</h2>
			<form id="ads-contact-form" onsubmit="event.preventDefault(); ADSApp.submitContact();">
				<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;">
					<div class="ads-field">
						<label>Nom complet</label>
						<input type="text" id="ct-name" required />
					</div>
					<div class="ads-field">
						<label>Téléphone</label>
						<input type="tel" id="ct-phone" required placeholder="+221 77 ..." />
					</div>
				</div>
				<div class="ads-field" style="margin-bottom:12px;">
					<label>Objet</label>
					<select id="ct-subject">
						<option value="Renseignements Location">Renseignements Location</option>
						<option value="Visite / Essai Voiture en Vente">Visite / Essai Voiture en Vente</option>
						<option value="Contrat Entreprise / Flotte">Contrat Entreprise / Flotte</option>
						<option value="Assurance / Transport">Assurance / Transport</option>
					</select>
				</div>
				<div class="ads-field" style="margin-bottom:14px;">
					<label>Votre message</label>
					<textarea id="ct-msg" rows="4" required></textarea>
				</div>
				<div id="ct-feedback"></div>
				<button type="submit" class="ads-btn ads-btn-primary">Envoyer le message</button>
			</form>
		</div>
	</div>
</section>

<?php get_footer(); ?>
