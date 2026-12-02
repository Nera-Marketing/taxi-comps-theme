<?php
/**
 * Site footer.
 *
 * FORKED FROM nera-competitions-standard/template-parts/footer.php @ v1.3.71
 *
 * The parent brand column is only dynamic_sidebar('footer-1') and the file has no hooks, so the
 * brand and contact content can only come from fields by replacing that markup here.
 *
 * DIVERGENCE FROM PARENT:
 * - Brand column: when any "Footer Brand & Contact" field (brand text or a social URL) is set, it
 *   renders the Customizer logo, the brand text and the social icons that have a URL instead of the
 *   footer-1 widget area. With none set, the footer-1 widget renders as in the parent.
 * - Support column: after the footer-3 widget area, a contact block (heading, phone, email) renders
 *   when a phone or an email is set; nothing is added when both are empty.
 * - The parent's unused get_theme_mod('nera_*_url') social variables are kept unchanged; the
 *   rendered icons read the ACF social fields only.
 * Everything else is unchanged from the parent.
 *
 * @package Taxi_Comps
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
  exit;
}

// Get site info
$site_name = get_bloginfo('name');
$site_url = home_url('/');
$current_year = date('Y');

// Social URLs (get_theme_mod defaults; no Customizer UI)
$facebook_url = get_theme_mod('nera_facebook_url', '#');
$instagram_url = get_theme_mod('nera_instagram_url', '#');
$twitter_url = get_theme_mod('nera_twitter_url', '#');
$youtube_url = get_theme_mod('nera_youtube_url', '#');

$footer_field = function (string $name): string {
  return function_exists('get_field') ? trim((string) get_field($name, 'option')) : '';
};

$brand_text = $footer_field('taxi_comps_footer_brand_text');
$brand_socials = [];
$social_networks = [
  'facebook' => ['Facebook', 'M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.33-.04-1.56-.14-2.86-.14C11.93 2 10 3.66 10 6.7v2.8H7v4h3V22h4z'],
  'instagram' => ['Instagram', 'M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16zM12 6.86a5.14 5.14 0 1 0 0 10.28 5.14 5.14 0 0 0 0-10.28zm0 8.47a3.33 3.33 0 1 1 0-6.66 3.33 3.33 0 0 1 0 6.66zm5.34-9.87a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z'],
  'twitter' => ['X', 'M18.24 2.25h3.31l-7.23 8.26 8.5 11.24h-6.65l-5.21-6.82-5.97 6.82H1.68l7.73-8.84L1.25 2.25h6.83l4.71 6.23 5.45-6.23zm-1.16 17.52h1.83L7.08 4.13H5.12z'],
  'youtube' => ['YouTube', 'M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6z'],
];
foreach ($social_networks as $network => [$social_label, $social_path]) {
  $social_url = $footer_field('taxi_comps_footer_' . $network);
  if ($social_url !== '') {
    $brand_socials[$network] = ['url' => $social_url, 'label' => $social_label, 'path' => $social_path];
  }
}

$contact_phone = $footer_field('taxi_comps_footer_contact_phone');
$contact_email = sanitize_email($footer_field('taxi_comps_footer_contact_email'));
$contact_heading = $footer_field('taxi_comps_footer_contact_heading') ?: __('Contact Us', 'taxi-comps');
?>

<footer class="ncs-site-footer bg-surface border-t border-gray-200" id="site-footer">

  <!-- Main Footer -->
  <div class="max-w-7xl mx-auto px-4 lg:px-0 py-12 lg:py-16 text-text-secondary">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-12">

      <!-- Brand Column (Spans 2) -->
      <div class="lg:col-span-2">
        <?php if ($brand_text !== '' || $brand_socials): ?>
          <div class="footer-widget">
            <?php the_custom_logo(); ?>
            <?php if ($brand_text !== ''): ?>
              <div class="mt-4 text-sm"><?php echo wp_kses_post($brand_text); ?></div>
            <?php endif; ?>
            <?php if ($brand_socials): ?>
              <ul class="mt-4 flex items-center gap-3">
                <?php foreach ($brand_socials as $network => $social): ?>
                  <li>
                    <a href="<?php echo esc_url($social['url']); ?>" class="block text-text-secondary hover:text-primary" target="_blank" rel="noopener" aria-label="<?php echo esc_attr($social['label']); ?>">
                      <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="<?php echo esc_attr($social['path']); ?>" /></svg>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        <?php elseif (is_active_sidebar('footer-1')): ?>
          <?php dynamic_sidebar('footer-1'); ?>
        <?php endif; ?>
      </div>

      <!-- Quick Links -->
      <div>
        <?php if (is_active_sidebar('footer-2')): ?>
          <?php dynamic_sidebar('footer-2'); ?>
        <?php endif; ?>
      </div>

      <!-- Support -->
      <div>
        <?php if (is_active_sidebar('footer-3')): ?>
          <?php dynamic_sidebar('footer-3'); ?>
        <?php endif; ?>
        <?php if ($contact_phone !== '' || $contact_email !== ''): ?>
          <div class="footer-widget">
            <h4 class="font-semibold text-text-primary mb-4 text-sm uppercase tracking-wide"><?php echo esc_html($contact_heading); ?></h4>
            <ul class="space-y-2 text-sm">
              <?php if ($contact_phone !== ''): ?>
                <li><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $contact_phone)); ?>" class="hover:text-primary"><?php echo esc_html($contact_phone); ?></a></li>
              <?php endif; ?>
              <?php if ($contact_email !== ''): ?>
                <?php // antispambot() returns entity-encoded ASCII that is already safe; escaping it again would print the entities literally. ?>
                <li><a href="mailto:<?php echo antispambot($contact_email); ?>" class="hover:text-primary"><?php echo antispambot($contact_email); ?></a></li>
              <?php endif; ?>
            </ul>
          </div>
        <?php endif; ?>
      </div>

      <!-- Legal -->
      <div>
        <?php if (is_active_sidebar('footer-4')): ?>
          <?php dynamic_sidebar('footer-4'); ?>
        <?php endif; ?>
      </div>

    </div>
  </div>

  <!-- Dark Bottom Bar -->
  <div class="bg-background-dark">
    <div class="max-w-7xl mx-auto px-4 lg:px-0 py-4">
      <div class="flex flex-col md:flex-row items-center justify-between gap-4">

        <!-- Copyright -->
        <div class="text-text-secondary text-sm">
          <?php
          $copyright_text = get_field('footer_copyright', 'option');
          if ($copyright_text) {
            echo str_replace('{year}', date('Y'), $copyright_text);
          } else {
            echo '&copy; ' . date('Y') . ' ' . get_bloginfo('name') . '. ' . __('All rights reserved.', 'nera-competitions');
          }
          ?>
        </div>

        <!-- Payment Methods / Bottom Right -->
        <div class="flex items-center gap-4">
          <?php
          $bottom_right = get_field('footer_bottom_right', 'option');
          if ($bottom_right) {
            echo $bottom_right;
          } else {
            // Default content if field is empty (matching original design as fallback)
            ?>
            <span class="text-text-secondary text-xs"><?php _e('Secure payments:', 'nera-competitions'); ?></span>
            <div class="text-gray-400 text-xs font-medium flex gap-2">
              <span>Visa</span> <span>Mastercard</span> <span>PayPal</span> <span>Apple Pay</span>
            </div>
            <?php
          }
          ?>
        </div>

      </div>
    </div>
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