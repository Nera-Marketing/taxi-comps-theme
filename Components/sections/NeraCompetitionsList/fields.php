<?php
namespace Nera\Components\NeraCompetitionsList;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraCompetitionsList',
        'name'       => 'NeraCompetitionsList',
        'label'      => __('Competitions List', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'          => 'field_nera_competitions_list_empty_title',
                'label'        => __('Empty state title', 'taxi-comps'),
                'name'         => 'empty_title',
                'type'         => 'text',
                'instructions' => __('Shown when no competitions are live. Leave empty to hide the line.', 'taxi-comps'),
            ],
            [
                'key'       => 'field_nera_competitions_list_empty_text',
                'label'     => __('Empty state text', 'taxi-comps'),
                'name'      => 'empty_text',
                'type'      => 'textarea',
                'rows'      => 2,
                'new_lines' => '',
            ],
        ],
    ];
}
