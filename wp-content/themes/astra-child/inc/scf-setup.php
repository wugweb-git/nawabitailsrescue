<?php
/**
 * Secure Custom Fields (SCF) & Content Architecture Setup for Nawabi Tails Rescue
 *
 * Registers:
 * - Custom Post Type: shelter_story ("Shelter Stories")
 * - Custom Taxonomy: story_category ("Story Categories") with auto-seeded terms
 * - SCF Field Group: Shelter Story Details
 * - SCF Options Page: "NTR Settings" (ntr-settings)
 * - SCF Field Group: NTR Global Settings (Impact Metrics, Contact & Social, Legal & Footer, Donation Details)
 *
 * @package Astra
 * @subpackage NTR
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * 1. Register Custom Post Type: shelter_story
 */
function ntr_register_cpt_shelter_story() {
	$labels = array(
		'name'                  => _x( 'Shelter Stories', 'Post Type General Name', 'astra' ),
		'singular_name'         => _x( 'Shelter Story', 'Post Type Singular Name', 'astra' ),
		'menu_name'             => __( 'Shelter Stories', 'astra' ),
		'name_admin_bar'        => __( 'Shelter Story', 'astra' ),
		'archives'              => __( 'Story Archives', 'astra' ),
		'attributes'            => __( 'Story Attributes', 'astra' ),
		'parent_item_colon'     => __( 'Parent Story:', 'astra' ),
		'all_items'             => __( 'All Shelter Stories', 'astra' ),
		'add_new_item'          => __( 'Add New Shelter Story', 'astra' ),
		'add_new'               => __( 'Add New', 'astra' ),
		'new_item'              => __( 'New Shelter Story', 'astra' ),
		'edit_item'             => __( 'Edit Shelter Story', 'astra' ),
		'update_item'           => __( 'Update Shelter Story', 'astra' ),
		'view_item'             => __( 'View Shelter Story', 'astra' ),
		'view_items'            => __( 'View Shelter Stories', 'astra' ),
		'search_items'          => __( 'Search Shelter Stories', 'astra' ),
		'not_found'             => __( 'No shelter stories found', 'astra' ),
		'not_found_in_trash'    => __( 'No shelter stories found in Trash', 'astra' ),
		'featured_image'        => __( 'Animal / Story Photo', 'astra' ),
		'set_featured_image'    => __( 'Set animal/story photo', 'astra' ),
		'remove_featured_image' => __( 'Remove photo', 'astra' ),
		'use_featured_image'    => __( 'Use as story photo', 'astra' ),
		'insert_into_item'      => __( 'Insert into story', 'astra' ),
		'uploaded_to_this_item' => __( 'Uploaded to this story', 'astra' ),
		'items_list'            => __( 'Stories list', 'astra' ),
		'items_list_navigation' => __( 'Stories list navigation', 'astra' ),
		'filter_items_list'     => __( 'Filter stories list', 'astra' ),
	);

	$args = array(
		'label'                 => __( 'Shelter Story', 'astra' ),
		'description'           => __( 'Rescue, rehabilitation, and adoption stories for Nawabi Tails Rescue', 'astra' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'taxonomies'            => array( 'story_category' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-pets',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => 'shelter-stories',
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
		'rewrite'               => array(
			'slug'       => 'shelter-stories',
			'with_front' => false,
		),
	);

	register_post_type( 'shelter_story', $args );
}
add_action( 'init', 'ntr_register_cpt_shelter_story', 0 );

/**
 * 2. Register Custom Taxonomy: story_category
 */
function ntr_register_taxonomy_story_category() {
	$labels = array(
		'name'                       => _x( 'Story Categories', 'Taxonomy General Name', 'astra' ),
		'singular_name'              => _x( 'Story Category', 'Taxonomy Singular Name', 'astra' ),
		'menu_name'                  => __( 'Categories', 'astra' ),
		'all_items'                  => __( 'All Story Categories', 'astra' ),
		'parent_item'                => __( 'Parent Category', 'astra' ),
		'parent_item_colon'          => __( 'Parent Category:', 'astra' ),
		'new_item_name'              => __( 'New Category Name', 'astra' ),
		'add_new_item'               => __( 'Add New Category', 'astra' ),
		'edit_item'                  => __( 'Edit Category', 'astra' ),
		'update_item'                => __( 'Update Category', 'astra' ),
		'view_item'                  => __( 'View Category', 'astra' ),
		'separate_items_with_commas' => __( 'Separate categories with commas', 'astra' ),
		'add_or_remove_items'        => __( 'Add or remove categories', 'astra' ),
		'choose_from_most_used'      => __( 'Choose from the most used', 'astra' ),
		'popular_items'              => __( 'Popular Categories', 'astra' ),
		'search_items'               => __( 'Search Categories', 'astra' ),
		'not_found'                  => __( 'Not Found', 'astra' ),
		'no_terms'                   => __( 'No categories', 'astra' ),
		'items_list'                 => __( 'Categories list', 'astra' ),
		'items_list_navigation'      => __( 'Categories list navigation', 'astra' ),
	);

	$args = array(
		'labels'                     => $labels,
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tagcloud'              => true,
		'show_in_rest'               => true,
		'rewrite'                    => array(
			'slug'         => 'story-category',
			'with_front'   => false,
			'hierarchical' => true,
		),
	);

	register_taxonomy( 'story_category', array( 'shelter_story' ), $args );
}
add_action( 'init', 'ntr_register_taxonomy_story_category', 0 );

/**
 * 2b. Auto-seed 6 Default Terms for story_category
 */
function ntr_seed_story_category_terms() {
	if ( ! taxonomy_exists( 'story_category' ) ) {
		return;
	}

	$default_terms = array(
		'rescues-new-arrivals'       => 'Rescues & New Arrivals',
		'recovery-rehabilitation'    => 'Recovery & Rehabilitation',
		'adoptions'                  => 'Adoptions',
		'waiting-for-a-family'       => 'Waiting for a Family',
		'lifelong-residents'         => 'Lifelong Residents',
		'the-ones-we-couldnt-save'   => "The Ones We Couldn't Save",
	);

	foreach ( $default_terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'story_category' ) && ! term_exists( $name, 'story_category' ) ) {
			wp_insert_term(
				$name,
				'story_category',
				array(
					'slug' => $slug,
				)
			);
		}
	}
}
add_action( 'init', 'ntr_seed_story_category_terms', 20 );

