<?php
/**
 * Page de connexion personnalisée (wp-login.php).
 *
 * WordPress fabrique lui-même le formulaire de connexion : on ne peut pas modifier son HTML,
 * mais on peut y « accrocher » du contenu grâce aux hooks (add_action / add_filter).
 * Ce fichier ajoute :
 *   - le panneau de présentation à gauche (logo, slogan, téléphone, e-mail) ;
 *   - le titre « Connexion » au-dessus du formulaire ;
 *   - le lien « Mot de passe oublié ? » à côté du champ mot de passe ;
 *   - la petite barre du bas et l'étiquette « WordPress · Admin ».
 * La mise en page (deux colonnes, couleurs...) se règle dans asset/css/login.css.
 *
 * Tout est repris des réglages du thème, rien n'est à modifier ici quand vous changez :
 *   - le logo  → Apparence > Personnaliser > Identité du site (sinon asset/img/logo1.jpg)
 *   - le téléphone → Apparence > Personnaliser > En-tête du site
 *   - l'e-mail → Apparence > Personnaliser > Pied de page
 *   - la ville → Apparence > Personnaliser > Référencement (SEO)
 *
 * @package Solier
 */


// --------------------------------------------------------------------------
// Outils
// --------------------------------------------------------------------------

// Adresse (URL) du logo : celui choisi dans l'admin, sinon celui du thème.
// C'est la même règle que dans header.php : le logo se met à jour tout seul.
function solier_login_logo() {
	$logo_id = get_theme_mod('custom_logo');
	if ($logo_id) {
		$url = wp_get_attachment_image_url($logo_id, 'full');
		if ($url) {
			return $url;
		}
	}
	return get_theme_file_uri('/asset/img/logo1.jpg');
}


// --------------------------------------------------------------------------
// 1. CSS de la page de connexion
// --------------------------------------------------------------------------
function solier_login_styles() {
	$version = filemtime(get_theme_file_path('/asset/css/login.css'));

	// array('login') = notre CSS se charge APRÈS celui de WordPress, donc il peut le remplacer
	wp_enqueue_style('solier-login', get_theme_file_uri('/asset/css/login.css'), array('login'), $version);

	// Sur téléphone, le panneau de gauche disparaît : on affiche alors le logo au-dessus du formulaire
	wp_add_inline_style(
		'solier-login',
		'@media (max-width: 900px) { .login h1 a { background-image: url("' . esc_url(solier_login_logo()) . '"); } }'
	);
}
add_action('login_enqueue_scripts', 'solier_login_styles');


// --------------------------------------------------------------------------
// 2. Le logo (caché sur ordinateur, visible sur téléphone) renvoie vers l'accueil
// --------------------------------------------------------------------------
function solier_login_logo_url() {
	return home_url('/');
}
add_filter('login_headerurl', 'solier_login_logo_url');

// Texte alternatif du logo (lu par les lecteurs d'écran) : le nom du site
function solier_login_logo_texte() {
	return get_bloginfo('name');
}
add_filter('login_headertext', 'solier_login_logo_texte');


// --------------------------------------------------------------------------
// 3. Titre au-dessus du formulaire (« Connexion » + phrase d'aide)
// --------------------------------------------------------------------------
function solier_login_titre($message) {
	$action = isset($_REQUEST['action']) ? sanitize_key($_REQUEST['action']) : 'login';

	// action de la page => array(titre, phrase d'aide). Les autres pages gardent le texte de WordPress.
	$textes = array(
		'login'            => array(__('Connexion', 'solier'), __("Saisissez vos identifiants pour accéder à l'espace de gestion.", 'solier')),
		'lostpassword'     => array(__('Mot de passe oublié', 'solier'), ''),
		'retrievepassword' => array(__('Mot de passe oublié', 'solier'), ''),
		'rp'               => array(__('Nouveau mot de passe', 'solier'), ''),
		'resetpass'        => array(__('Nouveau mot de passe', 'solier'), ''),
	);

	if (!isset($textes[$action])) {
		return $message;
	}

	$html  = '<div class="login-titre">';
	$html .= '<h2>' . esc_html($textes[$action][0]) . '</h2>';
	if ($textes[$action][1]) {
		$html .= '<p>' . esc_html($textes[$action][1]) . '</p>';
	}
	$html .= '</div>';

	return $html . $message;
}
add_filter('login_message', 'solier_login_titre');


// --------------------------------------------------------------------------
// 4. « Mot de passe oublié ? » à côté du champ mot de passe
//    (le CSS le place sur la même ligne que le libellé « Mot de passe »)
// --------------------------------------------------------------------------
function solier_login_lien_oublie() {
	echo '<a class="login-oublie" href="' . esc_url(wp_lostpassword_url()) . '">' . esc_html__('Mot de passe oublié ?', 'solier') . '</a>';
}
add_action('login_form', 'solier_login_lien_oublie');


// --------------------------------------------------------------------------
// 5. Panneau de gauche, barre du bas et étiquette en haut à droite
//    (affichés tout à la fin de la page ; le CSS les range avec une grille)
// --------------------------------------------------------------------------
function solier_login_panneau() {
	$nom       = get_bloginfo('name');
	$ville     = get_theme_mod('solier_seo_ville', 'Pulversheim');
	$telephone = get_theme_mod('solier_telephone', '');
	$email     = get_theme_mod('solier_pied_email', '');

	$tel_lien  = preg_replace('/[^0-9+]/', '', $telephone);   // pour tel: garde chiffres et +
	$sous_titre = $ville ? __('Artisan solier', 'solier') . ' · ' . $ville : __('Artisan solier', 'solier');
	?>
	<aside class="login-panneau">
		<div class="login-marque">
			<img src="<?php echo esc_url(solier_login_logo()); ?>" alt="">
			<div>
				<strong><?php echo esc_html($nom); ?></strong>
				<span><?php echo esc_html($sous_titre); ?></span>
			</div>
		</div>

		<div class="login-accroche">
			<span class="login-etiquette"><?php esc_html_e('Espace administration', 'solier'); ?></span>
			<p class="login-slogan"><?php esc_html_e('Votre vitrine artisanale, en un clic.', 'solier'); ?></p>
			<p class="login-texte"><?php esc_html_e('Publiez vos nouveaux chantiers réalisés, mettez à jour vos prestations de sols et peintures et suivez les demandes de devis clients.', 'solier'); ?></p>
		</div>

		<ul class="login-contact">
			<?php if ($telephone) : ?>
				<li>
					<svg aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
					<a href="tel:<?php echo esc_attr($tel_lien); ?>"><?php echo esc_html($telephone); ?></a>
				</li>
			<?php endif; ?>
			<?php if ($email) : ?>
				<li>
					<svg aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
					<a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
				</li>
			<?php endif; ?>
		</ul>
	</aside>

	<span class="login-badge">WordPress · Admin</span>
	<p class="login-pied"><?php echo esc_html($ville ? $nom . ' · ' . $ville : $nom); ?></p>
	<?php
}
add_action('login_footer', 'solier_login_panneau');
