<?php
/**
 * Page « Accueil » : tous les textes et images sont modifiables dans l'admin.
 *
 * Comment ça marche :
 *  1. solier_accueil_champs()  = la liste de tous les champs (pour en ajouter ou en retirer, c'est ici)
 *  2. solier_accueil()         = lit la valeur d'un champ (ou sa valeur par défaut)
 *  3. la metabox               = le bloc d'édition affiché dans l'admin
 * Le travail commun (affichage, enregistrement) est dans inc/metabox.php.
 *
 * @package Solier
 */


// ==========================================================================
// 1. LA LISTE DES CHAMPS
// Types possibles : section (simple titre), text, textarea, url, image
// 'defaut' = texte affiché tant que rien n'a été saisi
// ==========================================================================
function solier_accueil_champs() {
	$champs = array(

		// --- 1. Bandeau du haut ---
		'sec_bandeau'     => array('type' => 'section', 'label' => '1. Bandeau du haut'),
		'bandeau_etiquette' => array('type' => 'text', 'label' => 'Petite étiquette au-dessus du titre', 'defaut' => 'BS SOLS · Pulversheim'),
		'bandeau_titre'   => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Rénovation sols & murs'),
		'bandeau_accroche' => array('type' => 'textarea', 'label' => 'Phrase d\'accroche (en gras)', 'defaut' => 'Vous désirez refaire le sol de votre maison ? Vous cherchez à rénover votre logement avec des matériaux en adéquation avec votre style ?'),
		'bandeau_texte'   => array('type' => 'textarea', 'label' => 'Texte sous l\'accroche', 'defaut' => 'L\'entreprise BS Sol, installée à Pulversheim, intervient auprès d\'une clientèle de particuliers et de professionnels pour la pose de tous types de revêtements (muraux et sols).'),
		'bandeau_image'   => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)', 'aide' => 'Facultatif. Sans image, le bandeau reste gris clair.'),
		'bandeau_bouton1_texte' => array('type' => 'text', 'label' => 'Bouton 1 (foncé) : texte', 'defaut' => 'Prenez rendez-vous'),
		'bandeau_bouton1_lien'  => array('type' => 'url', 'label' => 'Bouton 1 : lien', 'defaut' => home_url('/contact/'), 'aide' => 'Exemple : /contact/'),
		'bandeau_bouton2_texte' => array('type' => 'text', 'label' => 'Bouton 2 (contour) : texte', 'defaut' => 'Qui sommes-nous'),
		'bandeau_bouton2_lien'  => array('type' => 'url', 'label' => 'Bouton 2 : lien', 'defaut' => home_url('/entreprise/'), 'aide' => 'Exemple : /entreprise/'),
		'bandeau_info1'   => array('type' => 'text', 'label' => 'Petite info 1 (sous les boutons)', 'defaut' => 'Compagnon d\'Alsace'),
		'bandeau_info2'   => array('type' => 'text', 'label' => 'Petite info 2', 'defaut' => '+ de 30 ans d\'expérience'),
		'bandeau_info3'   => array('type' => 'text', 'label' => 'Petite info 3', 'defaut' => 'Particuliers & pros'),

		// --- 2. Les 4 cartes « Prestations » ---
		'sec_prest'        => array('type' => 'section', 'label' => '2. Bloc « Nos prestations »'),
		'prest_etiquette'  => array('type' => 'text', 'label' => 'Petite étiquette au-dessus du titre', 'defaut' => 'NOS PRESTATIONS'),
		'prest_titre'      => array('type' => 'text', 'label' => 'Titre du bloc', 'defaut' => 'Pose revêtements · Plâtrerie · Peinture · Réalisations'),
		'prest_texte'      => array('type' => 'textarea', 'label' => 'Texte à droite du titre', 'defaut' => 'Quatre pôles d\'intervention pour vos travaux de rénovation intérieure, des supports aux finitions.'),
		'prest_lien_texte' => array('type' => 'text', 'label' => 'Texte du lien des cartes', 'defaut' => 'Découvrir', 'aide' => 'Le lien de chaque carte ne s\'affiche que si vous remplissez son adresse.'),
	);

	// Les 4 cartes ont les mêmes champs : on les crée avec une boucle
	$prestations = array(
		1 => array('Pose revêtements', 'Pose de tous types de revêtements de sol et muraux adaptés à votre style.'),
		2 => array('Plâtrerie', 'Cloisons sèches, doublages, isolation intérieure et remise en état des supports.'),
		3 => array('Peinture', 'Peintures intérieures, décoration murale et finitions soignées.'),
		4 => array('Réalisations', 'Exemples de chantiers réalisés pour particuliers et professionnels.'),
	);

	foreach ($prestations as $n => $prestation) {
		$champs["prest{$n}_image"] = array('type' => 'image', 'label' => "Carte $n : image");
		$champs["prest{$n}_titre"] = array('type' => 'text', 'label' => "Carte $n : titre", 'defaut' => $prestation[0]);
		$champs["prest{$n}_texte"] = array('type' => 'textarea', 'label' => "Carte $n : texte", 'defaut' => $prestation[1]);
		$champs["prest{$n}_lien"]  = array('type' => 'url', 'label' => "Carte $n : adresse du lien", 'aide' => 'Exemple : /pose-revetements/');
	}

	// --- 3. Qui sommes-nous ---
	$champs['sec_presentation']       = array('type' => 'section', 'label' => '3. Bloc « Qui sommes-nous »');
	$champs['presentation_image']     = array('type' => 'image', 'label' => 'Photo (à gauche)', 'aide' => 'Facultatif. Format conseillé : 4/3.');
	$champs['presentation_etiquette'] = array('type' => 'text', 'label' => 'Petite étiquette au-dessus du titre', 'defaut' => 'QUI SOMMES-NOUS');
	$champs['presentation_titre']     = array('type' => 'text', 'label' => 'Titre', 'defaut' => 'BS-SOLS : artisan Compagnon d\'Alsace');
	$champs['presentation_texte']     = array('type' => 'textarea', 'label' => 'Texte', 'aide' => 'Une ligne vide = un nouveau paragraphe.', 'lignes' => 5, 'defaut' => 'Le dirigeant de BS SOL est un artisan, Compagnon d\'Alsace, Chargé de projet avec une expérience professionnelle de plus de 30 ans pour répondre à l\'ensemble de vos projets.');
	$champs['presentation_bouton_texte'] = array('type' => 'text', 'label' => 'Texte du bouton', 'defaut' => 'En savoir plus');
	$champs['presentation_bouton_lien']  = array('type' => 'url', 'label' => 'Lien du bouton', 'defaut' => home_url('/entreprise/'), 'aide' => 'Exemple : /entreprise/');

	// --- 4. Bandeau rendez-vous (en bas) ---
	$champs['sec_rdv']          = array('type' => 'section', 'label' => '4. Bandeau « Prenez rendez-vous » (en bas)');
	$champs['rdv_titre']        = array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Prenez rendez-vous');
	$champs['rdv_texte']        = array('type' => 'text', 'label' => 'Texte', 'defaut' => 'Échangez avec BS Sol à Pulversheim sur votre projet de rénovation sols et murs.');
	$champs['rdv_bouton_texte'] = array('type' => 'text', 'label' => 'Texte du bouton', 'defaut' => 'Prenez rendez-vous');
	$champs['rdv_bouton_lien']  = array('type' => 'url', 'label' => 'Lien du bouton', 'defaut' => home_url('/contact/'), 'aide' => 'Exemple : /contact/');

	return $champs;
}


// ==========================================================================
// 2. LIRE UN CHAMP
// Utilisation dans le modèle de page : solier_accueil('bandeau_titre')
// ==========================================================================
function solier_accueil($cle, $page_id = 0) {
	return solier_lire_champ(solier_accueil_champs(), 'solier_accueil_', $cle, $page_id);
}


// ==========================================================================
// 3. LA METABOX (le bloc de champs sous l'éditeur de la page)
// Elle n'apparaît que sur les pages qui utilisent le modèle « Accueil ».
// ==========================================================================
function solier_accueil_ajouter_metabox($page) {
	if (get_page_template_slug($page) !== 'template-accueil.php') {
		return;
	}
	add_meta_box('solier_accueil', 'Contenu de la page d\'accueil', 'solier_accueil_afficher', 'page', 'normal', 'high');
}
add_action('add_meta_boxes_page', 'solier_accueil_ajouter_metabox');

function solier_accueil_afficher($page) {
	solier_afficher_champs(solier_accueil_champs(), 'solier_accueil_', $page);
}

function solier_accueil_enregistrer($page_id) {
	solier_enregistrer_champs(solier_accueil_champs(), 'solier_accueil_', $page_id);
}
add_action('save_post_page', 'solier_accueil_enregistrer');
