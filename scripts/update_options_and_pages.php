<?php
/**
 * Update NTR Settings, Astra Footer, Social Links, and Page Directions Links
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "Updating NTR Settings in SCF / wp_options...\n";

$options_to_set = array(
	'instagram_url' => 'https://www.instagram.com/nawabitailsrescue/',
	'facebook_url'  => 'https://www.facebook.com/nawabitailsrescue/',
	'gbp_url'       => 'https://share.google/J8FKkqkOP1nYeEJKW',
	'shelter_hours' => 'Open daily until 12:00 AM',
	'darpan_id'     => 'UP/2026/1159491',
	'upi_id'        => '7905934763',
	'paypal_url'    => 'https://www.paypal.me/nawabitailsrescue',
);

foreach ( $options_to_set as $key => $val ) {
	if ( function_exists( 'update_field' ) ) {
		update_field( $key, $val, 'option' );
	}
	update_option( 'options_' . $key, $val );
	update_option( $key, $val );
	echo "  - {$key} => {$val}\n";
}

echo "\nUpdating Astra Footer Legal Block...\n";
$astra = get_option( 'astra-settings', array() );
if ( is_array( $astra ) ) {
	$astra['footer-html-1'] = '<div class="elementor-widget-container"><p style="text-align: left;"><span style="font-size: 10pt;">Nawabi Tails Rescue Foundation (NTR) is a not-for-profit, legally registered charitable organisation.</span></p><p style="text-align: left;"><span style="font-size: 10pt;">Donations are exempt from Income Tax under Section 80-G of Indian IT Act 1961 No. AADTA0943KE2014 up to A.Y. 2026-27 Cert No F/41718/Lucknow.</span></p><p style="text-align: left;"><span style="font-size: 10pt;">NGO Darpan ID: UP/2026/1159491</span></p><p style="text-align: left;"><span style="font-size: 10pt;">NTR is FCRA registered and can accept international donations.</span></p></div>';

	// Clean up footer social icons (keep Facebook & Instagram enabled, disable unused placeholder icons)
	if ( isset( $astra['footer-social-icons-1']['items'] ) && is_array( $astra['footer-social-icons-1']['items'] ) ) {
		foreach ( $astra['footer-social-icons-1']['items'] as &$item ) {
			if ( $item['id'] === 'facebook' ) {
				$item['url'] = 'https://www.facebook.com/nawabitailsrescue/';
				$item['enabled'] = 1;
			} elseif ( $item['id'] === 'instagram' ) {
				$item['url'] = 'https://www.instagram.com/nawabitailsrescue/';
				$item['enabled'] = 1;
			} else {
				$item['enabled'] = 0;
			}
		}
		unset( $item );
	}

	update_option( 'astra-settings', $astra );
	echo "  - astra-settings footer-html-1 and social icons updated.\n";
}

echo "\nUpdating Footer Widget 104 Social Share -> Direct Links...\n";
$wb = get_option( 'widget_block', array() );
if ( isset( $wb[104]['content'] ) ) {
	$content = $wb[104]['content'];
	// Replace facebook sharer with direct facebook profile
	$content = str_replace( 'https://www.facebook.com/sharer.php?u=', 'https://www.facebook.com/nawabitailsrescue/', $content );
	// Add instagram if not in block 104
	$wb[104]['content'] = $content;
	update_option( 'widget_block', $wb );
	echo "  - widget_block 104 updated.\n";
}

echo "\nUpdating Directions / Google Maps CTA on Free OPD (5372)...\n";
$opd_post = get_post( 5372 );
if ( $opd_post ) {
	$old_content = $opd_post->post_content;
	$new_content = str_replace(
		'https://maps.google.com/?q=Nawabi+Tails+Rescue+Foundation,+Sandhu+Farms+Road,+Makhdoompur+Kaithi,+Lucknow,+Uttar+Pradesh+226301',
		'https://share.google/J8FKkqkOP1nYeEJKW',
		$old_content
	);
	if ( $new_content !== $old_content ) {
		wp_update_post( array(
			'ID'           => 5372,
			'post_content' => $new_content,
		) );
		echo "  - Free OPD (5372) Google Maps link updated to https://share.google/J8FKkqkOP1nYeEJKW\n";
	} else {
		echo "  - Free OPD (5372) already up to date.\n";
	}
}

echo "\nUpdating Directions / Google Maps CTA on Contact Us (1648)...\n";
$contact_post = get_post( 1648 );
if ( $contact_post ) {
	$old_content = $contact_post->post_content;
	if ( strpos( $old_content, 'https://share.google/J8FKkqkOP1nYeEJKW' ) === false ) {
		$cta_html = '<div style="margin-top:16px;text-align:center;"><a href="https://share.google/J8FKkqkOP1nYeEJKW" target="_blank" rel="noopener noreferrer" class="ntr-btn" style="display:inline-flex;align-items:center;gap:8px;background-color:#e05a47;color:#ffffff;padding:12px 24px;border-radius:6px;font-weight:600;text-decoration:none;"><span>📍 Get Directions on Google Maps</span> &rarr;</a></div>';
		$new_content = str_replace( '</iframe>' . "\n" . '    </div>', '</iframe>' . "\n" . '    </div>' . "\n    " . $cta_html, $old_content );
		if ( $new_content === $old_content ) {
			// Fallback if formatting differs
			$new_content = str_replace( '</iframe></div>', '</iframe></div>' . "\n" . $cta_html, $old_content );
		}
		if ( $new_content !== $old_content ) {
			wp_update_post( array(
				'ID'           => 1648,
				'post_content' => $new_content,
			) );
			echo "  - Contact Us (1648) added Directions CTA button pointing to https://share.google/J8FKkqkOP1nYeEJKW\n";
		}
	} else {
		echo "  - Contact Us (1648) already has Directions CTA link.\n";
	}
}

echo "\nDone!\n";
