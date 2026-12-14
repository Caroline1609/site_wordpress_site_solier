<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <?php
    // Numéro du bouton "Appelez-nous"
    $telephone         = '+33600000000';    // pour le lien (format international, sans espaces)
    $telephone_affiche = '06 00 00 00 00';  // ce que le visiteur lit à l'écran
    ?>

    <header class="entete-site">
        <!-- Barre fine du haut : pages utiles à gauche, téléphone à droite -->
        <div class="barre-haut">
            <div class="barre-haut-contenu">
                <nav aria-label="<?php esc_attr_e('Navigation principale', 'solier'); ?>">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class'     => 'menu',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ));
                    ?>
                </nav>

                <a class="telephone" href="tel:<?php echo esc_attr($telephone); ?>">
                    <?php esc_html_e('Appelez-nous', 'solier'); ?> : <?php echo esc_html($telephone_affiche); ?>
                </a>
            </div>
        </div>

        <!-- Bandeau principal : logo à gauche, prestations à droite -->
        <div class="contenu-entete">
            <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/asset/img/Logo.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
            </a>

            <!-- Titre du site : caché à l'écran mais lu par les lecteurs d'écran et Google -->
            <h1 class="texte-cache"><?php bloginfo('name'); ?></h1>

            <nav class="navigation-services" aria-label="<?php esc_attr_e('Nos prestations', 'solier'); ?>">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'services',
                    'menu_class'     => 'menu',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'depth'          => 2,
                ));
                ?>
            </nav>
        </div>

        <div class="accessibility-toolbar">
            <button type="button" class="acces-ouvrir" aria-expanded="false" aria-controls="panneau-acces" aria-label="<?php esc_attr_e('Options d’accessibilité', 'solier'); ?>">♿</button>

            <div id="panneau-acces" class="accessibility-controls" role="group" aria-label="<?php esc_attr_e('Options d’accessibilité', 'solier'); ?>" hidden>
                <div class="accessibility-group">
                    <span class="label-toolbar"><?php esc_html_e('TAILLE DU TEXTE', 'solier'); ?></span>
                    <button type="button" class="toolbar-btn text-size-decrease" aria-label="<?php esc_attr_e('Réduire la taille du texte', 'solier'); ?>">-</button>
                    <button type="button" class="toolbar-btn text-size-increase" aria-label="<?php esc_attr_e('Augmenter la taille du texte', 'solier'); ?>">+</button>
                </div>

                <div class="accessibility-group">
                    <button type="button" class="toolbar-btn dyslexic-toggle" aria-pressed="false"><?php esc_html_e('POLICE DYSLEXIQUE', 'solier'); ?></button>
                </div>

                <div class="accessibility-group">
                    <button type="button" class="toolbar-btn theme-toggle" aria-pressed="false"><?php esc_html_e('MODE SOMBRE/CLAIR', 'solier'); ?></button>
                </div>

                <div class="accessibility-group">
                    <button type="button" class="toolbar-btn reset"><?php esc_html_e('RESET', 'solier'); ?></button>
                </div>
            </div>
        </div>
    </header>
