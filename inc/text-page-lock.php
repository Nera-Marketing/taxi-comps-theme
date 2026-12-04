<?php
/**
 * Coming soon lock for Text Page pages: while an editor has it on, visitors who can't edit the page
 * see its title and a message instead of the stored text, on the page and wherever the theme or
 * core prints the text (search results, embeds, the public REST response). The text stays stored.
 */

if (!defined('ABSPATH')) {
    exit;
}

function taxi_comps_page_locked(int $id): bool {
    return $id > 0
        && get_post_meta($id, '_wp_page_template', true) === 'page-templates/text-page-template.php'
        && (string) get_post_meta($id, 'tc_page_locked', true) === '1';
}

/** Locked and the current viewer can't edit the page, so the text must not be printed. */
function taxi_comps_page_lock_hides(int $id): bool {
    return taxi_comps_page_locked($id) && !current_user_can('edit_post', $id);
}

function taxi_comps_page_lock_message(int $id): string {
    $message = trim((string) get_post_meta($id, 'tc_page_locked_message', true));
    return $message !== '' ? $message : __('Coming soon', 'taxi-comps');
}

/** The line editors see above the text of a locked page. */
function taxi_comps_page_lock_note(int $id): string {
    /* translators: %s: the message visitors see */
    return sprintf(__('Locked: visitors see “%s” instead of this text.', 'taxi-comps'), taxi_comps_page_lock_message($id));
}

add_filter('the_content', function ($content) {
    $id = (int) get_the_ID();
    return taxi_comps_page_lock_hides($id) ? '<p>' . esc_html(taxi_comps_page_lock_message($id)) . '</p>' : $content;
}, 999);

add_filter('get_the_excerpt', function ($excerpt, $post = null) {
    $id = $post instanceof WP_Post ? $post->ID : (int) get_the_ID();
    return taxi_comps_page_lock_hides($id) ? taxi_comps_page_lock_message($id) : $excerpt;
}, 999, 2);

add_filter('rest_prepare_page', function ($response, $post) {
    if (!$post instanceof WP_Post || !taxi_comps_page_lock_hides($post->ID)) {
        return $response;
    }
    $data = $response->get_data();
    foreach (['content', 'excerpt'] as $key) {
        if (isset($data[$key]) && is_array($data[$key])) {
            $data[$key]['rendered'] = '';
            unset($data[$key]['raw']);
        }
    }
    $response->set_data($data);
    return $response;
}, 10, 2);
