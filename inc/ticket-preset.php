<?php
/**
 * Opening number of the ticket slider: the competition's own "Preset(Default) Quantity",
 * else "Default ticket quantity" from Taxi Comps Settings.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('nera_component_data_QuantitySelector', function (array $data): array {
    $product = function_exists('wc_get_product') ? wc_get_product(get_queried_object_id()) : null;
    if (!$product || !method_exists($product, 'get_lty_preset_tickets')) {
        return $data;
    }
    // The raw field: get_preset_tickets() falls back to the minimum when the preset is above the maximum.
    $preset = (int) $product->get_lty_preset_tickets();
    if ($preset < 1) {
        $preset = (int) taxi_comps_setting('tc_default_quantity', 0);
    }
    if ($preset < 1) {
        return $data;
    }

    $highest = min((int) $data['max'], (int) $product->get_max_purchase_quantity());
    $user_limit = (int) $product->get_lty_user_maximum_tickets();
    if ($user_limit > 0) {
        // The plugin's maximum leaves out tickets already bought when stock is below the limit.
        $highest = min($highest, $user_limit - (int) $product->get_user_placed_ticket_count());
    }
    if ($highest >= (int) $data['min']) {
        $data['default'] = max((int) $data['min'], min($preset, $highest));
    }
    return $data;
});
