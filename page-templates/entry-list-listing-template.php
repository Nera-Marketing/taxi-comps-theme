<?php
/**
 * Template Name: Nera Entry List Listing
 * Template Post Type: page
 *
 * FORKED FROM nera-competitions-standard/page-templates/entry-list-listing-template.php @ 1.3.71
 *
 * DIVERGENCE FROM PARENT:
 * - Page Components rows are read from the entry-list page (wc_get_page_id('lty_lottery_entry_list')).
 *   The template serves a product archive, where the parent's nera_render_page_components() without an ID
 *   reads the first product and always falls back to the legacy parts.
 *
 * @package Taxi_Comps
 */

if (!defined('ABSPATH')) {
  exit();
}

get_header();

$taxi_comps_entry_list_id = function_exists('wc_get_page_id') ? (int) wc_get_page_id('lty_lottery_entry_list') : 0;
?>

<main id="main" class="nera-entry-list-listing" role="main">
  <?php if ($taxi_comps_entry_list_id > 0 && nera_render_page_components($taxi_comps_entry_list_id)): ?>
    <?php // page-components rendered via ACF Flexible Content ?>
  <?php else: ?>
  <?php
  get_template_part('template-parts/entry-list/hero-section');
  get_template_part('template-parts/entry-list/listing-grid');
  ?>
  <?php endif; ?>
</main>

<?php get_footer();
