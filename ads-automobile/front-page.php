<?php get_header(); ?>

<section class="ads-hero">
	<img class="ads-hero-bg" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-showroom.jpg' ); ?>" alt="Showroom ADS AUTOMOBILE" />
	<div class="ads-hero-overlay"></div>
	<div class="ads-container ads-hero-content">
		<span class="ads-eyebrow">ADS AUTOMOBILE • DAKAR &amp; AIBD</span>
		<h1><em>L'excellence</em> automobile en location, vente, transport et assurance.</h1>
		<p>Réservez votre véhicule en quelques secondes sans risque de double-réservation, ou découvrez notre showroom de voitures certifiées prêtes à livrer partout au Sénégal.</p>
		<div class="ads-hero-cta">
			<a href="<?php echo esc_url( home_url( '/location/' ) ); ?>" class="ads-btn ads-btn-primary">Explorer le parc location &rarr;</a>
			<a href="<?php echo esc_url( home_url( '/vente-voitures/' ) ); ?>" class="ads-btn ads-btn-outline" style="color:#fff; border-color:rgba(255,255,255,0.35);">Voir toutes les voitures à vendre</a>
		</div>
	</div>
</section>

<!-- Quick Rental Search Bar -->
<div class="ads-container ads-quick-search-wrap" data-reveal>
	<form class="ads-quick-search" action="<?php echo esc_url( home_url( '/location/' ) ); ?>" method="get">
		<div class="ads-field">
			<label for="qs-pickup">Lieu de prise en charge</label>
			<select id="qs-pickup" name="pickup">
				<option value="Agence Dakar Plateau">Agence Dakar Plateau</option>
				<option value="Aéroport AIBD">Aéroport International AIBD</option>
				<option value="Almadies / Ngor">Almadies / Ngor</option>
				<option value="Diamniadio / Saly">Diamniadio / Saly</option>
			</select>
		</div>
		<div class="ads-field">
			<label for="qs-start">Date de départ</label>
			<input type="date" id="qs-start" name="start_date" value="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( '+1 day' ) ) ); ?>" required />
		</div>
		<div class="ads-field">
			<label for="qs-end">Date de retour</label>
			<input type="date" id="qs-end" name="end_date" value="<?php echo esc_attr( gmdate( 'Y-m-d', strtotime( '+4 days' ) ) ); ?>" required />
		</div>
		<div class="ads-field">
			<label for="qs-cat">Catégorie</label>
			<select id="qs-cat" name="category">
				<option value="">Toutes catégories</option>
				<option value="suv-4x4">SUV &amp; 4x4</option>
				<option value="berline-executive">Berline Executive</option>
				<option value="crossover">Crossover Urbain</option>
				<option value="pickup-utilitaire">Pick-up &amp; Utilitaire</option>
				<option value="prestige">Prestige &amp; VIP</option>
			</select>
		</div>
		<button type="submit" class="ads-btn ads-btn-primary" style="height:44px;">Vérifier disponibilité</button>
	</form>
</div>

<!-- Chic Editorial Marquee -->
<div class="ads-marquee">
	<div class="ads-marquee-track">
		<span>•</span> Dakar Plateau
		<span>•</span> Aéroport International AIBD
		<span>•</span> Location Courte &amp; Longue Durée
		<span>•</span> Showroom Vente Certifiée
		<span>•</span> Transport VIP &amp; Chauffeurs Bilingues
		<span>•</span> Assurance Tous Risques
		<span>•</span> +221 77 643 02 62
		<span>•</span> Dakar Plateau
		<span>•</span> Aéroport International AIBD
		<span>•</span> Location Courte &amp; Longue Durée
		<span>•</span> Showroom Vente Certifiée
		<span>•</span> Transport VIP &amp; Chauffeurs Bilingues
		<span>•</span> Assurance Tous Risques
		<span>•</span> +221 77 643 02 62
	</div>
</div>

