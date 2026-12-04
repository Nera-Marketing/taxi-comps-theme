<?php
/**
 * Listing pages built from Page Components rows: the parent grids still read their empty-state copy
 * from the legacy fields, so those reads are answered from the rows while the page has them.
 * Both bridges also run on admin-ajax, where the Shop grid is re-rendered after a filter change.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * A sub-field of the first row of a layout on a page, or null when the page has no such row.
 */
function taxi_comps_listing_row_value(int $page_id, string $layout, string $key): ?string {
    if ($page_id <= 0 || !function_exists('get_field')) {
        return null;
    }
    foreach ((array) get_field('page_components', $page_id) as $row) {
        if (is_array($row) && ($row['acf_fc_layout'] ?? '') === $layout) {
            return trim((string) ($row[$key] ?? ''));
        }
    }
    return null;
}

/** Pausing lets code that copies the legacy fields read their stored values instead of the rows. */
function taxi_comps_listing_bridge_pause(?bool $paused = null): bool {
    static $state = false;
    if ($paused !== null) {
        $state = $paused;
    }
    return $state;
}

function taxi_comps_listing_bridge_active(): bool {
    return !taxi_comps_listing_bridge_pause() && (!is_admin() || wp_doing_ajax());
}

// The Shop grid reads raw post meta (metadata_exists + get_post_meta), which ACF value filters never see.
// The key is checked before anything else, so reading the rows inside the filter cannot recurse into it.
add_filter('get_post_metadata', function ($value, $object_id, $meta_key) {
    $map = ['product_listing_empty_heading' => 'empty_title', 'product_listing_empty_description' => 'empty_text'];
    if (!isset($map[$meta_key]) || !function_exists('wc_get_page_id') || (int) $object_id !== (int) wc_get_page_id('shop')
        || !taxi_comps_listing_bridge_active()) {
        return $value;
    }
    $row = taxi_comps_listing_row_value((int) $object_id, 'NeraCompetitionsList', $map[$meta_key]);
    // An array answers both the single read and metadata_exists(), so an empty row value hides the line as a saved empty field does.
    return $row === null ? $value : [$row];
}, 10, 3);

// The entry-list grid asks with the queried ID, which is 0 or a product on the archive, so the rows always come from the entry-list page.
foreach (['entry_list_empty_heading' => 'empty_title', 'entry_list_empty_description' => 'empty_text'] as $taxi_comps_field => $taxi_comps_key) {
    add_filter('acf/load_value/name=' . $taxi_comps_field, function ($value) use ($taxi_comps_key) {
        if (!function_exists('wc_get_page_id') || !taxi_comps_listing_bridge_active()) {
            return $value;
        }
        $row = taxi_comps_listing_row_value((int) wc_get_page_id('lty_lottery_entry_list'), 'NeraEntryList', $taxi_comps_key);
        return $row === null ? $value : $row;
    });
}
