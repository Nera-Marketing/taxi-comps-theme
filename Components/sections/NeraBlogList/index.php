<?php
namespace Nera\Components\NeraBlogList;

if (!defined('ABSPATH')) exit;

/**
 * Posts index list: the parent's blog loop in the wrapper the parent home.php printed.
 * Renders nothing outside the posts index, where the main query holds no posts to list.
 *
 * The parent loop reads plain $empty_title / $empty_description, which get_template_part() cannot pass;
 * load_template() extracts the main query's query_vars into the template scope, so they are set there
 * for this one call and removed after.
 *
 * @param array $args
 * @return array{html: string}
 */
function get_data(array $args = []): array
{
    global $wp_query;
    if (!is_home() || !($wp_query instanceof \WP_Query)) {
        return ['html' => ''];
    }

    $vars = array_filter([
        'empty_title'       => (string) taxi_comps_row_field($args, 'empty_title', ''),
        'empty_description' => (string) taxi_comps_row_field($args, 'empty_text', ''),
    ], 'strlen');

    foreach ($vars as $key => $value) {
        $wp_query->query_vars[$key] = $value;
    }

    ob_start();
    try {
        echo '<div class="bg-background-secondary min-h-screen"><div class="max-w-7xl mx-auto px-4 py-10 md:py-12">';
        get_template_part('template-parts/blog/loop');
        echo '</div></div>';
    } finally {
        foreach (array_keys($vars) as $key) {
            unset($wp_query->query_vars[$key]);
        }
    }

    return ['html' => (string) ob_get_clean()];
}
