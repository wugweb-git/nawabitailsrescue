<?php
/**
 * Custom 404 Error Template for Nawabi Tails Rescue
 *
 * @package Astra_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); ?>

<div id="primary" class="content-area primary" style="padding: 60px 20px; max-width: 900px; margin: 0 auto; text-align: center;">
	<main id="main" class="site-main">
		<section class="ntr-error-404 not-found">
			<div class="ntr-404-badge" style="display: inline-block; background: #fee2e2; color: #dc2626; font-size: 0.9rem; font-weight: 700; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; margin-bottom: 20px;">
				<?php esc_html_e( 'Page Not Found', 'astra-child' ); ?>
			</div>

			<h1 class="ntr-404-title" style="font-size: 2.5rem; font-weight: 800; color: #1e293b; margin-bottom: 16px; line-height: 1.25;">
				🐾 <?php esc_html_e( 'Lost Your Way? Even the best pups take a wrong turn!', 'astra-child' ); ?>
			</h1>

			<p class="ntr-404-desc" style="font-size: 1.15rem; color: #64748b; max-width: 680px; margin: 0 auto 32px auto; line-height: 1.6;">
				<?php esc_html_e( "The page you are looking for might have been moved, renamed, or is currently on a rescue mission. Don't worry, we're here to help you get back on track.", 'astra-child' ); ?>
			</p>

			<div class="ntr-404-search" style="max-width: 480px; margin: 0 auto 36px auto;">
				<?php get_search_form(); ?>
			</div>

			<div class="ntr-404-quicklinks-box" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 32px 24px; margin-bottom: 36px;">
				<h3 style="font-size: 1.2rem; font-weight: 700; color: #0f172a; margin-bottom: 20px;">
					<?php esc_html_e( 'Popular Pages & Rescue Services:', 'astra-child' ); ?>
				</h3>
				<div class="ntr-404-links-grid" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px;">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ntr-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
						<span>🏠 <?php esc_html_e( 'Home', 'astra-child' ); ?></span>
					</a>
					<a href="<?php echo esc_url( home_url( '/our-shelter/' ) ); ?>" class="ntr-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
						<span>🐕 <?php esc_html_e( 'Our Shelter', 'astra-child' ); ?></span>
					</a>
					<a href="<?php echo esc_url( home_url( '/free-opd/' ) ); ?>" class="ntr-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
						<span>🩺 <?php esc_html_e( 'Free OPD', 'astra-child' ); ?></span>
					</a>
					<a href="<?php echo esc_url( home_url( '/what-we-do/' ) ); ?>" class="ntr-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
						<span>🌟 <?php esc_html_e( 'What We Do', 'astra-child' ); ?></span>
					</a>
					<a href="<?php echo esc_url( home_url( '/report-cruelty/' ) ); ?>" class="ntr-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
						<span>🚨 <?php esc_html_e( 'Report Cruelty', 'astra-child' ); ?></span>
					</a>
					<a href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" class="ntr-btn" style="background: #e05a47; border: 1px solid #e05a47; color: #ffffff; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
						<span>💛 <?php esc_html_e( 'Donate Now', 'astra-child' ); ?></span>
					</a>
					<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ntr-btn" style="background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
						<span>📍 <?php esc_html_e( 'Contact Us', 'astra-child' ); ?></span>
					</a>
				</div>
			</div>

			<div class="ntr-404-emergency" style="display: inline-block;">
				<p style="color: #64748b; font-size: 0.95rem; margin-bottom: 12px;">
					<?php esc_html_e( 'Need immediate assistance with an animal emergency in Lucknow?', 'astra-child' ); ?>
				</p>
				<?php echo do_shortcode( '[ntr_whatsapp_cta type="general" label="Emergency WhatsApp Contact"]' ); ?>
			</div>
		</section>
	</main>
</div>

<?php get_footer(); ?>
