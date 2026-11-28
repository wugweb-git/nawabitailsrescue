<?php
// Load WordPress
if (!defined('ABSPATH')) {
    require_once '/home/u544169507/domains/nawabitailsrescue.org/public_html/wp-load.php';
}

echo "Saving extracted social and maps URLs to NTR Settings...\n";

// 1. Save options via update_option and ACF/SCF update_field if available
$social_data = [
    'instagram_url'   => 'https://www.instagram.com/nawabitailsrescue/',
    'facebook_url'    => 'https://www.facebook.com/nawabitailsrescue/',
    'twitter_url'     => '',
    'google_maps_url' => 'https://maps.google.com/?q=Nawabi+Tails+Rescue+Foundation,+Sandhu+Farms+Road,+Makhdoompur+Kaithi,+Lucknow,+Uttar+Pradesh+226301',
    'whatsapp_number' => '917905934763',
    'display_phone'   => '+91 7905934763',
    'email'           => 'info@nawabitailsrescue.org',
    'shelter_address' => 'Nawabi Tails Rescue Foundation, Sandhu Farms Road, Makhdoompur Kaithi, Lucknow, Uttar Pradesh 226301',
    'opd_timings'     => 'Mon - Sat: 10:00 AM - 4:00 PM'
];

foreach ($social_data as $field_name => $val) {
    // Save in WordPress options table under options_{field_name} (SCF standard)
    update_option('options_' . $field_name, $val);
    
    // Also save under {field_name} directly for fallback compatibility
    update_option($field_name, $val);
    
    // If update_field exists (SCF/ACF)
    if (function_exists('update_field')) {
        update_field($field_name, $val, 'option');
    }
    echo "Saved NTR Setting: $field_name => $val\n";
}

// 2. Update Astra social icons with these official URLs
$astra_settings = get_option('astra-settings');
if (is_array($astra_settings)) {
    // Header social icons
    if (isset($astra_settings['header-social-icons-1']['items']) && is_array($astra_settings['header-social-icons-1']['items'])) {
        foreach ($astra_settings['header-social-icons-1']['items'] as &$item) {
            if ($item['id'] === 'facebook') {
                $item['url'] = 'https://www.facebook.com/nawabitailsrescue/';
            } elseif ($item['id'] === 'instagram') {
                $item['url'] = 'https://www.instagram.com/nawabitailsrescue/';
            } elseif ($item['id'] === 'whatsapp') {
                $item['url'] = 'https://wa.me/917905934763';
            }
        }
        unset($item);
    }

    // Footer social icons
    if (isset($astra_settings['footer-social-icons-1']['items']) && is_array($astra_settings['footer-social-icons-1']['items'])) {
        foreach ($astra_settings['footer-social-icons-1']['items'] as &$item) {
            if ($item['id'] === 'facebook') {
                $item['url'] = 'https://www.facebook.com/nawabitailsrescue/';
            } elseif ($item['id'] === 'instagram') {
                $item['url'] = 'https://www.instagram.com/nawabitailsrescue/';
            }
        }
        unset($item);
    }

    update_option('astra-settings', $astra_settings);
    echo "Updated Astra header and footer social icon URLs.\n";
}

echo "All social and map URLs successfully saved!\n";
