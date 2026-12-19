<?php
/**
 * Page « Chantiers réalisés » : textes, images ET liste de chantiers modifiables dans l'admin.
 *
 * Particularité : la liste des chantiers est « extensible ». Dans la metabox, un bouton
 * « Ajouter un chantier » crée un nouveau bloc (titre, ville, surface, texte, photos avant / après).
 *
 * Comment ça marche :
 *  1. solier_chantiers_champs()  = les champs fixes (bandeau, introduction, bloc du bas)
 *  2. solier_chantiers()         = lit un champ fixe (ou sa valeur par défaut)
 *  3. solier_chantiers_liste()   = lit la liste des chantiers (un tableau)
 *  4. la metabox                 = affichage dans l'admin + enregistrement
 * Le travail commun (champs fixes) est dans inc/metabox.php.
 * Le bouton « Ajouter » est géré par asset/js/admin-chantiers.js.
 *
 * @package Solier
 */


// ==========================================================================
// 1. LES CHAMPS FIXES
// Types possibles : section (simple titre), text, textarea, url, image
// ==========================================================================
function solier_chantiers_champs() {
	return array(

		// --- Bandeau du haut ---
		'sec_bandeau'   => array('type' => 'section', 'label' => 'Bandeau du haut'),
		'bandeau_titre' => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Chantiers réalisés'),
		'bandeau_texte' => array('type' => 'textarea', 'label' => 'Texte sous le titre', 'defaut' => 'Découvrez une sélection de rénovations sols & murs, plâtrerie et peinture réalisées par BS Sol en Alsace pour particuliers et professionnels.'),
		'bandeau_image' => array('type' => 'image', 'label' => 'Image de fond (pleine largeur)', 'aide' => 'Facultatif. Sans image, le bandeau reste gris.'),

		// --- Introduction, au-dessus des chantiers ---
		'sec_intro'       => array('type' => 'section', 'label' => 'Introduction (au-dessus des chantiers)'),
		'intro_etiquette' => array('type' => 'text', 'label' => 'Petit titre (au-dessus du titre)', 'defaut' => 'Transformations'),
		'intro_titre'     => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Avant / Après nos interventions'),
		'intro_texte'     => array('type' => 'textarea', 'label' => 'Texte', 'lignes' => 4, 'defaut' => "Chaque chantier est préparé avec rigueur avant la pose finale : dépose de l'existant, contrôle de l'humidité, ragréage ou ratissage des murs, puis mise en œuvre des revêtements et des peintures. Voici quelques exemples concrets de transformations réalisées en Alsace."),

		// --- Bloc du bas : appel à l'action (les chantiers s'affichent juste avant) ---
		'sec_cta'          => array('type' => 'section', 'label' => 'Bloc du bas « Appel à l\'action »'),
		'cta_titre'        => array('type' => 'text', 'label' => 'Titre', 'defaut' => 'Un projet similaire à réaliser ?'),
		'cta_texte'        => array('type' => 'text', 'label' => 'Texte', 'defaut' => 'Prenez rendez-vous avec BS Sol à Pulversheim pour étudier votre chantier.'),
		'cta_bouton_texte' => array('type' => 'text', 'label' => 'Texte du bouton', 'defaut' => 'Prenez rendez-vous', 'aide' => 'Laissez vide pour masquer le bouton.'),
		'cta_bouton_lien'  => array('type' => 'url', 'label' => 'Lien du bouton', 'defaut' => home_url('/contact/'), 'aide' => 'Exemple : /contact/'),
	);
}


// ==========================================================================
// 2. LIRE UN CHAMP FIXE
// Utilisation dans le modèle de page : solier_chantiers('bandeau_titre')
// ==========================================================================
function solier_chantiers($cle, $page_id = 0) {
	return solier_lire_champ(solier_chantiers_champs(), 'solier_chantiers_', $cle, $page_id);
}


// ==========================================================================
// 3. LA LISTE DES CHANTIERS
// ==========================================================================

// Les informations d'un chantier (toutes vides)
function solier_chantier_vide() {
	return array(
		'titre'       => '',
		'lieu'        => '',
		'type'        => '',
		'surface'     => '',
		'texte'       => '',
		'avant_image' => 0,
		'avant_alt'   => '',
		'apres_image' => 0,
		'apres_alt'   => '',
	);
}

