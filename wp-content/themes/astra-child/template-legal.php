<?php
/**
 * Template Name: Legal Page
 * Template Post Type: page
 *
 * Clean, narrow-width legal document layout for Privacy Policy,
 * Terms of Use, and Refund & Cancellation Policy.
 *
 * @package Astra_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

while ( have_posts() ) :
	the_post();
	$contact_email = function_exists( 'ntr_get_option' )
		? ntr_get_option( 'contact_email', 'info@nawabitailsrescue.org' )
		: 'info@nawabitailsrescue.org';
	$phone_display = function_exists( 'ntr_get_option' )
		? ntr_get_option( 'phone_number', '+91 7905934763' )
		: '+91 7905934763';
	$tel_href      = preg_replace( '/[^0-9+]/', '', $phone_display );
	?>
	<div id="primary" class="content-area primary ntr-legal-page">
		<main id="main" class="site-main">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ntr-legal-doc' ); ?>>
				<div class="ntr-legal-meta">
					<span><?php esc_html_e( 'Nawabi Tails Rescue Foundation', 'astra-child' ); ?></span>
					<span>&bull;</span>
					<span>
						<?php
						echo esc_html(
							sprintf(
								/* translators: %s: last modified date */
								__( 'Last Updated: %s', 'astra-child' ),
								get_the_modified_date( 'F j, Y' )
							)
						);
						?>
					</span>
				</div>

				<div class="ntr-legal-content entry-content">
					<?php the_content(); ?>
				</div>

				<footer class="ntr-legal-footer">
					<p>
						<strong><?php esc_html_e( 'Nawabi Tails Rescue Foundation', 'astra-child' ); ?></strong><br>
						<?php esc_html_e( 'Sandhu Farms Road, Makhdoompur Kaithi, Lucknow, Uttar Pradesh 226024, India', 'astra-child' ); ?><br>
						<?php esc_html_e( 'Email:', 'astra-child' ); ?>
						<a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>
						&nbsp;|&nbsp;
						<?php esc_html_e( 'Phone / WhatsApp:', 'astra-child' ); ?>
						<a href="tel:<?php echo esc_attr( $tel_href ); ?>"><?php echo esc_html( $phone_display ); ?></a>
					</p>
				</footer>
			</article>
		</main>
	</div>
	<?php
endwhile;

get_footer();
