<?php
/**
 * Page d'accueil.
 *
 * WordPress utilise automatiquement ce fichier pour la page d'accueil du site.
 * Les textes et images viennent des champs de la page (voir inc/accueil.php).
 *
 * @package Solier
 */

get_header();

// Image de fond du bandeau (ou rien si aucune image choisie).
$hero_id  = (int) solier_val( 'hero_image' );
$hero_url = $hero_id ? wp_get_attachment_image_url( $hero_id, 'full' ) : '';
?>
<main id="main-content" class="accueil">

	<!-- 1. BANDEAU DU HAUT -->
	<section class="hero"<?php if ( $hero_url ) : ?> style="--hero-image: url('<?php echo esc_url( $hero_url ); ?>')"<?php endif; ?>>
		<div class="conteneur">
			<?php if ( solier_val( 'hero_surtitre' ) ) : ?>
				<p class="surtitre"><?php echo esc_html( solier_val( 'hero_surtitre' ) ); ?></p>
			<?php endif; ?>

			<h2 class="hero-titre"><?php echo esc_html( solier_val( 'hero_titre' ) ); ?></h2>

			<div class="hero-texte"><?php echo solier_paragraphes( 'hero_texte' ); // phpcs:ignore WordPress.Security.EscapeOutput -- échappé dans la fonction ?></div>

			<p class="boutons">
				<?php solier_bouton( 'hero_btn1_texte', 'hero_btn1_lien', 'bouton bouton-plein' ); ?>
				<?php solier_bouton( 'hero_btn2_texte', 'hero_btn2_lien', 'bouton bouton-contour' ); ?>
			</p>
		</div>
	</section>

	<!-- 2. PRESTATIONS -->
	<section class="prestations" id="prestations">
		<div class="conteneur">
			<div class="section-entete">
				<div>
					<h2><?php echo esc_html( solier_val( 'prest_titre' ) ); ?></h2>
					<div class="intro"><?php echo solier_paragraphes( 'prest_texte' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				</div>
				<?php solier_bouton( 'prest_lien_texte', 'prest_lien_url', 'lien-fleche' ); ?>
			</div>

			<div class="cartes">
				<?php for ( $n = 1; $n <= 3; $n++ ) : ?>
					<?php
					$titre = solier_val( "carte{$n}_titre" );
					if ( ! $titre ) {
						continue; // titre vide = carte cachée
					}
					?>
					<article class="carte">
						<?php echo solier_image( "carte{$n}_image", 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<div class="carte-corps">
							<h3><?php echo esc_html( $titre ); ?></h3>
							<?php if ( solier_val( "carte{$n}_soustitre" ) ) : ?>
								<p class="carte-soustitre"><?php echo esc_html( solier_val( "carte{$n}_soustitre" ) ); ?></p>
							<?php endif; ?>
							<p><?php echo esc_html( solier_val( "carte{$n}_texte" ) ); ?></p>
							<?php solier_bouton( "carte{$n}_lien_texte", "carte{$n}_lien_url", 'lien-fleche' ); ?>
						</div>
					</article>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<!-- 3. PRÉSENTATION -->
	<section class="presentation">
		<div class="conteneur presentation-grille">
			<div class="presentation-image">
				<?php echo solier_image( 'apropos_image', 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>

			<div class="presentation-texte">
				<?php if ( solier_val( 'apropos_surtitre' ) ) : ?>
					<p class="surtitre"><?php echo esc_html( solier_val( 'apropos_surtitre' ) ); ?></p>
				<?php endif; ?>
				<h2><?php echo esc_html( solier_val( 'apropos_titre' ) ); ?></h2>
				<?php echo solier_paragraphes( 'apropos_texte' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

				<ul class="chiffres">
					<?php for ( $n = 1; $n <= 3; $n++ ) : ?>
						<?php if ( solier_val( "chiffre{$n}_valeur" ) ) : ?>
							<li>
								<strong><?php echo esc_html( solier_val( "chiffre{$n}_valeur" ) ); ?></strong>
								<span><?php echo esc_html( solier_val( "chiffre{$n}_libelle" ) ); ?></span>
							</li>
						<?php endif; ?>
					<?php endfor; ?>
				</ul>
			</div>
		</div>
	</section>

	<!-- 4. APPEL À L'ACTION -->
	<section class="cta-section">
		<div class="conteneur">
			<div class="cta">
				<div>
					<h2><?php echo esc_html( solier_val( 'cta_titre' ) ); ?></h2>
					<?php echo solier_paragraphes( 'cta_texte' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
				<?php solier_bouton( 'cta_btn_texte', 'cta_btn_lien', 'bouton bouton-plein' ); ?>
			</div>
		</div>
	</section>

</main>
<?php get_footer(); ?>
