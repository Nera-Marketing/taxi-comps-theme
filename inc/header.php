<?php
if (!defined('ABSPATH')) {
    exit;
}

add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    $count = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
    $fragments['span.tc-basket-count'] = '<span class="tc-basket-count tc-fm">' . esc_html($count) . '</span>';
    return $fragments;
});