/**
 * 2c. Register Custom Post Type: ntr_news ("News & Events")
 */
function ntr_register_cpt_ntr_news() {
	$labels = array(
		'name'                  => _x( 'News & Events', 'Post Type General Name', 'astra' ),
		'singular_name'         => _x( 'News / Event', 'Post Type Singular Name', 'astra' ),
		'menu_name'             => __( 'News & Events', 'astra' ),
		'name_admin_bar'        => __( 'News / Event', 'astra' ),
		'all_items'             => __( 'All News & Events', 'astra' ),
		'add_new_item'          => __( 'Add New News / Event', 'astra' ),
		'add_new'               => __( 'Add New', 'astra' ),
		'new_item'              => __( 'New News / Event', 'astra' ),
		'edit_item'             => __( 'Edit News / Event', 'astra' ),
		'update_item'           => __( 'Update News / Event', 'astra' ),
		'view_item'             => __( 'View News / Event', 'astra' ),
		'search_items'          => __( 'Search News & Events', 'astra' ),
		'not_found'             => __( 'Not found', 'astra' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'astra' ),
	);

	$args = array(
		'label'               => __( 'News & Events', 'astra' ),
		'description'         => __( 'Press coverage, community events, adoption drives, and shelter milestones', 'astra' ),
		'labels'              => $labels,
		'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		'taxonomies'          => array( 'news_type' ),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 6,
		'menu_icon'           => 'dashicons-megaphone',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => true,
		'can_export'          => true,
		'has_archive'         => false,
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest'        => true,
		'rewrite'             => array(
			'slug'       => 'news-item',
			'with_front' => false,
		),
	);

	register_post_type( 'ntr_news', $args );
}
add_action( 'init', 'ntr_register_cpt_ntr_news', 0 );

/**
 * 2d. Register Custom Taxonomy: news_type ("News Type")
 */
