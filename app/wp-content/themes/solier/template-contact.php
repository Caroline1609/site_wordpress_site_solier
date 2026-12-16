<?php
/**
 * Template Name: Contact et rendez-vous
 *
 * Page Contact : les textes se modifient dans la metabox de la page (inc/contact.php).
 *
 * @package Solier
 */

get_header();

// --- Préparation des valeurs ---
$image_id  = solier_contact('bandeau_image');
$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'full') : '';

// Téléphone : celui saisi ici, sinon celui de l'en-tête
$telephone = solier_contact('tel');
if (!$telephone) {
	$telephone = get_theme_mod('solier_telephone', '06 00 00 00 00');
}
$telephone_lien = preg_replace('/[^0-9+]/', '', $telephone);   // garde seulement chiffres et +

$email = solier_contact('email');

// Engagements : une ligne du champ = un élément de liste (les lignes vides sont ignorées)
$engagements = array_filter(array_map('trim', explode("\n", solier_contact('eng_liste'))));
?>
<main id="main-content" class="page-contact">

	<!-- Bandeau du haut -->
	<section class="contact-bandeau"<?php if ($image_url) : ?> style="background-image: url('<?php echo esc_url($image_url); ?>');"<?php endif; ?>>
		<div class="contact-bandeau-texte">
			<h1><?php echo esc_html(solier_contact('bandeau_titre')); ?></h1>
			<p><?php echo solier_texte_lignes(solier_contact('bandeau_texte')); ?></p>
		</div>
	</section>

	<!-- Corps : coordonnées à gauche, formulaire à droite -->
	<div class="contact-corps">

		<div class="contact-colonne">
			<section class="contact-carte">
				<h2><?php echo esc_html(solier_contact('coord_titre')); ?></h2>
				<p class="contact-texte-doux"><?php echo solier_texte_lignes(solier_contact('coord_texte')); ?></p>

				<?php if (solier_contact('adresse')) : ?>
					<div class="contact-coordonnee">
						<span class="contact-coordonnee-nom"><?php esc_html_e('Adresse', 'solier'); ?></span>
						<strong><?php echo solier_texte_lignes(solier_contact('adresse')); ?></strong>
					</div>
				<?php endif; ?>

				<?php if ($telephone) : ?>
					<div class="contact-coordonnee">
						<span class="contact-coordonnee-nom"><?php esc_html_e('Téléphone', 'solier'); ?></span>
						<a href="tel:<?php echo esc_attr($telephone_lien); ?>"><?php echo esc_html($telephone); ?></a>
						<small><?php echo esc_html(solier_contact('tel_horaires')); ?></small>
					</div>
				<?php endif; ?>

				<?php if ($email) : ?>
					<div class="contact-coordonnee">
						<span class="contact-coordonnee-nom"><?php esc_html_e('E-mail', 'solier'); ?></span>
						<a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
						<small><?php echo esc_html(solier_contact('email_note')); ?></small>
					</div>
				<?php endif; ?>

				<div class="contact-coordonnee">
					<span class="contact-coordonnee-nom"><?php esc_html_e("Zone d'intervention", 'solier'); ?></span>
					<strong><?php echo esc_html(solier_contact('zone')); ?></strong>
					<small><?php echo esc_html(solier_contact('zone_note')); ?></small>
				</div>
			</section>

			<section class="contact-carte contact-carte-douce">
				<h2><?php echo esc_html(solier_contact('eng_titre')); ?></h2>
				<ul class="contact-engagements">
					<?php foreach ($engagements as $engagement) : ?>
						<li><?php echo esc_html($engagement); ?></li>
					<?php endforeach; ?>
				</ul>
			</section>
		</div>

		<section class="contact-carte contact-formulaire">
			<h2><?php echo esc_html(solier_contact('form_titre')); ?></h2>
			<p class="contact-texte-doux"><?php echo esc_html(solier_contact('form_texte')); ?></p>

			<?php
			// Le formulaire vient du plugin Contact Form 7 (code collé dans la metabox)
			$formulaire = solier_contact('form_shortcode');
			if ($formulaire) {
				echo do_shortcode($formulaire);
			} elseif (current_user_can('edit_pages')) {
				// Message visible uniquement par les administrateurs connectés
				echo '<p class="contact-texte-doux">Collez le code Contact Form 7 dans la metabox de cette page.</p>';
			}
			?>
		</section>
	</div>

	<!-- Les 3 étapes -->
	<section class="contact-etapes">
		<div class="contact-etapes-contenu">
			<h2><?php echo esc_html(solier_contact('etapes_titre')); ?></h2>

			<div class="contact-etapes-liste">
				<?php for ($i = 1; $i <= 3; $i++) : ?>
					<div class="contact-etape">
						<p class="contact-etape-label"><?php echo esc_html(solier_contact("etape{$i}_label")); ?></p>
						<h3><?php echo esc_html(solier_contact("etape{$i}_titre")); ?></h3>
						<p><?php echo solier_texte_lignes(solier_contact("etape{$i}_texte")); ?></p>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

</main>
<?php get_footer(); ?>
