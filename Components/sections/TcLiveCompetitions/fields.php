<?php
namespace Nera\Components\TcLiveCompetitions;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_TcLiveCompetitions',
        'name'       => 'TcLiveCompetitions',
        'label'      => __('Live competitions (Taxi Comps)', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_tc_draws_title',
                'label'         => __('Heading', 'taxi-comps'),
                'name'          => 'tc_draws_title',
                'type'          => 'text',
                'default_value' => 'Live competitions',
            ],
            [
                'key'           => 'field_tc_draws_link_text',
                'label'         => __('Link to all competitions', 'taxi-comps'),
                'name'          => 'tc_draws_link_text',
                'type'          => 'text',
                'default_value' => 'All competitions',
                'instructions'  => __('Links to the All Competitions page. Leave empty to hide the link.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_draws_empty_title',
                'label'         => __('Empty state title', 'taxi-comps'),
                'name'          => 'tc_draws_empty_title',
                'type'          => 'text',
                'default_value' => 'No competitions found',
                'instructions'  => __('Shown when no competition is live. Leave empty to hide it.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_draws_empty_text',
                'label'         => __('Empty state text', 'taxi-comps'),
                'name'          => 'tc_draws_empty_text',
                'type'          => 'text',
                'default_value' => 'Check back soon for new amazing prizes!',
                'instructions'  => __('Shown when no competition is live. Leave empty to hide it.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_draws_count',
                'label'         => __('How many cards', 'taxi-comps'),
                'name'          => 'tc_draws_count',
                'type'          => 'number',
                'default_value' => 4,
                'min'           => 1,
                'max'           => 12,
                'instructions'  => __('Live competitions, soonest to close first. Keep it even: two per row on phones.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_draws_show_last_closed',
                'label'         => __('End with the last sold out or drawn competition', 'taxi-comps'),
                'name'          => 'tc_draws_show_last_closed',
                'type'          => 'true_false',
                'default_value' => 1,
                'ui'            => 1,
            ],
        ],
    ];
}
