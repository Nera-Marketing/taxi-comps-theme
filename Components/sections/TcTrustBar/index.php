<?php
namespace Nera\Components\TcTrustBar;

if (!defined('ABSPATH')) exit;

const ICONS = ['live', 'list', 'company', 'post', 'ticket', 'cash', 'winners'];

/**
 * Trust bar: up to four items of icon, big text and small text.
 *
 * @return array{items: list<array{icon: string, value: string, label: string}>, count: int}
 */
function get_data(array $args = []): array
{
    $items = nera_component_field($args, 'tc_trust_items', 'tc_trust_items', null);
    if (!is_array($items)) {
        $items = [];
    }

    // Stored text keeps HTML entities; the template escapes, so decode first or "&" shows as "&amp;".
    $plain = fn(string $text) => trim(html_entity_decode($text, ENT_QUOTES, 'UTF-8'));
    // A text that uses a setting left blank is hidden whole, so no fragment such as "No." remains.
    $fill = function (string $text) use ($plain): string {
        if (!function_exists('taxi_comps_fill')) {
            return $plain($text);
        }
        preg_match_all('/\{([a-z_]+)\}/', $text, $m);
        foreach ($m[1] as $name) {
            $value = taxi_comps_site_placeholder($name);
            if ($value !== null && trim((string) $value) === '') {
                return '';
            }
        }
        return $plain(taxi_comps_fill($text));
    };

    $rows = [];
    foreach ($items as $item) {
        if (!is_array($item)) continue;
        $value = $fill((string) ($item['value'] ?? ''));
        $label = $fill((string) ($item['label'] ?? ''));
        if ($value === '' && $label === '') continue;
        $icon = (string) ($item['icon'] ?? '');
        $rows[] = [
            'icon'  => in_array($icon, ICONS, true) ? $icon : 'winners',
            'value' => $value,
            'label' => $label,
        ];
    }
    $rows = array_slice($rows, 0, 4);

    return ['items' => $rows, 'count' => count($rows)];
}
