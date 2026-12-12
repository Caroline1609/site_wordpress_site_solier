<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="entete-site">
        <div class="contenu-entete">
            <div class="logo">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/asset/img/logo_temporairement.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                <?php endif; ?>
            </div>

            <div class="site-title">
                <h1 class="titre-site">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <?php bloginfo('name'); ?>
                    </a>
                </h1>
                <p class="description-site"><?php bloginfo('description'); ?></p>
            </div>
        </div>

        <nav class="navigation-site navigation-principale" aria-label="<?php esc_attr_e('Navigation principale', 'solier'); ?>">
            <?php
            wp_nav_menu(array(
                'theme_location'  => 'primary',
                'menu_id'         => 'primary-menu',
                'menu_class'      => 'primary-menu',
                'container'       => 'div',
                'container_class' => 'conteneur-menu',
                'fallback_cb'     => 'wp_page_menu',
                'depth'           => 2,
            ));
            ?>
        </nav>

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
