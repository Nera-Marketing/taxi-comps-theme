<?php
namespace Nera\Components\NeraLegalHead;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraLegalHead',
        'name'       => 'NeraLegalHead',
        'label'      => __('Text Page — Heading', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'          => 'field_nera_legal_head_title',
                'label'        => __('Title', 'taxi-comps'),
                'name'         => 'title',
                'type'         => 'text',
                'instructions' => __('Leave empty to use the page title.', 'taxi-comps'),
            ],
        ],
    ];
}
