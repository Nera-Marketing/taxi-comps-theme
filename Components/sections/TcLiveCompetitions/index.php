<?php
namespace Nera\Components\TcLiveCompetitions;

if (!defined('ABSPATH')) exit;

/**
 * Live competitions: heading, link to the listing and a grid of cards, soonest to close first,
 * optionally ending with the competition that closed most recently.
 *
 * @return array{title: string, link_text: string, link_url: string, ids: list<int>, is_empty: bool, empty_title: string, empty_text: string}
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

    $count = max(1, min(12, (int) $field('tc_draws_count', 4)));
    $show_closed = (bool) $field('tc_draws_show_last_closed', true);

    $drafts = function_exists('taxi_comps_show_drafts') && taxi_comps_show_drafts();
    $closed = $show_closed && function_exists('taxi_comps_last_closed_id') ? taxi_comps_last_closed_id() : 0;
    $ids = function_exists('taxi_comps_live_ids') ? taxi_comps_live_ids($closed ? $count - 1 : $count, $drafts) : [];
    // Asked on its own: with one card and the closed one on, no live card is requested above.
    $is_empty = empty($ids) && (!function_exists('taxi_comps_live_ids') || empty(taxi_comps_live_ids(1, $drafts)));
    if ($closed) {
        $ids[] = $closed;
    }

    return [
        'title'     => $text('tc_draws_title', 'Live competitions'),
        'link_text' => $text('tc_draws_link_text', 'All competitions'),
        'link_url'  => taxi_comps_page_url((int) wc_get_page_id('shop'), '/all-competitions/'),
        'ids'       => $ids,
        'is_empty'    => $is_empty,
        'empty_title' => $text('tc_draws_empty_title', 'No competitions found'),
        'empty_text'  => $text('tc_draws_empty_text', 'Check back soon for new amazing prizes!'),
    ];
}
