<?php
namespace Nera\Components\NeraContact;

if (!defined('ABSPATH')) exit;

/**
 * Contact body: contact details column and the Fluent Form card. Every text comes from the row;
 * an empty contact detail hides its line.
 *
 * @param array $args
 * @return array{
 *   get_in_touch_heading: string,
 *   get_in_touch_description: string,
 *   show_contact_cards: bool,  // false also when address, email, phone and social URLs are all empty
 *   visit_label: string, email_label: string, call_label: string, follow_label: string,
 *   contact_address: string, contact_email: string, contact_phone: string,
 *   form_heading: string, form_description: string, fluent_form_id: int,
 *   facebook_url: string, twitter_url: string, instagram_url: string, linkedin_url: string,
 *   address_html: string,      // nl2br/esc_html of contact_address
 *   phone_digits: string,      // tel: href digits
 *   can_edit: bool, edit_link: string,
 *   form_html: string,         // rendered Fluent Form, '' when no form is set
 *   form_plugin_missing: bool,
 * }
 */
function get_data(array $args = []): array
{
    $text = static fn(string $key): string => is_scalar($value = taxi_comps_row_field($args, $key, '')) ? trim((string) $value) : '';

    $data = [];
    foreach (['get_in_touch_heading', 'get_in_touch_description', 'visit_label', 'email_label', 'call_label', 'follow_label',
              'contact_address', 'contact_email', 'contact_phone', 'form_heading', 'form_description'] as $key) {
        $data[$key] = $text($key);
    }
    $data['show_contact_cards'] = (bool) taxi_comps_row_field($args, 'show_contact_cards', true);
    $data['fluent_form_id'] = (int) taxi_comps_row_field($args, 'fluent_form_id', 0);

    $data['facebook_url']  = get_theme_mod('nera_facebook_url', '');
    $data['twitter_url']   = get_theme_mod('nera_twitter_url', '');
    $data['instagram_url'] = get_theme_mod('nera_instagram_url', '');
    $data['linkedin_url']  = get_theme_mod('nera_linkedin_url', '');

    if ($data['contact_address'] === '' && $data['contact_email'] === '' && $data['contact_phone'] === ''
        && !$data['facebook_url'] && !$data['twitter_url'] && !$data['instagram_url'] && !$data['linkedin_url']) {
        $data['show_contact_cards'] = false;
    }

    $data['address_html'] = $data['contact_address'] !== '' ? nl2br(esc_html($data['contact_address'])) : '';
    $data['phone_digits'] = $data['contact_phone'] !== '' ? preg_replace('/[^0-9+]/', '', $data['contact_phone']) : '';
    $data['can_edit']     = current_user_can('edit_pages');
    $data['edit_link']    = (string) get_edit_post_link();

    $form_id = $data['fluent_form_id'];
    $data['form_html'] = $form_id > 0 && shortcode_exists('fluentform')
        ? do_shortcode('[fluentform id="' . absint($form_id) . '"]')
        : '';
    $data['form_plugin_missing'] = $form_id > 0 && !shortcode_exists('fluentform');

    return $data;
}
