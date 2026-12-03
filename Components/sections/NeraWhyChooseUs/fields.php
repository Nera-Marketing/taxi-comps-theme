<?php
namespace Nera\Components\NeraWhyChooseUs;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraWhyChooseUs',
        'name'       => 'NeraWhyChooseUs',
        'label'      => __('Why Choose Us', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'   => 'field_nera_why_choose_us_title',
                'label' => __('Title', 'taxi-comps'),
                'name'  => 'title',
                'type'  => 'text',
            ],
            [
                'key'       => 'field_nera_why_choose_us_subtitle',
                'label'     => __('Subtitle', 'taxi-comps'),
                'name'      => 'subtitle',
                'type'      => 'textarea',
                'rows'      => 2,
                'new_lines' => '',
            ],
            [
                'key'          => 'field_nera_why_choose_us_items',
                'label'        => __('Items', 'taxi-comps'),
                'name'         => 'items',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => __('Add item', 'taxi-comps'),
                'sub_fields'   => [
                    [
                        'key'          => 'field_nera_why_choose_us_item_icon',
                        'label'        => __('Icon (SVG)', 'taxi-comps'),
                        'name'         => 'icon',
                        'type'         => 'textarea',
                        'rows'         => 3,
                        'new_lines'    => '',
                        'instructions' => __('Inline SVG markup, drawn with stroke="currentColor".', 'taxi-comps'),
                    ],
                    [
                        'key'   => 'field_nera_why_choose_us_item_title',
                        'label' => __('Title', 'taxi-comps'),
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'       => 'field_nera_why_choose_us_item_description',
                        'label'     => __('Description', 'taxi-comps'),
                        'name'      => 'description',
                        'type'      => 'textarea',
                        'rows'      => 2,
                        'new_lines' => '',
                    ],
                ],
            ],
        ],
    ];
}
