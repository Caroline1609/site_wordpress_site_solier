<?php
/**
 * Template Name: Chantiers réalisés
 *
 * Page « Chantiers réalisés » : les textes, les images et la liste des chantiers (avant / après)
 * se modifient dans la metabox de la page (inc/chantiers.php).
 * Le bandeau, les cartes et le bloc du bas utilisent les composants communs de style.css (section 4).
 *
 * @package Solier
 */

get_header();

// --- Préparation des valeurs ---
$bandeau_id  = solier_chantiers('bandeau_image');
$bandeau_url = $bandeau_id ? wp_get_attachment_image_url($bandeau_id, 'full') : '';

$chantiers        = solier_chantiers_liste();
$cta_texte_bouton = solier_chantiers('cta_bouton_texte');
?>
<main id="main-content" class="page-chantiers">

	<!-- Bandeau du haut -->
	<section class="bandeau"<?php if ($bandeau_url) : ?> style="background-image: url('<?php echo esc_url($bandeau_url); ?>');"<?php endif; ?>>
		<div class="bandeau-texte">
			<h1><?php echo esc_html(solier_chantiers('bandeau_titre')); ?></h1>
			<p><?php echo solier_texte_lignes(solier_chantiers('bandeau_texte')); ?></p>
		</div>
	</section>

	<!-- Introduction + liste des chantiers -->
	<section class="section section-grise">
		<div class="conteneur">

			<?php if (solier_chantiers('intro_etiquette')) : ?>
				<p class="etiquette"><?php echo esc_html(solier_chantiers('intro_etiquette')); ?></p>
			<?php endif; ?>
			<h2><?php echo esc_html(solier_chantiers('intro_titre')); ?></h2>
			<p class="chantiers-intro"><?php echo solier_texte_lignes(solier_chantiers('intro_texte')); ?></p>

			<?php if ($chantiers) : ?>
				<div class="cartes">
					<?php foreach ($chantiers as $chantier) : ?>
						<?php
						// Les deux photos : [classe, étiquette affichée, image, description saisie, description par défaut]
						$photos = array(
							array('avant', 'Avant', $chantier['avant_image'], $chantier['avant_alt'], 'Avant travaux : ' . $chantier['titre']),
							array('apres', 'Après', $chantier['apres_image'], $chantier['apres_alt'], 'Après travaux : ' . $chantier['titre']),
						);

						// Mode « une seule photo » : la photo « Après », sinon la photo « Avant », sans étiquette
						if (($chantier['mode'] ?? '') === 'simple') {
							$image  = $chantier['apres_image'] ? $chantier['apres_image'] : $chantier['avant_image'];
							$alt    = $chantier['apres_image'] ? $chantier['apres_alt'] : $chantier['avant_alt'];
							$photos = $image ? array(array('seule', '', $image, $alt, $chantier['titre'])) : array();
						}
						?>
						<article class="carte chantier">

							<?php if ($photos && ($chantier['avant_image'] || $chantier['apres_image'])) : ?>
								<div class="chantier-photos">
									<?php foreach ($photos as $photo) : ?>
										<?php list($classe, $etiquette, $image_id, $alt, $alt_defaut) = $photo; ?>
										<figure class="chantier-photo">
											<?php if ($etiquette) : ?><figcaption class="chantier-tag chantier-tag-<?php echo esc_attr($classe); ?>"><?php echo esc_html($etiquette); ?></figcaption><?php endif; ?>
											<?php if ($image_id) : ?>
												<?php echo wp_get_attachment_image($image_id, 'medium_large', false, array('alt' => $alt ? $alt : $alt_defaut)); ?>
											<?php else : ?>
												<div class="image-vide" aria-hidden="true"></div>
											<?php endif; ?>
										</figure>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<h3><?php echo esc_html($chantier['titre']); ?></h3>
							<p><?php echo solier_texte_lignes($chantier['texte']); ?></p>
						</article>
					<?php endforeach; ?>
				</div>

			<?php elseif (current_user_can('edit_pages')) : ?>
				<!-- Message visible uniquement par les administrateurs connectés -->
				<p>Aucun chantier pour le moment : ajoutez-en dans la metabox de cette page.</p>
			<?php endif; ?>

		</div>
	</section>

	<!-- Bloc du bas : appel à l'action -->
	<section class="section">
		<div class="conteneur cta">
			<div class="cta-texte">
				<h2><?php echo esc_html(solier_chantiers('cta_titre')); ?></h2>
				<p><?php echo esc_html(solier_chantiers('cta_texte')); ?></p>
			</div>
			<?php if ($cta_texte_bouton) : ?>
				<a class="bouton" href="<?php echo esc_url(solier_chantiers('cta_bouton_lien')); ?>">
					<?php echo esc_html($cta_texte_bouton); ?> <span aria-hidden="true">→</span>
				</a>
			<?php endif; ?>
		</div>
	</section>

</main>
<?php get_footer(); ?>
