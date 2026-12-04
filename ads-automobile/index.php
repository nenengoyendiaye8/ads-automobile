<?php get_header(); ?>

<main class="ads-section">
	<div class="ads-container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article style="background:#fff; padding:32px; border-radius:16px; border:1px solid var(--ads-border); margin-bottom:24px;">
					<h1 style="margin-top:0;"><?php the_title(); ?></h1>
					<div><?php the_content(); ?></div>
				</article>
				<?php
			endwhile;
		else :
			echo '<p>Contenu introuvable.</p>';
		endif;
		?>
	</div>
</main>

<?php get_footer(); ?>
