<?php
namespace Nera\Components\TcBannerCarousel;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    $text = fn(string $name, string $label, string $default, string $instructions = '') => [
        'key'           => 'field_' . $name,
        'label'         => $label,
        'name'          => $name,
        'type'          => 'text',
        'default_value' => $default,
        'placeholder'   => $default,
        'instructions'  => $instructions,
    ];

    return [
        'key'        => 'layout_TcBannerCarousel',
        'name'       => 'TcBannerCarousel',
        'label'      => __('Banner carousel (Taxi Comps)', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_tc_banner_products',
                'label'         => __('Competitions', 'taxi-comps'),
                'name'          => 'tc_banner_products',
                'type'          => 'relationship',
                'post_type'     => ['product'],
                'filters'       => ['search'],
                'elements'      => ['featured_image'],
                'return_format' => 'id',
                'instructions'  => __('Shown in this order. Leave empty to show featured live competitions first, then the next to close.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_banner_count',
                'label'         => __('Number of slides (when automatic)', 'taxi-comps'),
                'name'          => 'tc_banner_count',
                'type'          => 'number',
                'default_value' => 3,
                'min'           => 1,
                'max'           => 8,
            ],
            [
                'key'           => 'field_tc_banner_seconds',
                'label'         => __('Seconds per slide', 'taxi-comps'),
                'name'          => 'tc_banner_seconds',
                'type'          => 'number',
                'default_value' => 6,
                'min'           => 0,
                'max'           => 30,
                'instructions'  => __('0 keeps the first slide still. Visitors who prefer reduced motion never see it move by itself.', 'taxi-comps'),
            ],
            $text('tc_banner_clock_label', __('Clock label', 'taxi-comps'), 'Closes in'),
            $text('tc_clock_days', __('Days label', 'taxi-comps'), 'Days'),
            $text('tc_clock_hours', __('Hours label', 'taxi-comps'), 'Hrs'),
            $text('tc_clock_mins', __('Minutes label', 'taxi-comps'), 'Mins'),
            $text('tc_clock_secs', __('Seconds label', 'taxi-comps'), 'Secs'),
            $text(
                'tc_banner_line_default',
                __('Default line', 'taxi-comps'),
                '{max} tickets | {price} each | {cash_alternative} cash alternative',
                __('Used when a competition has no banner line of its own. Placeholders such as {max}, {price} and {cash_alternative} are filled per competition.', 'taxi-comps')
            ),
            $text('tc_banner_enter_text', __('Button text', 'taxi-comps'), 'Enter now'),
            $text('tc_banner_post_text', __('Postal link text', 'taxi-comps'), 'Or enter free by post'),
        ],
    ];
}
