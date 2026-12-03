<?php
namespace Nera\Components\TcWinners;

if (!defined('ABSPATH')) exit;

/**
 * Winners: the newest winners as won bays once there is any winner, else the next competitions to close.
 *
 * @return array{title: string, intro: string, bays: list<array{won: bool, number: string, name: string, prize: string, line: string}>}
 */
function get_data(array $args = []): array
{
    $field = fn(string $key, $default) => nera_component_field($args, $key, $key, $default);
    // A saved empty text hides its element; only a value never saved falls back to the default.
    $text = function (string $key, string $default) use ($args, $field): string {
        $row = $args['acf_row'] ?? [];
        if (is_array($row) && array_key_exists($key, $row) && $row[$key] !== null) {
            return trim((string) $row[$key]);
        }
        return trim((string) $field($key, $default));
    };
    $plain = fn($value) => html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8');
    $number = fn(int $i) => sprintf('%02d', $i + 1);

    $count = (int) $field('tc_winners_count', 3);
    if ($count < 1) {
        $count = 3;
    }

    $bays = [];
    $entries = taxi_comps_winner_entries($count);
    if ($entries) {
        $won = $text('tc_bay_won', 'Ticket {ticket}. Drawn {end_day}.');
        $won_no_ticket = $text('tc_bay_won_no_ticket', 'Drawn {end_day}.');
        foreach ($entries as $i => $entry) {
            // Filled here, from the win time: the per-competition {end_day} would read a past draw as "Tonight".
            $template = $entry['ticket'] !== '' ? $won : $won_no_ticket;
            if (!$entry['ts']) {
                $template = taxi_comps_drop_sentence($template, 'end_day');
            }
            $line = strtr($template, [
                '{ticket}'  => $entry['ticket'],
                '{end_day}' => $entry['ts'] ? wp_date('l j F', $entry['ts']) : '',
            ]);
            $bays[] = [
                'won'    => true,
                'number' => $number($i),
                'name'   => $entry['name'],
                'prize'  => $entry['prize'],
                'line'   => $plain(trim(taxi_comps_fill($line))),
            ];
        }
        return [
            'title' => $text('tc_winners_title', 'Winners'),
            'intro' => $plain(trim(taxi_comps_fill($text('tc_winners_intro', 'The latest winners. Every draw is recorded and the entry list stays up.')))),
            'bays'  => $bays,
        ];
    }

    $upcoming = $text('tc_bay_upcoming', 'Draw {draw_number}. {end_day}, {time}.');
    $live = taxi_comps_live_ids($count);
    foreach ($live as $i => $id) {
        $line = $upcoming;
        if (trim((string) get_post_meta($id, 'tc_draw_number', true)) === '') {
            $line = taxi_comps_drop_sentence($line, 'draw_number');
        }
        $bays[] = [
            'won'    => false,
            'number' => $number($i),
            'name'   => '',
            'prize'  => $plain(get_post_field('post_title', $id)),
            'line'   => $plain(trim(taxi_comps_fill($line, $id))),
        ];
    }

    $intro = $text('tc_winners_empty_intro', 'The first draw is {next_draw_relative}. Winners go up here with their ticket number and the recording.');
    if (!$live) {
        $intro = taxi_comps_drop_sentence($intro, 'next_draw_relative');
    }
    return [
        'title' => $text('tc_winners_empty_title', 'Winners'),
        'intro' => $plain(trim(taxi_comps_fill($intro))),
        'bays'  => $bays,
    ];
}
