<?php
/**
 * Winner entries for the home page winners section: the Winners Page manual list plus the automatic
 * main and instant winners, newest first.
 */

if (!defined('ABSPATH')) exit;

/**
 * The page whose manual winners list editors keep up to date.
 */
function taxi_comps_winners_page_id(): int
{
    $ids = get_posts([
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'orderby'        => 'ID',
        'order'          => 'ASC',
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'page-templates/winners-template.php',
    ]);
    if ($ids) {
        return (int) $ids[0];
    }
    $page = get_page_by_path('winners-page');
    return $page ? (int) $page->ID : 0;
}

/**
 * @return list<array{name: string, prize: string, ticket: string, ts: int}>
 */
function taxi_comps_winner_entries(int $limit): array
{
    $plain = fn($text) => trim(html_entity_decode((string) $text, ENT_QUOTES, 'UTF-8'));
    $entries = [];

    $page = taxi_comps_winners_page_id();
    if ($page && function_exists('nera_winners_get_page_dataset')) {
        foreach (nera_winners_get_page_dataset($page)['winners'] ?? [] as $row) {
            $date = trim((string) ($row['date'] ?? ''));
            $when = $date !== '' ? date_create($date, wp_timezone()) : false;
            $entries[] = [
                'name'   => $plain($row['name'] ?? ''),
                'prize'  => $plain($row['prize'] ?? ''),
                'ticket' => '',
                'ts'     => $when ? $when->getTimestamp() : 0,
            ];
        }
    }

    if (function_exists('nera_winners_dynamic_get_merged_entries')) {
        foreach (nera_winners_dynamic_get_merged_entries(['main', 'instant']) as $entry) {
            $entries[] = [
                'name'   => $plain($entry['winner_name'] ?? ''),
                'prize'  => $plain(($entry['type'] ?? '') === 'instant' ? ($entry['prize_line'] ?? '') : ($entry['product_title'] ?? '')),
                'ticket' => trim((string) ($entry['ticket_number'] ?? '')),
                'ts'     => (int) ($entry['sort_ts'] ?? 0),
            ];
        }
    }

    usort($entries, fn($a, $b) => $b['ts'] <=> $a['ts']);
    return array_slice($entries, 0, max(0, $limit));
}
