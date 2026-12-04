<?php
namespace Nera\Components\NeraPageHero;

if (!defined('ABSPATH')) exit;

// Shared by several pages: no page-specific default values.
function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraPageHero',
        'name'       => 'NeraPageHero',
        'label'      => __('Page Hero', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_nera_page_hero_variant',
                'label'         => __('Size', 'taxi-comps'),
                'name'          => 'variant',
                'type'          => 'select',
                'choices'       => [
                    'default' => __('Default', 'taxi-comps'),
                    'compact' => __('Compact', 'taxi-comps'),
                ],
                'default_value' => 'default',
            ],
            [
                'key'          => 'field_nera_page_hero_eyebrow_label',
                'label'        => __('Eyebrow label', 'taxi-comps'),
                'name'         => 'eyebrow_label',
                'type'         => 'text',
                'instructions' => __('Pill above the title. Leave empty to hide it.', 'taxi-comps'),
            ],
            [
                'key'          => 'field_nera_page_hero_eyebrow_icon',
                'label'        => __('Eyebrow icon', 'taxi-comps'),
                'name'         => 'eyebrow_icon',
                'type'         => 'text',
                'instructions' => __('Material Symbols name, e.g. groups. Shown only with an eyebrow label.', 'taxi-comps'),
            ],
            [
                'key'          => 'field_nera_page_hero_title',
                'label'        => __('Title', 'taxi-comps'),
                'name'         => 'title',
                'type'         => 'text',
                'instructions' => __('Left empty, the page title is shown.', 'taxi-comps'),
            ],
            [
                'key'       => 'field_nera_page_hero_description',
                'label'     => __('Description', 'taxi-comps'),
                'name'      => 'description',
                'type'      => 'textarea',
                'rows'      => 2,
                'new_lines' => '',
            ],
        ],
    ];
}
