<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="ads-topbar">
	<div class="ads-container ads-topbar-inner">
		<div class="ads-topbar-left">
			<span class="ads-topbar-badge"><span class="ads-dot-live"></span> Conciergerie Dakar &amp; AIBD • 24h/24</span>
			<span class="ads-topbar-sep">|</span>
			<span>Transport • Location • Vente Automobile • Assurance</span>
		</div>
		<div class="ads-topbar-right">
			<a href="tel:+221776430262" class="ads-topbar-phone">+221 77 643 02 62</a>
			<span class="ads-topbar-sep">•</span>
			<a href="https://wa.me/221776430262" target="_blank" rel="noopener" class="ads-topbar-wa">WhatsApp Direct</a>
		</div>
	</div>
</div>

<header class="ads-header" id="ads-site-header">
	<div class="ads-container ads-header-inner">
		<a class="ads-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-ads.jpg' ); ?>" alt="ADS AUTOMOBILE Logo" />
			<div class="ads-brand-text">
				<span class="ads-brand-name">ADS AUTOMOBILE</span>
				<span class="ads-brand-sub">Maison Automobile • Dakar</span>
			</div>
		</a>

		<nav class="ads-nav" id="ads-main-nav">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
					)
				);
			} else {
				?>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
					<li><a href="<?php echo esc_url( home_url( '/location/' ) ); ?>">Location</a></li>
					<li><a href="<?php echo esc_url( home_url( '/vente-voitures/' ) ); ?>">Vente Voitures</a></li>
					<li><a href="<?php echo esc_url( home_url( '/transport/' ) ); ?>">Transport</a></li>
					<li><a href="<?php echo esc_url( home_url( '/assurance/' ) ); ?>">Assurance</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="ads-header-actions">
			<a href="<?php echo esc_url( home_url( '/commande/' ) ); ?>" class="ads-cart-pill">
				<span>Mon Dossier</span>
				<span class="ads-cart-count" id="ads-cart-count">0</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/location/' ) ); ?>" class="ads-btn ads-btn-primary ads-btn-sm">Louer maintenant</a>
			<button class="ads-mobile-toggle" type="button" onclick="document.getElementById('ads-main-nav').classList.toggle('open')">Menu</button>
		</div>
	</div>
</header>
