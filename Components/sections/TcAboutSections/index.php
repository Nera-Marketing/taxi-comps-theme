<?php
namespace Nera\Components\TcAboutSections;

if (!defined('ABSPATH')) exit;

/**
 * Blocks shown when the row has never saved its sections.
 *
 * @return list<array{title: string, body: string}>
 */
function default_sections(): array
{
    return [
        [
            'title' => __('Why we put it all on the site', 'taxi-comps'),
            'body'  => __('Too many competition sites have taken entries and not drawn, drawn without showing anyone, or moved a closing date until enough tickets sold. That is why people are wary of competitions, and it is why our draws and entry lists are on the site rather than in an email.', 'taxi-comps')
                . "\n\n" . __('Draws are live on {draw_day} at {draw_time}, and the entry list for each competition is published before it is drawn. We would rather lose a sale to someone checking the entry list than win one from someone who never looks.', 'taxi-comps'),
        ],
        [
            'title' => __('How we are set up', 'taxi-comps'),
            'body'  => __('{website_name} is run by {business_name}, registered in England and Wales, company number {company_number}. Registered office: {business_address}.', 'taxi-comps')
                . "\n\n" . __('Every competition can also be entered free by post, so nobody has to pay to take part. [How the competitions are run under UK law, to confirm.]', 'taxi-comps'),
        ],
        [
            'title' => __('Getting hold of us', 'taxi-comps'),
            'body'  => __('Email Taxicomps@gmail.com and we will get back to you [reply time, to confirm].', 'taxi-comps'),
        ],
    ];
}

/**
 * One paragraph as safe HTML: settings filled in, a sentence whose setting is blank left out,
 * then escaped with email addresses turned into mail links.
 */
function paragraph_html(string $text): string
{
    if (function_exists('taxi_comps_fill')) {
        preg_match_all('/\{([a-z_]+)\}/', $text, $m);
        foreach (array_unique($m[1]) as $name) {
            $value = taxi_comps_site_placeholder($name);
            if ($value !== null && trim((string) $value) === '') {
                $text = taxi_comps_drop_sentence($text, $name);
            }
        }
        $text = taxi_comps_fill($text);
    }
    $safe = esc_html(trim(html_entity_decode($text, ENT_QUOTES, 'UTF-8')));

    return (string) preg_replace_callback(
        '/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i',
        static fn(array $match): string => '<a class="tc-about__link" href="mailto:' . esc_attr($match[0]) . '">' . $match[0] . '</a>',
        $safe
    );
}

/**
 * About Us reading blocks: a heading and one or more paragraphs each. Blank lines in the body split paragraphs.
 *
 * @return array{sections: list<array{title: string, paragraphs: list<string>}>}
 */
function get_data(array $args = []): array
{
    $row = $args['acf_row'] ?? [];
    $saved = is_array($row) && array_key_exists('sections', $row);
    $items = $saved ? taxi_comps_row_field($args, 'sections', []) : default_sections();
    if (!is_array($items)) {
        $items = [];
    }

    $sections = [];
    foreach ($items as $item) {
        if (!is_array($item)) continue;
        $title = trim(html_entity_decode((string) ($item['title'] ?? ''), ENT_QUOTES, 'UTF-8'));
        $parts = preg_split('/\R\s*\R/', trim((string) ($item['body'] ?? ''))) ?: [];
        $paragraphs = [];
        foreach ($parts as $part) {
            $html = paragraph_html(trim($part));
            if ($html !== '') {
                $paragraphs[] = $html;
            }
        }
        if ($title === '' && $paragraphs === []) continue;
        $sections[] = ['title' => $title, 'paragraphs' => $paragraphs];
    }

    return ['sections' => $sections];
}
