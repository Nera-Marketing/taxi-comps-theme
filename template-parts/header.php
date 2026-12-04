<?php
/**
 * Site header.
 *
 * FORKED FROM nera-competitions-standard/template-parts/header.php @ 1.3.71
 *
 * The bar's layout cannot be reached from CSS: the parent prints the Customizer logo capped at
 * 112px wide, switches to the phone layout at its lg breakpoint, has no text Basket button and
 * prints the cart count only when the basket holds items.
 *
 * DIVERGENCE FROM PARENT:
 * - Bar: the theme's straight logo file, the top-level Primary menu items as plain links, an
 *   outlined "Basket <count>" link that always shows the count, an account/login icon link and the
 *   phone menu button. Phone layout at 860px and below. Static, not sticky.
 * - The count has its own fragment (inc/header.php) so AJAX adds update it.
 * - Phone menu: the parent's #mobile-menu markup and script, hidden above 860px instead of lg;
 *   its call to action is the theme's amber button (dark text on amber).
 *
 * @package Taxi_Comps
 */

if (!defined('ABSPATH')) {
  exit;
}

$site_name = get_bloginfo('name');
$site_url = home_url('/');

$cta_secondary_text = get_theme_mod('nera_header_cta_secondary_text', __('Sign In', 'nera-competitions'));
$cta_secondary_logged_in_text = get_theme_mod('nera_header_cta_secondary_logged_in_text', __('My Account', 'nera-competitions'));
$cta_secondary_url = get_theme_mod('nera_header_cta_secondary_url', '');
$cta_primary_text = get_theme_mod('nera_header_cta_primary_text', __('Enter Now', 'nera-competitions'));
$cta_primary_url = get_theme_mod('nera_header_cta_primary_url', '');

if (empty($cta_secondary_url)) {
  $cta_secondary_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/my-account/');
}
if (empty($cta_primary_url)) {
  $cta_primary_url = function_exists('wc_get_page_id') ? get_permalink(wc_get_page_id('shop')) : home_url('/shop/');
}
$cta_secondary_logged_in_url = function_exists('wc_get_account_endpoint_url') ? wc_get_account_endpoint_url('dashboard') : home_url('/my-account/');

$account_url = is_user_logged_in() ? $cta_secondary_logged_in_url : $cta_secondary_url;
$account_label = is_user_logged_in() ? $cta_secondary_logged_in_text : $cta_secondary_text;

$nav_items = [];
$locations = get_nav_menu_locations();
if (!empty($locations['primary-menu'])) {
  $menu_items = wp_get_nav_menu_items($locations['primary-menu']);
  if ($menu_items) {
    _wp_menu_item_classes_by_context($menu_items);
    foreach ($menu_items as $menu_item) {
      if ((int) $menu_item->menu_item_parent === 0) {
        $nav_items[] = $menu_item;
      }
    }
  }
}
?>

