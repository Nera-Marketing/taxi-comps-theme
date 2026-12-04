<?php
/**
 * Competition lists shared by the home page sections.
 */

if (!defined('ABSPATH')) exit;

/** Whether the homepage lists draft competitions beside published ones (a testing switch in Taxi Comps Settings). */
function taxi_comps_show_drafts(): bool
{
    return (bool) taxi_comps_setting('tc_show_drafts', 0);
}

/** Post statuses a live competition list reads. */
function taxi_comps_live_statuses(bool $with_drafts = false): array
{
    return $with_drafts ? ['publish', 'draft'] : ['publish'];
}

/**
 * Live competitions: started, not past their end and with tickets left, soonest to close first.
 *
 * @return list<int>
 */
function taxi_comps_live_ids(int $limit = 12, bool $with_drafts = false): array
{
    if ($limit < 1) {
        return [];
    }
    $ids = get_posts([
        'post_type'      => 'product',
        'post_status'    => taxi_comps_live_statuses($with_drafts),
        'posts_per_page' => $limit,
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'meta_key'       => '_lty_end_date_gmt',
        'meta_type'      => 'DATETIME',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => taxi_comps_live_meta_query($with_drafts),
    ]);
    return array_map('intval', $ids);
}

/** Meta conditions of a live competition: started, not past its end, tickets left. */
function taxi_comps_live_meta_query(bool $with_drafts = false): array
{
    $started = ['key' => '_lty_lottery_status', 'value' => 'lty_lottery_started'];
    if ($with_drafts) {
        // The lottery plugin writes the status only when a competition is published.
        $started = ['relation' => 'OR', $started, ['key' => '_lty_lottery_status', 'compare' => 'NOT EXISTS']];
    }
    return [
        'relation' => 'AND',
        $started,
        ['key' => '_lty_end_date_gmt', 'value' => gmdate('Y-m-d H:i:s'), 'compare' => '>', 'type' => 'DATETIME'],
        ['key' => '_stock_status', 'value' => 'instock'],
    ];
}

/**
 * The competition that ended most recently: drawn, closed or failed, or started but past its end or sold out.
 * Competitions that have not started yet never count. A competition can close before its scheduled end
 * (sold out, drawn early), so candidates are ranked by when they actually finished or closed.
 */
function taxi_comps_last_closed_id(): int
{
    $now = gmdate('Y-m-d H:i:s');
    $ids = get_posts([
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 20,
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'meta_key'       => '_lty_end_date_gmt',
        'meta_type'      => 'DATETIME',
        'orderby'        => 'meta_value',
        'order'          => 'DESC',
        'meta_query'     => [
            'relation' => 'OR',
            ['key' => '_lty_lottery_status', 'value' => ['lty_lottery_closed', 'lty_lottery_finished', 'lty_lottery_failed'], 'compare' => 'IN'],
            [
                'relation' => 'AND',
                ['key' => '_lty_lottery_status', 'value' => 'lty_lottery_started'],
                [
                    'relation' => 'OR',
                    ['key' => '_lty_end_date_gmt', 'value' => $now, 'compare' => '<=', 'type' => 'DATETIME'],
                    ['key' => '_stock_status', 'value' => 'outofstock'],
                ],
            ],
        ],
    ]);
    if (!$ids) {
        return 0;
    }
    $ended = [];
    foreach ($ids as $id) {
        $end = (string) get_post_meta($id, '_lty_end_date_gmt', true);
        $ended[(int) $id] = get_post_meta($id, '_lty_finished_date_gmt', true)
            ?: get_post_meta($id, '_lty_closed_date_gmt', true)
            ?: get_post_meta($id, '_lty_failed_date_gmt', true)
            ?: ($end !== '' && $end < $now ? $end : $now);
    }
    arsort($ended, SORT_STRING);
    return (int) array_key_first($ended);
}
