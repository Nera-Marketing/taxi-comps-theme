<?php
namespace Nera\Components\NeraBlogList;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraBlogList',
        'name'       => 'NeraBlogList',
        'label'      => __('Blog List', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'          => 'field_nera_blog_list_empty_title',
                'label'        => __('Empty state title', 'taxi-comps'),
                'name'         => 'empty_title',
                'type'         => 'text',
                'instructions' => __('Shown when there are no posts. The list itself shows only on the page set as the Posts page.', 'taxi-comps'),
            ],
            [
                'key'       => 'field_nera_blog_list_empty_text',
                'label'     => __('Empty state text', 'taxi-comps'),
                'name'      => 'empty_text',
                'type'      => 'textarea',
                'rows'      => 2,
                'new_lines' => '',
            ],
        ],
    ];
}
