<?php
/**
 * Pied de page.
 *
 * Les textes (description, adresse, e-mail, horaires, mentions légales) se modifient dans
 * Apparence > Personnaliser > Pied de page. Le téléphone est celui de « En-tête du site ».
 * Les liens de navigation viennent du menu « Navigation du pied de page » (Apparence > Menus).
 *
 * @package Solier
 */

// --- Préparation des valeurs ---
$description      = get_theme_mod('solier_pied_description', 'Artisan Compagnon d\'Alsace : pose de revêtements, plâtrerie et peinture pour particuliers et professionnels.');
$adresse          = get_theme_mod('solier_pied_adresse', 'Pulversheim (68)');
$email            = get_theme_mod('solier_pied_email', '');
$horaires         = get_theme_mod('solier_pied_horaires', "Lundi – vendredi : 8h – 18h\nSamedi : sur rendez-vous");
$lien_mentions    = get_theme_mod('solier_pied_mentions', '');
$telephone_affiche = get_theme_mod('solier_telephone', '06 00 00 00 00');
$telephone         = preg_replace('/[^0-9+]/', '', $telephone_affiche);   // pour le lien : garde seulement chiffres et +
?>
<footer class="pied-site">
	<div class="pied-contenu">

		<!-- Colonne 1 : logo et présentation -->
		<div class="pied-colonne pied-colonne-marque">
			<div class="pied-logo">
				<?php if (has_custom_logo()) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
						<img src="<?php echo esc_url(get_template_directory_uri() . '/asset/img/logo.jpeg'); ?>" width="800" height="553" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
					</a>
				<?php endif; ?>
			</div>
			<?php if ($description) : ?>
				<p><?php echo solier_texte_lignes($description); ?></p>
			<?php endif; ?>
		</div>

		<!-- Colonne 2 : navigation (menu choisi dans l'admin) -->
		<nav class="pied-colonne" aria-label="<?php esc_attr_e('Navigation du pied de page', 'solier'); ?>">
			<h2 class="pied-titre"><?php esc_html_e('Navigation', 'solier'); ?></h2>
			<?php
			wp_nav_menu(array(
				'theme_location' => 'footer',
				'menu_class'     => 'pied-menu',
				'container'      => false,
				'fallback_cb'    => false,
				'depth'          => 1,
			));
			?>
		</nav>

		<!-- Colonne 3 : contact -->
		<div class="pied-colonne">
			<h2 class="pied-titre"><?php esc_html_e('Contact', 'solier'); ?></h2>
			<ul class="pied-liste">
				<?php if ($telephone_affiche) : ?>
					<li><a href="tel:<?php echo esc_attr($telephone); ?>"><?php echo esc_html($telephone_affiche); ?></a></li>
				<?php endif; ?>
				<?php if ($email) : ?>
					<li><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
				<?php endif; ?>
				<?php if ($adresse) : ?>
					<li><?php echo solier_texte_lignes($adresse); ?></li>
				<?php endif; ?>
			</ul>
		</div>

		<!-- Colonne 4 : horaires -->
		<?php if ($horaires) : ?>
			<div class="pied-colonne">
				<h2 class="pied-titre"><?php esc_html_e('Horaires', 'solier'); ?></h2>
				<p><?php echo solier_texte_lignes($horaires); ?></p>
				<a class="pied-bouton" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Prendre rendez-vous', 'solier'); ?></a>
			</div>
		<?php endif; ?>
	</div>

	<!-- Barre du bas -->
	<div class="pied-bas">
		<div class="pied-bas-contenu">
			<p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?> · <?php esc_html_e('Tous droits réservés', 'solier'); ?></p>
			<div class="pied-bas-liens">
				<?php if ($lien_mentions) : ?>
					<a href="<?php echo esc_url($lien_mentions); ?>"><?php esc_html_e('Mentions légales', 'solier'); ?></a>
				<?php endif; ?>

				<?php if (get_privacy_policy_url()) : // page choisie dans Réglages > Confidentialité ?>
					<a href="<?php echo esc_url(get_privacy_policy_url()); ?>"><?php esc_html_e('Politique de confidentialité', 'solier'); ?></a>
				<?php endif; ?>

				<!-- Accès à l'administration (le site n'est pas ouvert aux inscriptions :
				     seuls les comptes créés par l'administrateur peuvent se connecter) -->
				<?php if (is_user_logged_in()) : ?>
					<a class="lien-connexion" href="<?php echo esc_url(admin_url()); ?>"><?php esc_html_e('Administration', 'solier'); ?></a>
					<a class="lien-connexion" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"><?php esc_html_e('Déconnexion', 'solier'); ?></a>
				<?php else : ?>
					<a class="lien-connexion" href="<?php echo esc_url(wp_login_url()); ?>">
						<svg aria-hidden="true" focusable="false" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
						<?php esc_html_e('Connexion', 'solier'); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
