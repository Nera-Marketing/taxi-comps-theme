<?php
namespace Nera\Components\NeraAboutUsColumns;

if (!defined('ABSPATH')) exit;

/**
 * About Us two columns: icon, title and plain-text body per column.
 *
 * @param array $args
 * @return array{
 *   story_left_icon: string,     // Material Symbols ligature from icon_choices()
 *   story_left_title: string,
 *   story_left_content: string,  // escaped paragraphs, '' shows the placeholder
 *   story_right_icon: string,
 *   story_right_title: string,
 *   story_right_content: string,
 *   i18n: array{story_left_placeholder: string, story_right_placeholder: string},
 * }
 */
function get_data(array $args = []): array
{
    $icon = function (string $key, string $default) use ($args): string {
        $value = (string) taxi_comps_row_field($args, $key, $default);
        return array_key_exists($value, icon_choices()) ? $value : $default;
    };
    // Bodies are plain text: tags are dropped, the rest escaped, blank lines become paragraphs.
    $body = function ($text): string {
        $text = trim(str_replace(["\r\n", "\r"], "\n", wp_strip_all_tags((string) $text)));
        return $text === '' ? '' : wpautop(esc_html($text));
    };

    return [
        'story_left_icon'    => $icon('story_left_icon', 'groups'),
        'story_left_title'   => (string) taxi_comps_row_field($args, 'story_left_title', __('Our story', 'taxi-comps')),
        'story_left_content' => $body(taxi_comps_row_field($args, 'story_left_content', '')),
        'story_right_icon'    => $icon('story_right_icon', 'lightbulb'),
        'story_right_title'   => (string) taxi_comps_row_field($args, 'story_right_title', __('What drives us', 'taxi-comps')),
        'story_right_content' => $body(taxi_comps_row_field($args, 'story_right_content', '')),
        'i18n' => [
            'story_left_placeholder'  => __('We will share more about our journey here.', 'taxi-comps'),
            'story_right_placeholder' => __('Insights and values will appear here.', 'taxi-comps'),
        ],
    ];
}
