<?php
namespace Nera\Components\NeraLegalBody;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraLegalBody',
        'name'       => 'NeraLegalBody',
        'label'      => __('Text Page — Content', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'          => 'field_nera_legal_body_content',
                'label'        => __('Content', 'taxi-comps'),
                'name'         => 'content',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 1,
                'instructions' => __('Placeholders such as [Business Name], [Business Address], [Email] and [Website Name] are filled from Theme Settings.', 'taxi-comps'),
            ],
        ],
    ];
}
