<?php
namespace Nera\Components\NeraWinnersListDynamic;

if (!defined('ABSPATH')) exit;

/**
 * Winners from finished competitions (main draw and instant wins) with filter tabs and AJAX Load More,
 * rendered by the parent's own part. Its winner types and empty-state copy come from this row
 * through the bridges in inc/winners-components.php, on the page and in the Load More request.
 *
 * @param array $args
 * @return array{html: string}
 */
function get_data(array $args = []): array
{
    ob_start();
    get_template_part('template-parts/winners-dynamic/winners-grid');
    return ['html' => (string) ob_get_clean()];
}
