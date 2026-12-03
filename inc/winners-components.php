<?php
/**
 * Winners pages built from Page Components rows. The parent grids and helpers read the legacy page
 * fields by name and page ID (the homepage Winners section and the dynamic grid's Load More request too),
 * so those reads are answered from the page's row while it has one.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** The first row of a layout on a page, or null when the page has none. */
function taxi_comps_winners_row($post_id, string $layout): ?array {
    if (!is_numeric($post_id) || (int) $post_id <= 0 || !function_exists('get_field')) {
        return null;
    }
    foreach ((array) get_field('page_components', (int) $post_id) as $row) {
        if (is_array($row) && ($row['acf_fc_layout'] ?? '') === $layout) {
            return $row;
        }
    }
    return null;
}

/** Set while a bridge reads the rows: formatting the roster's category select reads win_categories again. */
function taxi_comps_winners_bridge_busy(?bool $busy = null): bool {
    static $state = false;
    if ($busy !== null) {
        $state = $busy;
    }
    return $state;
}

// The Winners Page saves every legacy field, so ACF finds each by reference and formats it: the row value replaces the formatted one.
foreach ([
    'field_winners_list'              => 'winners',
    'field_winners_per_page'          => 'per_page',
    'field_win_categories'            => 'categories',
    'field_winners_show_filters'      => 'show_filters',
    'field_winners_show_quotes'       => 'show_quotes',
    'field_winners_empty_heading'     => 'empty_title',
    'field_winners_empty_description' => 'empty_text',
] as $taxi_comps_key => $taxi_comps_sub) {
    add_filter('acf/format_value/key=' . $taxi_comps_key, function ($value, $post_id) use ($taxi_comps_sub) {
        if (taxi_comps_winners_bridge_busy()) {
            return $value;
        }
        taxi_comps_winners_bridge_busy(true);
        $row = taxi_comps_winners_row($post_id, 'NeraWinnersListManual');
        taxi_comps_winners_bridge_busy(false);
        return $row === null ? $value : ($row[$taxi_comps_sub] ?? null);
    }, 20, 2);
}

// The dynamic and closed-prizes pages have no legacy meta, so get_field() finds no field to format; load_value still runs by name.
foreach ([
    'winners_dynamic_show_types'        => ['NeraWinnersListDynamic', 'show_types'],
    'winners_dynamic_empty_heading'     => ['NeraWinnersListDynamic', 'empty_title'],
    'winners_dynamic_empty_description' => ['NeraWinnersListDynamic', 'empty_text'],
    'closed_prizes_empty_heading'       => ['NeraClosedPrizesList', 'empty_title'],
    'closed_prizes_empty_description'   => ['NeraClosedPrizesList', 'empty_text'],
] as $taxi_comps_name => [$taxi_comps_layout, $taxi_comps_sub]) {
    add_filter('acf/load_value/name=' . $taxi_comps_name, function ($value, $post_id) use ($taxi_comps_layout, $taxi_comps_sub) {
        $row = taxi_comps_winners_row($post_id, $taxi_comps_layout);
        $own = $row[$taxi_comps_sub] ?? null;
        return ($own === null || $own === '' || $own === []) ? $value : $own;
    }, 20, 2);
}

add_filter('acf/load_field/key=field_nera_winners_manual_winner_category', function ($field) {
    if (function_exists('nera_get_win_categories')) {
        $field['choices'] = nera_get_win_categories();
    }
    return $field;
});
