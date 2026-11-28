<?php
/**
 * Main Index Fallback Template
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="jt-section">
	<div class="jt-container">
		<?php if ( have_posts() ) : ?>
			<header class="jt-page-header">
				<span class="jt-section-kicker">JT Collections Journal</span>
				<h1 class="jt-page-title"><?php wp_title( '' ); ?></h1>
			</header>
			<div class="jt-grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'jt-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="jt-post-thumb">
								<?php the_post_thumbnail( 'medium_large' ); ?>
							</a>
						<?php endif; ?>
						<div class="jt-post-body">
							<h2 class="jt-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="jt-post-excerpt"><?php the_excerpt(); ?></div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="jt-empty-state">
				<h2>Nothing found</h2>
				<p>Explore our Khadar, Lelan, and Dhank collections in the shop.</p>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" class="jt-btn jt-btn-primary">Visit Shop</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
