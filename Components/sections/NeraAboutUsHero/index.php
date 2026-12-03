<?php
namespace Nera\Components\NeraAboutUsHero;

if (!defined('ABSPATH')) exit;

/**
 * About Us hero: eyebrow, title, tagline and an image (or a placeholder frame).
 *
 * @param array $args
 * @return array{
 *   hero_eyebrow: string,      // eyebrow above the title
 *   title: string,             // hero heading, default the page title
 *   hero_tagline: string,      // italic line under the title
 *   hero_image_url: string,    // '' shows the placeholder frame
 *   hero_image_alt: string,
 *   image_placeholder: string, // text inside the placeholder frame
 * }
 */
function get_data(array $args = []): array
{
    $image = taxi_comps_row_field($args, 'hero_image');
    $url = '';
    $alt = '';
    if (is_array($image)) {
        $url = (string) ($image['url'] ?? '');
        $alt = (string) ($image['alt'] ?? '');
    } elseif (is_numeric($image) && (int) $image > 0) {
        $url = (string) wp_get_attachment_image_url((int) $image, 'full');
        $alt = (string) get_post_meta((int) $image, '_wp_attachment_image_alt', true);
    } elseif (is_string($image)) {
        $url = $image;
    }

    return [
        'hero_eyebrow'      => (string) taxi_comps_row_field($args, 'hero_eyebrow', __('About us', 'taxi-comps')),
        'title'             => (string) taxi_comps_row_field($args, 'title', html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8')),
        'hero_tagline'      => (string) taxi_comps_row_field($args, 'hero_tagline',
                                   __('Building a community rooted in transparency, trust, and exciting opportunities for everyone.', 'taxi-comps')),
        'hero_image_url'    => esc_url_raw($url),
        'hero_image_alt'    => $alt,
        'image_placeholder' => (string) taxi_comps_row_field($args, 'image_placeholder', __('Image placeholder', 'taxi-comps')),
    ];
}
