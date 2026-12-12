<?php
/**
 * Page d'accueil modifiable (metaboxes).
 *
 * Ce fichier fait trois choses :
 *  1. il liste tous les champs modifiables (solier_accueil_sections)
 *  2. il crée les "boîtes" de saisie dans l'administration et enregistre les valeurs
 *  3. il fournit de petites fonctions pour afficher ces valeurs dans front-page.php
 *
 * @package Solier
 */

// Sécurité : on arrête tout si le fichier est ouvert en dehors de WordPress.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* ==========================================================================
   1. LA LISTE DES CHAMPS
   Pour ajouter un champ : ajoute une ligne ici, il apparaîtra tout seul dans
   l'administration (il restera à l'afficher dans front-page.php).
   Types possibles : text (une ligne), textarea (plusieurs lignes),
   url (un lien), image (une image de la médiathèque).
   ========================================================================== */

function solier_accueil_sections() {

	// Les 3 cartes "prestations" ont les mêmes champs : on les crée avec une boucle.
	$cartes = array(
		1 => array( 'Parquets & bois massif', 'Pose collée, clouée ou flottante', 'Lames droites, bâtons rompus ou point de Hongrie. Ponçage, mise en teinte et protection huilée ou vitrifiée.' ),
		2 => array( 'Béton ciré minéral', 'Application manuelle multicouche', 'Surfaces continues sans joint pour séjours, cuisines et pièces d’eau. Traitement hydrofuge et vernis polyuréthane mat.' ),
		3 => array( 'Sols souples & LVT', 'Linoléum, PVC soudé, dalles', 'Revêtements durables et isolants phoniques pour appartements, bureaux d’architectes et locaux commerciaux.' ),
	);

	$champs_cartes = array();
	foreach ( $cartes as $n => $carte ) {
		$champs_cartes[ "carte{$n}_image" ]      = array( 'label' => "Carte $n : image", 'type' => 'image' );
		$champs_cartes[ "carte{$n}_titre" ]      = array( 'label' => "Carte $n : titre (vide = carte cachée)", 'type' => 'text', 'defaut' => $carte[0] );
		$champs_cartes[ "carte{$n}_soustitre" ]  = array( 'label' => "Carte $n : sous-titre", 'type' => 'text', 'defaut' => $carte[1] );
		$champs_cartes[ "carte{$n}_texte" ]      = array( 'label' => "Carte $n : description", 'type' => 'textarea', 'defaut' => $carte[2] );
		$champs_cartes[ "carte{$n}_lien_texte" ] = array( 'label' => "Carte $n : texte du lien", 'type' => 'text', 'defaut' => 'Détails techniques' );
		$champs_cartes[ "carte{$n}_lien_url" ]   = array( 'label' => "Carte $n : adresse du lien", 'type' => 'url', 'defaut' => '/prestations' );
	}

	// Les 3 chiffres clés.
	$chiffres = array(
		1 => array( '10 ans', 'Garantie décennale' ),
		2 => array( 'DTU', 'Pose conforme normes' ),
		3 => array( '48h', 'Devis détaillé' ),
	);

	$champs_chiffres = array();
	foreach ( $chiffres as $n => $chiffre ) {
		$champs_chiffres[ "chiffre{$n}_valeur" ]  = array( 'label' => "Chiffre $n : valeur", 'type' => 'text', 'defaut' => $chiffre[0] );
		$champs_chiffres[ "chiffre{$n}_libelle" ] = array( 'label' => "Chiffre $n : légende", 'type' => 'text', 'defaut' => $chiffre[1] );
	}

	return array(

		'hero' => array(
			'titre'  => 'Accueil 1/4 : bandeau du haut',
			'champs' => array(
				'hero_image'       => array( 'label' => 'Image de fond', 'type' => 'image' ),
				'hero_surtitre'    => array( 'label' => 'Petit texte au-dessus du titre', 'type' => 'text', 'defaut' => 'Micro-entreprise artisanale · Particuliers & architectes' ),
				'hero_titre'       => array( 'label' => 'Titre', 'type' => 'text', 'defaut' => 'L’art du sol, de la préparation à la finition.' ),
				'hero_texte'       => array( 'label' => 'Texte', 'type' => 'textarea', 'defaut' => 'BK Sol accompagne vos projets de rénovation et d’aménagement intérieur : pose de parquets massifs, bétons cirés et revêtements techniques exécutés dans les règles de l’art.' ),
				'hero_btn1_texte'  => array( 'label' => 'Bouton 1 : texte', 'type' => 'text', 'defaut' => 'Demander un devis gratuit' ),
				'hero_btn1_lien'   => array( 'label' => 'Bouton 1 : adresse du lien', 'type' => 'url', 'defaut' => '/contact' ),
				'hero_btn2_texte'  => array( 'label' => 'Bouton 2 : texte', 'type' => 'text', 'defaut' => 'Découvrir les prestations' ),
				'hero_btn2_lien'   => array( 'label' => 'Bouton 2 : adresse du lien', 'type' => 'url', 'defaut' => '#prestations' ),
			),
		),

		'prestations' => array(
			'titre'  => 'Accueil 2/4 : prestations',
			'champs' => array_merge(
				array(
					'prest_titre'      => array( 'label' => 'Titre de la section', 'type' => 'text', 'defaut' => 'Trois maîtrises au service de vos espaces' ),
					'prest_texte'      => array( 'label' => 'Texte d’introduction', 'type' => 'textarea', 'defaut' => 'Chaque revêtement exige un diagnostic précis de la chape, un ragréage soigné et une mise en œuvre adaptée à l’usage de la pièce.' ),
					'prest_lien_texte' => array( 'label' => 'Lien à droite : texte', 'type' => 'text', 'defaut' => 'Toutes les prestations' ),
					'prest_lien_url'   => array( 'label' => 'Lien à droite : adresse', 'type' => 'url', 'defaut' => '/prestations' ),
				),
				$champs_cartes
			),
		),

		'presentation' => array(
			'titre'  => 'Accueil 3/4 : présentation',
			'champs' => array_merge(
				array(
					'apropos_image'    => array( 'label' => 'Image', 'type' => 'image' ),
					'apropos_surtitre' => array( 'label' => 'Petit texte au-dessus du titre', 'type' => 'text', 'defaut' => 'La micro-entreprise BK Sol' ),
					'apropos_titre'    => array( 'label' => 'Titre', 'type' => 'text', 'defaut' => 'Un seul interlocuteur, du métré à la réception du chantier.' ),
					'apropos_texte'    => array( 'label' => 'Texte (une ligne vide = nouveau paragraphe)', 'type' => 'textarea', 'defaut' => "Fondée par un maître solier qualifié, BK Sol privilégie la qualité d’exécution plutôt que le volume. Chaque projet débute par une visite technique gratuite : contrôle d’hygrométrie, planéité du support et conseil sur les essences ou revêtements adaptés à votre architecture.\n\nNous collaborons au quotidien avec les particuliers en rénovation complète comme avec les cabinets d’architectes et décorateurs d’intérieur sur des chantiers sur mesure." ),
				),
				$champs_chiffres
			),
		),

		'cta' => array(
			'titre'  => 'Accueil 4/4 : appel à l’action (bandeau du bas)',
			'champs' => array(
				'cta_titre'      => array( 'label' => 'Titre', 'type' => 'text', 'defaut' => 'Un projet de revêtement de sol à chiffrer ?' ),
				'cta_texte'      => array( 'label' => 'Texte', 'type' => 'textarea', 'defaut' => 'Particulier ou architecte, décrivez votre surface et le support existant. Visite technique et devis gratuit sans engagement.' ),
				'cta_btn_texte'  => array( 'label' => 'Bouton : texte', 'type' => 'text', 'defaut' => 'Contacter BK Sol' ),
				'cta_btn_lien'   => array( 'label' => 'Bouton : adresse du lien', 'type' => 'url', 'defaut' => '/contact' ),
			),
		),
	);
}


