<?php
namespace Nera\Components\NeraClosedPrizesList;

if (!defined('ABSPATH')) exit;

/**
 * Closed and finished competitions with AJAX Load More, rendered by the parent's own part.
 * Its empty-state copy comes from this row through inc/winners-components.php.
 *
 * @param array $args
 * @return array{html: string}
 */
function get_data(array $args = []): array
{
    ob_start();
    get_template_part('template-parts/closed-prizes/prizes-grid');
    return ['html' => (string) ob_get_clean()];
}
