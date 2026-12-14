<?php
/**
 * Theme setup.
 *
 * @package Solier
 */

// Champs modifiables de la page d'accueil (metaboxes)
require_once get_theme_file_path('/inc/accueil.php');

function solier_setup() {
    add_theme_support('custom-logo');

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
        'solier-accessibilite',
        get_theme_file_uri('/asset/js/accessibilite.js'),
        array(),
        $theme_version,
        true
    );
}
add_action('wp_enqueue_scripts', 'solier_enqueue_assets');