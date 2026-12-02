<?php
/**
 * Per-competition fields used by the cards, the banner and the competition page.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    $placeholders = __('Placeholders such as {price}, {left}, {end_short} or {draw_number} are filled in.', 'taxi-comps');

    acf_add_local_field_group([
        'key'      => 'group_taxi_comps_product',
        'title'    => __('Taxi Comps', 'taxi-comps'),
        'fields'   => [
            [
                'key'          => 'field_tc_draw_number',
                'label'        => __('Draw number', 'taxi-comps'),
                'name'         => 'tc_draw_number',
                'type'         => 'text',
                'placeholder'  => 'e.g. 013',
                'instructions' => __('Fills {draw_number}.', 'taxi-comps'),
            ],
            [
                'key'          => 'field_tc_card_line',
                'label'        => __('Card line', 'taxi-comps'),
                'name'         => 'tc_card_line',
                'type'         => 'text',
                'instructions' => __('Short line on the competition card.', 'taxi-comps') . ' ' . $placeholders,
            ],
            [
                'key'          => 'field_tc_banner_line',
                'label'        => __('Banner line', 'taxi-comps'),
                'name'         => 'tc_banner_line',
                'type'         => 'text',
                'instructions' => __('Line under the title in the homepage banner.', 'taxi-comps') . ' ' . $placeholders,
            ],
            [
                'key'          => 'field_tc_cash_alternative',
                'label'        => __('Cash alternative', 'taxi-comps'),
                'name'         => 'tc_cash_alternative',
                'type'         => 'text',
                'placeholder'  => 'e.g. £95,000',
                'instructions' => __('Fills {cash_alternative}.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_banner_image',
                'label'         => __('Banner image', 'taxi-comps'),
                'name'          => 'tc_banner_image',
                'type'          => 'image',
                'return_format' => 'id',
                'preview_size'  => 'medium',
                'instructions'  => __('Homepage banner image; the product image is used when empty.', 'taxi-comps'),
            ],
        ],
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'product']]],
        'position' => 'side',
    ]);
});
