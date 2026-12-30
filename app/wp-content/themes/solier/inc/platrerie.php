<?php
/**
 * Page « Plâtrerie » : textes et images modifiables dans l'admin.
 * Le travail commun (affichage, enregistrement) est dans inc/metabox.php.
 *
 * @package Solier
 */

// La liste des champs
function solier_platrerie_champs() {
	$texte = function ($label, $defaut, $type = 'text') {
		return array('type' => $type, 'label' => $label, 'defaut' => $defaut);
	};
	$section = function ($label) {
		return array('type' => 'section', 'label' => $label);
	};

	$champs = array(
		'sec_bandeau'   => $section('Bandeau du haut'),
		'bandeau_titre' => $texte('Titre', 'Du sol au plafond'),
		'bandeau_texte' => $texte('Texte sous le titre', 'Remise à neuf des murs abîmés après travaux intérieurs', 'textarea'),
		'bandeau_image' => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)'),

		'sec_intro'      => $section('Présentation'),
		'intro_label'    => $texte('Petit titre', 'Plâtrerie · Rénovation intérieure'),
		'intro_titre'    => $texte('Titre', 'Remise à neuf des murs abîmés après travaux intérieurs'),
		'intro_texte'    => $texte('Texte (une ligne vide = un nouveau paragraphe)', "Il arrive qu’on tombe sur de mauvaises surprises lorsqu’on fait des travaux chez soi. On retire un vieux papier peint, on démonte une ancienne cuisine… pour finalement découvrir l’état très abîmé des murs. Les travaux sont plus lourds que prévu et demandent plus de technique. C’est là que notre équipe entre en jeu !\n\nNous prenons soin de rénover les murs intérieurs et réalisons leur revêtement au passage. Vous gagnez un temps précieux et retrouvez des murs flambant neufs en un clin d’œil.", 'textarea'),
		'intro_image'    => array('type' => 'image', 'label' => 'Photo à droite du texte (format 4:3)'),
		'bouton1_texte'  => $texte('Bouton principal : texte', 'Prenez rendez-vous'),
		'bouton1_lien'   => $texte('Bouton principal : lien', home_url('/contact/'), 'url'),
		'bouton2_texte'  => $texte('Second bouton : texte', 'Voir nos chantiers'),
		'bouton2_lien'   => $texte('Second bouton : lien', home_url('/chantiers/'), 'url'),

		'sec_etapes'   => $section('Les 3 étapes'),
		'etapes_label' => $texte('Petit titre', 'Un seul interlocuteur'),
		'etapes_titre' => $texte('Titre', 'Du mur brut à la finition complète'),
	);

	$cartes = array(
		1 => array('01 · Diagnostic', 'Reprise des supports abîmés', 'Traitement des fissures, trous profonds et arrachements découverts après dépose d’un papier peint ou d’une cuisine.'),
		2 => array('02 · Plâtrerie', 'Enduits, ratissage & plaques', 'Redressement des murs, pose de cloisons ou doublages en plaques de plâtre et lissage complet du sol au plafond.'),
		3 => array('03 · Revêtement', 'Finition prête à vivre', 'Application du revêtement mural ou de la peinture dans la foulée pour retrouver des murs flambant neufs sans perdre de temps.'),
	);
	foreach ($cartes as $n => $carte) {
		$champs["carte{$n}_label"] = $texte("Carte $n : petit titre", $carte[0]);
		$champs["carte{$n}_titre"] = $texte("Carte $n : titre", $carte[1]);
		$champs["carte{$n}_texte"] = $texte("Carte $n : texte", $carte[2], 'textarea');
	}

	$champs['sec_cta']          = $section('Bloc du bas');
	$champs['cta_titre']        = $texte('Titre', 'Des travaux intérieurs plus lourds que prévu ?');
	$champs['cta_texte']        = $texte('Texte', 'Prenez rendez-vous avec notre équipe à Pulversheim pour remettre vos murs à neuf.');
	$champs['cta_bouton_texte'] = $texte('Texte du bouton', 'Prenez rendez-vous');
	$champs['cta_bouton_lien']  = $texte('Lien du bouton', home_url('/contact/'), 'url');

	return $champs;
}

// Lire un champ (ou sa valeur par défaut)
function solier_platrerie($cle) {
	return solier_lire_champ(solier_platrerie_champs(), 'solier_platrerie_', $cle);
}

// La metabox, seulement sur les pages qui utilisent le modèle « Plâtrerie »
function solier_platrerie_ajouter_metabox($page) {
	if (get_page_template_slug($page) !== 'template-platrerie.php') {
		return;
	}
	add_meta_box('solier_platrerie', 'Contenu de la page Plâtrerie', 'solier_platrerie_afficher', 'page', 'normal', 'high');
}
add_action('add_meta_boxes_page', 'solier_platrerie_ajouter_metabox');

function solier_platrerie_afficher($page) {
	solier_afficher_champs(solier_platrerie_champs(), 'solier_platrerie_', $page);
}

function solier_platrerie_enregistrer($page_id) {
	solier_enregistrer_champs(solier_platrerie_champs(), 'solier_platrerie_', $page_id);
}
add_action('save_post_page', 'solier_platrerie_enregistrer');