function ntr_register_taxonomy_news_type() {
	$labels = array(
		'name'              => _x( 'News Types', 'Taxonomy General Name', 'astra' ),
		'singular_name'     => _x( 'News Type', 'Taxonomy Singular Name', 'astra' ),
		'menu_name'         => __( 'News Types', 'astra' ),
		'all_items'         => __( 'All News Types', 'astra' ),
		'parent_item'       => __( 'Parent News Type', 'astra' ),
		'parent_item_colon' => __( 'Parent News Type:', 'astra' ),
		'new_item_name'     => __( 'New News Type Name', 'astra' ),
		'add_new_item'      => __( 'Add New News Type', 'astra' ),
		'edit_item'         => __( 'Edit News Type', 'astra' ),
		'update_item'       => __( 'Update News Type', 'astra' ),
		'search_items'      => __( 'Search News Types', 'astra' ),
		'not_found'         => __( 'Not Found', 'astra' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_nav_menus' => true,
		'show_in_rest'      => true,
		'rewrite'           => array(
			'slug'         => 'news-type',
			'with_front'   => false,
			'hierarchical' => true,
		),
	);

	register_taxonomy( 'news_type', array( 'ntr_news' ), $args );
}
add_action( 'init', 'ntr_register_taxonomy_news_type', 0 );

/**
 * 2e. Auto-seed Default Terms for news_type
 */
function ntr_seed_news_type_terms() {
	if ( ! taxonomy_exists( 'news_type' ) ) {
		return;
	}

	$default_terms = array(
		'press-coverage' => 'Press Coverage',
		'events-drives'  => 'Events & Drives',
		'milestones'     => 'Milestones',
	);

	foreach ( $default_terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'news_type' ) && ! term_exists( $name, 'news_type' ) ) {
			wp_insert_term(
				$name,
				'news_type',
				array(
					'slug' => $slug,
				)
			);
		}
	}
}
add_action( 'init', 'ntr_seed_news_type_terms', 20 );

/**
 * 3. Register SCF Options Page: NTR Theme Settings (under Appearance)
 */
function ntr_register_scf_options_page() {
	if ( function_exists( 'acf_add_options_page' ) ) {
		acf_add_options_page( array(
			'page_title'  => __( 'NTR Theme Settings', 'astra-child' ),
			'menu_title'  => __( 'NTR Theme Settings', 'astra-child' ),
			'menu_slug'   => 'ntr-settings',
			'parent_slug' => 'themes.php',
			'capability'  => 'manage_options',
			'redirect'    => false,
		) );
	}
}
add_action( 'acf/init', 'ntr_register_scf_options_page' );

/**
 * 4. Register SCF Field Groups
 */
