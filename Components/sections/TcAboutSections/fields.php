<?php
namespace Nera\Components\TcAboutSections;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_TcAboutSections',
        'name'       => 'TcAboutSections',
        'label'      => __('About Us text blocks (Taxi Comps)', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'          => 'field_tc_about_sections',
                'label'        => __('Blocks', 'taxi-comps'),
                'name'         => 'sections',
                'type'         => 'repeater',
                'layout'       => 'block',
                'min'          => 0,
                'button_label' => __('Add block', 'taxi-comps'),
                'instructions' => __('Each block is a heading and its text, in one reading column. Drag to reorder.', 'taxi-comps'),
                'sub_fields'   => [
                    [
                        'key'   => 'field_tc_about_sections_title',
                        'label' => __('Heading', 'taxi-comps'),
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'          => 'field_tc_about_sections_body',
                        'label'        => __('Text', 'taxi-comps'),
                        'name'         => 'body',
                        'type'         => 'textarea',
                        'rows'         => 5,
                        'new_lines'    => '',
                        'instructions' => __('Leave a blank line between paragraphs. Email addresses become mail links. Placeholders such as {draw_day}, {draw_time}, {business_name}, {company_number} and {business_address} are filled from the settings; a sentence whose setting is blank is left out.', 'taxi-comps'),
                    ],
                ],
            ],
        ],
    ];
}
