<?php
/**
 * Template Name: Nera Contact Page
 * Template Post Type: page
 *
 * FORKED FROM nera-competitions-standard/page-templates/contact-template.php @ 1.3.71
 *
 * DIVERGENCE FROM PARENT:
 * - With page_components rows the rows render inside <main id="main" class="nera-contact-page bg-gray-50" role="main">,
 *   copied from the parent Contact component's template. The row sections are <section>-only, so this
 *   template is the only source of the page's <main> landmark and background on that path.
 * - Without rows the parent Contact component renders as before (it prints its own <main>).
 *
 * @package Taxi_Comps
 */

if (!defined('ABSPATH')) {
    exit();
}

get_header();

$taxi_comps_rows = function_exists('get_field') ? get_field('page_components') : null;

if (is_array($taxi_comps_rows) && !empty($taxi_comps_rows)) :
    ?>
    <main id="main" class="nera-contact-page bg-gray-50" role="main">
        <?php nera_render_page_components(); ?>
    </main>
    <?php
else :
    nera_render_component('Contact');
endif;

get_footer();
