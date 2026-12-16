<?php
/**
 * Page « Contact et rendez-vous » : tous les textes sont modifiables dans l'admin.
 *
 * Comment ça marche :
 *  1. solier_contact_champs()  = la liste de tous les champs (pour en ajouter ou en retirer, c'est ici)
 *  2. solier_contact()         = lit la valeur d'un champ (ou sa valeur par défaut)
 *  3. la metabox               = le bloc d'édition affiché dans l'admin
 * Le travail commun (affichage, enregistrement) est dans inc/metabox.php.
 *
 * Le formulaire de contact lui-même vient du plugin Contact Form 7.
 *
 * @package Solier
 */


// ==========================================================================
// 1. LA LISTE DES CHAMPS
// Types possibles : section (simple titre), text, textarea, url, image
// 'defaut' = texte affiché tant que rien n'a été saisi
// ==========================================================================
function solier_contact_champs() {
	$champs = array(

		// --- Bandeau du haut ---
		'sec_bandeau'   => array('type' => 'section', 'label' => 'Bandeau du haut'),
		'bandeau_titre' => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Contact & rendez-vous'),
		'bandeau_texte' => array('type' => 'textarea', 'label' => 'Texte sous le titre', 'defaut' => 'Décrivez votre projet (sol, murs, rénovation ou plâtrerie) pour planifier un rendez-vous et obtenir un devis gratuit.'),
		'bandeau_image' => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)', 'aide' => 'Facultatif. Sans image, le bandeau reste gris.'),

		// --- Carte « Coordonnées » ---
		'sec_coord'     => array('type' => 'section', 'label' => 'Carte « Coordonnées »'),
		'coord_titre'   => array('type' => 'text', 'label' => 'Titre de la carte', 'defaut' => 'Coordonnées directes'),
		'coord_texte'   => array('type' => 'textarea', 'label' => 'Texte de présentation', 'defaut' => 'Un interlocuteur unique du premier appel à la réception du chantier.'),
		'adresse'       => array('type' => 'textarea', 'label' => 'Adresse de l’entreprise', 'aide' => 'Facultatif. Une ligne par élément de l’adresse.'),
		'tel'           => array('type' => 'text', 'label' => 'Téléphone', 'aide' => "Laisser vide pour reprendre le numéro de l'en-tête (Apparence > Personnaliser)."),
		'tel_horaires'  => array('type' => 'text', 'label' => 'Horaires', 'defaut' => 'Lun – Ven · 08h00 – 18h00'),
		'email'         => array('type' => 'text', 'label' => 'Adresse e-mail', 'defaut' => 'contact@bk-sol.fr'),
		'email_note'    => array('type' => 'text', 'label' => 'Petite note sous l\'e-mail', 'defaut' => 'Réponse sous 48h ouvrées'),
		'zone'          => array('type' => 'text', 'label' => "Zone d'intervention", 'defaut' => 'Domicile & locaux professionnels'),
		'zone_note'     => array('type' => 'text', 'label' => 'Petite note sous la zone', 'defaut' => 'Déplacement gratuit pour prise de cotes'),

		// --- Carte « Engagements » ---
		'sec_eng'       => array('type' => 'section', 'label' => 'Carte « Engagements »'),
		'eng_titre'     => array('type' => 'text', 'label' => 'Titre de la carte', 'defaut' => 'Nos engagements'),
		'eng_liste'     => array('type' => 'textarea', 'label' => 'Liste des engagements', 'aide' => 'Un engagement par ligne.', 'defaut' => "Assurance RC Pro & garantie décennale\nVisite technique et contrôle du support inclus\nDevis détaillé poste par poste sous 48h"),

		// --- Carte « Formulaire » ---
		'sec_form'      => array('type' => 'section', 'label' => 'Carte « Formulaire »'),
		'form_titre'    => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Décrivez votre projet'),
		'form_texte'    => array('type' => 'text', 'label' => 'Texte sous le titre', 'defaut' => 'Plus vos informations sont précises, plus notre premier chiffrage sera juste.'),
		'form_shortcode' => array('type' => 'text', 'label' => 'Code du formulaire (Contact Form 7)', 'aide' => 'Copiez-le depuis Contact > Formulaires de contact. Exemple : [contact-form-7 id="123" title="Contact"]'),

		// --- Les 3 étapes du bas ---
		'sec_etapes'    => array('type' => 'section', 'label' => 'Bloc « La suite en 3 étapes »'),
		'etapes_titre'  => array('type' => 'text', 'label' => 'Titre du bloc', 'defaut' => 'La suite en 3 étapes simples'),
	);

	// Les 3 étapes ont les mêmes champs : on les crée avec une boucle
	$etapes = array(
		1 => array('Étape 1 · échange sous 48h', 'Prise de rendez-vous', "Point téléphonique et planification d'une visite sur site."),
		2 => array('Étape 2 · visite technique', 'Métré & conseil matériaux', 'Vérification du support et remise du devis détaillé.'),
		3 => array('Étape 3 · réalisation', 'Travaux soignés', 'Respect du planning et finitions contrôlées ensemble.'),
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
// Utilisation dans le modèle de page : solier_contact('bandeau_titre')
// ==========================================================================
function solier_contact($cle, $page_id = 0) {
	return solier_lire_champ(solier_contact_champs(), 'solier_contact_', $cle, $page_id);
}


// ==========================================================================
// 3. LA METABOX (le bloc de champs sous l'éditeur de la page)
// Elle n'apparaît que sur les pages qui utilisent le modèle « Contact et rendez-vous ».
// ==========================================================================
function solier_contact_ajouter_metabox($page) {
	if (get_page_template_slug($page) !== 'template-contact.php') {
		return;
	}
	add_meta_box('solier_contact', 'Contenu de la page Contact', 'solier_contact_afficher', 'page', 'normal', 'high');
}
add_action('add_meta_boxes_page', 'solier_contact_ajouter_metabox');

function solier_contact_afficher($page) {
	solier_afficher_champs(solier_contact_champs(), 'solier_contact_', $page);
}

function solier_contact_enregistrer($page_id) {
	solier_enregistrer_champs(solier_contact_champs(), 'solier_contact_', $page_id);
}
add_action('save_post_page', 'solier_contact_enregistrer');


// ==========================================================================
// 4. CONTACT FORM 7 : ne pas ajouter de <p> et <br> automatiques,
// pour que les champs côte à côte (classe "champs-ligne") fonctionnent.
// ==========================================================================
add_filter('wpcf7_autop_or_not', '__return_false');
