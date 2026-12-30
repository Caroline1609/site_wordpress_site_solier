<?php
/**
 * Page « Peinture » : tous les textes et images sont modifiables dans l'admin.
 *
 * Comment ça marche :
 *  1. solier_peinture_champs()  = la liste de tous les champs (pour en ajouter ou en retirer, c'est ici)
 *  2. solier_peinture()         = lit la valeur d'un champ (ou sa valeur par défaut)
 *  3. la metabox                = le bloc d'édition affiché dans l'admin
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
function solier_peinture_champs() {
	$champs = array(

		// --- Bandeau du haut ---
		'sec_bandeau'   => array('type' => 'section', 'label' => 'Bandeau du haut'),
		'bandeau_titre' => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Peinture intérieure'),
		'bandeau_texte' => array('type' => 'textarea', 'label' => 'Texte sous le titre', 'defaut' => 'Préparation minutieuse des supports et mise en peinture de vos murs, plafonds et boiseries par BS Sol à Pulversheim.'),
		'bandeau_image' => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)', 'aide' => 'Facultatif. Sans image, le bandeau reste gris.'),

		// --- Bloc 1 : texte à gauche, photo à droite ---
		'sec_bloc1'       => array('type' => 'section', 'label' => 'Bloc 1 « Présentation » (photo à droite)'),
		'bloc1_label'     => array('type' => 'text', 'label' => 'Petit titre (au-dessus du titre)', 'defaut' => 'Finitions soignées · particuliers & pros'),
		'bloc1_titre'     => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Des murs et plafonds nets, préparés dans les règles de l\'art'),
		'bloc1_texte'     => array('type' => 'textarea', 'label' => 'Texte', 'lignes' => 8, 'aide' => 'Une ligne vide = un nouveau paragraphe.', 'defaut' => "Une peinture réussie repose avant tout sur la qualité de la préparation : lessivage, rebouchage, ratissage complet et ponçage soigné avant l'application de la sous-couche et des couches de finition.\n\nBS Sol vous conseille sur le choix des teintes et des finitions (mat, velours, satin) adaptées à chaque pièce de votre logement ou local professionnel."),
		'bloc1_image'     => array('type' => 'image', 'label' => 'Photo', 'aide' => 'Facultatif. Sans photo, le texte prend toute la largeur. Format conseillé : 4/3.'),
		'bloc1_image_alt' => array('type' => 'text', 'label' => 'Description de la photo', 'defaut' => 'Peinture intérieure : murs, plafonds et boiseries', 'aide' => 'Lue par les lecteurs d\'écran (accessibilité).'),

		// --- Bloc 2 : les 4 prestations ---
		'sec_prest'   => array('type' => 'section', 'label' => 'Bloc 2 « Nos prestations de peinture » (4 cartes)'),
		'prest_titre' => array('type' => 'text', 'label' => 'Titre du bloc', 'defaut' => 'Nos prestations de peinture'),
	);

	// Les 4 cartes ont les mêmes champs : on les crée avec une boucle
	$cartes = array(
		1 => array('01 · Murs & plafonds', 'Peintures mates, velours & satinées', 'Application soignée en pièces sèches ou humides (cuisine, salle de bain) avec peintures professionnelles durables.'),
		2 => array('02 · Préparation', 'Enduits, ratissage & ponçage', 'Reprise des fissures, lissage des supports anciens ou neufs et application de primaire d\'accrochage.'),
		3 => array('03 · Boiseries', 'Laques sur portes, plinthes & cadres', 'Mise en peinture et rénovation des menuiseries intérieures, plinthes et escaliers.'),
		4 => array('04 · Décoration', 'Murs d\'accent & finitions décoratives', 'Création d\'ambiances sur mesure et harmonisation des couleurs avec vos revêtements de sol et muraux.'),
	);

	foreach ($cartes as $n => $carte) {
		$champs["carte{$n}_label"] = array('type' => 'text', 'label' => "Carte $n : petit titre", 'defaut' => $carte[0], 'aide' => $n === 1 ? 'Laissez le titre et le texte vides pour masquer une carte.' : '');
		$champs["carte{$n}_titre"] = array('type' => 'text', 'label' => "Carte $n : titre", 'defaut' => $carte[1]);
		$champs["carte{$n}_texte"] = array('type' => 'textarea', 'label' => "Carte $n : texte", 'defaut' => $carte[2]);
	}

	// --- Bloc photo à gauche + texte à droite (sous les prestations) ---
	$champs['sec_bloc3']       = array('type' => 'section', 'label' => 'Bloc « Rendu & finitions » (sous les prestations)');
	$champs['bloc3_image']     = array('type' => 'image', 'label' => 'Photo', 'aide' => 'Format conseillé : 16/9.');
	$champs['bloc3_image_alt'] = array('type' => 'text', 'label' => 'Description de la photo', 'defaut' => 'Rendu de finition : murs, plafonds et boiseries');
	$champs['bloc3_label']     = array('type' => 'text', 'label' => 'Petit titre', 'defaut' => 'Rendu & finitions');
	$champs['bloc3_titre']     = array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Des finitions durables adaptées à chaque pièce');
	$champs['bloc3_texte']     = array('type' => 'textarea', 'label' => 'Texte', 'defaut' => 'Salon, cage d’escalier ou boiseries laquées : nous soignons la qualité du rendu et vous accompagnons dans le choix des teintes.');

	// --- Bloc du bas : appel à l'action ---
	$champs['sec_cta']          = array('type' => 'section', 'label' => 'Bloc du bas « Appel à l\'action »');
	$champs['cta_titre']        = array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Un projet de peinture à chiffrer ?');
	$champs['cta_texte']        = array('type' => 'text', 'label' => 'Texte', 'defaut' => 'Prenez rendez-vous avec BS Sol à Pulversheim pour un devis gratuit.');
	$champs['cta_bouton_texte'] = array('type' => 'text', 'label' => 'Texte du bouton', 'defaut' => 'Prenez rendez-vous', 'aide' => 'Laissez vide pour masquer le bouton.');
	$champs['cta_bouton_lien']  = array('type' => 'url', 'label' => 'Lien du bouton', 'defaut' => home_url('/contact/'), 'aide' => 'Exemple : /contact/');

	return $champs;
}


// ==========================================================================
// 2. LIRE UN CHAMP
// Utilisation dans le modèle de page : solier_peinture('bandeau_titre')
// ==========================================================================
function solier_peinture($cle, $page_id = 0) {
	return solier_lire_champ(solier_peinture_champs(), 'solier_peinture_', $cle, $page_id);
}


// ==========================================================================
// 3. LA METABOX (le bloc de champs sous l'éditeur de la page)
// Elle n'apparaît que sur les pages qui utilisent le modèle « Peinture ».
// ==========================================================================
function solier_peinture_ajouter_metabox($page) {
	if (get_page_template_slug($page) !== 'template-peinture.php') {
		return;
	}
	add_meta_box('solier_peinture', 'Contenu de la page Peinture', 'solier_peinture_afficher', 'page', 'normal', 'high');
}
add_action('add_meta_boxes_page', 'solier_peinture_ajouter_metabox');

function solier_peinture_afficher($page) {
	solier_afficher_champs(solier_peinture_champs(), 'solier_peinture_', $page);
}

function solier_peinture_enregistrer($page_id) {
	solier_enregistrer_champs(solier_peinture_champs(), 'solier_peinture_', $page_id);
}
add_action('save_post_page', 'solier_peinture_enregistrer');