<header class="tc-header" id="site-header">
  <div class="tc-header__bar">
    <a href="<?php echo esc_url($site_url); ?>" class="tc-header__brand">
      <?php $logo = taxi_comps_logo('taxi_comps_header_logo', 'taxi-comps-logo-straight-no-domain.svg', 118, 76); ?>
      <img class="tc-logo tc-lamp" src="<?php echo esc_url($logo['src']); ?>"
        alt="<?php echo esc_attr($site_name); ?>" width="<?php echo (int) $logo['width']; ?>" height="<?php echo (int) $logo['height']; ?>">
    </a>

    <?php if ($nav_items): ?>
      <nav class="tc-nav" aria-label="<?php esc_attr_e('Main', 'nera-competitions'); ?>">
        <?php foreach ($nav_items as $nav_item): ?>
          <a class="tc-navl" href="<?php echo esc_url($nav_item->url); ?>"<?php echo !empty($nav_item->current) ? ' aria-current="page"' : ''; ?>><?php echo esc_html($nav_item->title); ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <div class="tc-header__actions">
      <a href="<?php echo esc_url($account_url); ?>" class="tc-alt tc-account" aria-label="<?php echo esc_attr($account_label); ?>">
        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
      </a>
      <?php if (function_exists('wc_get_cart_url')): ?>
        <?php $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="tc-alt tc-basket"><?php esc_html_e('Basket', 'nera-competitions'); ?> <span class="tc-basket-count tc-fm"><?php echo esc_html($cart_count); ?></span></a>
      <?php endif; ?>
      <button type="button" class="tc-alt tc-menu-btn" id="mobile-menu-toggle" aria-controls="mobile-menu"
        aria-label="<?php esc_attr_e('Open menu', 'nera-competitions'); ?>">
        <svg aria-hidden="true" width="18" height="12" viewBox="0 0 18 12" id="menu-icon-open">
          <path d="M0 1h18M0 6h18M0 11h11" stroke="currentColor" stroke-width="1.6" fill="none"></path>
        </svg>
        <svg aria-hidden="true" width="14" height="14" viewBox="0 0 14 14" class="hidden" id="menu-icon-close">
          <path d="M1 1l12 12M13 1L1 13" stroke="currentColor" stroke-width="1.6" fill="none"></path>
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div class="tc-mobile-menu hidden bg-surface border-t border-gray-200 shadow-lg" id="mobile-menu">
    <div class="px-4 py-6 space-y-4">
      <?php
      if (has_nav_menu('primary-menu')) {
        wp_nav_menu(array(
          'theme_location' => 'primary-menu',
          'container' => false,
          'menu_class' => 'space-y-2 nera-mobile-primary-nav',
          'fallback_cb' => false,
          'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
          'depth' => 2,
          'walker' => new Nera_Mobile_Menu_Walker(),
        ));
      } else {
        // Fallback menu if no menu is assigned
        ?>
        <a href="<?php echo esc_url( home_url( '/all-competitions/' ) ); ?>" class="block text-text-secondary hover:text-primary font-medium py-2 transition-colors">
          <?php _e('Competitions', 'nera-competitions'); ?>
        </a>
        <a href="#stories" class="block text-text-secondary hover:text-primary font-medium py-2 transition-colors">
          <?php _e('Testimonials', 'nera-competitions'); ?>
        </a>
        <a href="#faq" class="block text-text-secondary hover:text-primary font-medium py-2 transition-colors">
          <?php _e('FAQs', 'nera-competitions'); ?>
        </a>
        <a href="<?php echo esc_url( home_url( '/how-it-works/' ) ); ?>" class="block text-text-secondary hover:text-primary font-medium py-2 transition-colors">
          <?php _e('How It Works', 'nera-competitions'); ?>
        </a>
      <?php } ?>

      <hr class="border-gray-200">

      <!-- Cart Button -->
      <?php if (function_exists('wc_get_cart_url')): ?>
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>"
          class="flex items-center justify-between text-text-secondary hover:text-primary font-medium py-2 transition-colors">
          <span class="flex items-center gap-2">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <circle cx="9" cy="21" r="1"></circle>
              <circle cx="20" cy="21" r="1"></circle>
              <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <?php _e('Cart', 'nera-competitions'); ?>
          </span>
          <?php $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
          <span class="nera-header-cart-count-mobile-wrapper">
            <?php if ($cart_count > 0): ?>
              <span class="bg-primary text-white text-xs font-bold rounded-full h-5 min-w-5 px-1.5 flex items-center justify-center leading-none">
                <?php echo esc_html($cart_count); ?>
              </span>
            <?php endif; ?>
          </span>
        </a>
      <?php endif; ?>

      <!-- My Account Button -->
      <?php if (is_user_logged_in()): ?>
        <a href="<?php echo esc_url($cta_secondary_logged_in_url); ?>"
          class="flex items-center gap-2 text-primary font-medium py-2 transition-colors hover:opacity-90">
          <span class="flex items-center justify-center p-1.5 rounded-full ring-2 ring-primary/20 bg-primary/5">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
          </span>
          <?php echo esc_html($cta_secondary_logged_in_text); ?>
        </a>
      <?php else: ?>
        <a href="<?php echo esc_url($cta_secondary_url); ?>"
          class="flex items-center gap-2 text-text-secondary hover:text-primary font-medium py-2 transition-colors">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
          <?php echo esc_html($cta_secondary_text); ?>
        </a>
      <?php endif; ?>

      <a href="<?php echo esc_url($cta_primary_url); ?>"
        class="block w-full text-center px-6 py-3 tc-go font-semibold rounded-xl shadow-md">
        <?php echo esc_html($cta_primary_text); ?>
      </a>
    </div>
  </div>
