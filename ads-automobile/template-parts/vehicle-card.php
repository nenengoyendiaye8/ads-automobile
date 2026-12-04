<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$vehicle_id = get_the_ID();
$meta       = function_exists( 'ads_get_vehicle_meta' ) ? ads_get_vehicle_meta( $vehicle_id ) : array();
$image_url  = function_exists( 'ads_get_vehicle_image_url' ) ? ads_get_vehicle_image_url( $vehicle_id ) : '';
$terms      = get_the_terms( $vehicle_id, 'vehicule_cat' );
$cat_name   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Véhicule';
$card_mode  = $args['card_mode'] ?? 'location'; // location | vente
$status     = $meta['status'] ?? 'disponible';
?>
<article class="ads-card" data-reveal data-vehicle-id="<?php echo (int) $vehicle_id; ?>">
	<div class="ads-card-media">
		<a href="<?php the_permalink(); ?>">
			<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
		</a>
		<?php if ( 'vente' === $card_mode ) : ?>
			<span class="ads-badge ads-badge-orange"><?php echo esc_html( $meta['condition'] ?? 'Certifiée' ); ?></span>
		<?php else : ?>
			<span class="ads-badge <?php echo 'disponible' === $status ? 'ads-badge-green' : 'ads-badge-red'; ?>">
				<?php echo 'disponible' === $status ? 'Disponible' : esc_html( ucfirst( $status ) ); ?>
			</span>
		<?php endif; ?>
	</div>

	<div class="ads-card-body">
		<div class="ads-card-cat"><?php echo esc_html( $cat_name ); ?> • <?php echo esc_html( $meta['year'] ?? '' ); ?></div>
		<h3 class="ads-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<div class="ads-specs-row">
			<div><span>Boîte</span><strong><?php echo esc_html( $meta['transmission'] ?? 'Auto' ); ?></strong></div>
			<div><span>Carburant</span><strong><?php echo esc_html( $meta['fuel'] ?? 'Diesel' ); ?></strong></div>
			<?php if ( 'vente' === $card_mode ) : ?>
				<div><span>Kilométrage</span><strong class="ads-num"><?php echo esc_html( number_format( (int) ( $meta['mileage'] ?? 0 ), 0, ',', ' ' ) ); ?> km</strong></div>
			<?php else : ?>
				<div><span>Places</span><strong><?php echo esc_html( $meta['seats'] ?? '5' ); ?> places</strong></div>
			<?php endif; ?>
		</div>

		<div class="ads-card-footer">
			<div class="ads-price-block">
				<?php if ( 'vente' === $card_mode ) : ?>
					<div class="ads-price-main ads-num"><?php echo esc_html( ads_theme_format_price( $meta['sale_price'] ?? 0 ) ); ?></div>
					<div class="ads-price-sub">Prix de vente TTC</div>
				<?php else : ?>
					<div class="ads-price-main ads-num"><?php echo esc_html( ads_theme_format_price( $meta['daily_rate'] ?? 0 ) ); ?></div>
					<div class="ads-price-sub">par jour • Caution <?php echo esc_html( ads_theme_format_price( $meta['deposit'] ?? 0 ) ); ?></div>
				<?php endif; ?>
			</div>

			<div class="ads-card-actions">
				<?php if ( 'vente' === $card_mode ) : ?>
					<button
						type="button"
						class="ads-btn ads-btn-primary ads-btn-sm"
						onclick="ADSApp.addSaleToCart(<?php echo (int) $vehicle_id; ?>, '<?php echo esc_js( get_the_title() ); ?>', <?php echo (float) ( $meta['sale_price'] ?? 0 ); ?>, '<?php echo esc_js( $image_url ); ?>')"
					>Acheter</button>
					<a href="<?php the_permalink(); ?>" class="ads-btn ads-btn-outline ads-btn-sm">Fiche</a>
				<?php else : ?>
					<button
						type="button"
						class="ads-btn ads-btn-primary ads-btn-sm"
						onclick="ADSApp.openRentalModal(<?php echo (int) $vehicle_id; ?>, '<?php echo esc_js( get_the_title() ); ?>')"
					>Louer</button>
					<a href="<?php the_permalink(); ?>" class="ads-btn ads-btn-outline ads-btn-sm">Détails</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</article>
