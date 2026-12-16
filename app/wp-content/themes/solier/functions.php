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

function solier_setup() {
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

    wp_enqueue_style('solier-style', get_stylesheet_uri(), array(), $theme_version);
    wp_enqueue_style('solier-responsive', get_theme_file_uri('/asset/css/responsive.css'), array('solier-style'), $theme_version);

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
        $theme_version,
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
