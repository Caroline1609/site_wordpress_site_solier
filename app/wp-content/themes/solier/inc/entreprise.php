<?php
/**
 * Page « Entreprise » (Qui sommes-nous ?) : tous les textes et images sont modifiables dans l'admin.
 *
 * Comment ça marche :
 *  1. solier_entreprise_champs()  = la liste de tous les champs (pour en ajouter ou en retirer, c'est ici)
 *  2. solier_entreprise()         = lit la valeur d'un champ (ou sa valeur par défaut)
 *  3. la metabox                  = le bloc d'édition affiché dans l'admin
 * Le travail commun (affichage, enregistrement) est dans inc/metabox.php.
 *
 * @package Solier
 */


// ==========================================================================
// 1. LA LISTE DES CHAMPS
// Types possibles : section (simple titre), text, textarea, url, image
// 'defaut' = texte affiché tant que rien n'a été saisi
// 'lignes' = hauteur du champ textarea dans l'admin (facultatif)
// ==========================================================================
function solier_entreprise_champs() {
	$champs = array(

		// --- Bandeau du haut ---
		'sec_bandeau'   => array('type' => 'section', 'label' => 'Bandeau du haut'),
		'bandeau_titre' => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Qui sommes-nous ?'),
		'bandeau_texte' => array('type' => 'textarea', 'label' => 'Texte sous le titre', 'defaut' => "BS Sol à Pulversheim : un artisan Compagnon d'Alsace, Chargé de projet avec plus de 30 ans d'expérience pour tous vos projets de rénovation."),
		'bandeau_image' => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)', 'aide' => 'Facultatif. Sans image, le bandeau reste gris.'),

		// --- Présentation : photo à gauche, texte à droite ---
		'sec_presentation'   => array('type' => 'section', 'label' => 'Bloc « Présentation de l\'artisan »'),
		'presentation_image' => array('type' => 'image', 'label' => 'Photo portrait', 'aide' => 'Facultatif. Sans photo, le texte prend toute la largeur.'),
		'presentation_image_alt' => array('type' => 'text', 'label' => 'Description de la photo', 'defaut' => 'Fondateur de BS Sol en situation de chantier', 'aide' => 'Lue par les lecteurs d\'écran (accessibilité).'),
		'presentation_titre' => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Un artisan indépendant, une exigence de finition'),
		'presentation_texte' => array('type' => 'textarea', 'label' => 'Texte', 'lignes' => 8, 'aide' => 'Une ligne vide = un nouveau paragraphe. Entrée = retour à la ligne.', 'defaut' => "Fondée par un maître solier qualifié, BS Sol accompagne les particuliers, architectes et commerces dans leurs travaux d'aménagement intérieur : pose de sols, revêtements muraux, isolation et pose de cloisons.\n\nChoisir une micro-entreprise artisanale, c'est s'assurer d'avoir un seul interlocuteur impliqué sur votre chantier, de l'étude technique jusqu'à la livraison finale."),
	);

	// --- Les 3 chiffres sous le texte (même champs : on utilise une boucle) ---
	$champs['sec_chiffres'] = array('type' => 'section', 'label' => 'Les 3 chiffres sous le texte');

	$chiffres = array(
		1 => array('10 ans', 'Garantie décennale'),
		2 => array('DTU', 'Normes respectées'),
		3 => array('48h', 'Devis détaillé'),
	);

	foreach ($chiffres as $n => $chiffre) {
		$champs["chiffre{$n}_valeur"] = array('type' => 'text', 'label' => "Chiffre $n : valeur", 'defaut' => $chiffre[0], 'aide' => $n === 1 ? 'Laissez la valeur et le texte vides pour masquer un chiffre.' : '');
		$champs["chiffre{$n}_texte"]  = array('type' => 'text', 'label' => "Chiffre $n : texte", 'defaut' => $chiffre[1]);
	}

	// --- Méthode de travail : 3 cartes ---
	$champs['sec_methode']   = array('type' => 'section', 'label' => 'Bloc « Méthode de travail »');
	$champs['methode_titre'] = array('type' => 'text', 'label' => 'Titre du bloc', 'defaut' => 'Notre méthode de travail en 3 étapes');

	$etapes = array(
		1 => array('01 · Visite technique', 'Écoute & prise de cotes', "Relevé précis des surfaces, contrôle de l'humidité et de la planéité des supports."),
		2 => array('02 · Chiffrage', 'Devis clair & détaillé', 'Proposition transparente poste par poste, avec conseil sur le choix des matériaux.'),
		3 => array('03 · Chantier', 'Pose & réception', 'Protection des lieux, exécution soignée dans les délais et nettoyage complet.'),
	);

	foreach ($etapes as $n => $etape) {
		$champs["etape{$n}_label"] = array('type' => 'text', 'label' => "Étape $n : petit titre", 'defaut' => $etape[0]);
		$champs["etape{$n}_titre"] = array('type' => 'text', 'label' => "Étape $n : titre", 'defaut' => $etape[1]);
		$champs["etape{$n}_texte"] = array('type' => 'textarea', 'label' => "Étape $n : texte", 'defaut' => $etape[2]);
	}

	return $champs;
}


// ==========================================================================
// 2. LIRE UN CHAMP
// Utilisation dans le modèle de page : solier_entreprise('bandeau_titre')
// ==========================================================================
function solier_entreprise($cle, $page_id = 0) {
	return solier_lire_champ(solier_entreprise_champs(), 'solier_entreprise_', $cle, $page_id);
}


// ==========================================================================
// 3. LA METABOX (le bloc de champs sous l'éditeur de la page)
// Elle n'apparaît que sur les pages qui utilisent le modèle « Entreprise ».
// ==========================================================================
function solier_entreprise_ajouter_metabox($page) {
	if (get_page_template_slug($page) !== 'template-entreprise.php') {
		return;
	}
	add_meta_box('solier_entreprise', 'Contenu de la page Entreprise', 'solier_entreprise_afficher', 'page', 'normal', 'high');
}
add_action('add_meta_boxes_page', 'solier_entreprise_ajouter_metabox');

function solier_entreprise_afficher($page) {
	solier_afficher_champs(solier_entreprise_champs(), 'solier_entreprise_', $page);
}

function solier_entreprise_enregistrer($page_id) {
	solier_enregistrer_champs(solier_entreprise_champs(), 'solier_entreprise_', $page_id);
}
add_action('save_post_page', 'solier_entreprise_enregistrer');
