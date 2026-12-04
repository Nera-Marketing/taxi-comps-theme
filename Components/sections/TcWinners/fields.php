<?php
namespace Nera\Components\TcWinners;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_TcWinners',
        'name'       => 'TcWinners',
        'label'      => __('Winners (Taxi Comps)', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_tc_winners_title',
                'label'         => __('Heading', 'taxi-comps'),
                'name'          => 'tc_winners_title',
                'type'          => 'text',
                'default_value' => 'Winners',
                'instructions'  => __('Shown once there is a winner (any draw, instant win or a row on the Winners page list).', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_winners_intro',
                'label'         => __('Intro', 'taxi-comps'),
                'name'          => 'tc_winners_intro',
                'type'          => 'textarea',
                'default_value' => 'The latest winners. Every draw is recorded and the entry list stays up.',
                'rows'          => 2,
                'new_lines'     => '',
            ],
            [
                'key'           => 'field_tc_winners_empty_title',
                'label'         => __('Heading before the first winner', 'taxi-comps'),
                'name'          => 'tc_winners_empty_title',
                'type'          => 'text',
                'default_value' => 'Winners',
            ],
            [
                'key'           => 'field_tc_winners_empty_intro',
                'label'         => __('Intro before the first winner', 'taxi-comps'),
                'name'          => 'tc_winners_empty_intro',
                'type'          => 'textarea',
                'default_value' => 'The first draw is {next_draw_relative}. Winners go up here with their ticket number and the recording.',
                'rows'          => 2,
                'new_lines'     => '',
                'instructions'  => __('{next_draw_relative} reads tonight, tomorrow, this week or on Thursday 3 December, from the next competition to close.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_winners_count',
                'label'         => __('Number of bays', 'taxi-comps'),
                'name'          => 'tc_winners_count',
                'type'          => 'number',
                'default_value' => 3,
                'min'           => 1,
                'max'           => 12,
            ],
            [
                'key'           => 'field_tc_bay_upcoming',
                'label'         => __('Upcoming draw line', 'taxi-comps'),
                'name'          => 'tc_bay_upcoming',
                'type'          => 'text',
                'default_value' => 'Draw {draw_number}. {end_day}, {time}.',
                'instructions'  => __('Before the first winner, one per competition. {end_day} reads Tonight, Tomorrow or the date. The sentence with {draw_number} is left out when a competition has no draw number.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_bay_won',
                'label'         => __('Winner line', 'taxi-comps'),
                'name'          => 'tc_bay_won',
                'type'          => 'text',
                'default_value' => 'Ticket {ticket}. Drawn {end_day}.',
                'instructions'  => __('{end_day} is the day of the win.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_tc_bay_won_no_ticket',
                'label'         => __('Winner line without a ticket', 'taxi-comps'),
                'name'          => 'tc_bay_won_no_ticket',
                'type'          => 'text',
                'default_value' => 'Drawn {end_day}.',
                'instructions'  => __('For rows on the Winners page list, which have no ticket number.', 'taxi-comps'),
            ],
        ],
    ];
}
