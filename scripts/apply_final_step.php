<?php
// Load WordPress if not already loaded via WP-CLI
if ( ! defined( 'ABSPATH' ) ) {
    require_once '/home/u544169507/domains/nawabitailsrescue.org/public_html/wp-load.php';
}

echo "Applying final updates...\n";

// 1. Create or update Donate page
$donate_page = get_page_by_path('donate');
$donate_content = file_get_contents('/tmp/donate.html');
if ($donate_page) {
    wp_update_post([
        'ID' => $donate_page->ID,
        'post_title' => 'Donate Now',
        'post_content' => $donate_content,
        'post_status' => 'publish',
    ]);
    $donate_id = $donate_page->ID;
    echo "Updated existing Donate page: $donate_id\n";
} else {
    $donate_id = wp_insert_post([
        'post_title' => 'Donate Now',
        'post_name' => 'donate',
        'post_content' => $donate_content,
        'post_type' => 'page',
        'post_status' => 'publish',
    ]);
    echo "Created Donate page: $donate_id\n";
}

// Set Astra & SEO meta for Donate
$donate_meta = [
    'site-sidebar-layout' => 'no-sidebar',
    'site-content-layout' => 'plain-container',
    'site-post-title' => 'disabled',
    'ast-featured-img' => 'disabled',
    'ast-site-content-layout' => 'normal-width-container',
    'site-content-style' => 'unboxed',
    'site-sidebar-style' => 'unboxed',
    'theme-transparent-header-meta' => 'default',
    '_wp_page_template' => 'default',
    'rank_math_title' => 'Donate to Nawabi Tails Rescue Foundation | 80G Tax Exemption Lucknow',
    'rank_math_description' => 'Support animal rescues, free veterinary OPD, sterilization drives, and lifelong sanctuary care in Lucknow. Donations are eligible for 80G tax exemption.',
    'rank_math_focus_keyword' => 'donate animal rescue Lucknow'
];
foreach ($donate_meta as $k => $v) {
    update_post_meta($donate_id, $k, $v);
}

// 2. Update Contact Us (page 1648)
$contact_content = file_get_contents('/tmp/contact_us.html');
wp_update_post([
    'ID' => 1648,
    'post_title' => 'Contact Us',
    'post_name' => 'contact-us',
    'post_content' => $contact_content,
    'post_status' => 'publish'
]);
$contact_meta = [
    'site-sidebar-layout' => 'no-sidebar',
    'site-content-layout' => 'plain-container',
    'site-post-title' => 'disabled',
    'ast-featured-img' => 'disabled',
    'ast-site-content-layout' => 'normal-width-container',
    'site-content-style' => 'unboxed',
    'site-sidebar-style' => 'unboxed',
    'theme-transparent-header-meta' => 'default',
    '_wp_page_template' => 'default',
    'rank_math_title' => 'Contact Nawabi Tails Rescue Foundation | Shelter & OPD Lucknow',
    'rank_math_description' => 'Reach Nawabi Tails Rescue Foundation in Lucknow. Shelter location on Sandhu Farms Road, Makhdoompur Kaithi, phone +91 7905934763, Free OPD info, and FAQs.',
    'rank_math_focus_keyword' => 'contact Nawabi Tails Lucknow'
];
foreach ($contact_meta as $k => $v) {
    update_post_meta(1648, $k, $v);
}
echo "Updated Contact Us page 1648\n";

// Rank Math 301 Redirect for 1648-2 -> /contact-us/
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->prefix}rank_math_redirections WHERE url_to LIKE '%contact-us%' OR sources LIKE '%1648-2%';");
$wpdb->insert(
    $wpdb->prefix . 'rank_math_redirections',
    [
        'sources' => serialize([['pattern' => '1648-2', 'comparison' => 'exact']]),
        'url_to' => 'https://nawabitailsrescue.org/contact-us/',
        'header_code' => 301,
        'status' => 'active',
        'created' => current_time('mysql'),
        'updated' => current_time('mysql')
    ]
);
echo "Rank Math 301 redirect added for 1648-2\n";

// 3. Update How to Help (page 1501)
$how_content = file_get_contents('/tmp/how_to_help.html');
wp_update_post([
    'ID' => 1501,
    'post_title' => 'How to Help',
    'post_name' => 'how-to-help',
    'post_content' => $how_content,
    'post_status' => 'publish'
]);
$how_meta = [
    'site-sidebar-layout' => 'no-sidebar',
    'site-content-layout' => 'plain-container',
    'site-post-title' => 'disabled',
    'ast-featured-img' => 'disabled',
    'ast-site-content-layout' => 'normal-width-container',
    'site-content-style' => 'unboxed',
    'site-sidebar-style' => 'unboxed',
    'theme-transparent-header-meta' => 'default',
    '_wp_page_template' => 'default',
    'rank_math_title' => 'How to Help Animals in Lucknow | Nawabi Tails Rescue Foundation',
    'rank_math_description' => 'Support animal welfare in Lucknow: donate, adopt a rescued dog, sponsor a lifelong resident, foster recovery patients, volunteer, or report cruelty.',
    'rank_math_focus_keyword' => 'help animals Lucknow'
];
foreach ($how_meta as $k => $v) {
    update_post_meta(1501, $k, $v);
}
echo "Updated How to Help page 1501\n";

