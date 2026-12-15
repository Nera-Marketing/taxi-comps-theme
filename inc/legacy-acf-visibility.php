<?php
/**
 * Hides legacy per-page ACF groups once the page is built from Page Components rows.
 * While page_components is empty the group stays, so the template's legacy layout remains editable.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('add_meta_boxes', 'taxi_comps_hide_legacy_acf_groups', 20); // after ACF adds its metaboxes (10)

function taxi_comps_hide_legacy_acf_groups(): void {
    global $post;
    if (!$post instanceof WP_Post || $post->post_type !== 'page' || !function_exists('get_field')) {
        return;
    }
    $rows = get_field('page_components', $post->ID);
    if (!is_array($rows) || empty($rows)) {
        return;
    }
    foreach (['group_homepage_content', 'group_about_us_page', 'group_how_it_works_page', 'group_contact_page','group_nera_listing_trust', 'group_entry_list_listing_page', 'group_winners_page', 'group_winners_dynamic_settings', 'group_closed_prizes_page'] as $key) {
        remove_meta_box('acf-' . $key, 'page', 'normal');
    }
}

// The Shop group also holds grid settings, so only its empty-state fields leave once the rows hold that copy.
foreach (['product_listing_empty_heading', 'product_listing_empty_description'] as $taxi_comps_field) {
    add_filter('acf/prepare_field/name=' . $taxi_comps_field, function ($field) {
        global $post;
        if ($post instanceof WP_Post && function_exists('get_field')) {
            $rows = get_field('page_components', $post->ID);
            if (is_array($rows) && !empty($rows)) {
                return false;
            }
        }
        return $field;
    });
}
