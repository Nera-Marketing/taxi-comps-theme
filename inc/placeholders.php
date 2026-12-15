<?php
/**
 * Site-wide draw schedule settings and the placeholder filler shared by every component.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Defaults for the Taxi Comps options, also used as the ACF field defaults.
 */
function taxi_comps_setting_defaults(): array
{
    return [
        'tc_draw_day'           => 'Fridays',
        'tc_draw_time'          => '9pm',
        'tc_draw_channel'       => '[live draw channel]',
        'tc_entry_list_hours'   => 2,
        'tc_closing_soon_hours' => 24,
        'tc_company_number'     => '17483790',
        'tc_badge_live'         => 'For hire',
        'tc_badge_closing'      => 'Closing soon',
        'tc_badge_instant'      => 'Instant wins',
        'tc_badge_sold_out'     => 'Sold out',
        'tc_badge_drawn'        => 'Drawn',
        'tc_badge_unmet'        => 'Minimum not met',
        'tc_card_price_note'    => 'per entry, max {per_person} each',
        'tc_card_price_note_no_limit' => 'per entry',
        'tc_card_closed_note'   => 'entries closed',
        'tc_card_enter'         => 'Enter',
        'tc_card_entry_list'    => 'Entry list',
        'tc_card_instant_line'  => '{iw_left} of {iw_total} instant wins left.',
        'tc_card_tonight'       => 'Draws tonight, {time}',
        'tc_card_sold_out_line' => 'Draw {draw_number}. Every ticket has gone and the entry list is up.',
        'tc_card_drawn_line'    => 'Draw {draw_number}. Drawn live, the result and recording are up.',
        'tc_card_unmet_line'    => 'Draw {draw_number}. The minimum was not met.',
        'tc_progress_label'     => '{sold} of {max} entries sold',
        'tc_progress_label_pct' => '{pct}% sold',
    ];
}

/**
 * Raw option read: a never-saved option returns the default, a saved blank stays blank.
 * get_field() cannot tell the two apart once ACF has stored an empty value.
 */
function taxi_comps_setting(string $key, $default = null)
{
    if ($default === null) {
        $default = taxi_comps_setting_defaults()[$key] ?? '';
    }
    $value = get_option('options_' . $key, null);
    return $value === null ? $default : $value;
}

function taxi_comps_format_time(int $ts, bool $utc = false): string
{
    $format = ((int) ($utc ? gmdate('i', $ts) : wp_date('i', $ts))) === 0 ? 'ga' : 'g:ia';
    return $utc ? gmdate($format, $ts) : wp_date($format, $ts);
}

function taxi_comps_format_price($price): string
{
    return '£' . number_format((float) $price, 2);
}

/**
 * Lowest price among published, live competitions (see taxi_comps_live_meta_query()).
 */
function taxi_comps_min_price(): string
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    global $wpdb;
    $live = (new WP_Meta_Query(taxi_comps_live_meta_query()))->get_sql('post', 'p', 'ID');
    $min  = $wpdb->get_var(
        "SELECT MIN(CAST(pm.meta_value AS DECIMAL(10,2))) FROM {$wpdb->posts} p
         JOIN {$wpdb->postmeta} pm ON pm.post_id = p.ID AND pm.meta_key = '_price' AND pm.meta_value <> ''
         {$live['join']}
         WHERE p.post_status = 'publish' {$live['where']}"
    );
    $cache = $min === null ? '' : taxi_comps_format_price($min);
    return $cache;
}

/**
 * Entry lists go up tc_entry_list_hours before the (free text) draw time.
 */
function taxi_comps_entry_list_time(): string
{
    $draw  = trim((string) taxi_comps_setting('tc_draw_time'));
    $hours = taxi_comps_setting('tc_entry_list_hours');
    if ($draw === '' || $hours === '' || !is_numeric($hours)) {
        return '';
    }
    $ts = strtotime('1970-01-02 ' . $draw . ' UTC');
    if ($ts === false) {
        return '';
    }
    return taxi_comps_format_time($ts - (int) round((float) $hours * HOUR_IN_SECONDS), true);
}

function taxi_comps_site_placeholder(string $name)
{
    switch ($name) {
        case 'draw_day':
            return taxi_comps_setting('tc_draw_day');
        case 'draw_time':
            return taxi_comps_setting('tc_draw_time');
        case 'draw_channel':
            return taxi_comps_setting('tc_draw_channel');
        case 'entry_list_hours':
            return taxi_comps_setting('tc_entry_list_hours');
        case 'entry_list_time':
            return taxi_comps_entry_list_time();
        case 'company_number':
            return taxi_comps_setting('tc_company_number');
        case 'min_price':
            return taxi_comps_min_price();
        case 'business_name':
            return taxi_comps_setting('legal_business_name', '');
        case 'business_address':
            return taxi_comps_setting('legal_business_address', '');
        case 'website_name':
            return taxi_comps_setting('legal_website_name', '');
        case 'next_draw_relative':
            $next = taxi_comps_live_ids(1);
            $end = $next ? strtotime(get_post_meta($next[0], '_lty_end_date_gmt', true) . ' UTC') : false;
            return $end ? taxi_comps_relative_day($end) : '';
    }
    return null;
}

/**
 * Per-competition values. Closing times come from _lty_end_date_gmt (UTC), shown in the site timezone.
 */