function ntr_register_scf_field_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// Field Group: Shelter Story Details
	acf_add_local_field_group( array(
		'key'                   => 'group_shelter_story_details',
		'title'                 => __( 'Shelter Story Details', 'astra' ),
		'fields'                => array(
			array(
				'key'          => 'field_animal_name',
				'label'        => __( 'Animal Name', 'astra' ),
				'name'         => 'animal_name',
				'type'         => 'text',
				'instructions' => __( 'Name of the rescued animal (e.g., Bruno, Sheru, Bella)', 'astra' ),
				'required'     => 1,
			),
			array(
				'key'          => 'field_rescue_location',
				'label'        => __( 'Rescue Location', 'astra' ),
				'name'         => 'rescue_location',
				'type'         => 'text',
				'instructions' => __( 'Where the animal was rescued from (e.g., Gomti Nagar, Lucknow)', 'astra' ),
				'required'     => 0,
			),
			array(
				'key'            => 'field_admission_date',
				'label'          => __( 'Admission Date', 'astra' ),
				'name'           => 'admission_date',
				'type'           => 'date_picker',
				'instructions'   => __( 'Date the animal arrived at Nawabi Tails Rescue shelter', 'astra' ),
				'display_format' => 'd/m/Y',
				'return_format'  => 'Y-m-d',
				'first_day'      => 1,
				'required'       => 0,
			),
			array(
				'key'          => 'field_medical_status',
				'label'        => __( 'Medical Status', 'astra' ),
				'name'         => 'medical_status',
				'type'         => 'text',
				'instructions' => __( 'Initial and current medical condition (e.g., Maggot wound treated, Fracture healed, Parvo recovered)', 'astra' ),
				'required'     => 0,
			),
			array(
				'key'           => 'field_adoption_status',
				'label'         => __( 'Adoption Status', 'astra' ),
				'name'          => 'adoption_status',
				'type'          => 'select',
				'instructions'  => __( 'Current stage in the shelter/rescue lifecycle', 'astra' ),
				'choices'       => array(
					'In Treatment'         => __( 'In Treatment', 'astra' ),
					'Recovering'           => __( 'Recovering', 'astra' ),
					'Waiting for a Family' => __( 'Waiting for a Family', 'astra' ),
					'Adopted'              => __( 'Adopted', 'astra' ),
					'Lifelong Resident'    => __( 'Lifelong Resident', 'astra' ),
					'Memorial'             => __( 'Memorial', 'astra' ),
				),
				'default_value' => 'In Treatment',
				'allow_null'    => 0,
				'multiple'      => 0,
				'ui'            => 1,
				'required'      => 1,
			),
			array(
				'key'          => 'field_progress_notes',
				'label'        => __( 'Progress Notes', 'astra' ),
				'name'         => 'progress_notes',
				'type'         => 'textarea',
				'instructions' => __( 'Ongoing rehabilitation notes, behavior updates, medical milestones', 'astra' ),
				'rows'         => 4,
				'new_lines'    => 'wpautop',
				'required'     => 0,
			),
		),
		'location'              => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'shelter_story',
				),
			),
		),
		'menu_order'            => 0,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	) );

	// Field Group: NTR Global Settings (Options Page)
	acf_add_local_field_group( array(
		'key'                   => 'group_ntr_options_settings',
		'title'                 => __( 'NTR Global Settings', 'astra' ),
		'fields'                => array(
			// TAB 1: Impact Metrics
			array(
				'key'       => 'tab_impact_metrics',
				'label'     => __( 'Impact Metrics', 'astra' ),
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_running_rescue_count',
				'label'         => __( 'Running Rescue Count', 'astra' ),
				'name'          => 'running_rescue_count',
				'type'          => 'text',
				'default_value' => '7,000+',
				'instructions'  => __( 'Total animals rescued since founding (displayed in hero/impact counters)', 'astra' ),
			),
			array(
				'key'           => 'field_monthly_opd_count',
				'label'         => __( 'Monthly OPD Count', 'astra' ),
				'name'          => 'monthly_opd_count',
				'type'          => 'text',
				'default_value' => '~1,000',
				'instructions'  => __( 'Average animals treated in monthly OPD clinics', 'astra' ),
			),
			array(
				'key'           => 'field_sterilized_count',
				'label'         => __( 'Sterilized Count', 'astra' ),
				'name'          => 'sterilized_count',
				'type'          => 'text',
				'default_value' => '~1,200',
				'instructions'  => __( 'Total animals sterilized to control street overpopulation', 'astra' ),
			),
			array(
				'key'           => 'field_vaccinated_count',
				'label'         => __( 'Vaccinated Count', 'astra' ),
				'name'          => 'vaccinated_count',
				'type'          => 'text',
				'default_value' => '3,000+',
				'instructions'  => __( 'Total rabies and core vaccinations administered', 'astra' ),
			),

			// TAB 2: Contact & Social
			array(
				'key'       => 'tab_contact_social',
				'label'     => __( 'Contact & Social', 'astra' ),
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'           => 'field_whatsapp_number',
				'label'         => __( 'WhatsApp Number', 'astra' ),
				'name'          => 'whatsapp_number',
				'type'          => 'text',
				'default_value' => '917905934763',
				'instructions'  => __( 'Country code + mobile digits (no symbols or spaces, for click-to-chat links)', 'astra' ),
			),
			array(
				'key'           => 'field_display_phone',
				'label'         => __( 'Display Phone', 'astra' ),
				'name'          => 'display_phone',
				'type'          => 'text',
				'default_value' => '+91 7905934763',
				'instructions'  => __( 'Formatted phone number shown to site visitors', 'astra' ),
			),
			array(
				'key'           => 'field_email',
				'label'         => __( 'Email Address', 'astra' ),
				'name'          => 'email',
				'type'          => 'email',
				'default_value' => 'info@nawabitailsrescue.org',
				'instructions'  => __( 'Official contact email', 'astra' ),
			),
			array(
				'key'           => 'field_founder_email',
				'label'         => __( 'Founder / Secondary Email', 'astra' ),
				'name'          => 'founder_email',
				'type'          => 'email',
				'default_value' => 'dr.vishakhashukla@nawabitailsrescue.org',
				'instructions'  => __( 'Founder / direct outreach email', 'astra' ),
			),
			array(
				'key'          => 'field_instagram_url',
				'label'        => __( 'Instagram URL', 'astra' ),
				'name'         => 'instagram_url',
				'type'         => 'url',
				'default_value' => 'https://www.instagram.com/nawabitailsrescue/',
				'instructions' => __( 'Link to official Instagram profile', 'astra' ),
			),
			array(
				'key'          => 'field_facebook_url',
				'label'        => __( 'Facebook URL', 'astra' ),
				'name'         => 'facebook_url',
				'type'         => 'url',
				'default_value' => 'https://www.facebook.com/nawabitailsrescue/',
				'instructions' => __( 'Link to official Facebook page', 'astra' ),
			),
			array(
				'key'          => 'field_twitter_url',
				'label'        => __( 'X / Twitter URL', 'astra' ),
				'name'         => 'twitter_url',
				'type'         => 'url',
				'instructions' => __( 'Link to official X / Twitter profile', 'astra' ),
			),
			array(
				'key'          => 'field_google_maps_url',
				'label'        => __( 'Google Maps URL', 'astra' ),
				'name'         => 'google_maps_url',
				'type'         => 'url',
				'default_value' => 'https://maps.google.com/?q=Nawabi+Tails+Rescue+Foundation,+Sandhu+Farms+Road,+Makhdoompur+Kaithi,+Lucknow,+Uttar+Pradesh+226301',
				'instructions' => __( 'Link to shelter Google Maps directions', 'astra' ),
			),
			array(
				'key'           => 'field_gbp_url',
				'label'         => __( 'Google Business Profile / Maps Link', 'astra' ),
				'name'          => 'gbp_url',
				'type'          => 'url',
				'default_value' => 'https://share.google/J8FKkqkOP1nYeEJKW',
				'instructions'  => __( 'Short share link to Google Business Profile / Maps', 'astra' ),
			),
			array(
				'key'           => 'field_shelter_address',
				'label'         => __( 'Shelter Address', 'astra' ),
				'name'          => 'shelter_address',
				'type'          => 'textarea',
				'default_value' => 'Nawabi Tails Rescue Foundation, Sandhu Farms Road, Makhdoompur Kaithi, Lucknow, Uttar Pradesh 226301',
				'rows'          => 3,
			),
			array(
				'key'           => 'field_opd_timings',
				'label'         => __( 'OPD Timings', 'astra' ),
				'name'          => 'opd_timings',
				'type'          => 'text',
				'default_value' => '8:00 AM – 11:00 AM (Monday to Saturday)',
				'instructions'  => __( 'Shelter OPD and visiting hours (e.g., 8:00 AM – 11:00 AM (Monday to Saturday))', 'astra' ),
			),
			array(
				'key'           => 'field_shelter_hours',
				'label'         => __( 'Shelter Hours', 'astra' ),
				'name'          => 'shelter_hours',
				'type'          => 'text',
				'default_value' => 'Open daily until 12:00 AM',
				'instructions'  => __( 'Shelter open hours (e.g., Open daily until 12:00 AM)', 'astra' ),
			),

			// TAB 3: Legal & Footer
			array(
				'key'       => 'tab_legal_footer',
				'label'     => __( 'Legal & Footer', 'astra' ),
				'type'      => 'tab',
				'placement' => 'top',
			),
			array(
				'key'          => 'field_registration_number',
				'label'        => __( 'Registration Number', 'astra' ),
				'name'         => 'registration_number',
				'type'         => 'text',
				'instructions' => __( 'NGO / Trust / Section 8 Society registration number', 'astra' ),
			),
			array(
				'key'          => 'field_darpan_id',
				'label'        => __( 'NITI Aayog Darpan ID', 'astra' ),
				'name'         => 'darpan_id',
				'type'         => 'text',
				'default_value' => 'UP/2026/1159491',
				'instructions' => __( 'NGO Darpan Portal Unique ID (e.g., UP/202X/XXXXXXX)', 'astra' ),
			),
			array(
				'key'          => 'field_section_80g_details',
				'label'        => __( 'Section 80G Tax Exemption Details', 'astra' ),
				'name'         => 'section_80g_details',
				'type'         => 'textarea',
				'instructions' => __( '80G Order Number, Approval Date, and DIN details for donor tax receipts', 'astra' ),
				'rows'         => 3,
			),
			array(
				'key'          => 'field_fcra_details',
				'label'        => __( 'FCRA Details', 'astra' ),
				'name'         => 'fcra_details',
				'type'         => 'textarea',
				'instructions' => __( 'Foreign Contribution Regulation Act registration details (if applicable)', 'astra' ),
				'rows'         => 3,
			),

			// TAB 4: Donation Details (Static /donate/ page)
			array(
				'key'          => 'tab_donation_details',
				'label'        => __( 'Donation Details', 'astra' ),
				'type'         => 'tab',
				'placement'    => 'top',
				'instructions' => __( 'Configures static bank, UPI, and tax info for the /donate/ page', 'astra' ),
			),
			array(
				'key'          => 'field_bank_account_name',
				'label'        => __( 'Bank Account Name', 'astra' ),
				'name'         => 'bank_account_name',
				'type'         => 'text',
				'instructions' => __( 'Official beneficiary name registered with bank', 'astra' ),
			),
			array(
				'key'          => 'field_bank_account_number',
				'label'        => __( 'Bank Account Number', 'astra' ),
				'name'         => 'bank_account_number',
				'type'         => 'text',
			),
			array(
				'key'          => 'field_bank_ifsc',
				'label'        => __( 'Bank IFSC Code', 'astra' ),
				'name'         => 'bank_ifsc',
				'type'         => 'text',
			),
			array(
				'key'          => 'field_bank_name_branch',
				'label'        => __( 'Bank Name & Branch', 'astra' ),
				'name'         => 'bank_name_branch',
				'type'         => 'text',
			),
			array(
				'key'          => 'field_upi_id',
				'label'        => __( 'UPI ID / VPA', 'astra' ),
				'name'         => 'upi_id',
				'type'         => 'text',
				'default_value' => '7905934763',
				'instructions' => __( 'e.g., 7905934763 or mobile@okhdfcbank', 'astra' ),
			),
			array(
				'key'           => 'field_upi_qr_image',
				'label'         => __( 'UPI QR Code Image', 'astra' ),
				'name'          => 'upi_qr_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'library'       => 'all',
				'instructions'  => __( 'High-resolution QR code image for Google Pay, PhonePe, Paytm scans', 'astra' ),
			),
			array(
				'key'           => 'field_paypal_url',
				'label'         => __( 'PayPal Donation URL', 'astra' ),
				'name'          => 'paypal_url',
				'type'          => 'url',
				'default_value' => 'https://www.paypal.me/nawabitailsrescue',
				'instructions'  => __( 'Link to PayPal.me or PayPal donation page', 'astra' ),
			),
			array(
				'key'          => 'field_cheque_details',
				'label'        => __( 'Cheque / Offline Payment Details', 'astra' ),
				'name'         => 'cheque_details',
				'type'         => 'textarea',
				'instructions' => __( 'Instructions for drawing cheques / physical drafts in favor of the foundation', 'astra' ),
				'rows'         => 3,
			),
		),
		'location'              => array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'ntr-settings',
				),
			),
		),
		'menu_order'            => 0,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	) );

	// Field Group 3: News & Event Details (on ntr_news CPT)
	acf_add_local_field_group( array(
		'key'                   => 'group_ntr_news_details',
		'title'                 => __( 'News & Event Details', 'astra' ),
		'fields'                => array(
			array(
				'key'          => 'field_ntr_news_source_name',
				'label'        => __( 'Source / Publication Name', 'astra' ),
				'name'         => 'source_name',
				'type'         => 'text',
				'instructions' => __( 'e.g., Hindustan Times, NDTV India, Nawabi Tails Rescue', 'astra' ),
			),
			array(
				'key'          => 'field_ntr_news_external_url',
				'label'        => __( 'External Article URL', 'astra' ),
				'name'         => 'external_url',
				'type'         => 'url',
				'instructions' => __( 'Optional: when filled, the card links directly to the external article in a new tab', 'astra' ),
			),
			array(
				'key'          => 'field_ntr_news_display_date',
				'label'        => __( 'Display Date', 'astra' ),
				'name'         => 'display_date',
				'type'         => 'text',
				'instructions' => __( 'e.g., Jan 12, 2026 or April 9, 2022', 'astra' ),
			),
			array(
				'key'          => 'field_ntr_news_external_image_url',
				'label'        => __( 'External Thumbnail URL', 'astra' ),
				'name'         => 'external_image_url',
				'type'         => 'url',
				'instructions' => __( 'Optional fallback thumbnail URL if no local Featured Image is uploaded', 'astra' ),
			),
		),
		'location'              => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'ntr_news',
				),
			),
		),
		'menu_order'            => 0,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	) );
}
add_action( 'acf/init', 'ntr_register_scf_field_groups' );

/**
 * Helper function: Retrieve an NTR setting from the options page with a fallback default.
 *
 * @param string $field_name SCF field key/name.
 * @param mixed  $default    Fallback value if empty.
 * @return mixed
 */
function ntr_get_option( $field_name, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $field_name, 'option' );
		if ( ! empty( $value ) ) {
			return $value;
		}
	}
	return $default;
}
