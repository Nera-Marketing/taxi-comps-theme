<?php
/**
 * Footer brand text, on the parent's Footer Settings options page.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key'        => 'group_taxi_comps_footer_brand',
        'title'      => __('Footer Brand', 'taxi-comps'),
        'fields'     => [
            [
                'key'          => 'field_taxi_comps_footer_brand_text',
                'label'        => __('Brand text', 'taxi-comps'),
                'name'         => 'taxi_comps_footer_brand_text',
                'type'         => 'textarea',
                'new_lines'    => '',
                'rows'         => 3,
                'instructions' => __('Shown under the footer logo. {website_name}, {business_name} and {business_address} come from the Legal placeholders, {company_number} from Taxi Comps Settings.', 'taxi-comps'),
            ],
        ],
        'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'acf-options-footer']]],
        'menu_order' => -1,
    ]);
});
