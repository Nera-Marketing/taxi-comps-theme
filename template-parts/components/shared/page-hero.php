<?php
/**
 * FORKED FROM nera-competitions-standard/template-parts/components/shared/page-hero.php @ 1.3.71
 *
 * DIVERGENCE FROM PARENT
 * - The logged-out account header (the call that passes section_attr "data-nera-account-hero") prints the
 *   inner page header: label, title and intro on the page ground with a bottom rule, no amber hero, no pill,
 *   no scroll reveal. The label is a div so the login tab script's `hero.querySelector('p')` finds the intro.
 * - On the lost-password endpoint (form, link sent, reset form) the title is WooCommerce's endpoint title and
 *   the login intro is left out. Elsewhere a blank title falls back to the page title so an h1 always shows;
 *   the parent tab script still hides that fallback after switching Register then Login.
 * - Every other call renders the parent file unchanged.
 *
 * @package Taxi_Comps
 */

if (!defined('ABSPATH')) {
  exit();
}

$tc_hero_args = isset($args) && is_array($args) ? $args : [];

if (($tc_hero_args['section_attr'] ?? '') !== 'data-nera-account-hero') {
  require get_template_directory() . '/template-parts/components/shared/page-hero.php';
  return;
}

$tc_title = (string) ($tc_hero_args['title'] ?? '');
$tc_description = (string) ($tc_hero_args['description'] ?? '');
$tc_label = (string) ($tc_hero_args['eyebrow_label'] ?? '');
$tc_keep_empty = !empty($tc_hero_args['keep_empty']);

if (function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('lost-password')) {
  // The reset form's title depends on the action Woo carries over in the query string.
  $tc_action = isset($_GET['action']) ? sanitize_key(wp_unslash($_GET['action'])) : '';
  $tc_title = WC()->query->get_endpoint_title('lost-password', $tc_action);
  $tc_description = '';
  $tc_keep_empty = false;
} elseif ($tc_title === '') {
  $tc_title = get_the_title();
}
?>
<section class="tc-pagehead" data-nera-account-hero>
  <?php if ($tc_label !== '') : ?>
    <div class="tc-pagehead__label tc-fm"><?php echo esc_html($tc_label); ?></div>
  <?php endif; ?>
  <h1 class="tc-pagehead__title tc-fd tc-silver"<?php echo $tc_title === '' ? ' hidden' : ''; ?>><?php echo esc_html($tc_title); ?></h1>
  <?php if ($tc_description !== '' || $tc_keep_empty) : ?>
    <p class="tc-pagehead__intro"<?php echo $tc_description === '' ? ' hidden' : ''; ?>><?php echo esc_html($tc_description); ?></p>
  <?php endif; ?>
</section>
