<?php
/**
 * Theme setup.
 *
 * @package Solier
 */

// Moteur commun des metaboxes, puis les champs de chaque page
require_once get_theme_file_path('/inc/metabox.php');
require_once get_theme_file_path('/inc/accueil.php');
require_once get_theme_file_path('/inc/contact.php');
require_once get_theme_file_path('/inc/entreprise.php');
require_once get_theme_file_path('/inc/revetement-sol.php');
require_once get_theme_file_path('/inc/peinture.php');
require_once get_theme_file_path('/inc/platrerie.php');
require_once get_theme_file_path('/inc/revetement-mural.php');
require_once get_theme_file_path('/inc/chantiers.php');
require_once get_theme_file_path('/inc/seo.php');   // référencement : données structurées
require_once get_theme_file_path('/inc/login.php'); // page de connexion personnalisée

function solier_setup() {
    // Le titre de l'onglet (<title>) est géré par WordPress : indispensable pour le SEO.
    // Sans cette ligne, le thème n'écrit AUCUNE balise <title> dans la page.
    add_theme_support('title-tag');

    // Balises HTML5 propres pour les formulaires de recherche, les commentaires, etc.
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

    // Logo modifiable dans l'admin (Apparence > Personnaliser > Identité du site)
    add_theme_support('custom-logo', array(
        'height'      => 70,
        'flex-width'  => true,   // largeur libre
        'flex-height' => true,   // hauteur libre
    ));

    register_nav_menus(array(
        'primary'  => __('Menu du haut (Accueil, Contact...)', 'solier'),
        'services' => __('Menu des prestations', 'solier'),
        'footer'   => __('Navigation du pied de page', 'solier'),
    ));
}
add_action('after_setup_theme', 'solier_setup');

function solier_enqueue_assets() {
    $theme_version = wp_get_theme()->get('Version');

    // La version des CSS = date de dernière modification du fichier.
    // Ainsi le navigateur recharge le CSS dès qu'on le modifie (plus de vieux CSS en cache).
    $version_style      = filemtime(get_theme_file_path('/style.css'));
    $version_responsive = filemtime(get_theme_file_path('/asset/css/responsive.css'));

    wp_enqueue_style('solier-style', get_stylesheet_uri(), array(), $version_style);
    wp_enqueue_style('solier-responsive', get_theme_file_uri('/asset/css/responsive.css'), array('solier-style'), $version_responsive);

    wp_enqueue_style('solier-accessibilite', get_theme_file_uri('/asset/css/accessibilite.css'), array('solier-responsive'), filemtime(get_theme_file_path('/asset/css/accessibilite.css')));

    wp_enqueue_script(
        'solier-menu-burger',
        get_theme_file_uri('/asset/js/menu-burger.js'),
        array(),
        $theme_version,
        true
    );

    wp_enqueue_script(
        'solier-accessibilite',
        get_theme_file_uri('/asset/js/accessibilite.js'),
        array(),
        filemtime(get_theme_file_path('/asset/js/accessibilite.js')),
        true
    );
}
add_action('wp_enqueue_scripts', 'solier_enqueue_assets');


// Numéro de téléphone modifiable dans l'admin
// (Apparence > Personnaliser > En-tête du site)
function solier_reglages_entete($wp_customize) {
    $wp_customize->add_section('solier_entete', array(
        'title'    => __('En-tête du site', 'solier'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('solier_telephone', array(
        'default'           => '06 00 00 00 00',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('solier_telephone', array(
        'label'   => __('Numéro de téléphone', 'solier'),
        'section' => 'solier_entete',
        'type'    => 'text',
    ));
}
add_action('customize_register', 'solier_reglages_entete');


// Textes du pied de page modifiables dans l'admin
// (Apparence > Personnaliser > Pied de page)
function solier_reglages_pied($wp_customize) {
    $wp_customize->add_section('solier_pied', array(
        'title'    => __('Pied de page', 'solier'),
        'priority' => 31,
    ));

    // Liste des champs : clé => [libellé, type de champ, texte par défaut, fonction de nettoyage]
    $champs = array(
        'solier_pied_description' => array('Présentation (sous le logo)', 'textarea', "Artisan Compagnon d'Alsace : pose de revêtements, plâtrerie et peinture pour particuliers et professionnels.", 'sanitize_textarea_field'),
        'solier_pied_adresse'     => array('Adresse', 'textarea', 'Pulversheim (68)', 'sanitize_textarea_field'),
        'solier_pied_email'       => array('Adresse e-mail', 'text', '', 'sanitize_email'),
        'solier_pied_horaires'    => array('Horaires', 'textarea', "Lundi – vendredi : 8h – 18h\nSamedi : sur rendez-vous", 'sanitize_textarea_field'),
        'solier_pied_mentions'    => array('Lien « Mentions légales » (ex : /mentions-legales/)', 'text', '', 'esc_url_raw'),
    );

    foreach ($champs as $cle => $champ) {
        $wp_customize->add_setting($cle, array(
            'default'           => $champ[2],
            'sanitize_callback' => $champ[3],
        ));

        $wp_customize->add_control($cle, array(
            'label'   => __($champ[0], 'solier'),
            'section' => 'solier_pied',
            'type'    => $champ[1],
        ));
    }
}
add_action('customize_register', 'solier_reglages_pied');
