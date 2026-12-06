<?php
/**
 * Template Name: Shelter Story
 * Template Post Type: post
 *
 * Single post template for Shelter Stories (`shelter-stories` category and children).
 *
 * @package Astra_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();

	$get_meta = function( $key ) use ( $post_id ) {
		if ( function_exists( 'get_field' ) ) {
			$val = get_field( $key, $post_id );
			if ( ! empty( $val ) ) {
				return (string) $val;
			}
		}
		return (string) get_post_meta( $post_id, $key, true );
	};

	$animal_name     = $get_meta( 'animal_name' );
	$rescue_location = $get_meta( 'rescue_location' );
	$admission_date  = $get_meta( 'admission_date' );
	$medical_status  = $get_meta( 'medical_status' );
	$adoption_status = $get_meta( 'adoption_status' );
	$progress_notes  = $get_meta( 'progress_notes' );
	$animal_age      = $get_meta( 'animal_age' );
	$animal_gender   = $get_meta( 'animal_gender' );

	if ( empty( $adoption_status ) ) {
		$categories = get_the_category( $post_id );
		$adoption_status = ! empty( $categories ) ? $categories[0]->name : __( 'Shelter Resident', 'astra-child' );
	}

	$whatsapp_raw = function_exists( 'ntr_get_option' )
		? ntr_get_option( 'whatsapp_number', '917905934763' )
		: '917905934763';
	$whatsapp_num = preg_replace( '/[^0-9]/', '', $whatsapp_raw );
	$wa_text      = rawurlencode(
		sprintf(
			'Hello Nawabi Tails Rescue, I would like to inquire about adopting or sponsoring %s (%s).',
			! empty( $animal_name ) ? $animal_name : get_the_title(),
			get_permalink( $post_id )
		)
	);
	$wa_url       = 'https://wa.me/' . $whatsapp_num . '?text=' . $wa_text;
	?>
	<div id="primary" class="content-area primary ntr-single-news-page">
		<main id="main" class="site-main">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ntr-single-news ntr-single-story' ); ?>>

				<header class="ntr-single-news-header">
					<div class="ntr-single-news-meta">
						<span class="ntr-press-badge"><?php echo esc_html( $adoption_status ); ?></span>
						<?php if ( ! empty( $rescue_location ) ) : ?>
							<span class="ntr-single-news-source"><?php echo esc_html( $rescue_location ); ?></span>
						<?php endif; ?>
					</div>
					<h1 class="ntr-single-news-title"><?php the_title(); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="ntr-single-news-media">
						<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'alt' => esc_attr( ! empty( $animal_name ) ? $animal_name : get_the_title() ) ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $animal_name || $animal_age || $animal_gender || $medical_status || $admission_date ) : ?>
					<div class="ntr-story-profile-grid">
						<?php if ( $animal_name ) : ?>
							<div class="ntr-story-profile-item">
								<span class="ntr-story-profile-label"><?php esc_html_e( 'Name', 'astra-child' ); ?></span>
								<span class="ntr-story-profile-val"><?php echo esc_html( $animal_name ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( $animal_age ) : ?>
							<div class="ntr-story-profile-item">
								<span class="ntr-story-profile-label"><?php esc_html_e( 'Age', 'astra-child' ); ?></span>
								<span class="ntr-story-profile-val"><?php echo esc_html( $animal_age ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( $animal_gender ) : ?>
							<div class="ntr-story-profile-item">
								<span class="ntr-story-profile-label"><?php esc_html_e( 'Gender', 'astra-child' ); ?></span>
								<span class="ntr-story-profile-val"><?php echo esc_html( $animal_gender ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( $medical_status ) : ?>
							<div class="ntr-story-profile-item">
								<span class="ntr-story-profile-label"><?php esc_html_e( 'Medical Status', 'astra-child' ); ?></span>
								<span class="ntr-story-profile-val"><?php echo esc_html( $medical_status ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( $admission_date ) : ?>
							<div class="ntr-story-profile-item">
								<span class="ntr-story-profile-label"><?php esc_html_e( 'Admission Date', 'astra-child' ); ?></span>
								<span class="ntr-story-profile-val"><?php echo esc_html( $admission_date ); ?></span>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="ntr-single-news-content entry-content">
					<?php the_content(); ?>
					<?php if ( ! empty( $progress_notes ) ) : ?>
						<div class="ntr-story-progress-box">
							<h3><?php esc_html_e( 'Rehabilitation & Progress Notes', 'astra-child' ); ?></h3>
							<?php echo wp_kses_post( wpautop( $progress_notes ) ); ?>
						</div>
					<?php endif; ?>
				</div>

				<footer class="ntr-single-news-cta">
					<a href="<?php echo esc_url( home_url( '/our-shelter/' ) ); ?>" class="ntr-btn ntr-btn-outline">
						&larr; <?php esc_html_e( 'Our Shelter', 'astra-child' ); ?>
					</a>
					<div class="ntr-single-news-cta-right">
						<a href="<?php echo esc_url( $wa_url ); ?>" class="ntr-btn ntr-btn-whatsapp" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Adopt / Sponsor on WhatsApp', 'astra-child' ); ?>
						</a>
						<a href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" class="ntr-btn ntr-btn-donate">
							<?php esc_html_e( 'Donate Now', 'astra-child' ); ?>
						</a>
					</div>
				</footer>

			</article>
		</main>
	</div>
	<?php
endwhile;

get_footer();
