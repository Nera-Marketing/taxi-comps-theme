<?php
namespace Nera\Components\NeraAboutUsHero;

if (!defined('ABSPATH')) exit;

function get_acf_layout(): array {
    return [
        'key'        => 'layout_NeraAboutUsHero',
        'name'       => 'NeraAboutUsHero',
        'label'      => __('About Us — Hero', 'taxi-comps'),
        'display'    => 'block',
        'sub_fields' => [
            [
                'key'           => 'field_nera_about_us_hero_eyebrow',
                'label'         => __('Eyebrow', 'taxi-comps'),
                'name'          => 'hero_eyebrow',
                'type'          => 'text',
                'default_value' => __('About us', 'taxi-comps'),
            ],
            [
                'key'          => 'field_nera_about_us_hero_title',
                'label'        => __('Title', 'taxi-comps'),
                'name'         => 'title',
                'type'         => 'text',
                'instructions' => __('Left empty, the page title is shown.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_nera_about_us_hero_tagline',
                'label'         => __('Tagline', 'taxi-comps'),
                'name'          => 'hero_tagline',
                'type'          => 'textarea',
                'rows'          => 2,
                'new_lines'     => '',
                'default_value' => __('Building a community rooted in transparency, trust, and exciting opportunities for everyone.', 'taxi-comps'),
            ],
            [
                'key'           => 'field_nera_about_us_hero_image',
                'label'         => __('Image', 'taxi-comps'),
                'name'          => 'hero_image',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],
            [
                'key'           => 'field_nera_about_us_hero_image_placeholder',
                'label'         => __('Image placeholder text', 'taxi-comps'),
                'name'          => 'image_placeholder',
                'type'          => 'text',
                'instructions'  => __('Shown in the image frame while no image is set.', 'taxi-comps'),
                'default_value' => __('Image placeholder', 'taxi-comps'),
            ],
        ],
    ];
}