function taxi_comps_product_placeholder(string $name, $product, int $now)
{
    $id = $product->get_id();
    $max = method_exists($product, 'get_lty_maximum_tickets')
        ? (int) $product->get_lty_maximum_tickets()
        : (int) get_post_meta($id, '_lty_maximum_tickets', true);
    $sold = method_exists($product, 'get_purchased_ticket_count') ? (int) $product->get_purchased_ticket_count() : 0;
    $end_gmt = method_exists($product, 'get_lty_end_date_gmt')
        ? $product->get_lty_end_date_gmt()
        : get_post_meta($id, '_lty_end_date_gmt', true);
    $end = $end_gmt ? strtotime($end_gmt . ' UTC') : false;

    switch ($name) {
        case 'price':
            return taxi_comps_format_price($product->get_price());
        case 'sold':
            return number_format($sold);
        case 'max':
            return number_format($max);
        case 'left':
            return number_format(max(0, $max - $sold));
        case 'pct':
            return (string) ($max ? min(100, round(($sold / $max) * 100)) : 0);
        case 'per_person':
            $per = method_exists($product, 'get_lty_user_maximum_tickets')
                ? $product->get_lty_user_maximum_tickets()
                : get_post_meta($id, '_lty_user_maximum_tickets', true);
            return (string) $per;
        case 'draw_number':
            return (string) get_post_meta($id, 'tc_draw_number', true);
        case 'cash_alternative':
            return (string) get_post_meta($id, 'tc_cash_alternative', true);
        case 'iw_total':
            return (string) taxi_comps_instant_counts($id)['total'];
        case 'iw_left':
            return (string) taxi_comps_instant_counts($id)['left'];
    }

    if (!$end) {
        return in_array($name, ['end_long', 'end_short', 'end_day', 'time', 'closes_relative'], true) ? '' : null;
    }
    switch ($name) {
        case 'time':
            return taxi_comps_format_time($end);
        case 'end_long':
            return wp_date('l j F', $end) . ', ' . taxi_comps_format_time($end);
        case 'end_short':
            return wp_date('D j M', $end) . ', ' . taxi_comps_format_time($end);
        case 'end_day':
            return taxi_comps_end_day($end, $now);
        case 'closes_relative':
            $day = wp_date('Y-m-d', $end);
            if ($day === wp_date('Y-m-d', $now)) {
                return (int) wp_date('G', $end) >= 17 ? 'tonight' : 'today';
            }
            if ($day === wp_date('Y-m-d', $now + DAY_IN_SECONDS)) {
                return 'tomorrow';
            }
            return wp_date('l', $end);
    }
    return null;
}

/**
 * Leaves out the sentence that holds {$placeholder}, for when its value is empty.
 */
function taxi_comps_drop_sentence(string $text, string $placeholder): string
{
    return (string) preg_replace('/[^.!?]*\{' . preg_quote($placeholder, '/') . '\}[^.!?]*[.!?]?\s*/', '', $text);
}

/**
 * Calendar days from now to $ts, counted in the site timezone.
 */
function taxi_comps_day_diff(int $ts, ?int $now = null): int
{
    $tz = wp_timezone();
    $day = fn(int $t) => (new DateTimeImmutable('@' . $t))->setTimezone($tz)->setTime(0, 0);
    return (int) $day($now ?? time())->diff($day($ts))->format('%r%a');
}

/**
 * "Tonight", "Tomorrow" or "Thursday 3 December".
 */
function taxi_comps_end_day(int $ts, ?int $now = null): string
{
    $days = taxi_comps_day_diff($ts, $now);
    if ($days <= 0) {
        return 'Tonight';
    }
    return $days === 1 ? 'Tomorrow' : wp_date('l j F', $ts);
}

/**
 * "tonight", "tomorrow", "this week" or "on Thursday 3 December".
 */
function taxi_comps_relative_day(int $ts, ?int $now = null): string
{
    $days = taxi_comps_day_diff($ts, $now);
    if ($days <= 0) {
        return 'tonight';
    }
    if ($days === 1) {
        return 'tomorrow';
    }
    return $days < 7 ? 'this week' : 'on ' . wp_date('l j F', $ts);
}

/**
 * Replaces {placeholders} in editor text. Unknown placeholders are left as typed.
 *
 * A line made of "|" separated parts ("{max} tickets | {price} each | {cash_alternative} cash alternative")
 * drops any part whose placeholder is empty, so a competition without a cash alternative shows
 * "5,999 tickets | £1.49 each" instead of a dangling "| cash alternative".
 *
 * @param int|null $now Timestamp "now" for {closes_relative}; defaults to the current time.
 */
function taxi_comps_fill($text, $product_id = null, $now = null): string
{
    $text = (string) $text;
    if (strpos($text, '{') === false) {
        return $text;
    }
    $product = $product_id && function_exists('wc_get_product') ? wc_get_product($product_id) : null;
    $now = $now === null ? time() : (int) $now;

    // Fills one piece of text; $blank turns true when a known placeholder came back empty.
    $replace = function (string $part, &$blank) use ($product, $now): string {
        return preg_replace_callback('/\{([a-z_]+)\}/', function ($m) use ($product, $now, &$blank) {
            $value = taxi_comps_site_placeholder($m[1]);
            if ($value === null && $product) {
                $value = taxi_comps_product_placeholder($m[1], $product, $now);
            }
            if ($value === null) {
                return $m[0];
            }
            $value = (string) $value;
            if (trim($value) === '') {
                $blank = true;
            }
            return $value;
        }, $part);
    };

    if (strpos($text, '|') === false) {
        $blank = false;
        return $replace($text, $blank);
    }

    $kept = [];
    foreach (explode('|', $text) as $part) {
        $blank = false;
        $filled = trim($replace($part, $blank));
        if (!$blank && $filled !== '') {
            $kept[] = $filled;
        }
    }
    return implode(' | ', $kept);
}
