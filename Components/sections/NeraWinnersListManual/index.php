<?php
namespace Nera\Components\NeraWinnersListManual;

if (!defined('ABSPATH')) exit;

/**
 * Manual winners grid (filter tabs, cards, Load More), rendered by the parent's own part.
 * The part reads the legacy winners fields of the page; inc/winners-components.php answers them from this row.
 *
 * @param array $args
 * @return array{html: string}
 */
function get_data(array $args = []): array
{
    ob_start();
    get_template_part('template-parts/winners/winners-grid');
    return ['html' => (string) ob_get_clean()];
}
