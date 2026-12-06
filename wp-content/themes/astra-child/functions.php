<?php
/**
 * Nawabi Tails Rescue (Astra Child) Theme Functions
 *
 * @package Astra_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Enqueue parent theme styles, child theme styles, and custom NTR assets.
 */
function ntr_child_enqueue_styles() {
	wp_enqueue_style(
		'astra-theme-css',
		get_template_directory_uri() . '/style.css',
		array(),
		defined( 'ASTRA_THEME_VERSION' ) ? ASTRA_THEME_VERSION : '1.0.0'
	);

	wp_enqueue_style(
		'astra-child-theme-css',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'astra-theme-css' ),
		'1.0.0'
	);

	wp_enqueue_style(
		'ntr-custom-styles',
		get_stylesheet_directory_uri() . '/assets/css/ntr-custom.css',
		array( 'astra-child-theme-css' ),
		'1.0.0'
	);

	wp_enqueue_script(
		'ntr-custom-scripts',
		get_stylesheet_directory_uri() . '/assets/js/ntr-custom.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ntr_child_enqueue_styles', 20 );

/**
 * Configure SCF / ACF Local JSON save and load paths in child theme.
 */
add_filter( 'acf/settings/save_json', function( $path ) {
	return get_stylesheet_directory() . '/acf-json';
} );

add_filter( 'acf/settings/load_json', function( $paths ) {
	unset( $paths[0] );
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
} );

/**
 * Load Secure Custom Fields (SCF) Architecture & CPT Setup.
 */
require_once get_stylesheet_directory() . '/inc/scf-setup.php';

/**
 * Load Frontend Shortcodes.
 */
require_once get_stylesheet_directory() . '/inc/ntr-shortcodes.php';

/**
 * Nawabi Tails Rescue - Rank Math Local SEO Schema (Organization & AnimalShelter).
 */
add_filter( 'rank_math/json_ld', function( $data, $jsonld ) {
	$same_as = array(
		'https://www.instagram.com/nawabitailsrescue/',
		'https://www.facebook.com/nawabitailsrescue/',
		'https://animalwrites.in/directory/org/nawabi-tails-rescue/',
	);
	$has_map = ntr_get_option( 'gbp_url', 'https://share.google/J8FKkqkOP1nYeEJKW' );

	if ( isset( $data['publisher'] ) ) {
		$data['publisher']['@type']       = array( 'Organization', 'AnimalShelter' );
		$data['publisher']['name']        = 'Nawabi Tails Rescue Foundation';
		$data['publisher']['telephone']   = '+91 7905934763';
		$data['publisher']['email']       = 'info@nawabitailsrescue.org';
		$data['publisher']['url']         = home_url( '/' );
		$data['publisher']['sameAs']      = $same_as;
		$data['publisher']['hasMap']      = $has_map;
		$data['publisher']['address']     = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Sandhu Farms Road, Makhdoompur Kaithi',
			'addressLocality' => 'Lucknow',
			'addressRegion'   => 'Uttar Pradesh',
			'postalCode'      => '226301',
			'addressCountry'  => 'IN',
		);
		$data['publisher']['geo']         = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => '26.8467',
			'longitude' => '80.9462',
		);
	}

	if ( isset( $data['Organization'] ) ) {
		$data['Organization']['@type']     = array( 'Organization', 'AnimalShelter' );
		$data['Organization']['sameAs']    = $same_as;
		$data['Organization']['hasMap']    = $has_map;
	}

	if ( isset( $data['Place'] ) ) {
		$data['Place']['hasMap']           = $has_map;
	}

	$has_org = false;
	foreach ( $data as $key => $piece ) {
		if ( is_array( $piece ) && isset( $piece['@type'] ) ) {
			$types = (array) $piece['@type'];
			if ( in_array( 'Organization', $types, true ) || in_array( 'AnimalShelter', $types, true ) ) {
				$data[ $key ]['sameAs'] = $same_as;
				$data[ $key ]['hasMap'] = $has_map;
				$has_org = true;
			}
		}
	}

	if ( ! $has_org && ! isset( $data['Organization'] ) ) {
		$data['Organization'] = array(
			'@type'     => array( 'Organization', 'AnimalShelter' ),
			'@id'       => home_url( '/#organization' ),
			'name'      => 'Nawabi Tails Rescue Foundation',
			'url'       => home_url( '/' ),
			'email'     => 'info@nawabitailsrescue.org',
			'telephone' => '+91 7905934763',
			'sameAs'    => $same_as,
			'hasMap'    => $has_map,
			'address'   => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Sandhu Farms Road, Makhdoompur Kaithi',
				'addressLocality' => 'Lucknow',
				'addressRegion'   => 'Uttar Pradesh',
				'postalCode'      => '226301',
				'addressCountry'  => 'IN',
			),
			'geo'       => array(
				'@type'     => 'GeoCoordinates',
				'latitude'  => '26.8467',
				'longitude' => '80.9462',
			),
		);
	}

	return $data;
}, 99, 2 );

/**
 * Shortcode: [current_year]
 * Returns current year (e.g. 2026) dynamically for footer copyright.
 */
function ntr_shortcode_current_year() {
	return esc_html( gmdate( 'Y' ) );
}
add_shortcode( 'current_year', 'ntr_shortcode_current_year' );

/**
 * Automatic single post template fallback by Category hierarchy.
 * Posts in `news-events` (or its child categories) use template-post-news.php.
 * Posts in `shelter-stories` (or its child categories) use template-post-story.php.
 */
function ntr_category_single_template_fallback( $single_template ) {
	if ( ! is_singular( 'post' ) ) {
		return $single_template;
	}

	$post_id          = get_queried_object_id();
	$explicit_tpl     = get_page_template_slug( $post_id );
	if ( ! empty( $explicit_tpl ) && file_exists( get_stylesheet_directory() . '/' . $explicit_tpl ) ) {
		return get_stylesheet_directory() . '/' . $explicit_tpl;
	}

	$in_tree = function( $parent_slug ) use ( $post_id ) {
		$parent = get_category_by_slug( $parent_slug );
		if ( ! $parent ) {
			return false;
		}
		if ( has_category( $parent->term_id, $post_id ) ) {
			return true;
		}
		$children = get_term_children( $parent->term_id, 'category' );
		if ( ! empty( $children ) && ! is_wp_error( $children ) && has_category( $children, $post_id ) ) {
			return true;
		}
		return false;
	};

	if ( $in_tree( 'news-events' ) ) {
		$tpl = get_stylesheet_directory() . '/template-post-news.php';
		if ( file_exists( $tpl ) ) {
			return $tpl;
		}
	}

	if ( $in_tree( 'shelter-stories' ) ) {
		$tpl = get_stylesheet_directory() . '/template-post-story.php';
		if ( file_exists( $tpl ) ) {
			return $tpl;
		}
	}

	return $single_template;
}
add_filter( 'single_template', 'ntr_category_single_template_fallback', 20 );

// Enable shortcode processing inside WordPress widget blocks and text widgets.
add_filter( 'widget_text', 'do_shortcode' );
add_filter( 'widget_block_content', 'do_shortcode' );

