<?php
/**
 * SVG uploads, for administrators only. The file's content is not checked.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('upload_mimes', function ($mimes, $user = null) {
    if ($user ? user_can($user, 'manage_options') : current_user_can('manage_options')) {
        $mimes['svg'] = 'image/svg+xml';
    }
    return $mimes;
}, 10, 2);

// File sniffing reports some valid SVGs (no XML declaration, say) as another type, which WordPress then refuses.
add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename) {
    if (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) === 'svg' && current_user_can('manage_options')) {
        $data['ext'] = 'svg';
        $data['type'] = 'image/svg+xml';
    }
    return $data;
}, 10, 3);
