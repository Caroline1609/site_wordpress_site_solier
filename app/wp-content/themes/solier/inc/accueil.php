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

		// --- Bandeau du haut ---
		'sec_bandeau'   => array('type' => 'section', 'label' => 'Bandeau du haut'),
		'bandeau_titre' => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Pose de sols, rénovation et décoration'),
		'bandeau_texte' => array('type' => 'textarea', 'label' => 'Texte sous le titre', 'defaut' => 'Un interlocuteur unique, du premier rendez-vous à la fin du chantier.'),
		'bandeau_image' => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)', 'aide' => 'Facultatif. Sans image, le bandeau reste gris foncé.'),
		'bandeau_bouton_texte' => array('type' => 'text', 'label' => 'Texte du bouton', 'defaut' => 'Demander un devis gratuit'),
		'bandeau_bouton_lien'  => array('type' => 'url', 'label' => 'Lien du bouton', 'defaut' => home_url('/contact/'), 'aide' => 'Exemple : /contact/'),

		// --- Les 3 cartes « Prestations » ---
		'sec_prest'     => array('type' => 'section', 'label' => 'Bloc « Prestations »'),
		'prest_titre'   => array('type' => 'text', 'label' => 'Titre du bloc', 'defaut' => 'Nos prestations'),
		'prest_texte'   => array('type' => 'text', 'label' => 'Texte sous le titre', 'defaut' => 'Du support à la finition, nous prenons en charge votre chantier.'),
		'prest_lien_texte' => array('type' => 'text', 'label' => 'Texte du lien des cartes', 'defaut' => 'En savoir plus', 'aide' => 'Le lien de chaque carte ne s\'affiche que si vous remplissez son adresse.'),
	);

	// Les 3 cartes ont les mêmes champs : on les crée avec une boucle
	$prestations = array(
		1 => array('Pose de revêtement', 'Parquet, LVT, béton ciré, moquette : une pose soignée sur un support contrôlé.'),
		2 => array('Rénovation', 'Remise en état des sols et des murs avant la pose ou la peinture.'),
		3 => array('Décoration', 'Finitions et enduits décoratifs pour donner du caractère à vos pièces.'),
	);

	foreach ($prestations as $n => $prestation) {
		$champs["prest{$n}_image"] = array('type' => 'image', 'label' => "Carte $n : image");
		$champs["prest{$n}_titre"] = array('type' => 'text', 'label' => "Carte $n : titre", 'defaut' => $prestation[0]);
		$champs["prest{$n}_texte"] = array('type' => 'textarea', 'label' => "Carte $n : texte", 'defaut' => $prestation[1]);
		$champs["prest{$n}_lien"]  = array('type' => 'url', 'label' => "Carte $n : adresse du lien", 'aide' => 'Exemple : /renovation/');
	}

	// --- Présentation avec chiffres ---
	$champs['sec_presentation']   = array('type' => 'section', 'label' => 'Bloc « Présentation et chiffres »');
	$champs['presentation_titre'] = array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Un artisan à votre écoute');
	$champs['presentation_texte'] = array('type' => 'textarea', 'label' => 'Texte', 'aide' => 'Une ligne vide = un nouveau paragraphe.', 'defaut' => "Chaque chantier commence par une visite technique et un contrôle du support, pour un devis juste et détaillé.\n\nVous gardez le même interlocuteur du premier appel jusqu'à la réception des travaux.");
	$champs['presentation_image'] = array('type' => 'image', 'label' => 'Image', 'aide' => 'Facultatif.');

	$chiffres = array(
		1 => array('48h', 'pour recevoir un devis détaillé'),
		2 => array('0 €', 'pour la visite technique et la prise de cotes'),
		3 => array('10 ans', 'de garantie décennale'),
	);

	foreach ($chiffres as $n => $chiffre) {
		$champs["chiffre{$n}_valeur"] = array('type' => 'text', 'label' => "Chiffre $n : valeur", 'defaut' => $chiffre[0]);
		$champs["chiffre{$n}_texte"]  = array('type' => 'text', 'label' => "Chiffre $n : texte", 'defaut' => $chiffre[1]);
	}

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
