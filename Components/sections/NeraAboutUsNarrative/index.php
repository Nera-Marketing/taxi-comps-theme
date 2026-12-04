<?php
namespace Nera\Components\NeraAboutUsNarrative;

if (!defined('ABSPATH')) exit;

/**
 * About Us narrative: rich text, or a placeholder line while it is empty.
 *
 * @param array $args
 * @return array{
 *   narrative_label: string,       // screen-reader label of the section
 *   narrative: string,             // wp_kses_post HTML, may be ''
 *   narrative_placeholder: string, // shown while narrative is ''
 * }
 */
function get_data(array $args = []): array
{
    return [
        'narrative_label'       => (string) taxi_comps_row_field($args, 'narrative_label', __('Our narrative', 'taxi-comps')),
        'narrative'             => wp_kses_post((string) taxi_comps_row_field($args, 'narrative', '')),
        'narrative_placeholder' => (string) taxi_comps_row_field($args, 'narrative_placeholder', __('More about us is coming soon…', 'taxi-comps')),
    ];
}
