<?php
/**
 * Template Name: Revêtement de sol
 *
 * Page « Pose de revêtement de sol » : les textes et images se modifient dans la metabox de la page (inc/revetement-sol.php).
 *
 * @package Solier
 */

get_header();

// --- Préparation des valeurs ---
$bandeau_id  = solier_sol('bandeau_image');
$bandeau_url = $bandeau_id ? wp_get_attachment_image_url($bandeau_id, 'full') : '';

$photo1_id  = solier_sol('bloc1_image');
$photo1_alt = solier_sol('bloc1_image_alt');
$photo2_id  = solier_sol('bloc2_image');
$photo2_alt = solier_sol('bloc2_image_alt');

// Si la photo manque, le bloc passe en pleine largeur (classe en plus)
$classe_bloc1 = $photo1_id ? '' : ' sol-bloc-sans-photo';
$classe_bloc2 = $photo2_id ? '' : ' sol-bloc-sans-photo';

// alt = description saisie dans la metabox (sinon WordPress garde celle de la médiathèque)
$attributs1 = $photo1_alt ? array('alt' => $photo1_alt) : array();
$attributs2 = $photo2_alt ? array('alt' => $photo2_alt) : array();

$cta_texte_bouton = solier_sol('cta_bouton_texte');
?>
<main id="main-content" class="page-sol">

	<!-- Bandeau du haut -->
	<section class="sol-bandeau"<?php if ($bandeau_url) : ?> style="background-image: url('<?php echo esc_url($bandeau_url); ?>');"<?php endif; ?>>
		<div class="sol-bandeau-texte">
			<h1><?php echo esc_html(solier_sol('bandeau_titre')); ?></h1>
			<p><?php echo solier_texte_lignes(solier_sol('bandeau_texte')); ?></p>
		</div>
	</section>

	<!-- Bloc 1 : texte et puces à gauche, photo à droite -->
	<section class="sol-bloc<?php echo esc_attr($classe_bloc1); ?>">
		<div class="sol-bloc-contenu">

			<div class="sol-bloc-texte">
				<p class="sol-label"><?php echo esc_html(solier_sol('bloc1_label')); ?></p>
				<h2><?php echo esc_html(solier_sol('bloc1_titre')); ?></h2>
				<?php echo solier_texte_paragraphes(solier_sol('bloc1_texte')); ?>

				<ul class="sol-puces">
					<?php for ($i = 1; $i <= 4; $i++) : ?>
						<?php $puce = solier_sol("puce{$i}"); ?>
						<?php if ($puce) : ?>
							<li><?php echo esc_html($puce); ?></li>
						<?php endif; ?>
					<?php endfor; ?>
				</ul>
			</div>

			<?php if ($photo1_id) : ?>
				<div class="sol-photo">
					<?php echo wp_get_attachment_image($photo1_id, 'large', false, $attributs1); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Bloc 2 : photo à gauche, texte et cartes à droite (fond gris) -->
	<section class="sol-bloc sol-bloc-gris sol-bloc-inverse<?php echo esc_attr($classe_bloc2); ?>">
		<div class="sol-bloc-contenu">

			<?php if ($photo2_id) : ?>
				<div class="sol-photo">
					<?php echo wp_get_attachment_image($photo2_id, 'large', false, $attributs2); ?>
				</div>
			<?php endif; ?>

			<div class="sol-bloc-texte">
				<p class="sol-label"><?php echo esc_html(solier_sol('bloc2_label')); ?></p>
				<h2><?php echo esc_html(solier_sol('bloc2_titre')); ?></h2>
				<?php echo solier_texte_paragraphes(solier_sol('bloc2_texte')); ?>

				<div class="sol-cartes">
					<?php for ($i = 1; $i <= 2; $i++) : ?>
						<?php
						$carte_titre = solier_sol("carte{$i}_titre");
						$carte_texte = solier_sol("carte{$i}_texte");
						if (!$carte_titre && !$carte_texte) {
							continue;   // carte vide : on ne l'affiche pas
						}
						?>
						<div class="sol-carte">
							<h3><?php echo esc_html($carte_titre); ?></h3>
							<p><?php echo solier_texte_lignes($carte_texte); ?></p>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Bloc du bas : appel à l'action -->
	<section class="sol-cta">
		<div class="sol-cta-contenu">
			<div class="sol-cta-texte">
				<h2><?php echo esc_html(solier_sol('cta_titre')); ?></h2>
				<p><?php echo esc_html(solier_sol('cta_texte')); ?></p>
			</div>
			<?php if ($cta_texte_bouton) : ?>
				<a class="sol-bouton" href="<?php echo esc_url(solier_sol('cta_bouton_lien')); ?>">
					<?php echo esc_html($cta_texte_bouton); ?> <span aria-hidden="true">→</span>
				</a>
			<?php endif; ?>
		</div>
	</section>

</main>
<?php get_footer(); ?>
