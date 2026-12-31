<?php
/**
 * Settings for the Meta Pixel and the cookie banner. A second run puts the plugin settings and the policy's cookie
 * list back to the values below, and keeps the banner's wording and colours.
 *
 *   wp plugin install complianz-gdpr pixelyoursite --activate
 *   wp eval-file wp-content/themes/taxi-comps/inc/meta-pixel/setup-cli.php --user=<admin login>
 */
if (!defined('WP_CLI') || !WP_CLI) {
    exit;
}
if (!function_exists('PixelYourSite\\PYS') || !defined('CMPLZ_VERSION') && !class_exists('COMPLIANZ')) {
    WP_CLI::error('Activate complianz-gdpr and pixelyoursite first.');
}
if (!current_user_can('manage_options')) {
    WP_CLI::error('Run with --user=<admin login>: Complianz only saves settings for an administrator.');
}

$pixel_id = '1856460112245714';

/* PixelYourSite: PageView, ViewContent, AddToCart, InitiateCheckout, Purchase. Nothing else. */
PixelYourSite\PYS()->updateOptions([
    'woo_enabled'                      => true,
    'woo_view_content_enabled'         => true,
    'woo_add_to_cart_enabled'          => true,
    'woo_add_to_cart_on_button_click'  => true,
    'woo_add_to_cart_catch_method'     => 'add_cart_hook',
    'woo_initiate_checkout_enabled'    => true,
    'woo_purchase_enabled'             => true,
    'woo_purchase_value_option'        => 'price',
    'woo_view_category_enabled'        => false,
    'woo_view_cart_enabled'            => false,
    'woo_remove_from_cart_enabled'     => false,
    'automatic_events_enabled'         => false,
    'woo_enabled_save_data_to_orders'  => false,
    'woo_add_enrich_to_admin_email'    => false,
    'purchase_summary_email'           => false,
]);
PixelYourSite\Facebook()->updateOptions([
    'enabled'                   => true,
    'pixel_id'                  => [$pixel_id],
    'advanced_matching_enabled' => false,
    'disable_noscript'          => true, // the noscript image is sent without asking for consent
]);

/* Complianz: UK opt-in, Accept / Deny only, generated cookie policy. */
$settings = [
    'regions'                          => 'uk',
    'uk_consent_regions'               => 'no',
    'cookie-statement'                 => 'generated',
    'privacy-statement'                => 'custom',
    'impressum'                        => 'none',
    'disclaimer'                       => 'none',
    'organisation_name'                => taxi_comps_setting('legal_business_name', get_bloginfo('name')),
    'address_company'                  => taxi_comps_setting('legal_business_address', ''),
    'country_company'                  => 'GB',
    'email_company'                    => taxi_comps_setting('legal_contact_email', get_option('admin_email')),
    'compile_statistics'               => 'no',
    'consent_per_service'              => 'no',
    'uses_thirdparty_services'         => 'no',
    'uses_social_media'                => 'no', // the generated text for it is about like and share buttons
    'uses_firstparty_marketing_cookies' => 'yes',
    'uses_ad_cookies'                  => 'no',  // the generated text for it says adverts are not personalised
    'uses_wordpress_comments'          => 'no',
    'use_cdb_api'                      => 'no',
    'use_cdb_links'                    => 'no',
    'enable_cookie_banner'             => 'yes',
    'enable_cookie_blocker'            => 'yes',
];
foreach ($settings as $name => $value) {
    cmplz_update_option($name, $value);
}
update_option('cmplz_privacy-statement_custom_page', (int) get_option('wp_page_for_privacy_policy'));

$policy = (int) COMPLIANZ::$document->get_shortcode_page_id('cookie-statement', 'uk', false);
if (!$policy) {
    $policy = (int) COMPLIANZ::$documents_admin->create_page('cookie-statement', 'uk', 'Cookie Policy');
}
WP_CLI::log("Cookie policy page: $policy " . get_permalink($policy));

