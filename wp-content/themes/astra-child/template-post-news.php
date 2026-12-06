<?php
/**
 * Template Name: News & Event
 * Template Post Type: post
 *
 * Single post template for News & Events (`news-events` category and children).
 *
 * @package Astra_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id    = get_the_ID();
	$categories = get_the_category( $post_id );
	$badge_term = __( 'News & Events', 'astra-child' );
	if ( ! empty( $categories ) ) {
		foreach ( $categories as $cat ) {
			if ( 0 !== (int) $cat->parent ) {
				$badge_term = $cat->name;
				break;
			}
		}
		if ( __( 'News & Events', 'astra-child' ) === $badge_term ) {
			$badge_term = $categories[0]->name;
		}
	}

	$get_meta = function( $key ) use ( $post_id ) {
		if ( function_exists( 'get_field' ) ) {
			$val = get_field( $key, $post_id );
			if ( ! empty( $val ) ) {
				return (string) $val;
			}
		}
		return (string) get_post_meta( $post_id, $key, true );
	};

	$source_name  = $get_meta( 'source_name' );
	$external_url = $get_meta( 'external_url' );
	$display_date = $get_meta( 'display_date' );
	$date_label   = ! empty( $display_date ) ? $display_date : get_the_date( 'M j, Y', $post_id );

	$thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
	if ( empty( $thumb_url ) ) {
		$thumb_url = $get_meta( 'external_image_url' );
	}
	?>
	<div id="primary" class="content-area primary ntr-single-news-page">
		<main id="main" class="site-main">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ntr-single-news' ); ?>>

				<header class="ntr-single-news-header">
					<div class="ntr-single-news-meta">
						<span class="ntr-press-badge"><?php echo esc_html( $badge_term ); ?></span>
						<?php if ( ! empty( $source_name ) ) : ?>
							<span class="ntr-single-news-source"><?php echo esc_html( $source_name ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $date_label ) ) : ?>
							<span class="ntr-press-date">&bull; <?php echo esc_html( $date_label ); ?></span>
						<?php endif; ?>
					</div>
					<h1 class="ntr-single-news-title"><?php the_title(); ?></h1>
				</header>

				<?php if ( ! empty( $thumb_url ) ) : ?>
					<div class="ntr-single-news-media">
						<img
							src="<?php echo esc_url( $thumb_url ); ?>"
							alt="<?php echo esc_attr( get_the_title() ); ?>"
							loading="eager"
							onerror="this.parentElement.style.display='none'"
						/>
					</div>
				<?php endif; ?>

				<div class="ntr-single-news-content entry-content">
					<?php the_content(); ?>
				</div>

				<?php if ( ! empty( $external_url ) ) : ?>
					<div class="ntr-single-news-external">
						<a href="<?php echo esc_url( $external_url ); ?>" class="ntr-btn ntr-btn-maps" target="_blank" rel="noopener noreferrer">
							<?php
							echo esc_html(
								sprintf(
									/* translators: %s: source publication name */
									__( 'Read Original Coverage on %s →', 'astra-child' ),
									! empty( $source_name ) ? $source_name : __( 'Source', 'astra-child' )
								)
							);
							?>
						</a>
					</div>
				<?php endif; ?>

				<footer class="ntr-single-news-cta">
					<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="ntr-btn ntr-btn-outline">
						&larr; <?php esc_html_e( 'All News & Events', 'astra-child' ); ?>
					</a>
					<div class="ntr-single-news-cta-right">
						<a href="<?php echo esc_url( home_url( '/our-shelter/' ) ); ?>" class="ntr-btn ntr-btn-outline">
							<?php esc_html_e( 'Explore Our Shelter', 'astra-child' ); ?>
						</a>
						<a href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" class="ntr-btn ntr-btn-donate">
							<?php esc_html_e( 'Support Our Work (Donate)', 'astra-child' ); ?>
						</a>
					</div>
				</footer>

			</article>
		</main>
	</div>
	<?php
endwhile;

get_footer();
