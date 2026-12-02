<?php
if (!defined('ABSPATH')) {
    exit;
}

define('TAXI_COMPS_VERSION', '1.0.0');

function taxi_comps_category_colors(): array {
    return [];
}
add_filter('nera_competition_card_category_colors', 'taxi_comps_category_colors');
add_filter('nera_advanced_filter_category_colors', 'taxi_comps_category_colors');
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
