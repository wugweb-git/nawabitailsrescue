<?php
/**
 * Custom Page Template for News & Events (/events/, Page ID 1509)
 *
 * Dynamically renders Press Coverage and Community Events & Milestones
 * from native WordPress `post` items in `news-events` categories.
 *
 * @package Astra_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

/**
 * Retrieve an ntr_news meta field with SCF/ACF and post_meta fallback.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @return string
 */
function ntr_news_meta( $post_id, $key ) {
	if ( function_exists( 'get_field' ) ) {
		$val = get_field( $key, $post_id );
		if ( ! empty( $val ) ) {
			return (string) $val;
		}
	}
	return (string) get_post_meta( $post_id, $key, true );
}

/**
 * Render a grid of ntr_news cards.
 *
 * @param WP_Query $query WP_Query instance for ntr_news.
 * @param string   $default_badge Fallback badge label if source_name is empty.
 */
function ntr_render_news_cards( $query, $default_badge = 'Update' ) {
	if ( ! $query->have_posts() ) {
		echo '<p class="ntr-news-empty">' . esc_html__( 'No updates published in this section yet.', 'astra-child' ) . '</p>';
		return;
	}

	echo '<div class="ntr-press-grid">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$post_id      = get_the_ID();
		$source_name  = ntr_news_meta( $post_id, 'source_name' );
		$external_url = ntr_news_meta( $post_id, 'external_url' );
		$display_date = ntr_news_meta( $post_id, 'display_date' );
		$thumb_url    = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( empty( $thumb_url ) ) {
			$thumb_url = ntr_news_meta( $post_id, 'external_image_url' );
		}

		$badge_label = ! empty( $source_name ) ? $source_name : $default_badge;
		$date_label  = ! empty( $display_date ) ? $display_date : get_the_date( 'M j, Y', $post_id );
		$excerpt     = has_excerpt( $post_id )
			? get_the_excerpt( $post_id )
			: wp_trim_words( wp_strip_all_tags( get_the_content() ), 32, '…' );
		?>
		<article class="ntr-press-card">
			<?php if ( ! empty( $thumb_url ) ) : ?>
				<div class="ntr-press-media">
					<img
						src="<?php echo esc_url( $thumb_url ); ?>"
						alt="<?php echo esc_attr( get_the_title() . ' — ' . $badge_label ); ?>"
						loading="lazy"
						onerror="this.parentElement.style.display='none'"
					/>
				</div>
			<?php endif; ?>
			<div class="ntr-press-body">
				<div class="ntr-press-meta">
					<span class="ntr-press-badge"><?php echo esc_html( $badge_label ); ?></span>
					<?php if ( ! empty( $date_label ) ) : ?>
						<span class="ntr-press-date"><?php echo esc_html( $date_label ); ?></span>
					<?php endif; ?>
				</div>
				<h3 class="ntr-press-title"><?php echo esc_html( get_the_title() ); ?></h3>
				<?php if ( ! empty( $excerpt ) ) : ?>
					<p class="ntr-press-excerpt"><?php echo esc_html( $excerpt ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $external_url ) ) : ?>
					<a href="<?php echo esc_url( $external_url ); ?>" class="ntr-press-link" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Read Full Article', 'astra-child' ); ?> &rarr;
					</a>
				<?php endif; ?>
			</div>
		</article>
		<?php
	}
	echo '</div>';
	wp_reset_postdata();
}

$press_query = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'category_name'  => 'press-coverage',
) );

$milestones_query = new WP_Query( array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'category_name'  => 'events-drives,milestones',
) );
?>

<div id="primary" class="content-area primary ntr-events-page">
	<main id="main" class="site-main">

		<?php
		$has_editable_content = false;
		while ( have_posts() ) :
			the_post();
			if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) {
				$has_editable_content = true;
				the_content();
			}
		endwhile;

		if ( ! $has_editable_content ) :
			?>
			<section class="ntr-events-hero" aria-label="<?php esc_attr_e( 'News & Events', 'astra-child' ); ?>">
				<div class="ntr-events-hero-inner">
					<span class="ntr-events-eyebrow"><?php esc_html_e( 'Nawabi Tails Rescue Foundation • Lucknow', 'astra-child' ); ?></span>
					<h1><?php esc_html_e( 'News & Events', 'astra-child' ); ?></h1>
					<p><?php esc_html_e( 'Media coverage, community initiatives, adoption drives, and milestones from Nawabi Tails Rescue Foundation in Lucknow.', 'astra-child' ); ?></p>
				</div>
			</section>
			<?php
		endif;
		?>

		<section class="ntr-press-section" aria-label="<?php esc_attr_e( 'In the News and Media', 'astra-child' ); ?>">
			<div class="ntr-press-header">
				<h2><?php esc_html_e( 'In the News & Media', 'astra-child' ); ?></h2>
				<p><?php esc_html_e( 'National and regional press coverage highlighting our rescues, advocacy, and shelter sanctuary in Lucknow.', 'astra-child' ); ?></p>
			</div>
			<?php ntr_render_news_cards( $press_query, __( 'Press Coverage', 'astra-child' ) ); ?>
		</section>

		<section class="ntr-press-section ntr-milestones-section" aria-label="<?php esc_attr_e( 'Community Events and Milestones', 'astra-child' ); ?>">
			<div class="ntr-press-header">
				<h2><?php esc_html_e( 'Community Events & Milestones', 'astra-child' ); ?></h2>
				<p><?php esc_html_e( 'Adoption camps, shelter growth, and community outreach initiatives across Lucknow.', 'astra-child' ); ?></p>
			</div>
			<?php ntr_render_news_cards( $milestones_query, __( 'Milestone', 'astra-child' ) ); ?>
		</section>

	</main>
</div>

<?php get_footer(); ?>
