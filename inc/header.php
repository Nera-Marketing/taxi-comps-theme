<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * The theme's own logo settings, under Site Identity. Core's "Logo" is left alone: the design needs a
 * second file for the footer, and the theme SVGs stay until an image is chosen here.
 */
add_action('customize_register', function ($wp_customize) {
    $controls = [
        'taxi_comps_header_logo' => [__('Header logo', 'taxi-comps'), __('Header and not-found page. Leave empty for the theme logo.', 'taxi-comps')],
        'taxi_comps_footer_logo' => [__('Footer logo', 'taxi-comps'), __('Footer. Theme Settings → Taxi Comps → Footer logo wins when set. Leave empty for the theme logo.', 'taxi-comps')],
    ];
    foreach ($controls as $id => [$label, $description]) {
        $wp_customize->add_setting($id, ['default' => 0, 'sanitize_callback' => 'absint']);
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, $id, [
            'label'       => $label,
            'description' => $description,
            'section'     => 'title_tagline',
            'mime_type'   => 'image',
            'priority'    => 9,
        ]));
    }
});

/**
 * The first image found: the given attachment, then the one chosen for the Customizer setting, else the
 * theme file at its design size.
 *
 * @return array{src: string, width: int, height: int}
 */
function taxi_comps_logo(string $setting, string $file, int $width, int $height, int $attachment = 0): array
{
    foreach ([$attachment, (int) get_theme_mod($setting)] as $id) {
        // WordPress has no size for an SVG: keep the design size until the file loads.
        if ($id && get_post_mime_type($id) === 'image/svg+xml' && ($url = wp_get_attachment_url($id))) {
            return ['src' => $url, 'width' => $width, 'height' => $height];
        }
        $image = $id ? wp_get_attachment_image_src($id, 'full') : false;
        if ($image) {
            return ['src' => $image[0], 'width' => (int) $image[1], 'height' => (int) $image[2]];
        }
    }
    return ['src' => get_stylesheet_directory_uri() . '/assets/images/' . $file, 'width' => $width, 'height' => $height];
}

add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    $count = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    $fragments['span.tc-basket-count'] = '<span class="tc-basket-count tc-fm">' . esc_html($count) . '</span>';
    return $fragments;
});
