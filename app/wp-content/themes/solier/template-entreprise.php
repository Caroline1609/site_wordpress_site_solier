<?php
/**
 * Template Name: Entreprise
 *
 * Page « Qui sommes-nous ? » : les textes et images se modifient dans la metabox de la page (inc/entreprise.php).
 *
 * @package Solier
 */

get_header();

// --- Préparation des valeurs ---
$image_id  = solier_entreprise('bandeau_image');
$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'full') : '';

$photo_id  = solier_entreprise('presentation_image');
$photo_alt = solier_entreprise('presentation_image_alt');
?>
<main id="main-content" class="page-entreprise">

	<!-- Bandeau du haut -->
	<section class="entreprise-bandeau"<?php if ($image_url) : ?> style="background-image: url('<?php echo esc_url($image_url); ?>');"<?php endif; ?>>
		<div class="entreprise-bandeau-texte">
			<h1><?php echo esc_html(solier_entreprise('bandeau_titre')); ?></h1>
			<p><?php echo solier_texte_lignes(solier_entreprise('bandeau_texte')); ?></p>
		</div>
	</section>

	<!-- Présentation : photo à gauche, texte et chiffres à droite -->
	<section class="entreprise-presentation">
		<div class="entreprise-presentation-contenu">

			<?php if ($photo_id) : ?>
				<div class="entreprise-photo">
					<?php
					// alt = description saisie dans la metabox (sinon WordPress garde celle de la médiathèque)
					$attributs = $photo_alt ? array('alt' => $photo_alt) : array();
					echo wp_get_attachment_image($photo_id, 'large', false, $attributs);
					?>
				</div>
			<?php endif; ?>

			<div class="entreprise-presentation-texte">
				<h2><?php echo esc_html(solier_entreprise('presentation_titre')); ?></h2>
				<?php echo solier_texte_paragraphes(solier_entreprise('presentation_texte')); ?>

				<div class="entreprise-chiffres">
					<?php for ($i = 1; $i <= 3; $i++) : ?>
						<?php
						$valeur = solier_entreprise("chiffre{$i}_valeur");
						$texte  = solier_entreprise("chiffre{$i}_texte");
						if (!$valeur && !$texte) {
							continue;   // chiffre vide : on ne l'affiche pas
						}
						?>
						<div class="entreprise-chiffre">
							<strong><?php echo esc_html($valeur); ?></strong>
							<span><?php echo esc_html($texte); ?></span>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Méthode de travail : 3 étapes -->
	<section class="entreprise-methode">
		<div class="entreprise-methode-contenu">
			<h2><?php echo esc_html(solier_entreprise('methode_titre')); ?></h2>

			<div class="entreprise-etapes">
				<?php for ($i = 1; $i <= 3; $i++) : ?>
					<div class="entreprise-etape">
						<p class="entreprise-etape-label"><?php echo esc_html(solier_entreprise("etape{$i}_label")); ?></p>
						<h3><?php echo esc_html(solier_entreprise("etape{$i}_titre")); ?></h3>
						<p><?php echo solier_texte_lignes(solier_entreprise("etape{$i}_texte")); ?></p>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

</main>
<?php get_footer(); ?>
