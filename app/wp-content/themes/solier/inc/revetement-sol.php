<?php
/**
 * Page « Revêtement de sol » : tous les textes et images sont modifiables dans l'admin.
 *
 * Comment ça marche :
 *  1. solier_sol_champs()  = la liste de tous les champs (pour en ajouter ou en retirer, c'est ici)
 *  2. solier_sol()         = lit la valeur d'un champ (ou sa valeur par défaut)
 *  3. la metabox           = le bloc d'édition affiché dans l'admin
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
function solier_sol_champs() {
	$champs = array(

		// --- Bandeau du haut ---
		'sec_bandeau'   => array('type' => 'section', 'label' => 'Bandeau du haut'),
		'bandeau_titre' => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Pose de revêtement de sol'),
		'bandeau_texte' => array('type' => 'textarea', 'label' => 'Texte sous le titre', 'defaut' => "De la préparation des supports par ragréage jusqu'à la pose de plinthes et finitions, BS Sol assure la pose durable de tous vos revêtements de sol."),
		'bandeau_image' => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)', 'aide' => 'Facultatif. Sans image, le bandeau reste gris.'),

		// --- Bloc 1 : texte à gauche, photo à droite, puces dessous ---
		'sec_bloc1'     => array('type' => 'section', 'label' => 'Bloc 1 « Un artisan expérimenté » (photo à droite)'),
		'bloc1_label'   => array('type' => 'text', 'label' => 'Petit titre (au-dessus du titre)', 'defaut' => 'Savoir-faire artisanal'),
		'bloc1_titre'   => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Un artisan expérimenté pour la pose de votre revêtement de sol'),
		'bloc1_texte'   => array('type' => 'textarea', 'label' => 'Texte', 'lignes' => 10, 'aide' => 'Une ligne vide = un nouveau paragraphe.', 'defaut' => "Vous désirez améliorer votre habitat en rénovant votre revêtement de sol ? Certains revêtements de sols requièrent un savoir-faire spécifique, le plus sûr est alors de faire appel à un professionnel.\n\nJe vous propose une large sélection de revêtements pour satisfaire vos goûts. Moquette, sol PVC, stratifié, le choix est le vôtre !\n\nJ'assure la dépose des revêtements anciens et la pose des nouveaux en toute efficacité. Je mets tout mon savoir-faire et mon expérience à votre service pour l'ensemble de vos projets et je ne ménage point mes efforts pour être à la hauteur de vos espérances. Je reste à votre entière disposition pour répondre à toutes vos questions."),
		'bloc1_image'   => array('type' => 'image', 'label' => 'Photo', 'aide' => 'Facultatif. Sans photo, le texte prend toute la largeur. Format conseillé : 4/3.'),
		'bloc1_image_alt' => array('type' => 'text', 'label' => 'Description de la photo', 'defaut' => 'Pose de revêtement de sol : moquette, sol PVC, stratifié', 'aide' => 'Lue par les lecteurs d\'écran (accessibilité).'),
	);

	// --- Les 4 puces sous le texte du bloc 1 (même champs : on utilise une boucle) ---
	$champs['sec_puces'] = array('type' => 'section', 'label' => 'Les 4 puces sous le texte du bloc 1');

	$puces = array(1 => 'Moquette', 2 => 'Sol PVC', 3 => 'Stratifié', 4 => 'Dépose & pose');
	foreach ($puces as $n => $puce) {
		$champs["puce{$n}"] = array('type' => 'text', 'label' => "Puce $n", 'defaut' => $puce, 'aide' => $n === 1 ? 'Laissez vide pour masquer une puce.' : '');
	}

	// --- Bloc 2 : photo à gauche, texte à droite, 2 petites cartes ---
	$champs['sec_bloc2']   = array('type' => 'section', 'label' => 'Bloc 2 « Sols souples » (photo à gauche)');
	$champs['bloc2_label'] = array('type' => 'text', 'label' => 'Petit titre (au-dessus du titre)', 'defaut' => 'Sols souples · toutes pièces');
	$champs['bloc2_titre'] = array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Pose de revêtements de sol souples pour tous les goûts');
	$champs['bloc2_texte'] = array('type' => 'textarea', 'label' => 'Texte', 'lignes' => 8, 'aide' => 'Une ligne vide = un nouveau paragraphe.', 'defaut' => "Les sols souples ont la particularité d'exister en différents matériaux. Des matières synthétiques (comme le PVC, le lino...) aux matières naturelles (jonc de mer, Coco, Sisal ...), chacun y trouve son compte.\n\nEn fonction de votre budget, de la pièce et de l'ambiance recherchée, notre équipe vous conseille sur le revêtement de sol qui conviendra le mieux et se charge de sa pose. Que vos pièces soient humides ou sèches, ce n'est pas un problème. Il existe des sols souples pour toutes les situations.");
	$champs['bloc2_image'] = array('type' => 'image', 'label' => 'Photo', 'aide' => 'Facultatif. Sans photo, le texte prend toute la largeur. Format conseillé : 4/3.');
	$champs['bloc2_image_alt'] = array('type' => 'text', 'label' => 'Description de la photo', 'defaut' => 'Sols souples : PVC, lino, jonc de mer, coco, sisal', 'aide' => 'Lue par les lecteurs d\'écran (accessibilité).');

	// --- Les 2 petites cartes sous le texte du bloc 2 ---
	$champs['sec_cartes'] = array('type' => 'section', 'label' => 'Les 2 cartes sous le texte du bloc 2');

	$cartes = array(
		1 => array('Matières synthétiques', 'PVC, lino... adaptés aux pièces sèches ou humides.'),
		2 => array('Matières naturelles', "Jonc de mer, Coco, Sisal... selon l'ambiance recherchée."),
	);
	foreach ($cartes as $n => $carte) {
		$champs["carte{$n}_titre"] = array('type' => 'text', 'label' => "Carte $n : titre", 'defaut' => $carte[0], 'aide' => $n === 1 ? 'Laissez le titre et le texte vides pour masquer une carte.' : '');
		$champs["carte{$n}_texte"] = array('type' => 'textarea', 'label' => "Carte $n : texte", 'defaut' => $carte[1]);
	}

	// --- Bloc du bas : appel à l'action ---
	$champs['sec_cta']          = array('type' => 'section', 'label' => 'Bloc du bas « Appel à l\'action »');
	$champs['cta_titre']        = array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Envie de changement ?');
	$champs['cta_texte']        = array('type' => 'text', 'label' => 'Texte', 'defaut' => 'Contactez BS Sol pour échanger sur votre projet de revêtement de sol.');
	$champs['cta_bouton_texte'] = array('type' => 'text', 'label' => 'Texte du bouton', 'defaut' => 'Envie de changement', 'aide' => 'Laissez vide pour masquer le bouton.');
	$champs['cta_bouton_lien']  = array('type' => 'url', 'label' => 'Lien du bouton', 'defaut' => home_url('/contact/'), 'aide' => 'Exemple : /contact/');

	return $champs;
}


// ==========================================================================
// 2. LIRE UN CHAMP
// Utilisation dans le modèle de page : solier_sol('bandeau_titre')
// ==========================================================================
function solier_sol($cle, $page_id = 0) {
	return solier_lire_champ(solier_sol_champs(), 'solier_sol_', $cle, $page_id);
}


// ==========================================================================
// 3. LA METABOX (le bloc de champs sous l'éditeur de la page)
// Elle n'apparaît que sur les pages qui utilisent le modèle « Revêtement de sol ».
// ==========================================================================
function solier_sol_ajouter_metabox($page) {
	if (get_page_template_slug($page) !== 'template-revetement-sol.php') {
		return;
	}
	add_meta_box('solier_sol', 'Contenu de la page Revêtement de sol', 'solier_sol_afficher', 'page', 'normal', 'high');
}
add_action('add_meta_boxes_page', 'solier_sol_ajouter_metabox');

function solier_sol_afficher($page) {
	solier_afficher_champs(solier_sol_champs(), 'solier_sol_', $page);
}

function solier_sol_enregistrer($page_id) {
	solier_enregistrer_champs(solier_sol_champs(), 'solier_sol_', $page_id);
}
add_action('save_post_page', 'solier_sol_enregistrer');
