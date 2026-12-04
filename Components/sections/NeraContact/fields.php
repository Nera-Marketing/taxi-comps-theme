<?php
namespace Nera\Components\NeraContact;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    $cards_on = [[['field' => 'field_nera_contact_show_contact_cards', 'operator' => '==', 'value' => '1']]];
    return [
        'key'        => 'layout_NeraContact',
        'name'       => 'NeraContact',
        'label'      => __('Contact — Details', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            ['key' => 'field_nera_contact_tab_info', 'label' => __('Contact Info', 'taxi-comps'), 'name' => 'tab_info', 'type' => 'tab'],
            [
                'key'           => 'field_nera_contact_show_contact_cards',
                'label'         => __('Show contact details', 'taxi-comps'),
                'name'          => 'show_contact_cards',
                'type'          => 'true_false',
                'ui'            => 1,
                'default_value' => 1,
                'instructions'  => __('The column also hides when the address, email, phone and social links are all empty.', 'taxi-comps'),
            ],
            ['key' => 'field_nera_contact_get_in_touch_heading', 'label' => __('Heading', 'taxi-comps'), 'name' => 'get_in_touch_heading', 'type' => 'text', 'default_value' => __('Get in Touch', 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_get_in_touch_description', 'label' => __('Intro', 'taxi-comps'), 'name' => 'get_in_touch_description', 'type' => 'textarea', 'rows' => 2, 'new_lines' => '', 'default_value' => __("Have questions about our competitions? We're here to help.", 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_visit_label', 'label' => __('Address label', 'taxi-comps'), 'name' => 'visit_label', 'type' => 'text', 'default_value' => __('VISIT US', 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_contact_address', 'label' => __('Address', 'taxi-comps'), 'name' => 'contact_address', 'type' => 'textarea', 'rows' => 3, 'new_lines' => '', 'instructions' => __('Leave empty to hide it.', 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_email_label', 'label' => __('Email label', 'taxi-comps'), 'name' => 'email_label', 'type' => 'text', 'default_value' => __('EMAIL US', 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_contact_email', 'label' => __('Email', 'taxi-comps'), 'name' => 'contact_email', 'type' => 'email', 'instructions' => __('Leave empty to hide it.', 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_call_label', 'label' => __('Phone label', 'taxi-comps'), 'name' => 'call_label', 'type' => 'text', 'default_value' => __('CALL US', 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_contact_phone', 'label' => __('Phone', 'taxi-comps'), 'name' => 'contact_phone', 'type' => 'text', 'instructions' => __('Leave empty to hide it.', 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_follow_label', 'label' => __('Social links label', 'taxi-comps'), 'name' => 'follow_label', 'type' => 'text', 'default_value' => __('Follow us', 'taxi-comps'), 'instructions' => __('Social links come from the theme settings.', 'taxi-comps'), 'conditional_logic' => $cards_on],
            ['key' => 'field_nera_contact_tab_form', 'label' => __('Form', 'taxi-comps'), 'name' => 'tab_form', 'type' => 'tab'],
            ['key' => 'field_nera_contact_form_heading', 'label' => __('Form heading', 'taxi-comps'), 'name' => 'form_heading', 'type' => 'text', 'default_value' => __('Send Us a Message', 'taxi-comps')],
            ['key' => 'field_nera_contact_form_description', 'label' => __('Form intro', 'taxi-comps'), 'name' => 'form_description', 'type' => 'textarea', 'rows' => 2, 'new_lines' => ''],
            ['key' => 'field_nera_contact_fluent_form_id', 'label' => __('Fluent Form ID', 'taxi-comps'), 'name' => 'fluent_form_id', 'type' => 'number', 'min' => 0, 'default_value' => 0],
        ],
    ];
}
