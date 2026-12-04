<?php
namespace Nera\Components\NeraLegalBody;

if (!defined('ABSPATH')) exit;

/**
 * Text page content. The stored HTML keeps the legal placeholders ([Business Name], [Email] …):
 * they are replaced here from Theme Settings, as the parent does for the legal pages' the_content.
 *
 * Visitors never reach this row on a locked page (the Text Page template prints the message
 * instead); editors get the text with a note that visitors see the lock.
 *
 * @param array $args
 * @return array{content: string, note: string}
 */
function get_data(array $args = []): array
{
    $id = (int) get_the_ID();
    $note = taxi_comps_page_locked($id) ? taxi_comps_page_lock_note($id) : '';

    $content = (string) taxi_comps_row_field($args, 'content', '');
    if (function_exists('nera_replace_legal_placeholders')) {
        $content = nera_replace_legal_placeholders($content);
    }

    // A mailto link to an address that is not an email yet (an unfilled setting) prints as plain text.
    $content = preg_replace_callback(
        '#<a\s[^>]*href=(["\'])mailto:([^"\']*)\1[^>]*>(.*?)</a>#is',
        fn(array $m): string => is_email(rawurldecode(trim($m[2]))) ? $m[0] : $m[3],
        $content
    );

    // Core block styles load only for blocks rendered on the page. The stored HTML is already
    // rendered, so enqueue the styles its wp-block-* classes need, as the_content would have.
    if (preg_match_all('/\bwp-block-([a-z0-9-]+)/', $content, $blocks)) {
        foreach (array_unique($blocks[1]) as $block) {
            if (wp_style_is('wp-block-' . $block, 'registered')) {
                wp_enqueue_style('wp-block-' . $block);
            }
        }
    }

    return ['content' => wp_kses_post($content), 'note' => $note];
}
