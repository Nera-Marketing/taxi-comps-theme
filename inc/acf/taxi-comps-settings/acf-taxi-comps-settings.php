<?php
/**
 * Taxi Comps sub-page under the parent's Theme Settings: draw schedule and company details.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group') || !function_exists('acf_add_options_sub_page')) {
        return;
    }

    acf_add_options_sub_page([
        'page_title'  => __('Taxi Comps Settings', 'taxi-comps'),
        'menu_title'  => __('Taxi Comps', 'taxi-comps'),
        'menu_slug'   => 'taxi-comps-settings',
        'parent_slug' => 'theme-settings',
    ]);

    $defaults = taxi_comps_setting_defaults();
    $location = [[['param' => 'options_page', 'operator' => '==', 'value' => 'taxi-comps-settings']]];
    $blank_hides = __('Leave blank to hide it.', 'taxi-comps');

    acf_add_local_field_group([
        'key'      => 'group_taxi_comps_draw_schedule',
        'title'    => __('Draw schedule', 'taxi-comps'),
        'fields'   => [
            [
                'key'           => 'field_tc_draw_day',
                'label'         => __('Draw day', 'taxi-comps'),
                'name'          => 'tc_draw_day',
                'type'          => 'text',
                'default_value' => $defaults['tc_draw_day'],
                'instructions'  => __('Fills {draw_day}, e.g. "Fridays".', 'taxi-comps') . ' ' . $blank_hides,
            ],
            [
                'key'           => 'field_tc_draw_time',
                'label'         => __('Draw time', 'taxi-comps'),
                'name'          => 'tc_draw_time',
                'type'          => 'text',
                'default_value' => $defaults['tc_draw_time'],
                'instructions'  => __('Fills {draw_time}, e.g. "9pm".', 'taxi-comps') . ' ' . $blank_hides,
            ],
            [
                'key'           => 'field_tc_draw_channel',
                'label'         => __('Live draw channel', 'taxi-comps'),
                'name'          => 'tc_draw_channel',
                'type'          => 'text',
                'default_value' => $defaults['tc_draw_channel'],
                'instructions'  => __('Fills {draw_channel}.', 'taxi-comps') . ' ' . $blank_hides,
            ],
            [
                'key'           => 'field_tc_entry_list_hours',
                'label'         => __('Entry list hours before the draw', 'taxi-comps'),
                'name'          => 'tc_entry_list_hours',
                'type'          => 'number',
                'min'           => 0,
                'step'          => 1,
                'default_value' => $defaults['tc_entry_list_hours'],
                'instructions'  => __('Fills {entry_list_hours}; {entry_list_time} is the draw time minus these hours.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_closing_soon_hours',
                'label'         => __('"Closing soon" hours before close', 'taxi-comps'),
                'name'          => 'tc_closing_soon_hours',
                'type'          => 'number',
                'min'           => 0,
                'step'          => 1,
                'default_value' => $defaults['tc_closing_soon_hours'],
            ],
        ],
        'location' => $location,
        'menu_order' => 0,
    ]);

    acf_add_local_field_group([
        'key'      => 'group_taxi_comps_company',
        'title'    => __('Company', 'taxi-comps'),
        'fields'   => [
            [
                'key'           => 'field_tc_company_number',
                'label'         => __('Company number', 'taxi-comps'),
                'name'          => 'tc_company_number',
                'type'          => 'text',
                'default_value' => $defaults['tc_company_number'],
                'instructions'  => __('Fills {company_number}. Business name and address come from Legal Placeholders.', 'taxi-comps') . ' ' . $blank_hides,
            ],
        ],
        'location' => $location,
        'menu_order' => 1,
    ]);
});
