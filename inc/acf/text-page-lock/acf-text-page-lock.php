<?php
/**
 * Coming soon lock switch on Text Page pages (see inc/text-page-lock.php).
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key'      => 'group_tc_text_page_lock',
        'title'    => __('Coming soon lock', 'taxi-comps'),
        'fields'   => [
            [
                'key'           => 'field_tc_page_locked',
                'label'         => __('Lock this page', 'taxi-comps'),
                'name'          => 'tc_page_locked',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 0,
                'instructions'  => __('Visitors see the page title and the message below instead of the text. Editors who are logged in still see the text.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_page_locked_message',
                'label'         => __('Message', 'taxi-comps'),
                'name'          => 'tc_page_locked_message',
                'type'          => 'text',
                'default_value' => 'Coming soon',
                'placeholder'   => 'Coming soon',
                'instructions'  => __('Shown instead of the text. Left blank, it reads “Coming soon”.', 'taxi-comps'),
            ],
        ],
        'location' => [[['param' => 'page_template', 'operator' => '==', 'value' => 'page-templates/text-page-template.php']]],
        'position' => 'side',
    ]);
});
