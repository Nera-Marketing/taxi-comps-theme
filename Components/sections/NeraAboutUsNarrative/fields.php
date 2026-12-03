<?php
namespace Nera\Components\NeraAboutUsNarrative;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraAboutUsNarrative',
        'name'       => 'NeraAboutUsNarrative',
        'label'      => __('About Us — Narrative', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_nera_about_us_narrative_label',
                'label'         => __('Section label (screen readers)', 'taxi-comps'),
                'name'          => 'narrative_label',
                'type'          => 'text',
                'default_value' => __('Our narrative', 'taxi-comps'),
            ],
            [
                'key'          => 'field_nera_about_us_narrative',
                'label'        => __('Narrative', 'taxi-comps'),
                'name'         => 'narrative',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 0,
            ],
            [
                'key'           => 'field_nera_about_us_narrative_placeholder',
                'label'         => __('Text while the narrative is empty', 'taxi-comps'),
                'name'          => 'narrative_placeholder',
                'type'          => 'text',
                'default_value' => __('More about us is coming soon…', 'taxi-comps'),
            ],
        ],
    ];
}
