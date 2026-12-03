<?php
namespace Nera\Components\NeraClosedPrizesList;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraClosedPrizesList',
        'name'       => 'NeraClosedPrizesList',
        'label'      => __('Closed Prizes List', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'          => 'field_nera_closed_prizes_empty_title',
                'label'        => __('Empty state title', 'taxi-comps'),
                'name'         => 'empty_title',
                'type'         => 'text',
                'instructions' => __('Shown when there are no closed prizes yet.', 'taxi-comps'),
            ],
            [
                'key'       => 'field_nera_closed_prizes_empty_text',
                'label'     => __('Empty state text', 'taxi-comps'),
                'name'      => 'empty_text',
                'type'      => 'textarea',
                'rows'      => 3,
                'new_lines' => '',
            ],
        ],
    ];
}
