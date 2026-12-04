<?php
get_header();

while ( have_posts() ) :
	the_post();
	$vid       = get_the_ID();
	$meta      = function_exists( 'ads_get_vehicle_meta' ) ? ads_get_vehicle_meta( $vid ) : array();
	$image_url = function_exists( 'ads_get_vehicle_image_url' ) ? ads_get_vehicle_image_url( $vid ) : '';
	$mode      = $meta['mode'] ?? 'location_vente';
	?>

	<section class="ads-section">
		<div class="ads-container" style="display:grid; grid-template-columns:1.15fr 1fr; gap:36px; align-items:start;">
			<div>
				<div style="border-radius:16px; overflow:hidden; border:1px solid var(--ads-border); background:#fff;">
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%; aspect-ratio:16/10; object-fit:cover;" />
				</div>

				<div style="background:#fff; border:1px solid var(--ads-border); border-radius:16px; padding:26px; margin-top:24px;">
					<h2 style="margin-top:0;">Fiche Technique &amp; Présentation</h2>
					<div style="color:var(--ads-muted); margin-bottom:20px;"><?php the_content(); ?></div>

					<div class="ads-specs-row" style="grid-template-columns:repeat(3, 1fr); gap:16px;">
						<div><span>Marque</span><strong><?php echo esc_html( $meta['brand'] ); ?></strong></div>
						<div><span>Modèle</span><strong><?php echo esc_html( $meta['model'] ); ?></strong></div>
						<div><span>Année</span><strong><?php echo esc_html( $meta['year'] ); ?></strong></div>
						<div><span>Motorisation</span><strong><?php echo esc_html( $meta['engine'] ); ?></strong></div>
						<div><span>Boîte</span><strong><?php echo esc_html( $meta['transmission'] ); ?></strong></div>
						<div><span>Carburant</span><strong><?php echo esc_html( $meta['fuel'] ); ?></strong></div>
						<div><span>Kilométrage</span><strong class="ads-num"><?php echo esc_html( number_format( (int) $meta['mileage'], 0, ',', ' ' ) ); ?> km</strong></div>
						<div><span>Couleur</span><strong><?php echo esc_html( $meta['color'] ); ?></strong></div>
						<div><span>État</span><strong><?php echo esc_html( $meta['condition'] ); ?></strong></div>
					</div>
				</div>
			</div>

			<div style="background:#fff; border:1px solid var(--ads-border); border-radius:16px; padding:28px; position:sticky; top:96px;">
				<span class="ads-eyebrow">ADS AUTOMOBILE • FICHE VÉHICULE</span>
				<h1 style="margin:0 0 12px; font-size:28px;"><?php the_title(); ?></h1>

				<?php if ( in_array( $mode, array( 'location', 'location_vente' ), true ) ) : ?>
					<div style="padding:16px; background:var(--ads-bg); border-radius:10px; margin-bottom:16px;">
						<div style="font-size:12px; font-weight:700; color:var(--ads-muted); text-transform:uppercase;">Tarif Location</div>
						<div class="ads-num" style="font-size:28px; font-weight:800; color:var(--ads-navy);">
							<?php echo esc_html( ads_theme_format_price( $meta['daily_rate'] ) ); ?> <span style="font-size:14px; font-weight:600; color:var(--ads-muted);">/ jour</span>
						</div>
						<div style="font-size:13px; color:var(--ads-muted);">Caution : <?php echo esc_html( ads_theme_format_price( $meta['deposit'] ) ); ?> • -10% dès 7 jours</div>
						<button type="button" class="ads-btn ads-btn-primary" style="width:100%; margin-top:12px;" onclick="ADSApp.openRentalModal(<?php echo (int) $vid; ?>, '<?php echo esc_js( get_the_title() ); ?>')">
							Réserver ce véhicule en location
						</button>
					</div>
				<?php endif; ?>

				<?php if ( in_array( $mode, array( 'vente', 'location_vente' ), true ) && (float) $meta['sale_price'] > 0 ) : ?>
					<div style="padding:16px; background:#061121; color:#fff; border-radius:10px;">
						<div style="font-size:12px; font-weight:700; color:#94a3b8; text-transform:uppercase;">Prix de Vente TTC</div>
						<div class="ads-num" style="font-size:28px; font-weight:800; color:#F26522;">
							<?php echo esc_html( ads_theme_format_price( $meta['sale_price'] ) ); ?>
						</div>
						<div style="font-size:13px; color:#cbd5e1;">Contrôle 110 points • Garantie ADS Automobile</div>
						<button type="button" class="ads-btn ads-btn-primary" style="width:100%; margin-top:12px;" onclick="ADSApp.addSaleToCart(<?php echo (int) $vid; ?>, '<?php echo esc_js( get_the_title() ); ?>', <?php echo (float) $meta['sale_price']; ?>, '<?php echo esc_js( $image_url ); ?>')">
							Acheter / Réserver à l'achat
						</button>
					</div>
				<?php endif; ?>

				<div style="margin-top:18px; text-align:center;">
					<a href="https://wa.me/221776430262?text=<?php echo rawurlencode( 'Bonjour ADS AUTOMOBILE, je suis intéressé par : ' . get_the_title() ); ?>" target="_blank" rel="noopener" class="ads-btn ads-btn-outline" style="width:100%;">
						Discuter sur WhatsApp (+221 77 643 02 62)
					</a>
				</div>
			</div>
		</div>
	</section>

<?php endwhile; ?>

<?php get_footer(); ?>