/* ==========================================================================
   2. L'ADMINISTRATION : afficher les boîtes et enregistrer
   ========================================================================== */

// Lire une valeur : celle enregistrée si elle existe, sinon la valeur par défaut.
function solier_val( $cle, $post_id = 0 ) {
	static $champs = null;

	if ( null === $champs ) {
		$champs = array();
		foreach ( solier_accueil_sections() as $section ) {
			$champs += $section['champs'];
		}
	}

	if ( ! $post_id ) {
		$post_id = (int) get_option( 'page_on_front' ); // l'ID de la page d'accueil
	}

	$meta_key = '_solier_' . $cle;

	if ( $post_id && metadata_exists( 'post', $post_id, $meta_key ) ) {
		return get_post_meta( $post_id, $meta_key, true );
	}

	return isset( $champs[ $cle ]['defaut'] ) ? $champs[ $cle ]['defaut'] : '';
}

// Créer les boîtes, seulement quand on modifie la page d'accueil.
function solier_accueil_ajouter_metaboxes( $post ) {
	if ( (int) get_option( 'page_on_front' ) !== (int) $post->ID ) {
		return;
	}

	foreach ( solier_accueil_sections() as $id => $section ) {
		add_meta_box(
			'solier_accueil_' . $id,
			$section['titre'],
			'solier_accueil_afficher_metabox',
			'page',
			'normal',
			'high',
			array( 'section' => $id )
		);
	}
}
add_action( 'add_meta_boxes_page', 'solier_accueil_ajouter_metaboxes' );

