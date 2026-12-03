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
    foreach (['group_contact_page'] as $key) {
        remove_meta_box('acf-' . $key, 'page', 'normal');
    }
}
