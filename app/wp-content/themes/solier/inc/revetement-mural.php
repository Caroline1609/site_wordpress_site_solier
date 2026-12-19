<?php
/**
 * Page « Revêtement mural » : tous les textes et images sont modifiables dans l'admin.
 *
 * Comment ça marche :
 *  1. solier_mural_champs()  = la liste de tous les champs (pour en ajouter ou en retirer, c'est ici)
 *  2. solier_mural()         = lit la valeur d'un champ (ou sa valeur par défaut)
 *  3. la metabox             = le bloc d'édition affiché dans l'admin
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
function solier_mural_champs() {
	$champs = array(

		// --- Bandeau du haut ---
		'sec_bandeau'   => array('type' => 'section', 'label' => 'Bandeau du haut'),
		'bandeau_titre' => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Revêtement mural'),
		'bandeau_texte' => array('type' => 'textarea', 'label' => 'Texte sous le titre', 'defaut' => 'Préparation soignée des murs, pose de papiers peints, toiles de verre, parements décoratifs et mise en peinture intérieure.'),
		'bandeau_image' => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)', 'aide' => 'Facultatif. Sans image, le bandeau reste gris.'),

		// --- Bloc 1 : texte et bouton à gauche, photo à droite ---
		'sec_bloc1'       => array('type' => 'section', 'label' => 'Bloc 1 « Murs à tous états » (photo à droite)'),
		'bloc1_label'     => array('type' => 'text', 'label' => 'Petit titre (au-dessus du titre)', 'defaut' => 'Murs à tous états · Rénovation'),
		'bloc1_titre'     => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Les murs de la cuisine ont fait leur temps, le couloir est à refaire…'),
		'bloc1_texte'     => array('type' => 'textarea', 'label' => 'Texte', 'lignes' => 6, 'aide' => 'Une ligne vide = un nouveau paragraphe.', 'defaut' => 'Épargnez-vous des travaux rébarbatifs et faites confiance à un artisan spécialisé en rénovation, notamment dans la pose de nouveaux revêtements aux murs comme au sol.'),
		'bloc1_bouton_texte' => array('type' => 'text', 'label' => 'Texte du bouton', 'defaut' => 'Envie de changement', 'aide' => 'Laissez vide pour masquer le bouton.'),
		'bloc1_bouton_lien'  => array('type' => 'url', 'label' => 'Lien du bouton', 'defaut' => home_url('/contact/'), 'aide' => 'Exemple : /contact/'),
		'bloc1_image'     => array('type' => 'image', 'label' => 'Photo', 'aide' => 'Facultatif. Sans photo, le texte prend toute la largeur. Format conseillé : 4/3.'),
		'bloc1_image_alt' => array('type' => 'text', 'label' => 'Description de la photo', 'defaut' => 'Rénovation de murs : cuisine, couloir et pièces de vie', 'aide' => 'Lue par les lecteurs d\'écran (accessibilité).'),

		// --- Bloc 2 : photo à gauche, texte à droite (fond gris) ---
		'sec_bloc2'       => array('type' => 'section', 'label' => 'Bloc 2 « Solution rapide » (photo à gauche)'),
		'bloc2_label'     => array('type' => 'text', 'label' => 'Petit titre (au-dessus du titre)', 'defaut' => 'Solution rapide'),
		'bloc2_titre'     => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Choisir le papier à peindre est-il adapté ?'),
		'bloc2_texte'     => array('type' => 'textarea', 'label' => 'Texte', 'lignes' => 10, 'aide' => 'Une ligne vide = un nouveau paragraphe.', 'defaut' => "Les papiers à peindre profitent d'un double emploi : protéger le mur et faciliter sa décoration. Certains sont prépeints. Ils permettent d'obtenir des surfaces blanches et lisses malgré des murs abîmés.\n\nD'autres donnent la possibilité d'être peintes avec la peinture de votre choix, sans avoir à réaliser de lourds travaux de rénovation au mur.\n\nC'est une solution rapide pour rénover le revêtement d'une pièce dont les murs de plâtre seraient partiellement endommagés."),
		'bloc2_image'     => array('type' => 'image', 'label' => 'Photo', 'aide' => 'Facultatif. Sans photo, le texte prend toute la largeur. Format conseillé : 4/3.'),
		'bloc2_image_alt' => array('type' => 'text', 'label' => 'Description de la photo', 'defaut' => 'Papier à peindre : protection et finition lisse', 'aide' => 'Lue par les lecteurs d\'écran (accessibilité).'),

		// --- Bloc 3 : les 4 prestations ---
		'sec_prest'   => array('type' => 'section', 'label' => 'Bloc 3 « Nos prestations murales » (4 cartes)'),
		'prest_titre' => array('type' => 'text', 'label' => 'Titre du bloc', 'defaut' => 'Nos prestations murales'),
	);

	// Les 4 cartes ont les mêmes champs : on les crée avec une boucle
	$cartes = array(
		1 => array('01 · Décoration', 'Papier peint, intissé & panoramiques', 'Encollage précis et raccords invisibles sur murs préparés, y compris décors grand format.'),
		2 => array('02 · Renforcement', 'Toile de verre & voiles de rénovation', 'Renforcement des supports anciens et micro-fissurés avant mise en peinture.'),
		3 => array('03 · Bois & acoustique', 'Parements muraux & tasseaux bois', 'Habillages décoratifs et panneaux acoustiques découpés sur mesure autour des prises.'),
		4 => array('04 · Finitions', 'Peinture intérieure & enduits', 'Ratissage, ponçage sans poussière et application de peintures mates, velours ou satinées.'),
	);

	foreach ($cartes as $n => $carte) {
		$champs["carte{$n}_label"] = array('type' => 'text', 'label' => "Carte $n : petit titre", 'defaut' => $carte[0], 'aide' => $n === 1 ? 'Laissez le titre et le texte vides pour masquer une carte.' : '');
		$champs["carte{$n}_titre"] = array('type' => 'text', 'label' => "Carte $n : titre", 'defaut' => $carte[1]);
		$champs["carte{$n}_texte"] = array('type' => 'textarea', 'label' => "Carte $n : texte", 'defaut' => $carte[2]);
	}

	// --- Bloc du bas : appel à l'action ---
	$champs['sec_cta']          = array('type' => 'section', 'label' => 'Bloc du bas « Appel à l\'action »');
	$champs['cta_titre']        = array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Envie de changement pour vos murs ?');
	$champs['cta_texte']        = array('type' => 'text', 'label' => 'Texte', 'defaut' => 'Visite technique gratuite et réponse sous 48h ouvrées.');
	$champs['cta_bouton_texte'] = array('type' => 'text', 'label' => 'Texte du bouton', 'defaut' => 'Envie de changement', 'aide' => 'Laissez vide pour masquer le bouton.');
	$champs['cta_bouton_lien']  = array('type' => 'url', 'label' => 'Lien du bouton', 'defaut' => home_url('/contact/'), 'aide' => 'Exemple : /contact/');

	return $champs;
}


// ==========================================================================
// 2. LIRE UN CHAMP
// Utilisation dans le modèle de page : solier_mural('bandeau_titre')
// ==========================================================================
function solier_mural($cle, $page_id = 0) {
	return solier_lire_champ(solier_mural_champs(), 'solier_mural_', $cle, $page_id);
}


// ==========================================================================
// 3. LA METABOX (le bloc de champs sous l'éditeur de la page)
// Elle n'apparaît que sur les pages qui utilisent le modèle « Revêtement mural ».
// ==========================================================================
function solier_mural_ajouter_metabox($page) {
	if (get_page_template_slug($page) !== 'template-revetement-mural.php') {
		return;
	}
	add_meta_box('solier_mural', 'Contenu de la page Revêtement mural', 'solier_mural_afficher', 'page', 'normal', 'high');
}
add_action('add_meta_boxes_page', 'solier_mural_ajouter_metabox');

function solier_mural_afficher($page) {
	solier_afficher_champs(solier_mural_champs(), 'solier_mural_', $page);
}

function solier_mural_enregistrer($page_id) {
	solier_enregistrer_champs(solier_mural_champs(), 'solier_mural_', $page_id);
}
add_action('save_post_page', 'solier_mural_enregistrer');
