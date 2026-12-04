<?php
namespace Nera\Components\TcTrustBar;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_TcTrustBar',
        'name'       => 'TcTrustBar',
        'label'      => __('Trust bar (Taxi Comps)', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'          => 'field_tc_trust_items',
                'label'        => __('Items', 'taxi-comps'),
                'name'         => 'tc_trust_items',
                'type'         => 'repeater',
                'layout'       => 'block',
                'min'          => 0,
                'max'          => 4,
                'button_label' => __('Add item', 'taxi-comps'),
                'instructions' => __('Up to four. With no items the trust bar is hidden.', 'taxi-comps'),
                'sub_fields'   => [
                    [
                        'key'           => 'field_tc_trust_items_icon',
                        'label'         => __('Icon', 'taxi-comps'),
                        'name'          => 'icon',
                        'type'          => 'select',
                        'choices'       => [
                            'live'    => __('Live draw', 'taxi-comps'),
                            'list'    => __('Entry list', 'taxi-comps'),
                            'company' => __('Registered company', 'taxi-comps'),
                            'post'    => __('Postal entry', 'taxi-comps'),
                            'ticket'  => __('Ticket', 'taxi-comps'),
                            'cash'    => __('Cash', 'taxi-comps'),
                            'winners' => __('Winners', 'taxi-comps'),
                        ],
                        'default_value' => 'live',
                        'return_format' => 'value',
                    ],
                    [
                        'key'   => 'field_tc_trust_items_value',
                        'label' => __('Big text', 'taxi-comps'),
                        'name'  => 'value',
                        'type'  => 'text',
                    ],
                    [
                        'key'          => 'field_tc_trust_items_label',
                        'label'        => __('Small text', 'taxi-comps'),
                        'name'         => 'label',
                        'type'         => 'text',
                        'instructions' => __('Placeholders such as {draw_day}, {draw_time} and {company_number} are filled from the draw schedule settings.', 'taxi-comps'),
                    ],
                ],
            ],
        ],
    ];
}
