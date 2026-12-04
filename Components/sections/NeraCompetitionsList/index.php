<?php
namespace Nera\Components\NeraCompetitionsList;

if (!defined('ABSPATH')) exit;

/**
 * Competition grid with its filters, rendered by the parent's own part so its markup, Alpine state and AJAX stay in one place.
 * The empty-state copy reaches the parent grid through the Shop page meta bridge in inc/listing-components.php.
 *
 * @param array $args
 * @return array{html: string}
 */
function get_data(array $args = []): array
{
    ob_start();
    get_template_part('template-parts/homepage/categories-filter');
    return ['html' => (string) ob_get_clean()];
}