/* What the policy lists under "Placed cookies". Written here, not fetched, so it matches what the site sets. */
$services = [
    'Meta Pixel (Facebook)' => [
        'thirdParty' => 1, 'sharesData' => 1, 'privacyStatementURL' => 'https://www.facebook.com/privacy/policy/',
        'cookies' => [
            ['_fbp', '3 months', 'Marketing/Tracking', 'identify a browser so Meta can match visits and ticket purchases to its adverts'],
            ['_fbc', '3 months', 'Marketing/Tracking', 'remember the Facebook or Instagram advert that was clicked to reach the site'],
        ],
    ],
    'PixelYourSite' => [
        'thirdParty' => 0, 'sharesData' => 0, 'privacyStatementURL' => '',
        'cookies' => [
            ['pys_*', '7 days', 'Marketing/Tracking', 'remember the first page and visit for the Meta Pixel'],
            ['pysTrafficSource', '7 days', 'Marketing/Tracking', 'remember which site or advert the visit came from'],
            ['last_pys*', '7 days', 'Marketing/Tracking', 'remember the latest visit for the Meta Pixel'],
            ['pbid', '6 months', 'Marketing/Tracking', 'tell one browser from another for the Meta Pixel'],
        ],
    ],
    'WooCommerce' => [
        'thirdParty' => 0, 'sharesData' => 0, 'privacyStatementURL' => '',
        'cookies' => [
            ['woocommerce_*', 'session', 'Functional', 'keep the basket contents up to date'],
            ['wp_woocommerce_session_*', '2 days', 'Functional', 'keep the basket until checkout'],
            ['sbjs_*', '6 months', 'Statistics', 'record on the order how the visitor reached the site'],
        ],
    ],
    'Taxi Comps' => [
        'thirdParty' => 0, 'sharesData' => 0, 'privacyStatementURL' => '',
        'cookies' => [
            ['PHPSESSID', 'session', 'Functional', 'keep the visit working from page to page'],
            ['cmplz_*', '365 days', 'Functional', 'remember the cookie choice'],
            ['taxi_comps_purchase_sent', '30 days', 'Marketing/Tracking', 'stop a purchase being counted twice'],
        ],
    ],
];
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->prefix}cmplz_cookies");
$wpdb->query("DELETE FROM {$wpdb->prefix}cmplz_services");
foreach ($services as $name => $details) {
    $service = new CMPLZ_SERVICE();
    $service->add($name, ['en'], 'en', 'service', false);
    $service = new CMPLZ_SERVICE($name);
    foreach (['thirdParty', 'sharesData', 'privacyStatementURL'] as $field) {
        $service->$field = $details[$field];
    }
    $service->sync = false;
    $service->save(false, false);
    foreach ($details['cookies'] as [$cookie_name, $retention, $purpose, $function]) {
        $cookie = new CMPLZ_COOKIE();
        $cookie->add($cookie_name, ['en'], 'en', $name, false);
        $cookie = new CMPLZ_COOKIE($cookie_name, 'en', $name);
        $cookie->retention      = $retention;
        $cookie->purpose        = $purpose;
        $cookie->cookieFunction = $function;
        $cookie->service        = $name;
        $cookie->sync           = false;
        $cookie->showOnPolicy   = true;
        $cookie->save();
    }
}

if (!get_option('cmplz_wizard_completed_once')) {
    update_option('cmplz_wizard_completed_once', true);
}

$banner_id = function_exists('cmplz_get_default_banner_id') ? (int) cmplz_get_default_banner_id() : 0;
$banner    = new CMPLZ_COOKIEBANNER($banner_id ?: false);
$first_run = $banner->title !== 'Taxi Comps';
$banner->title                  = 'Taxi Comps';
$banner->default                = true;
$banner->position               = 'bottom-left';
$banner->animation              = 'none';
$banner->use_categories         = 'no';
$banner->manage_consent_options = 'hover-hide-mobile'; // on phones the footer link to the cookie policy has the switch
$banner->use_logo               = 'hide';
$banner->close_button           = true; // hides the banner, gives no consent
if ($first_run) { // later runs keep the wording and colours an admin has edited in Complianz
    $banner->header        = ['text' => 'Cookies', 'show' => true];
    $banner->accept        = 'Accept';
    $banner->dismiss       = ['text' => 'Deny', 'show' => true];
    $banner->message_optin = 'We use a Meta cookie to measure our ads. It shows us which ones bring people to our competitions, and is only switched on if you accept.';
    $corners = ['top' => 3, 'right' => 3, 'bottom' => 3, 'left' => 3, 'type' => 'px'];
    $banner->colorpalette_background    = ['color' => '#151513', 'border' => '#44443e'];
    $banner->colorpalette_text          = ['color' => '#dcdee0', 'hyperlink' => '#dcdee0'];
    $banner->colorpalette_button_accept = ['background' => '#f5a000', 'border' => '#f5a000', 'text' => '#0c0c0b'];
    $banner->colorpalette_button_deny   = ['background' => '#151513', 'border' => '#6b6961', 'text' => '#f0f1f2'];
    $banner->border_width               = ['top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1];
    $banner->colorpalette_border_radius = $corners;
    $banner->buttons_border_radius      = $corners;
}
$banner->save();
cmplz_delete_transients_by_prefix('page_links_');

/* Footer link to the policy. */
$menu = get_nav_menu_locations()['footer-menu'] ?? 0;
if ($menu && $policy) {
    $linked = wp_list_filter(wp_get_nav_menu_items($menu) ?: [], ['object' => 'page', 'object_id' => (string) $policy]);
    if (!$linked) {
        wp_update_nav_menu_item($menu, 0, [
            'menu-item-title'     => 'Cookies',
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $policy,
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ]);
    }
}
WP_CLI::success('Meta Pixel and cookie banner settings saved.');
