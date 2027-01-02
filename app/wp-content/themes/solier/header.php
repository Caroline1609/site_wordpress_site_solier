<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Lien d'évitement : permet au clavier de sauter directement au contenu -->
    <a class="lien-evitement" href="#main-content"><?php esc_html_e('Aller au contenu', 'solier'); ?></a>

    <?php
    // Réglages du header (à modifier ici)
    $telephone_affiche = get_theme_mod('solier_telephone', '06 00 00 00 00');  // modifiable dans l'admin
    $telephone         = preg_replace('/[^0-9+]/', '', $telephone_affiche);    // pour le lien : garde seulement chiffres et +
    $lien_rdv          = home_url('/contact/');   // page où le visiteur prend rendez-vous
    ?>

    <header class="entete-site">
        <!-- Une seule ligne : logo à gauche, menus au milieu, bouton à droite -->
        <div class="contenu-entete">

            <!-- GAUCHE : logo (celui choisi dans l'admin, sinon le logo du thème) -->
            <div class="logo">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/asset/img/logo.jpeg'); ?>" width="800" height="553" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                    </a>
                <?php endif; ?>
            </div>

            <!-- BURGER : visible uniquement sur téléphone/tablette (voir responsive.css).
                 Le JavaScript (menu-burger.js) l'ouvre et le ferme. -->
            <button type="button" class="burger" aria-expanded="false" aria-controls="menus-entete" aria-label="<?php esc_attr_e('Ouvrir le menu', 'solier'); ?>">
                <span class="burger-barre"></span>
                <span class="burger-barre"></span>
                <span class="burger-barre"></span>
            </button>

            <!-- Nom du site : caché à l'écran mais lu par les lecteurs d'écran.
                 (Ce n'est pas un <h1> : chaque page a son propre titre principal.) -->
            <p class="texte-cache"><?php bloginfo('name'); ?></p>

            <!-- MILIEU : les deux menus, l'un sous l'autre -->
            <div class="menus-entete" id="menus-entete">
                <nav class="navigation-pages" aria-label="<?php esc_attr_e('Navigation principale', 'solier'); ?>">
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

            <!-- DROITE : bouton rendez-vous + téléphone -->
            <div class="actions-entete">
                <a class="bouton" href="<?php echo esc_url($lien_rdv); ?>">
                    <?php esc_html_e('Prendre rendez-vous', 'solier'); ?>
                </a>
                <?php if ($telephone_affiche) : ?>
                    <a class="telephone" href="tel:<?php echo esc_attr($telephone); ?>">
                        <?php esc_html_e('Appelez-nous', 'solier'); ?> : <?php echo esc_html($telephone_affiche); ?>
                    </a>
                <?php endif; ?>
            </div>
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
