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
        'key'      => 'group_taxi_comps_footer_logo',
        'title'    => __('Footer', 'taxi-comps'),
        'fields'   => [
            [
                'key'           => 'field_tc_footer_logo',
                'label'         => __('Footer logo', 'taxi-comps'),
                'name'          => 'tc_footer_logo',
                'type'          => 'image',
                'return_format' => 'id',
                'preview_size'  => 'medium',
                'instructions'  => __('Leave empty to use the Customizer footer logo, or the theme logo when that is empty too.', 'taxi-comps'),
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

    acf_add_local_field_group([
        'key'      => 'group_taxi_comps_tickets',
        'title'    => __('Tickets', 'taxi-comps'),
        'fields'   => [
            [
                'key'          => 'field_tc_default_quantity',
                'label'        => __('Default ticket quantity', 'taxi-comps'),
                'name'         => 'tc_default_quantity',
                'type'         => 'number',
                'min'          => 1,
                'step'         => 1,
                'instructions' => __('Where every ticket slider opens. A competition\'s own "Preset(Default) Quantity" (Giveaway tab) wins: clear it there to use this number. Leave both blank to open on 1.', 'taxi-comps'),
            ],
        ],
        'location' => $location,
        'menu_order' => 1,
    ]);

    acf_add_local_field_group([
        'key'          => 'group_taxi_comps_cards',
        'title'        => __('Cards', 'taxi-comps'),
        'fields'       => [
            [
                'key'     => 'field_tc_cards_help',
                'label'   => __('Competition card wording', 'taxi-comps'),
                'name'    => '',
                'type'    => 'message',
                'message' => __('Placeholders such as {time}, {per_person}, {sold}, {max}, {draw_number}, {iw_left} and {iw_total} are filled in per competition. A sentence holding {draw_number} is left out when the competition has no draw number.', 'taxi-comps') . ' ' . $blank_hides,
            ],
            [
                'key'           => 'field_tc_badge_live',
                'label'         => __('Badge: open', 'taxi-comps'),
                'name'          => 'tc_badge_live',
                'type'          => 'text',
                'default_value' => $defaults['tc_badge_live'],
            ],
            [
                'key'           => 'field_tc_badge_closing',
                'label'         => __('Badge: closing soon', 'taxi-comps'),
                'name'          => 'tc_badge_closing',
                'type'          => 'text',
                'default_value' => $defaults['tc_badge_closing'],
            ],
            [
                'key'           => 'field_tc_badge_instant',
                'label'         => __('Badge: instant wins', 'taxi-comps'),
                'name'          => 'tc_badge_instant',
                'type'          => 'text',
                'default_value' => $defaults['tc_badge_instant'],
            ],
            [
                'key'           => 'field_tc_badge_sold_out',
                'label'         => __('Badge: sold out', 'taxi-comps'),
                'name'          => 'tc_badge_sold_out',
                'type'          => 'text',
                'default_value' => $defaults['tc_badge_sold_out'],
            ],
            [
                'key'           => 'field_tc_badge_drawn',
                'label'         => __('Badge: drawn', 'taxi-comps'),
                'name'          => 'tc_badge_drawn',
                'type'          => 'text',
                'default_value' => $defaults['tc_badge_drawn'],
            ],
            [
                'key'           => 'field_tc_badge_unmet',
                'label'         => __('Badge: minimum not met', 'taxi-comps'),
                'name'          => 'tc_badge_unmet',
                'type'          => 'text',
                'default_value' => $defaults['tc_badge_unmet'],
            ],
            [
                'key'           => 'field_tc_card_price_note',
                'label'         => __('Price note', 'taxi-comps'),
                'name'          => 'tc_card_price_note',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_price_note'],
            ],
            [
                'key'           => 'field_tc_card_price_note_no_limit',
                'label'         => __('Price note without a per-person limit', 'taxi-comps'),
                'name'          => 'tc_card_price_note_no_limit',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_price_note_no_limit'],
            ],
            [
                'key'           => 'field_tc_card_closed_note',
                'label'         => __('Price note when closed', 'taxi-comps'),
                'name'          => 'tc_card_closed_note',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_closed_note'],
            ],
            [
                'key'           => 'field_tc_card_enter',
                'label'         => __('Button', 'taxi-comps'),
                'name'          => 'tc_card_enter',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_enter'],
            ],
            [
                'key'           => 'field_tc_card_entry_list',
                'label'         => __('Button when closed', 'taxi-comps'),
                'name'          => 'tc_card_entry_list',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_entry_list'],
            ],
            [
                'key'           => 'field_tc_card_instant_line',
                'label'         => __('Instant wins line', 'taxi-comps'),
                'name'          => 'tc_card_instant_line',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_instant_line'],
            ],
            [
                'key'           => 'field_tc_card_tonight',
                'label'         => __('Close date today', 'taxi-comps'),
                'name'          => 'tc_card_tonight',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_tonight'],
            ],
            [
                'key'           => 'field_tc_card_sold_out_line',
                'label'         => __('Sold out line', 'taxi-comps'),
                'name'          => 'tc_card_sold_out_line',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_sold_out_line'],
            ],
            [
                'key'           => 'field_tc_card_drawn_line',
                'label'         => __('Drawn line', 'taxi-comps'),
                'name'          => 'tc_card_drawn_line',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_drawn_line'],
            ],
            [
                'key'           => 'field_tc_card_unmet_line',
                'label'         => __('Minimum not met line', 'taxi-comps'),
                'name'          => 'tc_card_unmet_line',
                'type'          => 'text',
                'default_value' => $defaults['tc_card_unmet_line'],
            ],
            [
                'key'           => 'field_tc_progress_label',
                'label'         => __('Progress bar label (screen readers)', 'taxi-comps'),
                'name'          => 'tc_progress_label',
                'type'          => 'text',
                'default_value' => $defaults['tc_progress_label'],
            ],
            [
                'key'           => 'field_tc_progress_label_pct',
                'label'         => __('Progress bar label when counts are hidden (screen readers)', 'taxi-comps'),
                'name'          => 'tc_progress_label_pct',
                'type'          => 'text',
                'default_value' => $defaults['tc_progress_label_pct'],
            ],
        ],
        'location'   => $location,
        'menu_order' => 2,
    ]);

    acf_add_local_field_group([
        'key'        => 'group_taxi_comps_testing',
        'title'      => __('Testing', 'taxi-comps'),
        'fields'     => [
            [
                'key'           => 'field_tc_show_drafts',
                'label'         => __('Show draft competitions on the homepage', 'taxi-comps'),
                'name'          => 'tc_show_drafts',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 0,
                'instructions'  => __('For testing only. Must be off on the live site.', 'taxi-comps'),
            ],
        ],
        'location'   => $location,
        'menu_order' => 3,
    ]);
});
