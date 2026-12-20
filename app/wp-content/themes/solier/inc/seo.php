<?php
/**
 * Référencement local (SEO) : données structurées « entreprise locale ».
 *
 * Ces informations ne sont pas visibles par les visiteurs : elles sont lues par Google
 * pour comprendre QUI est l'entreprise, OÙ elle intervient et comment la joindre
 * (utile pour la fiche d'entreprise et les recherches du type « peintre Mulhouse »).
 *
 * Réglages : Apparence > Personnaliser > Référencement (SEO).
 * Le téléphone, l'e-mail et le logo sont repris des autres réglages du thème.
 *
 * @package Solier
 */


// ==========================================================================
// RÉGLAGES DANS L'ADMIN
// ==========================================================================
function solier_reglages_seo($wp_customize) {
	$wp_customize->add_section('solier_seo', array(
		'title'       => __('Référencement (SEO)', 'solier'),
		'description' => __('Informations transmises à Google (invisibles sur le site).', 'solier'),
		'priority'    => 32,
	));

	// Liste des champs : clé => [libellé, texte par défaut, fonction de nettoyage]
	$champs = array(
		'solier_seo_rue'      => array('Rue (laisser vide si vous ne recevez pas de clients)', '', 'sanitize_text_field'),
		'solier_seo_cp'       => array('Code postal', '68840', 'sanitize_text_field'),
		'solier_seo_ville'    => array('Ville', 'Pulversheim', 'sanitize_text_field'),
		'solier_seo_zone'     => array('Zone d\'intervention (villes ou régions, séparées par des virgules)', 'Pulversheim, Mulhouse, Haut-Rhin, Alsace', 'sanitize_text_field'),
		'solier_seo_activite' => array('Activités (séparées par des virgules)', 'Pose de revêtements de sol, Plâtrerie, Peinture', 'sanitize_text_field'),
	);

	foreach ($champs as $cle => $champ) {
		$wp_customize->add_setting($cle, array(
			'default'           => $champ[1],
			'sanitize_callback' => $champ[2],
		));

		$wp_customize->add_control($cle, array(
			'label'   => __($champ[0], 'solier'),
			'section' => 'solier_seo',
			'type'    => 'text',
		));
	}
}
add_action('customize_register', 'solier_reglages_seo');


// ==========================================================================
// DONNÉES STRUCTURÉES (JSON-LD) : uniquement sur la page d'accueil
// ==========================================================================
function solier_donnees_structurees() {
	if (!is_front_page()) {
		return;
	}

	// Les listes saisies "a, b, c" deviennent de vraies listes
	$liste = function ($texte) {
		return array_values(array_filter(array_map('trim', explode(',', $texte))));
	};

	// Téléphone au format international (06 12 34 56 78 -> +33612345678)
	$telephone = preg_replace('/[^0-9+]/', '', get_theme_mod('solier_telephone', ''));
	$telephone = preg_replace('/^0/', '+33', $telephone);

	// Logo : celui de l'admin, sinon celui du thème
	$logo_id  = get_theme_mod('custom_logo');
	$logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : get_theme_file_uri('/asset/img/logo1.jpg');

	$adresse = array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => get_theme_mod('solier_seo_rue', ''),
		'postalCode'      => get_theme_mod('solier_seo_cp', '68840'),
		'addressLocality' => get_theme_mod('solier_seo_ville', 'Pulversheim'),
		'addressCountry'  => 'FR',
	);

	$donnees = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'HomeAndConstructionBusiness',
		'name'            => get_bloginfo('name'),
		'url'             => home_url('/'),
		'logo'            => $logo_url,
		'image'           => $logo_url,
		'description'     => get_bloginfo('description'),
		'telephone'       => $telephone,
		'email'           => get_theme_mod('solier_pied_email', ''),
		'address'         => array_filter($adresse),
		'areaServed'      => $liste(get_theme_mod('solier_seo_zone', 'Pulversheim, Mulhouse, Haut-Rhin, Alsace')),
		'knowsAbout'      => $liste(get_theme_mod('solier_seo_activite', 'Pose de revêtements de sol, Plâtrerie, Peinture')),
	);

	// On retire les champs vides : Google préfère l'absence d'un champ à un champ vide
	$donnees = array_filter($donnees);

	echo '<script type="application/ld+json">'
		. wp_json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)
		. "</script>\n";
}
add_action('wp_head', 'solier_donnees_structurees');