// Les 2 chantiers d'exemple, affichés tant que rien n'a été enregistré
function solier_chantiers_exemples() {
	return array(
		array_merge(solier_chantier_vide(), array(
			'titre'   => 'Rénovation complète d\'un séjour',
			'lieu'    => 'Pulversheim',
			'type'    => 'Particulier',
			'surface' => '55 m²',
			'texte'   => 'Le client souhaitait remplacer un carrelage ancien et moderniser les murs. Nous avons assuré la dépose, le ragréage complet du sol, la pose d\'un parquet stratifié lames larges chêne clair avec plinthes assorties, ainsi que le ratissage et la peinture velours des murs.',
		)),
		array_merge(solier_chantier_vide(), array(
			'titre'   => 'Aménagement d\'un cabinet médical',
			'lieu'    => 'Mulhouse',
			'type'    => 'Professionnel',
			'surface' => '110 m²',
			'texte'   => 'À partir d\'un plateau nu, création des salles de consultation en cloisons sèches à isolation acoustique, traitement des bandes et enduits, application d\'une peinture lessivable et pose d\'un sol PVC soudé à chaud conforme aux normes d\'hygiène.',
		)),
	);
}

// Utilisation dans le modèle de page : foreach (solier_chantiers_liste() as $chantier) { ... }
function solier_chantiers_liste($page_id = 0) {
	$page_id = $page_id ? $page_id : get_the_ID();

	// Une liste a déjà été enregistrée (même vide) : on la prend
	if (metadata_exists('post', $page_id, 'solier_chantiers_liste')) {
		$liste = get_post_meta($page_id, 'solier_chantiers_liste', true);
		return is_array($liste) ? $liste : array();
	}

	return solier_chantiers_exemples();
}


// ==========================================================================
// 4. LA METABOX (le bloc de champs sous l'éditeur de la page)
// Elle n'apparaît que sur les pages qui utilisent le modèle « Chantiers réalisés ».
// ==========================================================================
function solier_chantiers_ajouter_metabox($page) {
	if (get_page_template_slug($page) !== 'template-chantiers.php') {
		return;
	}
	add_meta_box('solier_chantiers', 'Contenu de la page Chantiers réalisés', 'solier_chantiers_afficher', 'page', 'normal', 'high');
}
add_action('add_meta_boxes_page', 'solier_chantiers_ajouter_metabox');

function solier_chantiers_afficher($page) {
	// Le JavaScript du bouton « Ajouter un chantier »
	wp_enqueue_script('solier-admin-chantiers', get_theme_file_uri('/asset/js/admin-chantiers.js'), array(), wp_get_theme()->get('Version'), true);

	// On coupe les champs fixes en deux : ceux d'avant la liste, et le bloc du bas
	$champs   = solier_chantiers_champs();
	$position = array_search('sec_cta', array_keys($champs), true);
	$haut     = array_slice($champs, 0, $position, true);
	$bas      = array_slice($champs, $position, null, true);

	solier_afficher_champs($haut, 'solier_chantiers_', $page);   // (écrit aussi la protection de sécurité)

	// --- La liste extensible ---
	echo '<h3 class="solier-section">Les chantiers (avant / après)</h3>';
	echo '<div class="solier-chantiers">';
	echo '<p class="description">Un bloc = un chantier, affiché dans l\'ordre ci-dessous. Utilisez les flèches pour les réordonner. N\'oubliez pas de cliquer sur « Mettre à jour » en haut de la page.</p>';

	echo '<div class="solier-chantiers-liste">';
	foreach (solier_chantiers_liste($page->ID) as $index => $chantier) {
		solier_chantiers_afficher_bloc($index, $chantier);
	}
	echo '</div>';

	echo '<p><button type="button" class="button button-primary solier-chantier-ajouter">+ Ajouter un chantier</button></p>';

	// Modèle d'un chantier vide : le JavaScript le copie à chaque clic sur « Ajouter ».
	// (__INDEX__ est remplacé par un numéro unique.)
	echo '<template class="solier-chantier-modele">';
	solier_chantiers_afficher_bloc('__INDEX__', array());
	echo '</template>';
	echo '</div>';

	solier_afficher_champs($bas, 'solier_chantiers_', $page, false);
}

