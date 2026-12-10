<?php
/**
 * Homepage Hero Slider Section — Navy #071F35 + Gold #C99A45
 *
 * Renders WordPress-managed Image, Video (muted autoplay loop playsInline), or Mixed slides
 * cleanly inside the single existing hero area without duplicating sections.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slider_settings = function_exists( 'jt_get_slider_settings' )
	? jt_get_slider_settings()
	: array( 'mode' => 'mixed', 'autoplay' => true, 'interval' => 6000, 'pauseOnHover' => true, 'showArrows' => true, 'showDots' => true );

$slides = function_exists( 'jt_get_hero_slides' )
	? jt_get_hero_slides( array( 'only_active' => true, 'respect_mode' => true ) )
	: array();

if ( empty( $slides ) ) {
	$slides = function_exists( 'jt_get_default_hero_slides' ) ? jt_get_default_hero_slides() : array();
}

$cats        = jt_get_primary_categories();
$multi_slide = count( $slides ) > 1;
$default_img = JT_THEME_URI . '/assets/images/products/jt-hero-exclusive-collection.jpg';
?>
<section
	class="jt-hero-split jt-hero-slider"
	id="jt-hero-slider"
	data-autoplay="<?php echo $slider_settings['autoplay'] ? '1' : '0'; ?>"
	data-interval="<?php echo esc_attr( (string) $slider_settings['interval'] ); ?>"
	data-pause-hover="<?php echo $slider_settings['pauseOnHover'] ? '1' : '0'; ?>"
	aria-label="Homepage Collection Slider"
>
	<?php echo jt_botanical_corner_svg( 'bottom-left', true ); ?>

	<div class="jt-hero-slides-track">
		<?php
		foreach ( $slides as $idx => $slide ) :
			$is_first     = ( 0 === $idx );
			$is_video     = ( 'video' === ( $slide['mediaType'] ?? 'image' ) ) && ( ! empty( $slide['mp4Url'] ) || ! empty( $slide['webmUrl'] ) );
			$desk_img     = ! empty( $slide['desktopImage'] ) ? $slide['desktopImage'] : ( ! empty( $slide['posterUrl'] ) ? $slide['posterUrl'] : $default_img );
			$mob_img      = ! empty( $slide['mobileImage'] ) ? $slide['mobileImage'] : $desk_img;
			$poster_img   = ! empty( $slide['posterUrl'] ) ? $slide['posterUrl'] : $desk_img;
			$focal        = ! empty( $slide['focalPosition'] ) ? $slide['focalPosition'] : 'center top';
			$bg_style     = ! empty( $slide['bgColor'] ) ? 'background-color:' . esc_attr( $slide['bgColor'] ) . ';' : '';
			$align_class  = 'jt-hero-align-' . sanitize_key( $slide['textAlign'] ?? 'left' );
			$primary_url  = ! empty( $slide['primaryUrl'] ) ? $slide['primaryUrl'] : home_url( '/shop/' );
			$primary_txt  = ! empty( $slide['primaryLabel'] ) ? $slide['primaryLabel'] : 'Shop Winter Collection';
			$sec_txt      = $slide['secondaryLabel'] ?? '';
			$sec_url      = $slide['secondaryUrl'] ?? '';
			?>
			<div
				class="jt-hero-slide <?php echo $is_first ? 'is-active' : ''; ?>"
				style="<?php echo esc_attr( $bg_style ); ?>"
				<?php echo $is_first ? '' : 'hidden'; ?>
				data-slide-index="<?php echo esc_attr( (string) $idx ); ?>"
			>
				<div class="jt-container jt-hero-split-grid <?php echo esc_attr( $align_class ); ?>">
					<div class="jt-hero-content">
						<?php if ( ! empty( $slide['eyebrow'] ) ) : ?>
							<span class="jt-eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></span>
						<?php endif; ?>

						<?php if ( $is_first ) : ?>
							<h1 class="jt-hero-title"><?php echo esc_html( $slide['heading'] ); ?></h1>
						<?php else : ?>
							<h2 class="jt-hero-title"><?php echo esc_html( $slide['heading'] ); ?></h2>
						<?php endif; ?>

						<?php if ( ! empty( $slide['subheading'] ) ) : ?>
							<p class="jt-hero-subheading"><?php echo esc_html( $slide['subheading'] ); ?></p>
						<?php endif; ?>

						<?php if ( ! empty( $slide['description'] ) ) : ?>
							<p class="jt-hero-subtitle"><?php echo esc_html( $slide['description'] ); ?></p>
						<?php endif; ?>

						<div class="jt-hero-actions">
							<a href="<?php echo esc_url( $primary_url ); ?>" class="jt-btn jt-btn-gold">
								<?php echo esc_html( $primary_txt ); ?> &rarr;
							</a>
							<?php if ( $sec_txt && $sec_url ) : ?>
								<a href="<?php echo esc_url( $sec_url ); ?>" class="jt-btn jt-btn-ghost" <?php echo false !== strpos( $sec_url, 'wa.me' ) ? 'target="_blank" rel="noreferrer"' : ''; ?>>
									<?php echo esc_html( $sec_txt ); ?>
								</a>
							<?php endif; ?>
						</div>

						<div class="jt-hero-pills">
							<?php foreach ( $cats as $c ) : ?>
								<a href="<?php echo esc_url( $c['url'] ); ?>" class="jt-hero-pill">
									<?php echo esc_html( $c['name'] ); ?> (<?php echo esc_html( $c['count'] ); ?>)
								</a>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="jt-hero-showcase-frame jt-hero-media-frame">
						<?php if ( $is_video ) : ?>
							<video
								class="jt-hero-video"
								autoplay
								muted
								loop
								playsinline
								preload="<?php echo $is_first ? 'auto' : 'none'; ?>"
								poster="<?php echo esc_url( $poster_img ); ?>"
								style="object-position:<?php echo esc_attr( $focal ); ?>;"
							>
								<?php if ( ! empty( $slide['mp4Url'] ) ) : ?>
									<source src="<?php echo esc_url( $slide['mp4Url'] ); ?>" type="video/mp4" />
								<?php endif; ?>
								<?php if ( ! empty( $slide['webmUrl'] ) ) : ?>
									<source src="<?php echo esc_url( $slide['webmUrl'] ); ?>" type="video/webm" />
								<?php endif; ?>
							</video>
							<img src="<?php echo esc_url( $poster_img ); ?>" alt="<?php echo esc_attr( $slide['heading'] ); ?>" class="jt-hero-video-fallback" hidden />
						<?php else : ?>
							<picture>
								<source media="(max-width: 767px)" srcset="<?php echo esc_url( $mob_img ); ?>" />
								<img
									src="<?php echo esc_url( $desk_img ); ?>"
									alt="<?php echo esc_attr( $slide['heading'] ); ?>"
									loading="<?php echo $is_first ? 'eager' : 'lazy'; ?>"
									style="object-position:<?php echo esc_attr( $focal ); ?>;"
								/>
							</picture>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( $multi_slide && ! empty( $slider_settings['showArrows'] ) ) : ?>
		<button type="button" class="jt-slider-arrow jt-slider-prev" aria-label="Previous slide">&lsaquo;</button>
		<button type="button" class="jt-slider-arrow jt-slider-next" aria-label="Next slide">&rsaquo;</button>
	<?php endif; ?>

	<?php if ( $multi_slide && ! empty( $slider_settings['showDots'] ) ) : ?>
		<div class="jt-slider-dots" role="tablist" aria-label="Hero slide pagination">
			<?php foreach ( $slides as $idx => $s ) : ?>
				<button
					type="button"
					class="jt-slider-dot <?php echo 0 === $idx ? 'is-active' : ''; ?>"
					data-slide-to="<?php echo esc_attr( (string) $idx ); ?>"
					aria-label="<?php echo esc_attr( 'Slide ' . ( $idx + 1 ) . ': ' . ( $s['heading'] ?? '' ) ); ?>"
				></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
