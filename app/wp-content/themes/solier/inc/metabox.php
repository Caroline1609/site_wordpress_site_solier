<?php
/**
 * Outils communs aux metaboxes du thème (pages Accueil et Contact).
 *
 * Chaque page a sa propre liste de champs (inc/accueil.php, inc/contact.php).
 * Ce fichier sait faire cinq choses avec n'importe quelle liste :
 *  - solier_lire_champ()         : lire la valeur d'un champ
 *  - solier_afficher_champs()    : afficher les champs dans l'admin
 *  - solier_enregistrer_champs() : enregistrer ce qui a été saisi
 *  - solier_texte_lignes()       : afficher un textarea sur le site (sauts de ligne conservés)
 *  - solier_texte_paragraphes()  : pareil, avec des <p> (lignes vides = paragraphes)
 *
 * Types de champs possibles : section (simple titre), text, textarea, url, image
 * 'defaut' = texte affiché tant que rien n'a été saisi
 *
 * @package Solier
 */


// ==========================================================================
// LIRE UN CHAMP
// $prefixe sert à ne pas mélanger les champs des différentes pages
// ==========================================================================
function solier_lire_champ($champs, $prefixe, $cle, $page_id = 0) {
	$page_id = $page_id ? $page_id : get_the_ID();
	$nom     = $prefixe . $cle;

	// Une valeur a déjà été enregistrée (même vide) : on la prend
	if (metadata_exists('post', $page_id, $nom)) {
		return get_post_meta($page_id, $nom, true);
	}

	// Sinon : la valeur par défaut de la liste
	return isset($champs[$cle]['defaut']) ? $champs[$cle]['defaut'] : '';
}


// ==========================================================================
// AFFICHER UN TEXTE MULTI-LIGNES SUR LE SITE
// Dans un champ "textarea", on appuie sur Entrée pour passer à la ligne.
// Mais HTML ignore les sauts de ligne : il faut les transformer en <br>
// (ou en paragraphes <p>). Ces deux fonctions le font en sécurité
// (esc_html protège le texte avant).
// ==========================================================================

// Saut de ligne simple -> <br>. À utiliser DANS une balise <p> ou <li> déjà écrite.
// Exemple : echo solier_texte_lignes(solier_contact('bandeau_texte'));  (à l'intérieur d'un <p>)
function solier_texte_lignes($texte) {
	return nl2br(esc_html($texte));
}

// Ligne vide -> nouveau paragraphe <p>, saut de ligne simple -> <br>.
// À utiliser SANS balise <p> autour : la fonction crée les <p> elle-même.
// Exemple : echo solier_texte_paragraphes(solier_entreprise('presentation_texte'));
function solier_texte_paragraphes($texte) {
	return wpautop(esc_html($texte));
}


// ==========================================================================
// AFFICHER LES CHAMPS (contenu de la metabox)
// ==========================================================================
// Un champ "image" : aperçu + boutons « Choisir » et « Retirer ».
// Le JS asset/js/admin-accueil.js gère les boutons.
function solier_champ_image($nom, $valeur) {
	$html  = '<span class="solier-image">';
	$html .= '<input type="hidden" name="' . esc_attr($nom) . '" value="' . esc_attr($valeur) . '">';
	$html .= '<span class="solier-image-apercu">' . ($valeur ? wp_get_attachment_image($valeur, 'thumbnail') : '') . '</span>';
	$html .= '<button type="button" class="button solier-image-choisir">Choisir une image</button>';
	$html .= '<button type="button" class="button solier-image-retirer">Retirer</button>';
	$html .= '</span>';
	return $html;
}

// $avec_nonce = false : quand on affiche les champs en plusieurs morceaux, une seule protection suffit
function solier_afficher_champs($champs, $prefixe, $page, $avec_nonce = true) {
	if ($avec_nonce) {
		wp_nonce_field($prefixe . 'enregistrer', $prefixe . 'nonce');   // protection de sécurité
	}

	foreach ($champs as $cle => $champ) {
		// Un simple titre de section
		if ($champ['type'] === 'section') {
			echo '<h3 class="solier-section">' . esc_html($champ['label']) . '</h3>';
			continue;
		}

		$nom    = $prefixe . $cle;
		$valeur = solier_lire_champ($champs, $prefixe, $cle, $page->ID);

		echo '<p><label><strong>' . esc_html($champ['label']) . '</strong></label><br>';

		if ($champ['type'] === 'textarea') {
			$lignes = !empty($champ['lignes']) ? (int) $champ['lignes'] : 3;   // hauteur du champ (option 'lignes')
			echo '<textarea class="widefat" rows="' . $lignes . '" name="' . esc_attr($nom) . '">' . esc_textarea($valeur) . '</textarea>';

		} elseif ($champ['type'] === 'image') {
			echo solier_champ_image($nom, $valeur);

		} else {
			// text et url : une simple ligne de texte
			echo '<input type="text" class="widefat" name="' . esc_attr($nom) . '" value="' . esc_attr($valeur) . '">';
		}

		if (!empty($champ['aide'])) {
			echo '<br><span class="description">' . esc_html($champ['aide']) . '</span>';
		}
		echo '</p>';
	}
}


// ==========================================================================
// ENREGISTRER LES CHAMPS
// ==========================================================================
function solier_enregistrer_champs($champs, $prefixe, $page_id) {
	// On n'enregistre que si le formulaire vient bien de notre metabox
	if (!isset($_POST[$prefixe . 'nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST[$prefixe . 'nonce'])), $prefixe . 'enregistrer')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_page', $page_id)) {
		return;
	}

	foreach ($champs as $cle => $champ) {
		$nom = $prefixe . $cle;
		if ($champ['type'] === 'section' || !isset($_POST[$nom])) {
			continue;
		}

		$valeur = wp_unslash($_POST[$nom]);

		if ($champ['type'] === 'textarea') {
			$valeur = sanitize_textarea_field($valeur);   // nettoie le texte (plusieurs lignes permises)
		} elseif ($champ['type'] === 'image') {
			$valeur = absint($valeur);                     // un nombre : l'identifiant de l'image
		} elseif ($champ['type'] === 'url') {
			$valeur = esc_url_raw($valeur);                // un lien propre
		} else {
			$valeur = sanitize_text_field($valeur);
		}

		update_post_meta($page_id, $nom, $valeur);
	}
}


// ==========================================================================
// OUTILS ADMIN : médiathèque + CSS/JS (sur l'écran de modification d'une page)
// ==========================================================================
function solier_assets_admin() {
	$ecran = get_current_screen();
	if (!$ecran || $ecran->base !== 'post' || $ecran->post_type !== 'page') {
		return;
	}

	$version = wp_get_theme()->get('Version');
	wp_enqueue_media();   // la médiathèque de WordPress (choix d'images)
	wp_enqueue_style('solier-admin', get_theme_file_uri('/asset/css/admin.css'), array(), $version);
	wp_enqueue_script('solier-admin-images', get_theme_file_uri('/asset/js/admin-accueil.js'), array(), $version, true);
}
add_action('admin_enqueue_scripts', 'solier_assets_admin');
