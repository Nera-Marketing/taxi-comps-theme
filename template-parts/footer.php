<?php
/**
 * Site footer.
 *
 * FORKED FROM nera-competitions-standard/template-parts/footer.php @ 1.3.71
 *
 * The parent footer is four widget areas plus a copyright strip and the file has no hooks, so the
 * design's layout (logo and company line, link list, responsible-play line) needs this fork.
 *
 * DIVERGENCE FROM PARENT:
 * - No widget areas (footer-1 to footer-4) render; the layout is the logo, the brand text from
 *   "Footer Brand" (placeholders filled from Theme Settings and the Legal placeholders), the
 *   footer-menu location with the Legal placeholders contact email as its last item, and the
 *   footer_legal_disclaimer line with "BeGambleAware.org" linked.
 * - #site-footer marks that design area; the copyright strip sits after it inside the same
 *   <footer>, in the footer's small muted text. Its right-hand slot prints footer_bottom_right
 *   only when set (no payment-methods fallback).
 * - The parent's unused get_theme_mod('nera_*_url') social variables are dropped.
 * The scroll-to-top button is unchanged from the parent.
 *
 * @package Taxi_Comps
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
  exit;
}

$site_name = get_bloginfo('name');

$brand_text = function_exists('get_field') ? trim((string) get_field('taxi_comps_footer_brand_text', 'option', false)) : '';
$brand_text = $brand_text !== '' ? taxi_comps_fill($brand_text) : '';

$contact_email = trim((string) taxi_comps_setting('legal_contact_email', ''));

$legal_line = wp_kses_post(trim((string) taxi_comps_setting('footer_legal_disclaimer', '')));
if ($legal_line !== '' && stripos($legal_line, '<a') === false) {
  $legal_line = preg_replace('/BeGambleAware\.org/', '<a href="https://www.begambleaware.org">BeGambleAware.org</a>', $legal_line, 1);
}

$copyright_text = function_exists('get_field') ? get_field('footer_copyright', 'option') : '';
$bottom_right = function_exists('get_field') ? get_field('footer_bottom_right', 'option') : '';
?>

<footer class="ncs-site-footer tc-footer">

  <div class="tc-footer__main" id="site-footer">
    <div class="tc-footer__inner">

      <div class="tc-footer__brand">
        <?php $logo = taxi_comps_logo('taxi_comps_footer_logo', 'taxi-comps-logo.svg', 202, 120, (int) taxi_comps_setting('tc_footer_logo', 0)); ?>
        <img class="tc-footer__logo" src="<?php echo esc_url($logo['src']); ?>"
          alt="<?php echo esc_attr($site_name); ?>" width="<?php echo (int) $logo['width']; ?>" height="<?php echo (int) $logo['height']; ?>">
        <?php if ($brand_text !== ''): ?>
          <p class="tc-footer__company"><?php echo wp_kses_post($brand_text); ?></p>
        <?php endif; ?>
      </div>

      <nav class="tc-footer__nav" aria-label="<?php esc_attr_e('Footer', 'taxi-comps'); ?>">
        <?php
        wp_nav_menu([
          'theme_location' => 'footer-menu',
          'container'      => false,
          'menu_class'     => 'tc-footer__menu',
          'depth'          => 1,
          'fallback_cb'    => false,
        ]);
        ?>
        <?php if (is_email($contact_email)): ?>
          <?php // antispambot() returns entity-encoded ASCII that is already safe; escaping it again would print the entities literally. ?>
          <a class="tc-footer__email" href="mailto:<?php echo antispambot($contact_email); ?>"><?php echo antispambot($contact_email); ?></a>
        <?php elseif ($contact_email !== ''): ?>
          <span class="tc-footer__email"><?php echo esc_html($contact_email); ?></span>
        <?php endif; ?>
      </nav>

      <?php if ($legal_line !== ''): ?>
        <p class="tc-footer__legal"><?php echo $legal_line; ?></p>
      <?php endif; ?>

    </div>
  </div>

  <div class="tc-footer__bar">
    <div>
      <?php
      if ($copyright_text) {
        echo wp_kses_post(str_replace('{year}', date('Y'), $copyright_text));
      } else {
        echo '&copy; ' . esc_html(date('Y') . ' ' . $site_name) . '. ' . esc_html__('All rights reserved.', 'nera-competitions');
      }
      ?>
    </div>
    <?php if ($bottom_right): ?>
      <div><?php echo wp_kses_post($bottom_right); ?></div>
    <?php endif; ?>
  </div>

  <!-- Scroll to Top Button -->
  <button id="nera-scroll-top"
    class="fixed bottom-8 cursor-pointer right-8 z-[100] p-3 bg-background-dark text-white rounded-full shadow-xl hover:bg-black hover:shadow-xl hover:scale-110 hover:-translate-y-1 transform transition-all duration-300 translate-y-20 opacity-0 invisible border border-gray-800"
    aria-label="<?php esc_attr_e('Scroll to top', 'nera-competitions'); ?>">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
      stroke-width="2.5">
      <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
    </svg>
  </button>

</footer>