</header>

<script>
  // Mobile menu toggle with enhanced animations
  document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('menu-icon-open');
    const iconClose = document.getElementById('menu-icon-close');
    let isAnimating = false;

    if (toggle && menu) {
      // Toggle menu open/close
      toggle.addEventListener('click', function () {
        if (isAnimating) return; // Prevent rapid clicking during animation

        const isHidden = menu.classList.contains('hidden');

        if (isHidden) {
          // Opening animation
          menu.classList.remove('hidden');
          menu.classList.add('menu-opening');
          menu.classList.remove('menu-closing');

          // Animate icons
          iconOpen.classList.add('rotating');
          setTimeout(() => {
            iconOpen.classList.add('hidden');
            iconClose.classList.remove('hidden');
            iconClose.classList.add('rotating');
            setTimeout(() => {
              iconOpen.classList.remove('rotating');
              iconClose.classList.remove('rotating');
            }, 100);
          }, 150);

          isAnimating = true;
          setTimeout(() => {
            menu.classList.remove('menu-opening');
            isAnimating = false;
          }, 300);
        } else {
          // Closing animation
          menu.classList.add('menu-closing');
          menu.classList.remove('menu-opening');

          // Animate icons
          iconClose.classList.add('rotating');
          setTimeout(() => {
            iconClose.classList.add('hidden');
            iconOpen.classList.remove('hidden');
            iconOpen.classList.add('rotating');
            setTimeout(() => {
              iconOpen.classList.remove('rotating');
              iconClose.classList.remove('rotating');
            }, 100);
          }, 150);

          isAnimating = true;
          setTimeout(() => {
            menu.classList.add('hidden');
            menu.classList.remove('menu-closing');
            isAnimating = false;
          }, 300);
        }
      });

      // Mobile: expand/collapse second-level submenu (delegated)
      menu.addEventListener('click', function (e) {
        const btn = e.target.closest('.nera-mobile-submenu-toggle');
        if (!btn || !menu.contains(btn)) {
          return;
        }
        e.preventDefault();
        const subId = btn.getAttribute('aria-controls');
        const sub = subId ? document.getElementById(subId) : null;
        if (!sub) {
          return;
        }
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        sub.classList.toggle('hidden', expanded);
        if (expanded) {
          sub.setAttribute('hidden', '');
        } else {
          sub.removeAttribute('hidden');
        }
      });

      // Close menu when clicking a navigational link (not submenu toggles)
      menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          if (isAnimating) return;

          menu.classList.add('menu-closing');
          menu.classList.remove('menu-opening');

          // Animate icons
          iconClose.classList.add('rotating');
          setTimeout(() => {
            iconClose.classList.add('hidden');
            iconOpen.classList.remove('hidden');
            iconOpen.classList.add('rotating');
            setTimeout(() => {
              iconOpen.classList.remove('rotating');
              iconClose.classList.remove('rotating');
            }, 100);
          }, 150);

          isAnimating = true;
          setTimeout(() => {
            menu.classList.add('hidden');
            menu.classList.remove('menu-closing');
            isAnimating = false;
          }, 300);
        });
      });
    }
  });
</script>