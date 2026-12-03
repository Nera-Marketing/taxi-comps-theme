<?php
/**
 * Page Components picker: layouts kept out of the "Add Component" list.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Admin only: ACF also needs a layout's definition to render saved rows, so the front end keeps every layout.
add_filter('acf/load_field/name=page_components', function ($field) {
    if (!is_admin() || empty($field['layouts']) || !is_array($field['layouts'])) {
        return $field;
    }
    $hidden = ['AboutUsPage', 'Contact'];
    $field['layouts'] = array_filter(
        $field['layouts'],
        static fn($layout) => !in_array($layout['name'] ?? '', $hidden, true)
    );
    return $field;
});
