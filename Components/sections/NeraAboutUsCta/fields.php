<?php
namespace Nera\Components\NeraAboutUsCta;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraAboutUsCta',
        'name'       => 'NeraAboutUsCta',
        'label'      => __('About Us — Call to Action', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_nera_about_us_cta_heading',
                'label'         => __('Heading', 'taxi-comps'),
                'name'          => 'cta_heading',
                'type'          => 'text',
                'default_value' => __('Join the community', 'taxi-comps'),
            ],
            [
                'key'           => 'field_nera_about_us_cta_description',
                'label'         => __('Description', 'taxi-comps'),
                'name'          => 'cta_description',
                'type'          => 'textarea',
                'default_value' => __('Be part of a transparent, supportive journey where everyone has a chance to win.', 'taxi-comps'),
                'rows'          => 2,
                'new_lines'     => '',
            ],
            [
                'key'           => 'field_nera_about_us_cta_primary_text',
                'label'         => __('Primary button text', 'taxi-comps'),
                'name'          => 'cta_primary_text',
                'type'          => 'text',
                'default_value' => __('Explore competitions', 'taxi-comps'),
            ],
            [
                'key'           => 'field_nera_about_us_cta_primary_url',
                'label'         => __('Primary button link', 'taxi-comps'),
                'name'          => 'cta_primary_url',
                'type'          => 'url',
            ],
            [
                'key'           => 'field_nera_about_us_cta_secondary_text',
                'label'         => __('Secondary button text', 'taxi-comps'),
                'name'          => 'cta_secondary_text',
                'type'          => 'text',
                'default_value' => __('Get in touch', 'taxi-comps'),
            ],
            [
                'key'           => 'field_nera_about_us_cta_secondary_url',
                'label'         => __('Secondary button link', 'taxi-comps'),
                'name'          => 'cta_secondary_url',
                'type'          => 'url',
            ],
        ],
    ];
}
