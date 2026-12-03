<?php
namespace Nera\Components\NeraLegalHead;

if (!defined('ABSPATH')) exit;

/**
 * Text page heading. An empty title follows the page title, so a rename carries through.
 *
 * @param array $args
 * @return array{title: string}
 */
function get_data(array $args = []): array
{
    $title = (string) taxi_comps_row_field($args, 'title', '');
    if ($title === '') {
        // get_the_title() returns texturised, entity-encoded text; the template escapes once.
        $title = html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8');
    }

    return ['title' => $title];
}
