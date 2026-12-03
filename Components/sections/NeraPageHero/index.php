<?php
namespace Nera\Components\NeraPageHero;

if (!defined('ABSPATH')) exit;

/**
 * Inner-page title block: optional mono label, title, one intro line.
 *
 * variant and eyebrow_icon stay in the data and the editor; the template does not render them.
 *
 * @param array $args
 * @return array{
 *   variant: string,       // 'default' | 'compact'
 *   eyebrow_label: string, // '' hides the label
 *   eyebrow_icon: string,  // not rendered
 *   title: string,         // default the page title
 *   description: string,   // '' hides the intro
 * }
 */
function get_data(array $args = []): array
{
    return [
        'variant'       => taxi_comps_row_field($args, 'variant') === 'compact' ? 'compact' : 'default',
        'eyebrow_label' => (string) taxi_comps_row_field($args, 'eyebrow_label', ''),
        'eyebrow_icon'  => (string) taxi_comps_row_field($args, 'eyebrow_icon', ''),
        'title'         => (string) taxi_comps_row_field($args, 'title', html_entity_decode(get_the_title(nera_component_context_post_id() ?: 0), ENT_QUOTES, 'UTF-8')),
        'description'   => (string) taxi_comps_row_field($args, 'description', ''),
    ];
}
