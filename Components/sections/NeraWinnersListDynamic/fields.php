<?php
namespace Nera\Components\NeraWinnersListDynamic;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraWinnersListDynamic',
        'name'       => 'NeraWinnersListDynamic',
        'label'      => __('Winner Listing (dynamic)', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'       => 'field_nera_winners_dynamic_tab_display',
                'label'     => __('Display', 'taxi-comps'),
                'type'      => 'tab',
                'placement' => 'top',
            ],
            [
                'key'           => 'field_nera_winners_dynamic_show_types',
                'label'         => __('Winner types to show', 'taxi-comps'),
                'name'          => 'show_types',
                'type'          => 'checkbox',
                'instructions'  => __('Choose which winner types appear on this page. Untick a type to hide its cards, count and filter tab. With one type ticked, the filter tabs are hidden.', 'taxi-comps'),
                'choices'       => [
                    'main'    => __('Live draw winners', 'taxi-comps'),
                    'instant' => __('Instant Win winners', 'taxi-comps'),
                ],
                'default_value' => ['main', 'instant'],
                'allow_custom'  => 0,
                'layout'        => 'vertical',
                'return_format' => 'value',
            ],
            [
                'key'       => 'field_nera_winners_dynamic_tab_message',
                'label'     => __('Message', 'taxi-comps'),
                'type'      => 'tab',
                'placement' => 'top',
            ],
            [
                'key'          => 'field_nera_winners_dynamic_empty_title',
                'label'        => __('Empty state title', 'taxi-comps'),
                'name'         => 'empty_title',
                'type'         => 'text',
                'instructions' => __('Shown when there are no winners at all.', 'taxi-comps'),
            ],
            [
                'key'       => 'field_nera_winners_dynamic_empty_text',
                'label'     => __('Empty state text', 'taxi-comps'),
                'name'      => 'empty_text',
                'type'      => 'textarea',
                'rows'      => 3,
                'new_lines' => '',
            ],
        ],
    ];
}