// Dessiner le contenu d'une boîte.
function solier_accueil_afficher_metabox( $post, $boite ) {
	$id_section = $boite['args']['section'];
	$sections   = solier_accueil_sections();

	// Le "jeton de sécurité" (nonce) : on le met une seule fois, dans la première boîte.
	if ( 'hero' === $id_section ) {
		wp_nonce_field( 'solier_accueil_enregistrer', 'solier_accueil_nonce' );
		echo '<p><em>Pour les liens : écrivez une adresse complète (https://…) ou une page du site (/contact). Un bouton sans texte ou sans adresse n’est pas affiché.</em></p>';
	}

	foreach ( $sections[ $id_section ]['champs'] as $cle => $champ ) {
		$valeur = solier_val( $cle, $post->ID );
		$nom    = 'solier_' . $cle;

		echo '<p><label for="' . esc_attr( $nom ) . '"><strong>' . esc_html( $champ['label'] ) . '</strong></label><br>';

		if ( 'textarea' === $champ['type'] ) {
			printf( '<textarea class="widefat" rows="4" id="%1$s" name="%1$s">%2$s</textarea>', esc_attr( $nom ), esc_textarea( $valeur ) );

		} elseif ( 'image' === $champ['type'] ) {
			$apercu = $valeur ? wp_get_attachment_image( (int) $valeur, 'thumbnail' ) : '';
			echo '<span class="solier-image">';
			echo '<span class="solier-image-apercu">' . $apercu . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML fabriqué par WordPress
			printf( '<input type="hidden" id="%1$s" name="%1$s" value="%2$s">', esc_attr( $nom ), esc_attr( $valeur ) );
			echo '<button type="button" class="button solier-image-choisir">Choisir une image</button> ';
			echo '<button type="button" class="button solier-image-retirer">Retirer</button>';
			echo '</span>';

		} else { // text ou url
			printf( '<input type="text" class="widefat" id="%1$s" name="%1$s" value="%2$s">', esc_attr( $nom ), esc_attr( $valeur ) );
		}

		echo '</p>';
	}
}

// Enregistrer quand on clique sur "Mettre à jour".
function solier_accueil_enregistrer( $post_id ) {
	// 1. Est-ce bien notre formulaire ? (jeton de sécurité)
	if ( ! isset( $_POST['solier_accueil_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['solier_accueil_nonce'] ) ), 'solier_accueil_enregistrer' ) ) {
		return;
	}

	// 2. On ne fait rien pour les sauvegardes automatiques.
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	// 3. La personne a-t-elle le droit de modifier cette page ?
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	// 4. On nettoie chaque champ selon son type, puis on l'enregistre.
	foreach ( solier_accueil_sections() as $section ) {
		foreach ( $section['champs'] as $cle => $champ ) {
			$nom = 'solier_' . $cle;

			if ( ! isset( $_POST[ $nom ] ) ) {
				continue;
			}

			$brut = wp_unslash( $_POST[ $nom ] );

			switch ( $champ['type'] ) {
				case 'textarea':
					$propre = sanitize_textarea_field( $brut );
					break;
				case 'url':
					$propre = esc_url_raw( $brut );
					break;
				case 'image':
					$propre = absint( $brut );
					break;
				default:
					$propre = sanitize_text_field( $brut );
			}

			update_post_meta( $post_id, '_solier_' . $cle, $propre );
		}
	}
}
add_action( 'save_post_page', 'solier_accueil_enregistrer' );

// Charger le sélecteur d'images de WordPress, le style et le script de l'administration
// (uniquement sur l'écran d'édition d'une page).
function solier_accueil_scripts_admin( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$ecran = get_current_screen();
	if ( ! $ecran || 'page' !== $ecran->post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style(
		'solier-admin',
		get_theme_file_uri( '/asset/css/admin.css' ),
		array(),
		wp_get_theme()->get( 'Version' )
	);
	wp_enqueue_script(
		'solier-admin-accueil',
		get_theme_file_uri( '/asset/js/admin-accueil.js' ),
		array( 'media-editor' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'solier_accueil_scripts_admin' );


/* ==========================================================================
   3. LES FONCTIONS D'AFFICHAGE (utilisées par front-page.php)
   ========================================================================== */

// Affiche un texte de plusieurs lignes sous forme de paragraphes <p>.
function solier_paragraphes( $cle ) {
	return wpautop( esc_html( (string) solier_val( $cle ) ) );
}

// Retourne une image de la médiathèque (avec son texte alternatif), ou rien.
function solier_image( $cle, $taille = 'large' ) {
	$id = (int) solier_val( $cle );
	return $id ? wp_get_attachment_image( $id, $taille ) : '';
}

// Affiche un bouton/lien, seulement si son texte ET son adresse sont remplis.
function solier_bouton( $cle_texte, $cle_lien, $classe = 'bouton bouton-plein' ) {
	$texte = (string) solier_val( $cle_texte );
	$lien  = (string) solier_val( $cle_lien );

	if ( '' === $texte || '' === $lien ) {
		return;
	}

	// "/contact" devient l'adresse complète du site (utile si le site est dans un sous-dossier).
	if ( 0 === strpos( $lien, '/' ) && 0 !== strpos( $lien, '//' ) ) {
		$lien = home_url( $lien );
	}

	printf(
		'<a class="%s" href="%s">%s</a>',
		esc_attr( $classe ),
		esc_url( $lien ),
		esc_html( $texte )
	);
}
