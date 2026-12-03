<?php
namespace Nera\Components\NeraWhyChooseUs;

if (!defined('ABSPATH')) exit;

/**
 * Trust section: title, subtitle and icon cards. Items without a title are skipped.
 *
 * @param array $args
 * @return array{
 *   title: string,     // '' hides the heading
 *   subtitle: string,  // '' hides the paragraph
 *   items: array<int, array{icon: string, title: string, description: string}>,  // icon is sanitised SVG markup
 * }
 */
function get_data(array $args = []): array
{
    $items = [];
    foreach ((array) taxi_comps_row_field($args, 'items', []) as $item) {
        $title = trim((string) ($item['title'] ?? ''));
        if ($title === '') {
            continue;
        }
        $items[] = [
            'icon'        => svg((string) ($item['icon'] ?? '')),
            'title'       => $title,
            'description' => trim((string) ($item['description'] ?? '')),
        ];
    }

    return [
        'title'    => trim((string) taxi_comps_row_field($args, 'title', '')),
        'subtitle' => trim((string) taxi_comps_row_field($args, 'subtitle', '')),
        'items'    => $items,
    ];
}

/** Editor-entered SVG limited to drawing elements; kses lowercases attribute names, so viewBox is restored after. */
function svg(string $markup): string
{
    $shape = ['fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'transform' => true];
    $allowed = [
        'svg'      => $shape + ['xmlns' => true, 'width' => true, 'height' => true, 'viewbox' => true, 'class' => true, 'aria-hidden' => true],
        'g'        => $shape,
        'path'     => $shape + ['d' => true],
        'rect'     => $shape + ['x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true],
        'circle'   => $shape + ['cx' => true, 'cy' => true, 'r' => true],
        'ellipse'  => $shape + ['cx' => true, 'cy' => true, 'rx' => true, 'ry' => true],
        'line'     => $shape + ['x1' => true, 'y1' => true, 'x2' => true, 'y2' => true],
        'polyline' => $shape + ['points' => true],
        'polygon'  => $shape + ['points' => true],
    ];
    return str_replace(' viewbox=', ' viewBox=', wp_kses(trim($markup), $allowed));
}
