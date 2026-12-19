<?php
/**
 * Template Name: Accueil
 *
 * Page d'accueil : les textes et images se modifient dans la metabox de la page (inc/accueil.php).
 *
 * @package Solier
 */

get_header();

// --- Préparation des valeurs ---
$image_id  = solier_accueil('bandeau_image');
$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'full') : '';
?>
<main id="main-content" class="page-accueil">

	<!-- 1. Bandeau du haut -->
	<section class="accueil-bandeau"<?php if ($image_url) : ?> style="background-image: url('<?php echo esc_url($image_url); ?>');"<?php endif; ?>>
		<div class="accueil-bandeau-texte">
			<?php if (solier_accueil('bandeau_etiquette')) : ?>
				<p class="etiquette"><?php echo esc_html(solier_accueil('bandeau_etiquette')); ?></p>
			<?php endif; ?>

			<h1><?php echo esc_html(solier_accueil('bandeau_titre')); ?></h1>

			<?php if (solier_accueil('bandeau_accroche')) : ?>
				<p class="accueil-accroche"><?php echo solier_texte_lignes(solier_accueil('bandeau_accroche')); ?></p>
			<?php endif; ?>

			<p class="accueil-bandeau-paragraphe"><?php echo solier_texte_lignes(solier_accueil('bandeau_texte')); ?></p>

			<div class="accueil-boutons">
				<?php if (solier_accueil('bandeau_bouton1_texte')) : ?>
					<a class="bouton" href="<?php echo esc_url(solier_accueil('bandeau_bouton1_lien')); ?>"><?php echo esc_html(solier_accueil('bandeau_bouton1_texte')); ?></a>
				<?php endif; ?>
				<?php if (solier_accueil('bandeau_bouton2_texte')) : ?>
					<a class="bouton bouton-contour" href="<?php echo esc_url(solier_accueil('bandeau_bouton2_lien')); ?>"><?php echo esc_html(solier_accueil('bandeau_bouton2_texte')); ?></a>
				<?php endif; ?>
			</div>

			<ul class="accueil-infos">
				<?php for ($i = 1; $i <= 3; $i++) : ?>
					<?php if (solier_accueil("bandeau_info{$i}")) : ?>
						<li><?php echo esc_html(solier_accueil("bandeau_info{$i}")); ?></li>
					<?php endif; ?>
				<?php endfor; ?>
			</ul>
		</div>
	</section>

	<!-- 2. Les 4 prestations -->
	<section class="section conteneur accueil-section">
		<div class="accueil-section-entete">
			<div class="accueil-section-titre">
				<?php if (solier_accueil('prest_etiquette')) : ?>
					<p class="etiquette"><?php echo esc_html(solier_accueil('prest_etiquette')); ?></p>
				<?php endif; ?>
				<h2><?php echo esc_html(solier_accueil('prest_titre')); ?></h2>
			</div>
			<p class="accueil-intro"><?php echo solier_texte_lignes(solier_accueil('prest_texte')); ?></p>
		</div>

		<div class="cartes">
			<?php for ($i = 1; $i <= 4; $i++) : ?>
				<?php
				$carte_image = solier_accueil("prest{$i}_image");
				$carte_lien  = solier_accueil("prest{$i}_lien");
				?>
				<article class="carte accueil-carte">
					<?php if ($carte_image) : ?>
						<?php echo wp_get_attachment_image($carte_image, 'medium_large'); ?>
					<?php else : ?>
						<div class="image-vide" aria-hidden="true"></div>
					<?php endif; ?>
					<div class="accueil-carte-texte">
						<h3><?php echo esc_html(solier_accueil("prest{$i}_titre")); ?></h3>
						<p><?php echo solier_texte_lignes(solier_accueil("prest{$i}_texte")); ?></p>
						<?php if ($carte_lien) : ?>
							<a href="<?php echo esc_url($carte_lien); ?>"><?php echo esc_html(solier_accueil('prest_lien_texte')); ?> <span aria-hidden="true">→</span></a>
						<?php endif; ?>
					</div>
				</article>
			<?php endfor; ?>
		</div>
	</section>

	<!-- 3. Qui sommes-nous : photo à gauche, texte à droite -->
	<section class="section section-grise">
		<div class="conteneur duo">
			<div class="duo-image">
				<?php if (solier_accueil('presentation_image')) : ?>
					<?php echo wp_get_attachment_image(solier_accueil('presentation_image'), 'large'); ?>
				<?php else : ?>
					<div class="image-vide image-vide-grand" aria-hidden="true"></div>
				<?php endif; ?>
			</div>

			<div class="duo-texte">
				<?php if (solier_accueil('presentation_etiquette')) : ?>
					<p class="etiquette"><?php echo esc_html(solier_accueil('presentation_etiquette')); ?></p>
				<?php endif; ?>
				<h2><?php echo esc_html(solier_accueil('presentation_titre')); ?></h2>
				<?php echo solier_texte_paragraphes(solier_accueil('presentation_texte')); ?>

				<?php if (solier_accueil('presentation_bouton_texte')) : ?>
					<a class="bouton bouton-contour" href="<?php echo esc_url(solier_accueil('presentation_bouton_lien')); ?>"><?php echo esc_html(solier_accueil('presentation_bouton_texte')); ?> <span aria-hidden="true">→</span></a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 4. Bandeau rendez-vous -->
	<section class="section">
		<div class="conteneur cta">
			<div class="cta-texte">
				<h2><?php echo esc_html(solier_accueil('rdv_titre')); ?></h2>
				<p><?php echo solier_texte_lignes(solier_accueil('rdv_texte')); ?></p>
			</div>
			<?php if (solier_accueil('rdv_bouton_texte')) : ?>
				<a class="bouton" href="<?php echo esc_url(solier_accueil('rdv_bouton_lien')); ?>"><?php echo esc_html(solier_accueil('rdv_bouton_texte')); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
	</section>

</main>
<?php get_footer(); ?>
