<?php
/**
 * Template Name: Revêtement mural
 *
 * Page « Revêtement mural » : les textes et images se modifient dans la metabox de la page (inc/revetement-mural.php).
 * Le bandeau, les blocs texte + photo, les cartes et le bloc du bas utilisent les composants communs de style.css (section 4).
 *
 * @package Solier
 */

get_header();

// --- Préparation des valeurs ---
$bandeau_id  = solier_mural('bandeau_image');
$bandeau_url = $bandeau_id ? wp_get_attachment_image_url($bandeau_id, 'full') : '';

$photo1_id  = solier_mural('bloc1_image');
$photo1_alt = solier_mural('bloc1_image_alt');
$photo2_id  = solier_mural('bloc2_image');
$photo2_alt = solier_mural('bloc2_image_alt');

// Si la photo manque, le bloc passe en pleine largeur (classe en plus)
$classe_bloc1 = $photo1_id ? '' : ' duo-sans-image';
$classe_bloc2 = $photo2_id ? '' : ' duo-sans-image';

// alt = description saisie dans la metabox (sinon WordPress garde celle de la médiathèque)
$attributs1 = $photo1_alt ? array('alt' => $photo1_alt) : array();
$attributs2 = $photo2_alt ? array('alt' => $photo2_alt) : array();

$bouton1_texte    = solier_mural('bloc1_bouton_texte');
$cta_texte_bouton = solier_mural('cta_bouton_texte');
?>
<main id="main-content" class="page-mural">

	<!-- Bandeau du haut -->
	<section class="bandeau"<?php if ($bandeau_url) : ?> style="background-image: url('<?php echo esc_url($bandeau_url); ?>');"<?php endif; ?>>
		<div class="bandeau-texte">
			<h1><?php echo esc_html(solier_mural('bandeau_titre')); ?></h1>
			<p><?php echo solier_texte_lignes(solier_mural('bandeau_texte')); ?></p>
		</div>
	</section>

	<!-- Bloc 1 : texte et bouton à gauche, photo à droite -->
	<section class="section">
		<div class="conteneur duo<?php echo esc_attr($classe_bloc1); ?>">

			<div class="duo-texte">
				<p class="etiquette"><?php echo esc_html(solier_mural('bloc1_label')); ?></p>
				<h2><?php echo esc_html(solier_mural('bloc1_titre')); ?></h2>
				<?php echo solier_texte_paragraphes(solier_mural('bloc1_texte')); ?>

				<?php if ($bouton1_texte) : ?>
					<a class="bouton" href="<?php echo esc_url(solier_mural('bloc1_bouton_lien')); ?>">
						<?php echo esc_html($bouton1_texte); ?> <span aria-hidden="true">→</span>
					</a>
				<?php endif; ?>
			</div>

			<?php if ($photo1_id) : ?>
				<div class="duo-image">
					<?php echo wp_get_attachment_image($photo1_id, 'large', false, $attributs1); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Bloc 2 : photo à gauche, texte à droite (fond gris) -->
	<section class="section section-grise">
		<div class="conteneur duo<?php echo esc_attr($classe_bloc2); ?>">

			<?php if ($photo2_id) : ?>
				<div class="duo-image">
					<?php echo wp_get_attachment_image($photo2_id, 'large', false, $attributs2); ?>
				</div>
			<?php endif; ?>

			<div class="duo-texte">
				<p class="etiquette"><?php echo esc_html(solier_mural('bloc2_label')); ?></p>
				<h2><?php echo esc_html(solier_mural('bloc2_titre')); ?></h2>
				<?php echo solier_texte_paragraphes(solier_mural('bloc2_texte')); ?>
			</div>
		</div>
	</section>

	<!-- Bloc 3 : les 4 prestations -->
	<section class="section">
		<div class="conteneur">
			<h2 class="titre-liste"><?php echo esc_html(solier_mural('prest_titre')); ?></h2>

			<div class="cartes">
				<?php for ($i = 1; $i <= 4; $i++) : ?>
					<?php
					$carte_titre = solier_mural("carte{$i}_titre");
					$carte_texte = solier_mural("carte{$i}_texte");
					if (!$carte_titre && !$carte_texte) {
						continue;   // carte vide : on ne l'affiche pas
					}
					?>
					<article class="carte">
						<p class="etiquette"><?php echo esc_html(solier_mural("carte{$i}_label")); ?></p>
						<h3><?php echo esc_html($carte_titre); ?></h3>
						<p><?php echo solier_texte_lignes($carte_texte); ?></p>
					</article>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<!-- Bloc du bas : appel à l'action -->
	<section class="section">
		<div class="conteneur cta">
			<div class="cta-texte">
				<h2><?php echo esc_html(solier_mural('cta_titre')); ?></h2>
				<p><?php echo esc_html(solier_mural('cta_texte')); ?></p>
			</div>
			<?php if ($cta_texte_bouton) : ?>
				<a class="bouton" href="<?php echo esc_url(solier_mural('cta_bouton_lien')); ?>">
					<?php echo esc_html($cta_texte_bouton); ?> <span aria-hidden="true">→</span>
				</a>
			<?php endif; ?>
		</div>
	</section>

</main>
<?php get_footer(); ?>
