<?php
/**
 * Template Name: Plâtrerie
 *
 * @package Solier
 */

get_header();

$bandeau_id  = solier_platrerie('bandeau_image');
$bandeau_url = $bandeau_id ? wp_get_attachment_image_url($bandeau_id, 'full') : '';
$photo_id = solier_platrerie('intro_image');
?>
<main id="main-content" class="page-platrerie">

	<section class="bandeau"<?php if ($bandeau_url) : ?> style="background-image: url('<?php echo esc_url($bandeau_url); ?>');"<?php endif; ?>>
		<div class="bandeau-texte">
			<h1><?php echo esc_html(solier_platrerie('bandeau_titre')); ?></h1>
			<p><?php echo solier_texte_lignes(solier_platrerie('bandeau_texte')); ?></p>
		</div>
	</section>

	<section class="section">
		<div class="conteneur duo">
		<div class="duo-texte">
			<p class="etiquette"><?php echo esc_html(solier_platrerie('intro_label')); ?></p>
			<h2><?php echo esc_html(solier_platrerie('intro_titre')); ?></h2>
			<?php echo solier_texte_paragraphes(solier_platrerie('intro_texte')); ?>

			<div class="platrerie-boutons">
				<?php foreach (array('bouton1' => 'bouton', 'bouton2' => 'bouton bouton-contour') as $cle => $classe) : ?>
					<?php if (solier_platrerie($cle . '_texte')) : ?>
						<a class="<?php echo esc_attr($classe); ?>" href="<?php echo esc_url(solier_platrerie($cle . '_lien')); ?>"><?php echo esc_html(solier_platrerie($cle . '_texte')); ?><?php if ($cle === 'bouton1') : ?> <span aria-hidden="true">→</span><?php endif; ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Photo à droite (cadre gris tant qu'aucune image n'est choisie) -->
		<div class="duo-image">
			<?php if ($photo_id) : ?>
				<?php echo wp_get_attachment_image($photo_id, 'large'); ?>
			<?php else : ?>
				<div class="image-vide image-vide-grand" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		</div>
	</section>

	<section class="section section-grise">
		<div class="conteneur">
			<p class="etiquette"><?php echo esc_html(solier_platrerie('etapes_label')); ?></p>
			<h2><?php echo esc_html(solier_platrerie('etapes_titre')); ?></h2>

			<div class="cartes">
				<?php for ($i = 1; $i <= 3; $i++) : ?>
					<article class="carte">
						<p class="etiquette"><?php echo esc_html(solier_platrerie("carte{$i}_label")); ?></p>
						<h3><?php echo esc_html(solier_platrerie("carte{$i}_titre")); ?></h3>
						<p><?php echo solier_texte_lignes(solier_platrerie("carte{$i}_texte")); ?></p>
					</article>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="conteneur cta">
			<div class="cta-texte">
				<h2><?php echo esc_html(solier_platrerie('cta_titre')); ?></h2>
				<p><?php echo esc_html(solier_platrerie('cta_texte')); ?></p>
			</div>
			<?php if (solier_platrerie('cta_bouton_texte')) : ?>
				<a class="bouton" href="<?php echo esc_url(solier_platrerie('cta_bouton_lien')); ?>">
					<?php echo esc_html(solier_platrerie('cta_bouton_texte')); ?> <span aria-hidden="true">→</span>
				</a>
			<?php endif; ?>
		</div>
	</section>

</main>
<?php get_footer(); ?>
