<?php
namespace Nera\Components\TcBannerCarousel;

if (!defined('ABSPATH')) exit;

/**
 * Banner carousel: one full-width slide per competition, countdown to its GMT close time.
 *
 * @return array{slides: list<array>, seconds: int, clock_label: string, units: list<string>,
 *               enter_text: string, post_text: string, post_url: string}
 */
function get_data(array $args = []): array
{
    $field = fn(string $key, $default) => nera_component_field($args, $key, $key, $default);

    $drafts = taxi_comps_show_drafts();
    $picked = $field('tc_banner_products', []);
    $ids = is_array($picked) && $picked
        ? array_map(fn($p) => (int) (is_object($p) ? $p->ID : $p), $picked)
        : auto_ids(max(1, (int) $field('tc_banner_count', 3)), $drafts);

    $line_default = (string) $field('tc_banner_line_default', '{max} tickets | {price} each | {cash_alternative} cash alternative');
    $slides = array_values(array_filter(array_map(fn($id) => slide($id, $line_default, $drafts), $ids)));

    return [
        'slides'      => $slides,
        'seconds'     => max(0, (int) $field('tc_banner_seconds', 6)),
        'clock_label' => (string) $field('tc_banner_clock_label', 'Closes in'),
        'units'       => [
            (string) $field('tc_clock_days', 'Days'),
            (string) $field('tc_clock_hours', 'Hrs'),
            (string) $field('tc_clock_mins', 'Mins'),
            (string) $field('tc_clock_secs', 'Secs'),
        ],
        'enter_text'  => (string) $field('tc_banner_enter_text', 'Enter now'),
        'post_text'   => (string) $field('tc_banner_post_text', 'Or enter free by post'),
        'post_url'    => home_url('/#postal-entry'),
    ];
}

/** Live competitions: featured first, then the rest, each closing soonest first. */
function auto_ids(int $count, bool $with_drafts = false): array
{
    $query = fn(array $extra) => get_posts(array_merge([
        'post_type'      => 'product',
        'post_status'    => taxi_comps_live_statuses($with_drafts),
        'posts_per_page' => $count,
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'meta_key'       => '_lty_end_date_gmt',
        'meta_type'      => 'DATETIME',
        'orderby'        => 'meta_value',
        'order'          => 'ASC',
        'meta_query'     => taxi_comps_live_meta_query($with_drafts),
    ], $extra));

    $featured_tax = ['taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => ['featured']];
    $ids = $query(['tax_query' => [$featured_tax]]);
    if (count($ids) < $count) {
        $ids = array_merge($ids, $query([
            'posts_per_page' => $count - count($ids),
            'tax_query'      => [$featured_tax + ['operator' => 'NOT IN']],
        ]));
    }
    return array_map('intval', $ids);
}

function is_live(int $id, bool $with_drafts = false): bool
{
    return (bool) get_posts([
        'post_type'      => 'product',
        'post_status'    => taxi_comps_live_statuses($with_drafts),
        'post__in'       => [$id],
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'meta_query'     => taxi_comps_live_meta_query($with_drafts),
    ]);
}

function slide(int $id, string $line_default, bool $with_drafts = false): ?array
{
    $product = function_exists('wc_get_product') ? wc_get_product($id) : null;
    $statuses = taxi_comps_live_statuses($with_drafts);
    if (!$product || !in_array(get_post_status($id), $statuses, true) || !is_live($id, $with_drafts)) {
        return null;
    }

    $end_gmt = (string) get_post_meta($id, '_lty_end_date_gmt', true);
    $end = $end_gmt ? (int) strtotime($end_gmt . ' UTC') : 0;
    $left = max(0, $end - time());

    $image_id = get_post_meta($id, 'tc_banner_image', true);
    $image_id = (int) (is_array($image_id) ? ($image_id['ID'] ?? 0) : $image_id);
    if (!$image_id || !wp_attachment_is_image($image_id)) {
        $image_id = (int) get_post_thumbnail_id($id);
    }
    // Stored names and meta keep HTML entities; the template escapes, so decode first or "&" shows as "&amp;".
    $plain = fn(string $text) => html_entity_decode($text, ENT_QUOTES, 'UTF-8');
    $title = $plain($product->get_name());

    $line = trim((string) get_post_meta($id, 'tc_banner_line', true));
    $line = $line !== '' ? $line : $line_default;
    $fill = fn(string $text) => $plain(function_exists('taxi_comps_fill') ? taxi_comps_fill($text, $id) : $text);

    return [
        'title'      => $title,
        'permalink'  => get_permalink($id),
        'image_url'  => $image_id ? (string) wp_get_attachment_image_url($image_id, 'full') : '',
        'image_alt'  => $image_id ? ($plain((string) get_post_meta($image_id, '_wp_attachment_image_alt', true)) ?: $title) : $title,
        'line'       => $fill($line),
        'end_ms'     => $end * 1000,
        'close_text' => $end ? $fill('{end_long}') : '',
        'clock'      => array_map(fn($n) => sprintf('%02d', $n), [
            intdiv($left, DAY_IN_SECONDS),
            intdiv($left % DAY_IN_SECONDS, HOUR_IN_SECONDS),
            intdiv($left % HOUR_IN_SECONDS, MINUTE_IN_SECONDS),
            $left % MINUTE_IN_SECONDS,
        ]),
    ];
}
