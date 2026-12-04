<?php
if (!defined('ABSPATH')) exit;

/**
 * FAQ Page Component data: a row title saved blank stays blank (the page header holds the title),
 * Taxi Comps Settings placeholders are filled in each question and answer, and the contact line
 * points at the Contact page.
 */
add_filter('nera_component_data_Faq', function (array $data, array $args): array {
    if (($args['acf_row']['title'] ?? null) === '') {
        $data['title'] = '';
    }
    if (!empty($data['faqs']) && is_array($data['faqs'])) {
        $data['faqs'] = array_map(function ($faq) {
            $faq = (array) $faq;
            $faq['question'] = taxi_comps_fill($faq['question'] ?? '');
            $faq['answer']   = taxi_comps_fill($faq['answer'] ?? '');
            return $faq;
        }, $data['faqs']);
    }
    $data['contact_url'] = taxi_comps_page_url(222, '/contact-us/');
    return $data;
}, 10, 2);
