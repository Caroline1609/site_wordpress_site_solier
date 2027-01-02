<?php
/**
 * Modèle par défaut des pages.
 *
 * WordPress l'utilise pour toute page qui n'a PAS de modèle choisi
 * (Accueil, Contact, Entreprise, Revêtement de sol, Revêtement mural, Peinture et Chantiers ont chacune leur propre modèle).
 * Le titre s'affiche dans un bandeau, puis le contenu écrit dans l'éditeur WordPress.
 * Le bandeau et la section utilisent les composants communs de style.css (section 4).
 *
 * @package Solier
 */

get_header();
?>
<main id="main-content" class="page-defaut">

	<?php while (have_posts()) : the_post(); ?>

		<!-- Bandeau du haut : le titre de la page -->
		<section class="bandeau">
			<div class="bandeau-texte">
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<!-- Contenu écrit dans l'éditeur WordPress -->
		<section class="section">
			<div class="page-defaut-contenu">
				<?php
				the_content();

				// Si la page est découpée en plusieurs parties (bloc « Saut de page »)
				wp_link_pages(array(
					'before' => '<nav class="page-defaut-pages" aria-label="' . esc_attr__('Pages de ce contenu', 'solier') . '">',
					'after'  => '</nav>',
				));
				?>
			</div>
		</section>

	<?php endwhile; ?>

</main>
<?php get_footer(); ?>
