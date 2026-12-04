<?php
/**
 * Competition card data: state, badge, lines and button for the child CompetitionCard view.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Instant-win prizes of a competition's current run: total and still available.
 *
 * @return array{total: int, left: int}
 */
function taxi_comps_instant_counts(int $product_id): array
{
    static $cache = [];
    if (isset($cache[$product_id])) {
        return $cache[$product_id];
    }
    $counts = ['total' => 0, 'left' => 0];
    $product = function_exists('wc_get_product') ? wc_get_product($product_id) : null;
    if ($product && function_exists('lty_get_instant_winner_log_ids')
        && get_post_meta($product_id, '_lty_instant_winners', true) === 'yes') {
        $relist = method_exists($product, 'get_current_relist_count') ? (int) $product->get_current_relist_count() : 0;
        $ids = lty_get_instant_winner_log_ids($product_id, false, $relist);
        $counts['total'] = count($ids);
        $counts['left'] = count(array_filter($ids, fn($id) => get_post_status($id) === 'lty_available'));
    }
    return $cache[$product_id] = $counts;
}

/**
 * Which state a card shows, first match wins: unmet, drawn or sold_out (closed), closing, instant, live.
 * A competition that has not started yet counts as open.
 */
function taxi_comps_card_state(int $product_id): string
{
    $product = function_exists('wc_get_product') ? wc_get_product($product_id) : null;
    if (!$product) {
        return 'live';
    }
    $status = (string) get_post_meta($product_id, '_lty_lottery_status', true);
    // A draft has no lottery status until it is first published; it reads as open.
    if ($status === '' && get_post_status($product_id) === 'draft') {
        $status = 'lty_lottery_started';
    }
    if ($status === 'lty_lottery_failed') {
        return 'unmet';
    }
    $max = method_exists($product, 'get_lty_maximum_tickets')
        ? (int) $product->get_lty_maximum_tickets()
        : (int) get_post_meta($product_id, '_lty_maximum_tickets', true);
    $sold = method_exists($product, 'get_purchased_ticket_count') ? (int) $product->get_purchased_ticket_count() : 0;
    $sold_out = $max > 0 && $sold >= $max;
    $end_gmt = (string) get_post_meta($product_id, '_lty_end_date_gmt', true);
    $end = $end_gmt !== '' ? strtotime($end_gmt . ' UTC') : false;
    $now = time();

    $open = $status === 'lty_lottery_not_started'
        || ($status === 'lty_lottery_started' && (!$end || $end > $now));
    if (!$open) {
        return $sold_out ? 'sold_out' : 'drawn';
    }
    if ($sold_out) {
        return 'sold_out';
    }
    $soon = (float) taxi_comps_setting('tc_closing_soon_hours') * HOUR_IN_SECONDS;
    if ($status === 'lty_lottery_started' && $end && $end - $now <= $soon) {
        return 'closing';
    }
    return taxi_comps_instant_counts($product_id)['total'] > 0 ? 'instant' : 'live';
}

/**
 * Close date line: "Draws tonight, {time}" while today's close is still ahead, else the short date.
 */
function taxi_comps_card_date(int $product_id, int $now): string
{
    $end_gmt = (string) get_post_meta($product_id, '_lty_end_date_gmt', true);
    $end = $end_gmt !== '' ? strtotime($end_gmt . ' UTC') : false;
    if (!$end) {
        return '';
    }
    if ($end > $now && wp_date('Y-m-d', $end) === wp_date('Y-m-d', $now)) {
        return taxi_comps_fill(taxi_comps_setting('tc_card_tonight'), $product_id, $now);
    }
    return taxi_comps_fill('{end_short}', $product_id, $now);
}

/** Permalink of a page by ID, or the slug path when the page is not set. */
function taxi_comps_page_url(int $page_id, string $fallback_path): string
{
    $url = $page_id > 0 ? get_permalink($page_id) : false;
    return $url ?: home_url($fallback_path);
}

add_filter('nera_component_data_CompetitionCard', function (array $data, array $args): array {
    if (empty($data) || empty($data['product_id'])) {
        return $data;
    }
    $id = (int) $data['product_id'];
    $now = time();
    $state = taxi_comps_card_state($id);
    $closed = in_array($state, ['sold_out', 'drawn', 'unmet'], true);
    $fill = fn(string $key) => trim(taxi_comps_fill(taxi_comps_setting($key), $id, $now));
    // Closed lines name the draw; without a draw number the sentence holding it is left out.
    $closed_line = function (string $key) use ($id, $now): string {
        $text = (string) taxi_comps_setting($key);
        if (trim((string) get_post_meta($id, 'tc_draw_number', true)) === '') {
            $text = taxi_comps_drop_sentence($text, 'draw_number');
        }
        return trim(taxi_comps_fill($text, $id, $now));
    };
    // Stored titles and meta hold HTML entities; the view escapes once, so decode them first.
    $plain = fn($text) => html_entity_decode((string) $text, ENT_QUOTES, 'UTF-8');
    $data['title'] = $plain($data['title'] ?? '');
    if (!empty($data['highlight_badge'])) {
        $data['highlight_badge'] = $plain($data['highlight_badge']);
    }

    if ($state === 'sold_out') {
        $line = $closed_line('tc_card_sold_out_line');
    } elseif ($state === 'unmet') {
        $line = $closed_line('tc_card_unmet_line');
    } elseif ($closed) {
        $line = $closed_line('tc_card_drawn_line');
    } else {
        $line = trim(taxi_comps_fill((string) get_post_meta($id, 'tc_card_line', true), $id, $now));
        if (taxi_comps_instant_counts($id)['total'] > 0) {
            $line = trim($line . ' ' . $fill('tc_card_instant_line'));
        }
    }

    $max = (int) ($data['max_tickets'] ?? 0);
    $sold = (int) ($data['sold_tickets'] ?? 0);

    $data['tc'] = [
        'state'    => $state,
        'closed'   => $closed,
        'badge'    => trim((string) taxi_comps_setting('tc_badge_' . $state)),
        'date'     => taxi_comps_card_date($id, $now),
        'line'     => $plain($line),
        'sold'     => number_format($sold),
        'max'      => number_format($max),
        'pct'      => $max ? (int) min(100, round($sold / $max * 100)) : 0,
        'label'    => $fill('tc_progress_label'),
        'label_pct' => $fill('tc_progress_label_pct'),
        'price'    => taxi_comps_format_price($data['price'] ?? 0),
        'note'     => $closed ? $fill('tc_card_closed_note')
            : ((int) taxi_comps_fill('{per_person}', $id, $now) > 0 ? $fill('tc_card_price_note') : $fill('tc_card_price_note_no_limit')),
        'button'   => $closed ? $fill('tc_card_entry_list') : $fill('tc_card_enter'),
        'url'      => $closed ? taxi_comps_page_url((int) wc_get_page_id('lty_lottery_entry_list'), '/giveaway-entry-list/') : $data['permalink'],
        'image_alt' => $plain(trim((string) get_post_meta((int) get_post_thumbnail_id($id), '_wp_attachment_image_alt', true))) ?: $data['title'],
    ];
    return $data;
}, 20, 2);
