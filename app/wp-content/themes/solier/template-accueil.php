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

	<!-- Bandeau du haut -->
	<section class="accueil-bandeau"<?php if ($image_url) : ?> style="background-image: url('<?php echo esc_url($image_url); ?>');"<?php endif; ?>>
		<div class="accueil-bandeau-texte">
			<h1><?php echo esc_html(solier_accueil('bandeau_titre')); ?></h1>
			<p><?php echo solier_texte_lignes(solier_accueil('bandeau_texte')); ?></p>
			<?php if (solier_accueil('bandeau_bouton_texte')) : ?>
				<a class="accueil-bouton" href="<?php echo esc_url(solier_accueil('bandeau_bouton_lien')); ?>"><?php echo esc_html(solier_accueil('bandeau_bouton_texte')); ?></a>
			<?php endif; ?>
		</div>
	</section>

	<!-- Les 3 prestations -->
	<section class="accueil-section">
		<h2><?php echo esc_html(solier_accueil('prest_titre')); ?></h2>
		<p class="accueil-intro"><?php echo esc_html(solier_accueil('prest_texte')); ?></p>

		<div class="accueil-cartes">
			<?php for ($i = 1; $i <= 3; $i++) : ?>
				<?php
				$carte_image = solier_accueil("prest{$i}_image");
				$carte_lien  = solier_accueil("prest{$i}_lien");
				?>
				<article class="accueil-carte">
					<?php if ($carte_image) : ?>
						<?php echo wp_get_attachment_image($carte_image, 'medium_large'); ?>
					<?php endif; ?>
					<div class="accueil-carte-texte">
						<h3><?php echo esc_html(solier_accueil("prest{$i}_titre")); ?></h3>
						<p><?php echo solier_texte_lignes(solier_accueil("prest{$i}_texte")); ?></p>
						<?php if ($carte_lien) : ?>
							<a href="<?php echo esc_url($carte_lien); ?>"><?php echo esc_html(solier_accueil('prest_lien_texte')); ?></a>
						<?php endif; ?>
					</div>
				</article>
			<?php endfor; ?>
		</div>
	</section>

	<!-- Présentation et chiffres -->
	<section class="accueil-presentation">
		<div class="accueil-presentation-contenu">
			<div class="accueil-presentation-texte">
				<h2><?php echo esc_html(solier_accueil('presentation_titre')); ?></h2>
				<?php echo solier_texte_paragraphes(solier_accueil('presentation_texte')); ?>

				<div class="accueil-chiffres">
					<?php for ($i = 1; $i <= 3; $i++) : ?>
						<div class="accueil-chiffre">
							<strong><?php echo esc_html(solier_accueil("chiffre{$i}_valeur")); ?></strong>
							<span><?php echo esc_html(solier_accueil("chiffre{$i}_texte")); ?></span>
						</div>
					<?php endfor; ?>
				</div>
			</div>

			<?php if (solier_accueil('presentation_image')) : ?>
				<div class="accueil-presentation-image">
					<?php echo wp_get_attachment_image(solier_accueil('presentation_image'), 'large'); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

</main>
<?php get_footer(); ?>
