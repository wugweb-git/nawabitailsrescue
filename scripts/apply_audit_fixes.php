<?php
/**
 * Apply live audit fixes:
 * 1. Footer widget 110: unwrapped copyright & Wugweb external link
 * 2. Report Cruelty (5377): Dairy Number -> Diary Number (DD / GD Number)
 * 3. Donate Now (5380): Remove duplicate 80G section below [ntr_donate_box]
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "=== 1. Updating Footer Widget 110 ===\n";
$wb = get_option( 'widget_block', array() );
if ( isset( $wb[110]['content'] ) ) {
	$content = $wb[110]['content'];

	// 1. Remove /about-us/ wrapping link around copyright
	$content = preg_replace(
		'#<p class=\"has-ast-global-color-4-color has-text-color has-link-color has-small-font-size\"><a href=\"/about-us/\">Copyright\s*(©|&copy;)?\s*(\[current_year\]|\d{4})\s*Nawabi Tails Rescue</a></p>#i',
		'<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size">Copyright &copy; [current_year] Nawabi Tails Rescue</p>',
		$content
	);
	// Also fallback direct string replace if regex didn't match exact structure
	$content = str_replace(
		'<a href="/about-us/">Copyright © [current_year] Nawabi Tails Rescue</a>',
		'Copyright © [current_year] Nawabi Tails Rescue',
		$content
	);
	$content = str_replace(
		'<a href="/about-us/">Copyright &copy; [current_year] Nawabi Tails Rescue</a>',
		'Copyright &copy; [current_year] Nawabi Tails Rescue',
		$content
	);

	// 2. Update Powered by Wugweb link to https://wugweb.com/ (new tab, rel="noopener noreferrer")
	$content = str_replace(
		'<a href="/contact-us/">Wugweb</a>',
		'<a href="https://wugweb.com/" target="_blank" rel="noopener noreferrer">Wugweb</a>',
		$content
	);

	$wb[110]['content'] = $content;
	update_option( 'widget_block', $wb );
	echo "  - Widget 110 updated successfully.\n";
} else {
	echo "  - Widget 110 not found.\n";
}

echo "\n=== 2. Fixing Typo on Report Cruelty (5377) ===\n";
$cruelty = get_post( 5377 );
if ( $cruelty ) {
	$c_content = $cruelty->post_content;
	if ( strpos( $c_content, 'Dairy Number' ) !== false ) {
		$c_content = str_replace( 'Dairy Number', 'Diary Number (DD / GD Number)', $c_content );
		wp_update_post( array(
			'ID'           => 5377,
			'post_content' => $c_content,
		) );
		echo "  - Replaced 'Dairy Number' with 'Diary Number (DD / GD Number)' in post 5377.\n";
	} else {
		echo "  - 'Dairy Number' not found or already fixed in post 5377.\n";
	}
}

echo "\n=== 3. Cleaning up Donate Now Page (5380) ===\n";
$donate = get_post( 5380 );
if ( $donate ) {
	$d_content = $donate->post_content;
	// Pattern to match duplicate 80G receipt box
	$pattern = '#<!-- Receipt & Support Note -->.*?</div>\s*</div>#is';
	if ( preg_match( $pattern, $d_content ) ) {
		$d_content = preg_replace( $pattern, '', $d_content );
		wp_update_post( array(
			'ID'           => 5380,
			'post_content' => trim( $d_content ),
		) );
		echo "  - Removed duplicate 80G receipt note section from post 5380.\n";
	} else {
		// Fallback check for "Need Your Section 80G Tax Exemption Receipt?"
		if ( strpos( $d_content, 'Need Your Section 80G Tax Exemption Receipt?' ) !== false ) {
			$parts = explode( '<!-- Receipt & Support Note -->', $d_content );
			if ( count( $parts ) > 1 ) {
				$d_content = trim( $parts[0] );
				// if wp:html was wrapping it, ensure closed
				if ( strpos( $d_content, '<!-- /wp:html -->' ) === false && strpos( $d_content, '<!-- wp:html -->' ) !== false ) {
					$d_content .= "\n<!-- /wp:html -->";
				}
				wp_update_post( array(
					'ID'           => 5380,
					'post_content' => $d_content,
				) );
				echo "  - Removed duplicate 80G section via string split in post 5380.\n";
			}
		} else {
			echo "  - Duplicate 80G receipt note not found or already removed in post 5380.\n";
		}
	}
}

echo "\n=== 4. Cache Clearing ===\n";
flush_rewrite_rules();
wp_cache_flush();
if ( class_exists( '\LiteSpeed\Purge' ) ) {
	\LiteSpeed\Purge::purge_all();
	echo "  - LiteSpeed Purge::purge_all() executed.\n";
}
do_action( 'litespeed_purge_all' );

echo "\nAudit fixes completed successfully!\n";
