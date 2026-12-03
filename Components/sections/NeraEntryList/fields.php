<?php
namespace Nera\Components\NeraEntryList;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraEntryList',
        'name'       => 'NeraEntryList',
        'label'      => __('Entry List', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'          => 'field_nera_entry_list_empty_title',
                'label'        => __('Empty state title', 'taxi-comps'),
                'name'         => 'empty_title',
                'type'         => 'text',
                'instructions' => __('Shown when no competition has a participant list. Leave empty to show the default text.', 'taxi-comps'),
            ],
            [
                'key'       => 'field_nera_entry_list_empty_text',
                'label'     => __('Empty state text', 'taxi-comps'),
                'name'      => 'empty_text',
                'type'      => 'textarea',
                'rows'      => 2,
                'new_lines' => '',
            ],
        ],
    ];
}
