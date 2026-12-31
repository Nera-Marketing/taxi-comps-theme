<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Meta Pixel (PixelYourSite) behind the cookie banner (Complianz, "marketing" category).
 *
 * Complianz keeps the PixelYourSite scripts from running until the visitor accepts. This file covers what
 * the two plugins do not do on their own:
 * - nothing is tracked when Complianz is missing or switched off;
 * - the pixel is blocked from the first page view after PixelYourSite is switched on;
 * - an add to basket made without consent is not kept and sent later;
 * - Purchase is sent once per order, and only when the order is paid.
 *
 * The plugin settings are written by inc/meta-pixel/setup-cli.php.
 */

const TAXI_COMPS_PURCHASE_SENT_META = '_taxi_comps_meta_purchase_sent';
const TAXI_COMPS_PURCHASE_COOKIE    = 'taxi_comps_purchase_sent';

function taxi_comps_marketing_consent(): bool
{
    return function_exists('cmplz_has_consent') && cmplz_has_consent('marketing');
}

add_filter('pys_disable_by_gdpr', function ($disabled) {
    return $disabled || !function_exists('cmplz_has_consent');
});

// Complianz keeps its list of scripts to block for 30 minutes. A list made while PixelYourSite was off lets the
// pixel run without consent, so drop it before the page is rendered and Complianz makes a new one.
add_action('template_redirect', function () {
    if (!defined('PYS_FREE_VERSION') || !function_exists('cmplz_get_transient')) {
        return;
    }
    $blocked = cmplz_get_transient('cmplz_blocked_scripts');
    if (is_array($blocked) && !isset($blocked['pixelyoursite/dist'])) {
        cmplz_delete_transient('cmplz_blocked_scripts');
    }
}, 0);

// Only for background requests: on a page render this would also stop the pixel from starting when the
// visitor accepts on that page.
add_filter('pys_disable_facebook_by_gdpr', function ($disabled) {
    return $disabled || (wp_doing_ajax() && !taxi_comps_marketing_consent());
});

/** The order on the order-received page, when the request carries its key. */
function taxi_comps_received_order(): ?WC_Order
{
    if (!function_exists('is_order_received_page') || !is_order_received_page()) {
        return null;
    }
    $order = wc_get_order(absint(get_query_var('order-received')));
    $key   = isset($_GET['key']) ? wc_clean(wp_unslash($_GET['key'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    return $order instanceof WC_Order && is_string($key) && hash_equals($order->get_order_key(), $key) ? $order : null;
}

add_action('template_redirect', function () {
    if (!function_exists('PixelYourSite\\PYS') || !function_exists('is_order_received_page') || !is_order_received_page()) {
        return;
    }

    $order = taxi_comps_received_order();
    // Accepted on this page earlier: the browser sent the event and left this cookie.
    if ($order && absint($_COOKIE[TAXI_COMPS_PURCHASE_COOKIE] ?? 0) === $order->get_id() && !$order->get_meta(TAXI_COMPS_PURCHASE_SENT_META)) {
        taxi_comps_mark_purchase_sent($order);
    }

    if (!$order || !$order->is_paid() || $order->get_meta(TAXI_COMPS_PURCHASE_SENT_META)) {
        PixelYourSite\PYS()->setOption('woo_purchase_enabled', false);
        if ($order && $order->has_status(['pending', 'on-hold'])) {
            add_action('wp_footer', fn() => taxi_comps_print_payment_wait($order), 99);
        }
        return;
    }

    add_action('wp_footer', function () use ($order) {
        if (taxi_comps_marketing_consent()) {
            taxi_comps_mark_purchase_sent($order);
            return;
        }
        $cookie = wp_json_encode(TAXI_COMPS_PURCHASE_COOKIE . '=' . $order->get_id() . ';path=/;max-age=2592000;SameSite=Lax');
        wp_print_inline_script_tag(
            "document.addEventListener('cmplz_status_change',function(e){if(e.detail&&e.detail.category==='marketing'&&e.detail.value==='allow'){document.cookie=$cookie;}});"
        );
    }, 99);
});

function taxi_comps_mark_purchase_sent(WC_Order $order): void
{
    $order->update_meta_data(TAXI_COMPS_PURCHASE_SENT_META, time());
    $order->save_meta_data();
}

/**
 * Cashflows confirms a payment by webhook, which can arrive after the customer is back on the site. Check for
 * up to a minute and reload once it is paid, so the paid page (and its Purchase event) is what they end on.
 * The instant win screen reloads the page itself, so it is left alone.
 */
function taxi_comps_print_payment_wait(WC_Order $order): void
{
    if (!taxi_comps_marketing_consent()) {
        return;
    }
    $url = wp_json_encode(add_query_arg(
        ['order' => $order->get_id(), 'key' => $order->get_order_key()],
        WC_AJAX::get_endpoint('taxi_comps_order_paid')
    ));
    wp_print_inline_script_tag(<<<JS
(function () {
    var tries = 0;
    function check() {
        if (document.querySelector('[data-lty-rs-retry-url]') || ++tries > 20) { return; }
        fetch($url, { credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) { return r.json(); })
            .then(function (r) { if (r.paid) { location.reload(); } else { setTimeout(check, 3000); } })
            .catch(function () { setTimeout(check, 3000); });
    }
    setTimeout(check, 3000);
})();
JS);
}

add_action('wc_ajax_taxi_comps_order_paid', function () {
    // phpcs:disable WordPress.Security.NonceVerification.Recommended
    $order = wc_get_order(absint($_GET['order'] ?? 0));
    $key   = isset($_GET['key']) ? wc_clean(wp_unslash($_GET['key'])) : '';
    // phpcs:enable
    nocache_headers();
    wp_send_json(['paid' => $order instanceof WC_Order && is_string($key) && hash_equals($order->get_order_key(), $key) && $order->is_paid()]);
});

add_action('wp_enqueue_scripts', function () {
    $path = get_stylesheet_directory() . '/assets/css/cookie-banner.css';
    if (function_exists('cmplz_has_consent') && is_readable($path)) {
        wp_enqueue_style('taxi-comps-cookie-banner', get_stylesheet_directory_uri() . '/assets/css/cookie-banner.css', ['taxi-comps-brand'], (string) filemtime($path));
    }
}, 110);
