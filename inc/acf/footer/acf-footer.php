<?php
/**
 * Footer brand and contact fields, on the parent's Footer Settings options page.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    $social = function (string $network, string $label, string $example): array {
        return [
            'key'         => 'field_taxi_comps_footer_' . $network,
            'label'       => $label,
            'name'        => 'taxi_comps_footer_' . $network,
            'type'        => 'url',
            'placeholder' => 'e.g. ' . $example,
            'instructions' => __('The icon shows only when a URL is set.', 'taxi-comps'),
        ];
    };

    acf_add_local_field_group([
        'key'        => 'group_taxi_comps_footer_brand',
        'title'      => __('Footer Brand & Contact', 'taxi-comps'),
        'fields'     => [
            [
                'key'          => 'field_taxi_comps_footer_brand_text',
                'label'        => __('Brand text', 'taxi-comps'),
                'name'         => 'taxi_comps_footer_brand_text',
                'type'         => 'textarea',
                'new_lines'    => 'wpautop',
                'rows'         => 3,
                'instructions' => __('Shown under the logo (Appearance > Customize > Site Identity). While no brand text or social URL is set, the footer keeps its first widget area.', 'taxi-comps'),
            ],
            $social('facebook', __('Facebook URL', 'taxi-comps'), 'https://facebook.com/yourpage'),
            $social('instagram', __('Instagram URL', 'taxi-comps'), 'https://instagram.com/yourpage'),
            $social('twitter', __('X (Twitter) URL', 'taxi-comps'), 'https://x.com/yourpage'),
            $social('youtube', __('YouTube URL', 'taxi-comps'), 'https://youtube.com/@yourchannel'),
            [
                'key'         => 'field_taxi_comps_footer_contact_heading',
                'label'       => __('Contact heading', 'taxi-comps'),
                'name'        => 'taxi_comps_footer_contact_heading',
                'type'        => 'text',
                'placeholder' => 'e.g. Contact Us',
                'instructions' => __('Defaults to "Contact Us".', 'taxi-comps'),
            ],
            [
                'key'         => 'field_taxi_comps_footer_contact_phone',
                'label'       => __('Contact phone', 'taxi-comps'),
                'name'        => 'taxi_comps_footer_contact_phone',
                'type'        => 'text',
                'placeholder' => 'e.g. 01234 567890',
            ],
            [
                'key'         => 'field_taxi_comps_footer_contact_email',
                'label'       => __('Contact email', 'taxi-comps'),
                'name'        => 'taxi_comps_footer_contact_email',
                'type'        => 'email',
                'placeholder' => 'e.g. hello@example.com',
                'instructions' => __('The contact block shows only when a phone or an email is set.', 'taxi-comps'),
            ],
        ],
        'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'acf-options-footer']]],
        'menu_order' => -1,
    ]);
});
