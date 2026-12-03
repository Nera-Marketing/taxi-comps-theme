<?php
/**
 * Editor notice on pages built from a Text Page — Content row: their editor content is
 * intentionally empty and the text lives in the Page Components field.
 */

if (!defined('ABSPATH')) {
    exit;
}

function taxi_comps_text_page_notice_text(): string {
    global $post;
    if (!$post instanceof WP_Post || $post->post_type !== 'page' || !function_exists('get_field')) {
        return '';
    }
    $rows = get_field('page_components', $post->ID);
    if (!is_array($rows) || !in_array('NeraLegalBody', wp_list_pluck($rows, 'acf_fc_layout'), true)) {
        return '';
    }
    return __('This page’s text lives in Page Components (Text Page — Content) below. The editor content is intentionally empty: edit the text there.', 'taxi-comps');
}

add_action('edit_form_after_title', function (): void {
    $text = taxi_comps_text_page_notice_text();
    if ($text !== '') {
        echo '<div class="notice notice-info inline"><p>' . esc_html($text) . '</p></div>';
    }
});

add_action('enqueue_block_editor_assets', function (): void {
    $text = taxi_comps_text_page_notice_text();
    if ($text === '') {
        return;
    }
    wp_add_inline_script(
        'wp-edit-post',
        'wp.domReady(function () { wp.data.dispatch("core/notices").createNotice("info", ' . wp_json_encode($text) . ', { id: "taxi-comps-text-page", isDismissible: false }); });'
    );
});