// 4. Update Astra settings: Header Donate Button & Footer Legal
$astra_settings = get_option('astra-settings');
if (is_array($astra_settings)) {
    // Header Donate button
    $astra_settings['header-button1-link-option'] = [
        'url' => '/donate/',
        'new_tab' => false,
        'link_rel' => ''
    ];
    
    // Clean footer-html-1 legal block (removes Registration number XXXXXXX)
    $astra_settings['footer-html-1'] = '<div class="elementor-widget-container">' .
        '<p style="text-align: left;"><span style="font-size: 10pt;">Nawabi Tails Rescue Foundation (NTR) is a not-for-profit, legally registered charitable organisation.</span></p>' .
        '<p style="text-align: left;"><span style="font-size: 10pt;">Donations are exempt from Income Tax under Section 80-G of Indian IT Act 1961 No. AADTA0943KE2014 up to A.Y. 2026-27 Cert No F/41718/Lucknow.</span></p>' .
        '<p style="text-align: left;"><span style="font-size: 10pt;">NTR is FCRA registered and can accept international donations.</span></p>' .
        '</div>';
        
    update_option('astra-settings', $astra_settings);
    echo "Updated astra-settings (header button & footer-html-1)\n";
}

// 5. Update Footer Widgets
$wb = get_option('widget_block');
if (is_array($wb)) {
    // Widget Block 110: Copyright, Privacy Policy, Terms, Refund Policy
    $wb[110]['content'] = '<!-- wp:columns -->' . "\n" .
        '<div class="wp-block-columns"><!-- wp:column -->' . "\n" .
        '<div class="wp-block-column"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n" .
        '<div class="wp-block-group">' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/about-us/">Copyright © [current_year] Nawabi Tails Rescue</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/privacy-policy/">Privacy Policy</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/terms-of-use/">Terms of Use</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/refund-policy/">Refund Policy</a></p>' . "\n" .
        '</div><!-- /wp:group --></div><!-- /wp:column -->' . "\n" .
        '<!-- wp:column -->' . "\n" .
        '<div class="wp-block-column"><!-- wp:paragraph {"align":"right"} -->' . "\n" .
        '<p class="has-text-align-right has-ast-global-color-4-color has-text-color has-link-color has-small-font-size">Powered by <a href="/contact-us/">Wugweb</a></p>' . "\n" .
        '<!-- /wp:paragraph --></div><!-- /wp:column --></div>' . "\n" .
        '<!-- wp:columns -->';

    // Widget Block 12: Footer Navigation Links
    $wb[12]['content'] = '<!-- wp:columns -->' . "\n" .
        '<div class="wp-block-columns"><!-- wp:column -->' . "\n" .
        '<div class="wp-block-column">' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/about-us/">About Us</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/our-shelter/">Our Shelter</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/free-opd/">Free OPD</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/what-we-do/">What We Do</a></p>' . "\n" .
        '</div><!-- /wp:column -->' . "\n" .
        '<!-- wp:column -->' . "\n" .
        '<div class="wp-block-column">' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/report-cruelty/">Report Cruelty</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/how-to-help/">How to Help</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/contact-us/">Contact Us</a></p>' . "\n" .
        '<p class="has-ast-global-color-4-color has-text-color has-link-color has-small-font-size"><a href="/donate/">Donate Now</a></p>' . "\n" .
        '</div><!-- /wp:column --></div>' . "\n" .
        '<!-- wp:columns -->';

    // Widget Block 113: Footer Contact Details
    $wb[113]['content'] = '<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n" .
        '<div class="wp-block-group">' . "\n" .
        '<p class="has-text-align-left has-ast-global-color-4-color has-text-color has-link-color has-small-font-size">📞 <a href="tel:+917905934763">+91 7905934763</a></p>' . "\n" .
        '<p class="has-text-align-left has-ast-global-color-4-color has-text-color has-link-color has-small-font-size">✉️ <a href="mailto:info@nawabitailsrescue.org">info@nawabitailsrescue.org</a></p>' . "\n" .
        '<p class="has-text-align-left has-ast-global-color-4-color has-text-color has-link-color has-small-font-size">📍 Nawabi Tails Rescue Foundation, Sandhu Farms Road, Makhdoompur Kaithi, Lucknow, UP 226301</p>' . "\n" .
        '</div><!-- /wp:group -->';

    update_option('widget_block', $wb);
    echo "Updated widget_block (footer nav, legal links & contact)\n";
}

// 6. Rank Math Local SEO Options
$rm_titles = get_option('rank-math-options-titles');
if (is_array($rm_titles)) {
    $rm_titles['knowledgegraph_type'] = 'company';
    $rm_titles['knowledgegraph_name'] = 'Nawabi Tails Rescue Foundation';
    $rm_titles['local_business_type'] = 'AnimalShelter';
    $rm_titles['phone'] = '+91 7905934763';
    $rm_titles['email'] = 'info@nawabitailsrescue.org';
    $rm_titles['url'] = 'https://nawabitailsrescue.org';
    $rm_titles['local_address'] = [
        'streetAddress' => 'Sandhu Farms Road, Makhdoompur Kaithi',
        'addressLocality' => 'Lucknow',
        'addressRegion' => 'Uttar Pradesh',
        'postalCode' => '226301',
        'addressCountry' => 'IN'
    ];
    update_option('rank-math-options-titles', $rm_titles);
    echo "Updated Rank Math Local SEO options\n";
}

echo "All final updates completed successfully!\n";
