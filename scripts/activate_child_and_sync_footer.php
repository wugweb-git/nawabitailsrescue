<?php
/**
 * Safely activate astra-child theme, migrate theme mods, and update footer shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "1. Migrating theme mods from 'astra' to 'astra-child'...\n";
$astra_mods = get_option( 'theme_mods_astra', array() );
if ( ! empty( $astra_mods ) ) {
	update_option( 'theme_mods_astra-child', $astra_mods );
	echo "  - theme_mods_astra successfully copied to theme_mods_astra-child (" . count( $astra_mods ) . " mods)\n";
} else {
	echo "  - theme_mods_astra was empty or not found.\n";
}

echo "\n2. Activating theme 'astra-child'...\n";
switch_theme( 'astra-child' );
$current_theme = wp_get_theme();
echo "  - Active Theme: " . $current_theme->get( 'Name' ) . " (" . $current_theme->get_stylesheet() . ")\n";
echo "  - Template (Parent): " . $current_theme->get_template() . "\n";

echo "\n3. Updating Astra settings footer-html-1 to [ntr_footer_legal]...\n";
$astra = get_option( 'astra-settings', array() );
if ( is_array( $astra ) ) {
	$astra['footer-html-1'] = '[ntr_footer_legal]';
	update_option( 'astra-settings', $astra );
	echo "  - footer-html-1 set to [ntr_footer_legal]\n";
}

echo "\n4. Updating Footer Widget 104 to [ntr_footer_socials]...\n";
$wb = get_option( 'widget_block', array() );
if ( isset( $wb[104]['content'] ) ) {
	$new_widget_104 = '<!-- wp:columns {"fontSize":"medium"} -->
<div class="wp-block-columns has-medium-font-size"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"left","placeholder":"Content…","style":{"spacing":{"margin":{"top":"0","bottom":"0","left":"0","right":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|ast-global-color-4"}}}},"textColor":"ast-global-color-4","fontSize":"medium"} -->
<p class="has-text-align-left has-ast-global-color-4-color has-text-color has-link-color has-medium-font-size" style="margin-top:0;margin-right:0;margin-bottom:0;margin-left:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><img class="wp-image-1547" style="width: 50px;" src="https://nawabitailsrescue.org/wp-content/uploads/2024/05/cropped-cropped-cropped-cropped-Website-Redesign-Proposal.png" alt=""> <strong>Nawabi Tails Rescue Foundation (Section 80G Registered NPC)</strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|ast-global-color-4"}}}},"textColor":"ast-global-color-4","layout":{"type":"constrained","justifyContent":"right"},"fontSize":"medium"} -->
<div class="wp-block-column is-vertically-aligned-center has-ast-global-color-4-color has-text-color has-link-color has-medium-font-size">
[ntr_footer_socials]
</div>
<!-- /wp:column --></div>
<!-- wp:columns -->';

	$wb[104]['content'] = $new_widget_104;
	update_option( 'widget_block', $wb );
	echo "  - widget_block 104 updated with [ntr_footer_socials]\n";
}

echo "\n5. Flushing rewrite rules and caches...\n";
flush_rewrite_rules();
wp_cache_flush();
if ( class_exists( '\LiteSpeed\Purge' ) ) {
	\LiteSpeed\Purge::purge_all();
	echo "  - LiteSpeed Cache purged via class.\n";
}
do_action( 'litespeed_purge_all' );

echo "\nDone!\n";
