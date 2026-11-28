<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package elisen-spa
 * @since 1.0.0
 */

/**
 * The theme version.
 *
 * @since 1.0.0
 */
define( 'elisen_spa_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Add theme support for block styles and editor style.
 *
 * @since 1.0.0
 *
 * @return void
 */
function elisen_spa_setup() {
	add_editor_style( './assets/css/style-shared.css' );

	/*
	 * Load additional block styles.
	 * See details on how to add more styles in the readme.txt.
	 */
	$styled_blocks = [ 'button', 'quote', 'navigation', 'search', 'blocks' ];
	foreach ( $styled_blocks as $block_name ) {
		$args = array(
			'handle' => "elisen-spa-$block_name",
			'src'    => get_theme_file_uri( "assets/css/blocks/$block_name.min.css" ),
			'path'   => get_theme_file_path( "assets/css/blocks/$block_name.min.css" ),
		);
		// Replace the "core" prefix if you are styling blocks from plugins.
		wp_enqueue_block_style( "core/$block_name", $args );
	}

}
add_action( 'after_setup_theme', 'elisen_spa_setup' );

/**
 * Enqueue the CSS files.
 *
 * @since 1.0.0
 *
 * @return void
 */
function elisen_spa_styles() {
	wp_enqueue_style(
		'elisen-spa-style',
		get_stylesheet_uri(),
		[],
		elisen_spa_VERSION
	);
	wp_enqueue_style(
		'elisen-spa-shared-styles',
		get_theme_file_uri( 'assets/css/style-shared.css' ),
		[],
		elisen_spa_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'elisen_spa_styles' );

/**
 * Enqueue the admin CSS files.
 *
 * @since 1.0.0
 *
 * @return void
 */
function elisen_spa_admin_styles( $hook_suffix ) {

    if ( 'appearance_page_elisen-spa-theme-details' !== $hook_suffix ) {
        return;
    }

    wp_enqueue_style(
        'elisen-spa-theme-info-style',
        get_theme_file_uri( 'assets/css/theme-info.css' ),
        [],
        elisen_spa_VERSION
    );
}
add_action( 'admin_enqueue_scripts', 'elisen_spa_admin_styles' );

function elisen_spa_enqueue_scripts() {
	wp_enqueue_script(
		'elisen-spa-script',
		get_theme_file_uri( '/assets/js/theme.js' ),
		array( 'jquery' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'elisen_spa_enqueue_scripts' );

/**
 * Custom Menu Page.
 *
 * @since 1.0.0
 *
 * @return void
 */
function elisen_spa_menu_page() {
    add_submenu_page(
        'themes.php',
        'Theme Page',
        'Theme Details',
        'edit_theme_options',
        'elisen-spa-theme-details',
        'elisen_spa_menu_page_callback'
    );
}
add_action( 'admin_menu', 'elisen_spa_menu_page' );

function elisen_spa_menu_page_callback() {
	$theme         = wp_get_theme();
	$theme_name    = $theme->get( 'Name' );
	$theme_version = $theme->get( 'Version' );
	$theme_slug    = $theme->get_template();
	?>
	<div class="theme-wrap">
		<div class="theme-wrap-inner">

			<h1>
				<?php
				echo esc_html__(
					'Welcome to the',
					'elisen-spa'
				) . ' ' . esc_html( $theme_name ) . ' ' . esc_html( $theme_version );
				?>
			</h1>

			<p>
				<?php
				echo esc_html( $theme_name ) . ' ' .
				esc_html__(
					'is now installed and ready to use.',
					'elisen-spa'
				);
				?>
			</p>

			<div class="quick-links">

				<a href="<?php echo esc_url( 'https://www.kantipurthemes.com/demo/elisen-spa/' ); ?>"
				   target="_blank"
				   class="button button-hero button-secondary">
					<?php esc_html_e( 'Live Preview', 'elisen-spa' ); ?>
				</a>

				<a href="<?php echo esc_url( 'https://kantipurthemes.com/elisen-spa/' ); ?>"
				   target="_blank"
				   class="button button-hero button-primary">
					<?php esc_html_e( 'Theme Details', 'elisen-spa' ); ?>
				</a>

			</div>
		</div>
	</div>
	<?php
}

// Filters.
require_once get_theme_file_path( 'inc/filters.php' );

// Block variation example.
require_once get_theme_file_path( 'inc/register-block-variations.php' );

// Block style examples.
require_once get_theme_file_path( 'inc/register-block-styles.php' );

// Block pattern and block category examples.
require_once get_theme_file_path( 'inc/register-block-patterns.php' );
