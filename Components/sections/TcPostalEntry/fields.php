<?php
namespace Nera\Components\TcPostalEntry;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_TcPostalEntry',
        'name'       => 'TcPostalEntry',
        'label'      => __('Free entry by post (Taxi Comps)', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_tc_post_title',
                'label'         => __('Heading', 'taxi-comps'),
                'name'          => 'tc_post_title',
                'type'          => 'text',
                'default_value' => 'Free entry by post',
            ],
            [
                'key'           => 'field_tc_post_intro',
                'label'         => __('Intro', 'taxi-comps'),
                'name'          => 'tc_post_intro',
                'type'          => 'textarea',
                'rows'          => 2,
                'new_lines'     => '',
                'default_value' => 'Every draw has a free postal route, with the same chance as a paid ticket.',
            ],
            [
                'key'           => 'field_tc_post_button_text',
                'label'         => __('Button text', 'taxi-comps'),
                'name'          => 'tc_post_button_text',
                'type'          => 'text',
                'default_value' => 'Read the postal entry rules',
                'instructions'  => __('Leave empty to hide the button.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_post_button_link',
                'label'         => __('Button link', 'taxi-comps'),
                'name'          => 'tc_post_button_link',
                'type'          => 'page_link',
                'post_type'     => ['page'],
                'allow_null'    => 1,
                'multiple'      => 0,
                'instructions'  => __('The page with the postal entry rules. With none picked the button goes to the terms and conditions.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_post_address_title',
                'label'         => __('Address heading', 'taxi-comps'),
                'name'          => 'tc_post_address_title',
                'type'          => 'text',
                'default_value' => 'Send a postcard to',
                'instructions'  => __('The address itself comes from Theme Settings, Postal entry, so it always matches the terms.', 'taxi-comps'),
            ],
            [
                'key'          => 'field_tc_post_points',
                'label'        => __('Points under the address', 'taxi-comps'),
                'name'         => 'tc_post_points',
                'type'         => 'repeater',
                'layout'       => 'block',
                'min'          => 0,
                'button_label' => __('Add point', 'taxi-comps'),
                'sub_fields'   => [
                    [
                        'key'   => 'field_tc_post_points_title',
                        'label' => __('Title', 'taxi-comps'),
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_tc_post_points_text',
                        'label' => __('Text', 'taxi-comps'),
                        'name'  => 'text',
                        'type'  => 'text',
                    ],
                ],
            ],
        ],
    ];
}
