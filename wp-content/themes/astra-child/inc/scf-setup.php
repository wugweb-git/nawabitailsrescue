<?php
/**
 * Secure Custom Fields (SCF) & Content Architecture Setup for Nawabi Tails Rescue
 *
 * Registers:
 * - SCF Field Group: Shelter Story Details (posts in `shelter-stories` & child categories)
 * - SCF Options Page: "NTR Settings" (ntr-settings)
 * - SCF Field Group: NTR Global Settings (Impact Metrics, Contact & Social, Legal & Footer, Donation Details)
 * - SCF Field Group: News & Event Details (posts in `news-events` & child categories)
 *
 * @package Astra
 * @subpackage NTR
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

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
				'key'          => 'field_animal_age',
				'label'        => __( 'Age', 'astra' ),
				'name'         => 'animal_age',
				'type'         => 'text',
				'instructions' => __( 'Approximate age (e.g., 2 years, 6 months)', 'astra' ),
				'required'     => 0,
			),
			array(
				'key'          => 'field_animal_gender',
				'label'        => __( 'Gender', 'astra' ),
				'name'         => 'animal_gender',
				'type'         => 'select',
				'choices'      => array(
					'Male'   => __( 'Male', 'astra' ),
					'Female' => __( 'Female', 'astra' ),
				),
				'allow_null'   => 1,
				'required'     => 0,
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
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:shelter-stories',
				),
			),
			array(
				array(
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:waiting-for-a-family',
				),
			),
			array(
				array(
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:adopted',
				),
			),
			array(
				array(
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:under-treatment',
				),
			),
			array(
				array(
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:sanctuary-residents',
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
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:news-events',
				),
			),
			array(
				array(
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:press-coverage',
				),
			),
			array(
				array(
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:events-drives',
				),
			),
			array(
				array(
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'category:milestones',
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
