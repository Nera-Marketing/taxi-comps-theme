<?php
namespace Nera\Components\TcPostalEntry;

if (!defined('ABSPATH')) exit;

/**
 * Free entry by post: title, intro, rules button, the parent's postal entry address and optional points.
 *
 * @return array{title: string, intro: string, button_text: string, button_link: string, address_title: string, address: list<string>, points: list<array{title: string, text: string}>}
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

    $link = $field('tc_post_button_link', '');
    if (is_numeric($link)) {
        $link = get_permalink((int) $link);
    }
    if (!is_string($link) || $link === '') {
        $link = taxi_comps_page_url((int) wc_terms_and_conditions_page_id(), '/terms-and-conditions/');
    }

    // Read raw so the address matches the product-page postal dialog, which reads the same options.
    $option = fn(string $key): string => trim((string) get_option('options_' . $key, ''));
    $address = array_values(array_filter([
        $option('postal_company_name'),
        $option('postal_address_line_1'),
        trim($option('postal_town_city') . ' ' . $option('postal_postcode')),
    ], fn($line) => $line !== ''));

    $points = $field('tc_post_points', null);
    if (!is_array($points)) {
        $points = [];
    }
    $rows = [];
    foreach ($points as $point) {
        if (!is_array($point)) continue;
        $title = trim((string) ($point['title'] ?? ''));
        $body = trim((string) ($point['text'] ?? ''));
        if ($title === '' && $body === '') continue;
        $rows[] = ['title' => $title, 'text' => $body];
    }

    return [
        'title'         => $text('tc_post_title', 'Free entry by post'),
        'intro'         => $text('tc_post_intro', 'Every draw has a free postal route, with the same chance as a paid ticket.'),
        'button_text'   => $text('tc_post_button_text', 'Read the postal entry rules'),
        'button_link'   => $link,
        'address_title' => $text('tc_post_address_title', 'Send a postcard to'),
        'address'       => $address,
        'points'        => $rows,
    ];
}
