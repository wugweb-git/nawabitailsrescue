<?php
global $wpdb;

echo "=== SCANNING WP_OPTIONS ===\n";
$opts = $wpdb->get_results("SELECT option_name, option_value FROM {$wpdb->options} WHERE option_value LIKE '%instagram.com%' OR option_value LIKE '%facebook.com%' OR option_value LIKE '%twitter.com%' OR option_value LIKE '%x.com%' OR option_value LIKE '%maps.google%' OR option_value LIKE '%goo.gl%'");
foreach ($opts as $o) {
    preg_match_all("#https?://[^\s\"'<>]+#", $o->option_value, $m);
    foreach ($m[0] as $u) {
        if (preg_match('#(instagram\.com|facebook\.com|twitter\.com|x\.com|maps\.google|goo\.gl)#i', $u)) {
            echo "Option [{$o->option_name}]: $u\n";
        }
    }
}

echo "\n=== SCANNING WP_POSTS ===\n";
$posts = $wpdb->get_results("SELECT ID, post_title, post_name, post_type, post_content FROM {$wpdb->posts} WHERE post_status = 'publish' AND (post_content LIKE '%instagram.com%' OR post_content LIKE '%facebook.com%' OR post_content LIKE '%twitter.com%' OR post_content LIKE '%x.com%' OR post_content LIKE '%maps.google%' OR post_content LIKE '%goo.gl%')");
foreach ($posts as $p) {
    preg_match_all("#https?://[^\s\"'<>]+#", $p->post_content, $m);
    foreach ($m[0] as $u) {
        if (preg_match('#(instagram\.com|facebook\.com|twitter\.com|x\.com|maps\.google|goo\.gl)#i', $u)) {
            echo "Post [{$p->ID} - {$p->post_title} ({$p->post_name})]: $u\n";
        }
    }
}

echo "\n=== SCANNING ASTRA SETTINGS SOCIAL ICONS ===\n";
$astra = get_option('astra-settings');
if (is_array($astra)) {
    foreach ($astra as $k => $v) {
        if (strpos($k, 'social') !== false) {
            echo "Astra setting [{$k}]: " . print_r($v, true) . "\n";
        }
    }
}

echo "\n=== SCANNING ACTIVE/INACTIVE INSTAGRAM PLUGINS / OPTIONS ===\n";
$plugins = get_option('active_plugins');
echo "Active plugins: " . implode(', ', $plugins) . "\n";
