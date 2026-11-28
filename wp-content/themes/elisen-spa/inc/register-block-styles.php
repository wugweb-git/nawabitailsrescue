<?php
/**
 * Block styles.
 *
 * @package elisen-spa
 * @since 1.0.0
 */

/**
 * Register block styles
 *
 * @since 1.0.0
 *
 * @return void
 */
function elisen_spa_register_block_styles() {

	register_block_style( // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.editor_blocks_register_block_style
		'core/button',
		array(
			'name'  => 'elisen-spa-flat-button',
			'label' => __( 'Flat button', 'elisen-spa' ),
		)
	);

	register_block_style( // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.editor_blocks_register_block_style
		'core/list',
		array(
			'name'  => 'elisen-spa-list-underline',
			'label' => __( 'Underlined list items', 'elisen-spa' ),
		)
	);

	register_block_style( // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.editor_blocks_register_block_style
		'core/group',
		array(
			'name'  => 'elisen-spa-box-shadow',
			'label' => __( 'Box shadow', 'elisen-spa' ),
		)
	);

	register_block_style( // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.editor_blocks_register_block_style
		'core/column',
		array(
			'name'  => 'elisen-spa-box-shadow',
			'label' => __( 'Box shadow', 'elisen-spa' ),
		)
	);

	register_block_style( // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.editor_blocks_register_block_style
		'core/columns',
		array(
			'name'  => 'elisen-spa-box-shadow',
			'label' => __( 'Box shadow', 'elisen-spa' ),
		)
	);

	register_block_style( // phpcs:ignore WPThemeReview.PluginTerritory.ForbiddenFunctions.editor_blocks_register_block_style
		'core/details',
		array(
			'name'  => 'elisen-spa-plus',
			'label' => __( 'Plus & minus', 'elisen-spa' ),
		)
	);
}
add_action( 'init', 'elisen_spa_register_block_styles' );

/**
 * This is an example of how to unregister a core block style.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-styles/
 * @see https://github.com/WordPress/gutenberg/pull/37580
 *
 * @since 1.0.0
 *
 * @return void
 */
function elisen_spa_unregister_block_style() {
	wp_enqueue_script(
		'elisen-spa-unregister',
		get_stylesheet_directory_uri() . '/assets/js/unregister.js',
		array( 'wp-blocks', 'wp-dom-ready', 'wp-edit-post' ),
		elisen_spa_VERSION,
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'elisen_spa_unregister_block_style' );
