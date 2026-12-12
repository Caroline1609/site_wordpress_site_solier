<?php
/**
 * Main posts template.
 *
 * @package Solier
 */

get_header();
?>
<main id="main-content" class="site-main">
	<header class="page-header">
		<div class="container">
			<h1><?php esc_html_e( 'Actualites', 'solier' ); ?></h1>
		</div>
	</header>

	<div class="content-area">
		<div class="container">
			<div class="content-grid">
				<div class="primary-content">
					<?php if ( have_posts() ) : ?>
						<?php while ( have_posts() ) : the_post(); ?>
							<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
								<header class="entry-header">
									<?php if ( has_post_thumbnail() ) : ?>
										<a class="entry-thumbnail" href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail( 'solier-card' ); ?>
										</a>
									<?php endif; ?>
									<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<div class="entry-meta">
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
										&middot;
										<?php the_author_posts_link(); ?>
									</div>
								</header>
								<div class="entry-summary"><?php the_excerpt(); ?></div>
							</article>
						<?php endwhile; ?>

						<nav class="pagination" aria-label="<?php esc_attr_e( 'Pagination', 'solier' ); ?>">
							<?php
							the_posts_pagination( array(
								'mid_size'  => 1,
								'prev_text' => __( '&laquo; Precedent', 'solier' ),
								'next_text' => __( 'Suivant &raquo;', 'solier' ),
							) );
							?>
						</nav>
					<?php else : ?>
						<p><?php esc_html_e( 'Aucun article n\'a ete publie.', 'solier' ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
					<aside class="widget-area" aria-label="<?php esc_attr_e( 'Barre laterale', 'solier' ); ?>">
						<?php dynamic_sidebar( 'sidebar-1' ); ?>
					</aside>
				<?php endif; ?>
			</div>
		</div>
	</div>
</main>
<?php get_footer(); ?>
