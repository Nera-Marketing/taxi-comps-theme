<?php
namespace Nera\Components\NeraAboutUsCta;

if (!defined('ABSPATH')) exit;

/**
 * About Us call to action: heading, description and two buttons.
 *
 * @param array $args
 * @return array{
 *   cta_heading: string,
 *   cta_description: string,
 *   cta_primary_text: string,
 *   cta_primary_url: string,
 *   cta_secondary_text: string,
 *   cta_secondary_url: string,
 * }
 */
function get_data(array $args = []): array
{
    // Same-site links follow the request's scheme, as home_url() does at render time.
    $link = function (string $url): string {
        $url = esc_url_raw($url);
        return wp_parse_url($url, PHP_URL_HOST) === wp_parse_url(home_url(), PHP_URL_HOST) ? set_url_scheme($url) : $url;
    };

    return [
        'cta_heading'        => (string) taxi_comps_row_field($args, 'cta_heading', __('Join the community', 'taxi-comps')),
        'cta_description'    => (string) taxi_comps_row_field($args, 'cta_description',
                                    __('Be part of a transparent, supportive journey where everyone has a chance to win.', 'taxi-comps')),
        'cta_primary_text'   => (string) taxi_comps_row_field($args, 'cta_primary_text', __('Explore competitions', 'taxi-comps')),
        'cta_primary_url'    => $link((string) taxi_comps_row_field($args, 'cta_primary_url', home_url('/shop/'))),
        'cta_secondary_text' => (string) taxi_comps_row_field($args, 'cta_secondary_text', __('Get in touch', 'taxi-comps')),
        'cta_secondary_url'  => $link((string) taxi_comps_row_field($args, 'cta_secondary_url', home_url('/contact/'))),
    ];
}
