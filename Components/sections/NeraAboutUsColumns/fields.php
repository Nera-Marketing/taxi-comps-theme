<?php
namespace Nera\Components\NeraAboutUsColumns;

if (!defined('ABSPATH')) exit;

/** Material Symbols ligatures an editor can pick for a column icon. */
function icon_choices(): array {
    return [
        'groups'      => 'groups',
        'lightbulb'   => 'lightbulb',
        'favorite'    => 'favorite',
        'verified'    => 'verified',
        'diversity_3' => 'diversity_3',
        'handshake'   => 'handshake',
    ];
}

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraAboutUsColumns',
        'name'       => 'NeraAboutUsColumns',
        'label'      => __('About Us — Two Columns', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_nera_about_us_story_left_icon',
                'label'         => __('Left icon', 'taxi-comps'),
                'name'          => 'story_left_icon',
                'type'          => 'select',
                'choices'       => icon_choices(),
                'default_value' => 'groups',
                'return_format' => 'value',
            ],
            [
                'key'           => 'field_nera_about_us_story_left_title',
                'label'         => __('Left title', 'taxi-comps'),
                'name'          => 'story_left_title',
                'type'          => 'text',
                'default_value' => __('Our story', 'taxi-comps'),
            ],
            [
                'key'          => 'field_nera_about_us_story_left_content',
                'label'        => __('Left text', 'taxi-comps'),
                'name'         => 'story_left_content',
                'type'         => 'textarea',
                'rows'         => 5,
                'new_lines'    => '',
                'instructions' => __('Plain text. A blank line starts a new paragraph.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_nera_about_us_story_right_icon',
                'label'         => __('Right icon', 'taxi-comps'),
                'name'          => 'story_right_icon',
                'type'          => 'select',
                'choices'       => icon_choices(),
                'default_value' => 'lightbulb',
                'return_format' => 'value',
            ],
            [
                'key'           => 'field_nera_about_us_story_right_title',
                'label'         => __('Right title', 'taxi-comps'),
                'name'          => 'story_right_title',
                'type'          => 'text',
                'default_value' => __('What drives us', 'taxi-comps'),
            ],
            [
                'key'          => 'field_nera_about_us_story_right_content',
                'label'        => __('Right text', 'taxi-comps'),
                'name'         => 'story_right_content',
                'type'         => 'textarea',
                'rows'         => 5,
                'new_lines'    => '',
                'instructions' => __('Plain text. A blank line starts a new paragraph.', 'taxi-comps'),
            ],
        ],
    ];
}
