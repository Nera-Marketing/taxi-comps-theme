<?php
if (!defined('ABSPATH')) {
    exit;
}

define('TAXI_COMPS_VERSION', '1.0.4');

// *-cli.php files are WP-CLI entry points that exit outside the CLI: including one would stop the page load.
foreach (['/inc/*.php', '/inc/*/*.php', '/inc/acf/*/acf-*.php'] as $taxi_comps_glob) {
    $taxi_comps_files = glob(get_stylesheet_directory() . $taxi_comps_glob) ?: [];
    sort($taxi_comps_files);
    foreach ($taxi_comps_files as $taxi_comps_file) {
        if (substr($taxi_comps_file, -8) === '-cli.php') {
            continue;
        }
        require_once $taxi_comps_file;
    }
}
unset($taxi_comps_glob, $taxi_comps_files, $taxi_comps_file);

add_action('wp_enqueue_scripts', function () {
    if (!is_admin_bar_showing()) {
        return;
    }
    $path = get_stylesheet_directory() . '/assets/js/adminbar-scroll.js';
    if (is_readable($path)) {
        wp_enqueue_script(
            'taxi-comps-adminbar-scroll',
            get_stylesheet_directory_uri() . '/assets/js/adminbar-scroll.js',
            [],
            (string) filemtime($path),
            true
        );
    }
});

// The listing's selected filter tags take the brand colour; unmapped slugs fall back to the parent's blue.
function taxi_comps_filter_tag_colors(): array {
    $slugs = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => false, 'fields' => 'slugs']);
    return is_array($slugs) ? array_fill_keys($slugs, 'var(--color-primary)') : [];
}

function taxi_comps_category_colors(): array {
    return [];
}
add_filter('nera_competition_card_category_colors', 'taxi_comps_category_colors');
add_filter('nera_advanced_filter_category_colors', 'taxi_comps_filter_tag_colors');
add_filter('nera_competition_card_fallback_accent', fn() => '#000000');

function taxi_comps_get_parent_vite_css_handle(): ?string {
    global $wp_styles;
    if (!$wp_styles instanceof WP_Styles) {
        return null;
    }
    $max = -1;
    foreach (array_keys($wp_styles->registered) as $handle) {
        if (preg_match('/^nera-vite-css-(\d+)$/', $handle, $m)) {
            $max = max($max, (int) $m[1]);
        }
    }
    return $max >= 0 ? 'nera-vite-css-' . $max : null;
}

function taxi_comps_parent_style_deps(): array {
    $handle = taxi_comps_get_parent_vite_css_handle();
    return [$handle ?? 'nera-style'];
}

add_action('wp_enqueue_scripts', function () {
    $brand_path = get_stylesheet_directory() . '/child-brand.css';
    if (is_readable($brand_path)) {
        wp_enqueue_style(
            'taxi-comps-brand',
            get_stylesheet_directory_uri() . '/child-brand.css',
            taxi_comps_parent_style_deps(),
            (string) filemtime($brand_path)
        );
    }

    $manifest_path = get_stylesheet_directory() . '/frontend/dist/.vite/manifest.json';
    if (!is_readable($manifest_path)) {
        return;
    }
    $manifest = json_decode(file_get_contents($manifest_path), true);
    if (empty($manifest['src/main.js'])) {
        return;
    }
    $entry   = $manifest['src/main.js'];
    $base_uri = get_stylesheet_directory_uri() . '/frontend/dist/';
    $deps    = taxi_comps_parent_style_deps();

    if (!empty($entry['css'])) {
        foreach ($entry['css'] as $i => $chunk) {
            wp_enqueue_style(
                'taxi-comps-vite-css-' . $i,
                $base_uri . $chunk,
                $deps,
                null
            );
            $deps = ['taxi-comps-vite-css-' . $i];
        }
    }

    if (!empty($entry['file'])) {
        wp_enqueue_script(
            'taxi-comps-vite-js',
            $base_uri . $entry['file'],
            [],
            null,
            true
        );
    }
}, 100);

// Ticket bundle tiers on the product page: tier price, struck-through normal price, reached bundle box.
// Depends on the parent's tier script, so it only loads where the parent enqueued it (lottery product with bundles).
add_action('wp_enqueue_scripts', function () {
    if (!wp_script_is('nera-lty-bundle-tier-pricing', 'enqueued')) {
        return;
    }
    $path = get_stylesheet_directory() . '/assets/js/ticket-tier-display.js';
    if (!is_readable($path)) {
        return;
    }
    wp_enqueue_script(
        'taxi-comps-ticket-tier-display',
        get_stylesheet_directory_uri() . '/assets/js/ticket-tier-display.js',
        ['nera-lty-bundle-tier-pricing'],
        (string) filemtime($path),
        true
    );
}, 30);