// Un bloc « chantier » dans l'admin
function solier_chantiers_afficher_bloc($index, $chantier) {
	$c   = wp_parse_args($chantier, solier_chantier_vide());
	$nom = 'solier_chantiers_liste[' . $index . ']';
	?>
	<details class="solier-chantier" open>
		<summary><strong class="solier-chantier-nom">Chantier</strong></summary>

		<div class="solier-chantier-corps">
			<p class="solier-chantier-outils">
				<button type="button" class="button solier-chantier-monter" aria-label="Monter ce chantier">↑ Monter</button>
				<button type="button" class="button solier-chantier-descendre" aria-label="Descendre ce chantier">↓ Descendre</button>
				<button type="button" class="button solier-chantier-supprimer">Supprimer</button>
			</p>

			<p>
				<label><strong>Titre du chantier</strong></label><br>
				<input type="text" class="widefat" data-champ="titre" name="<?php echo esc_attr($nom); ?>[titre]" value="<?php echo esc_attr($c['titre']); ?>">
			</p>

			<div class="solier-chantier-ligne">
				<p>
					<label><strong>Ville</strong></label><br>
					<input type="text" class="widefat" name="<?php echo esc_attr($nom); ?>[lieu]" value="<?php echo esc_attr($c['lieu']); ?>">
				</p>
				<p>
					<label><strong>Type de client</strong></label><br>
					<input type="text" class="widefat" name="<?php echo esc_attr($nom); ?>[type]" value="<?php echo esc_attr($c['type']); ?>">
					<span class="description">Particulier ou Professionnel</span>
				</p>
				<p>
					<label><strong>Surface</strong></label><br>
					<input type="text" class="widefat" name="<?php echo esc_attr($nom); ?>[surface]" value="<?php echo esc_attr($c['surface']); ?>">
					<span class="description">Exemple : 55 m²</span>
				</p>
			</div>

			<p>
				<label><strong>Description des travaux</strong></label><br>
				<textarea class="widefat" rows="5" name="<?php echo esc_attr($nom); ?>[texte]"><?php echo esc_textarea($c['texte']); ?></textarea>
			</p>

			<div class="solier-chantier-ligne">
				<div>
					<p><label><strong>Photo « Avant »</strong></label><br>
					<?php echo solier_champ_image($nom . '[avant_image]', $c['avant_image']); ?></p>
					<p><label>Description de la photo « Avant »</label><br>
					<input type="text" class="widefat" name="<?php echo esc_attr($nom); ?>[avant_alt]" value="<?php echo esc_attr($c['avant_alt']); ?>"></p>
				</div>
				<div>
					<p><label><strong>Photo « Après »</strong></label><br>
					<?php echo solier_champ_image($nom . '[apres_image]', $c['apres_image']); ?></p>
					<p><label>Description de la photo « Après »</label><br>
					<input type="text" class="widefat" name="<?php echo esc_attr($nom); ?>[apres_alt]" value="<?php echo esc_attr($c['apres_alt']); ?>"></p>
				</div>
			</div>
			<p class="description">Les photos sont facultatives. Les descriptions aident les lecteurs d'écran et le référencement Google : si vous les laissez vides, le titre du chantier est utilisé.</p>
		</div>
	</details>
	<?php
}


// ==========================================================================
// ENREGISTRER (champs fixes + liste)
// ==========================================================================
function solier_chantiers_enregistrer($page_id) {
	// Mêmes protections que dans inc/metabox.php
	if (!isset($_POST['solier_chantiers_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['solier_chantiers_nonce'])), 'solier_chantiers_enregistrer')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_page', $page_id)) {
		return;
	}

	// 1. Les champs fixes
	solier_enregistrer_champs(solier_chantiers_champs(), 'solier_chantiers_', $page_id);

	// 2. La liste : si tous les chantiers ont été supprimés, rien n'est envoyé -> liste vide
	$envoyes = (isset($_POST['solier_chantiers_liste']) && is_array($_POST['solier_chantiers_liste']))
		? wp_unslash($_POST['solier_chantiers_liste'])
		: array();

	$liste = array();
	foreach ($envoyes as $envoye) {
		if (!is_array($envoye)) {
			continue;
		}

		$chantier = array(
			'titre'       => sanitize_text_field($envoye['titre'] ?? ''),
			'lieu'        => sanitize_text_field($envoye['lieu'] ?? ''),
			'type'        => sanitize_text_field($envoye['type'] ?? ''),
			'surface'     => sanitize_text_field($envoye['surface'] ?? ''),
			'texte'       => sanitize_textarea_field($envoye['texte'] ?? ''),
			'avant_image' => absint($envoye['avant_image'] ?? 0),
			'avant_alt'   => sanitize_text_field($envoye['avant_alt'] ?? ''),
			'apres_image' => absint($envoye['apres_image'] ?? 0),
			'apres_alt'   => sanitize_text_field($envoye['apres_alt'] ?? ''),
		);

		// Un bloc complètement vide (ajouté par erreur) est ignoré
		if (!array_filter($chantier)) {
			continue;
		}
		$liste[] = $chantier;
	}

	update_post_meta($page_id, 'solier_chantiers_liste', wp_slash($liste));
}
add_action('save_post_page', 'solier_chantiers_enregistrer');