<!-- Architectural Trust Stats -->
<div class="ads-container" data-reveal>
	<div class="ads-stats-bar">
		<div class="ads-stat-card">
			<div class="ads-stat-val ads-num">100%</div>
			<div class="ads-stat-lbl">Véhicules contrôlés (110 points)</div>
		</div>
		<div class="ads-stat-card">
			<div class="ads-stat-val ads-num">50%</div>
			<div class="ads-stat-lbl">Acompte seulement à la confirmation</div>
		</div>
		<div class="ads-stat-card">
			<div class="ads-stat-val ads-num">24/7</div>
			<div class="ads-stat-lbl">Conciergerie Dakar, AIBD &amp; Régions</div>
		</div>
		<div class="ads-stat-card">
			<div class="ads-stat-val ads-num">4 Pôles</div>
			<div class="ads-stat-lbl">Location • Vente • Transport • Assurance</div>
		</div>
	</div>
</div>

<!-- 4 Agency Pillars -->
<section class="ads-section" style="padding-top:12px;">
	<div class="ads-container">
		<div class="ads-pillars">
			<a href="<?php echo esc_url( home_url( '/location/' ) ); ?>" class="ads-pillar" data-reveal>
				<div class="ads-pillar-num">01 — LOCATION</div>
				<h3>Location Flexible</h3>
				<p>Courte ou longue durée, tarifs dégressifs dès 7 jours, avec ou sans chauffeur et livraison AIBD.</p>
				<span class="ads-pillar-link">Réserver un véhicule &rarr;</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/vente-voitures/' ) ); ?>" class="ads-pillar" data-reveal>
				<div class="ads-pillar-num">02 — VENTE VOITURE</div>
				<h3>Showroom Certifié</h3>
				<p>Véhicules neufs et occasions inspectées sur 110 points, financement sur mesure et garantie agence.</p>
				<span class="ads-pillar-link">Voir tout le catalogue &rarr;</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/transport/' ) ); ?>" class="ads-pillar" data-reveal>
				<div class="ads-pillar-num">03 — TRANSPORT</div>
				<h3>Transport &amp; VTC VIP</h3>
				<p>Transferts Aéroport AIBD à prix fixes, mise à disposition dirigeant et trajets inter-régions.</p>
				<span class="ads-pillar-link">Voir les trajets fixes &rarr;</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/assurance/' ) ); ?>" class="ads-pillar" data-reveal>
				<div class="ads-pillar-num">04 — ASSURANCE</div>
				<h3>Assurance Auto</h3>
				<p>Couverture Tiers Simple, Confort ou Tous Risques avec dépôt de pièces en ligne et assistance 24/7.</p>
				<span class="ads-pillar-link">Simuler ma prime &rarr;</span>
			</a>
		</div>
	</div>
</section>

<!-- Featured Rental Fleet -->
<section class="ads-section ads-section-light">
	<div class="ads-container">
		<div class="ads-section-head" data-reveal>
			<div>
				<span class="ads-eyebrow">Parc Location Immédiat</span>
				<h2>Véhicules <em>prêts au départ</em></h2>
				<p>Chaque véhicule est révisé avant remise des clés. Remise automatique de -10% dès 7 jours et -20% dès 21 jours.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/location/' ) ); ?>" class="ads-btn ads-btn-outline">Voir toute la flotte &rarr;</a>
		</div>

		<div class="ads-grid-3">
			<?php
			$rental_q = new WP_Query(
				array(
					'post_type'      => 'vehicule',
					'posts_per_page' => 6,
					'meta_query'     => array(
						array(
							'key'     => '_ads_mode',
							'value'   => array( 'location', 'location_vente' ),
							'compare' => 'IN',
						),
					),
				)
			);
			if ( $rental_q->have_posts() ) :
				while ( $rental_q->have_posts() ) :
					$rental_q->the_post();
					get_template_part( 'template-parts/vehicle-card', null, array( 'card_mode' => 'location' ) );
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<!-- Showroom Vente Showcase -->
<section class="ads-section ads-section-dark">
	<div class="ads-container">
		<div class="ads-section-head" data-reveal>
			<div>
				<span class="ads-eyebrow">Showroom Vente Automobile</span>
				<h2 style="color:#fff;">Acquérez votre prochain véhicule <em>en toute sérénité</em></h2>
				<p style="color:#cbd5e1;">Consultez l'intégralité de notre stock à vendre, simulez vos mensualités et réservez en ligne.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/vente-voitures/' ) ); ?>" class="ads-btn ads-btn-primary">Accéder à la page Vente Voitures &rarr;</a>
		</div>

		<div class="ads-grid-3">
			<?php
			$sale_q = new WP_Query(
				array(
					'post_type'      => 'vehicule',
					'posts_per_page' => 3,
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
			endif;
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
