<?php
/**
 * Template Name: Peinture
 *
 * Page « Peinture » : les textes et images se modifient dans la metabox de la page (inc/peinture.php).
 * Le bandeau, le bloc texte + photo et le bloc du bas réutilisent le style de la page Revêtement de sol (classes sol-...).
 *
 * @package Solier
 */

get_header();

// --- Préparation des valeurs ---
$bandeau_id  = solier_peinture('bandeau_image');
$bandeau_url = $bandeau_id ? wp_get_attachment_image_url($bandeau_id, 'full') : '';

$photo_id  = solier_peinture('bloc1_image');
$photo_alt = solier_peinture('bloc1_image_alt');

// Si la photo manque, le bloc passe en pleine largeur (classe en plus)
$classe_bloc1 = $photo_id ? '' : ' sol-bloc-sans-photo';

// alt = description saisie dans la metabox (sinon WordPress garde celle de la médiathèque)
$attributs = $photo_alt ? array('alt' => $photo_alt) : array();

$cta_texte_bouton = solier_peinture('cta_bouton_texte');
?>
<main id="main-content" class="page-peinture">

	<!-- Bandeau du haut -->
	<section class="sol-bandeau"<?php if ($bandeau_url) : ?> style="background-image: url('<?php echo esc_url($bandeau_url); ?>');"<?php endif; ?>>
		<div class="sol-bandeau-texte">
			<h1><?php echo esc_html(solier_peinture('bandeau_titre')); ?></h1>
			<p><?php echo solier_texte_lignes(solier_peinture('bandeau_texte')); ?></p>
		</div>
	</section>

	<!-- Bloc 1 : texte à gauche, photo à droite -->
	<section class="sol-bloc<?php echo esc_attr($classe_bloc1); ?>">
		<div class="sol-bloc-contenu">
			<div class="sol-bloc-texte">
				<p class="sol-label"><?php echo esc_html(solier_peinture('bloc1_label')); ?></p>
				<h2><?php echo esc_html(solier_peinture('bloc1_titre')); ?></h2>
				<?php echo solier_texte_paragraphes(solier_peinture('bloc1_texte')); ?>
			</div>

			<?php if ($photo_id) : ?>
				<div class="sol-photo">
					<?php echo wp_get_attachment_image($photo_id, 'large', false, $attributs); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Bloc 2 : les 4 prestations (fond gris) -->
	<section class="sol-bloc sol-bloc-gris">
		<div class="peinture-prestations">
			<h2><?php echo esc_html(solier_peinture('prest_titre')); ?></h2>

			<div class="peinture-cartes">
				<?php for ($i = 1; $i <= 4; $i++) : ?>
					<?php
					$carte_titre = solier_peinture("carte{$i}_titre");
					$carte_texte = solier_peinture("carte{$i}_texte");
					if (!$carte_titre && !$carte_texte) {
						continue;   // carte vide : on ne l'affiche pas
					}
					?>
					<article class="peinture-carte">
						<p class="sol-label"><?php echo esc_html(solier_peinture("carte{$i}_label")); ?></p>
						<h3><?php echo esc_html($carte_titre); ?></h3>
						<p><?php echo solier_texte_lignes($carte_texte); ?></p>
					</article>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<!-- Bloc du bas : appel à l'action -->
	<section class="sol-cta">
		<div class="sol-cta-contenu">
			<div class="sol-cta-texte">
				<h2><?php echo esc_html(solier_peinture('cta_titre')); ?></h2>
				<p><?php echo esc_html(solier_peinture('cta_texte')); ?></p>
			</div>
			<?php if ($cta_texte_bouton) : ?>
				<a class="sol-bouton" href="<?php echo esc_url(solier_peinture('cta_bouton_lien')); ?>">
					<?php echo esc_html($cta_texte_bouton); ?> <span aria-hidden="true">→</span>
				</a>
			<?php endif; ?>
		</div>
	</section>

</main>
<?php get_footer(); ?>
