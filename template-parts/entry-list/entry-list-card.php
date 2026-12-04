<?php
/**
 * FORKED FROM nera-competitions-standard/template-parts/entry-list/entry-list-card.php @ 1.3.71
 *
 * Entry list card on the Giveaway Entry List grid, in the competition card's shell. Rendered by the
 * grid's first page and by the Load More AJAX handler (nera_ajax_entry_list_load_more), so it reads
 * nothing from the page context.
 *
 * DIVERGENCE FROM PARENT:
 * - Root is article.tc-card.tc-entry (border, square corners, surface ground of the competition card,
 *   tc-card--closed when sold out, drawn or unmet); no rounded corners, shadow or hover zoom.
 * - The image is an img.tc-card__img (4:3, cover) inside the entry-list link instead of a background
 *   image; without one, the competition card's empty image block.
 * - The status pill over the image is replaced by the competition card's state badge and date line in the
 *   card's top row (taxi_comps_card_state(), tc_badge_* setting, taxi_comps_card_date()); the ticking
 *   countdown and the calendar draw-date line are gone.
 * - Progress: the card's track and fill with the "sold of max" and percentage line in the mono face, under
 *   the parent's nera_show_tickets_counter / nera_show_tickets_bar gates.
 * - The "Prizes Awarded" pill of finished competitions is a plain card line.
 * - "View participants" is the card's outlined button (no icon), full width.
 * - Kept: data-product-id, data-entry-fallback-url, the entry-list URL and the nera-open-entry-list event
 *   on the image link, title link and button.
 * Diff against the parent file on each parent release.
 *
 * @package taxi-comps
 */

if (!defined('ABSPATH')) {
  exit();
}

$product = isset($args['product']) ? $args['product'] : null;
if (!$product) {
  global $product;
}
if (!$product || !is_a($product, 'WC_Product')) {
  return;
}

$product_id = $product->get_id();
$image_id = $product->get_image_id();
$title = html_entity_decode(get_the_title($product_id), ENT_QUOTES, 'UTF-8');
$permalink = get_permalink($product_id);
$entry_list_url = function_exists('nera_get_entry_list_url') ? nera_get_entry_list_url($product_id) : '';
if (!$entry_list_url) {
  $entry_list_url = $permalink;
}
$open_event = sprintf(
  '$dispatch("nera-open-entry-list", { id: %d, title: %s })',
  (int) $product_id,
  wp_json_encode($title),
);

$now = time();
$state = taxi_comps_card_state($product_id);
$closed = in_array($state, ['sold_out', 'drawn', 'unmet'], true);
$badge = trim((string) taxi_comps_setting('tc_badge_' . $state));
$date = taxi_comps_card_date($product_id, $now);

$max_tickets = method_exists($product, 'get_lty_maximum_tickets')
  ? (int) $product->get_lty_maximum_tickets()
  : (int) get_post_meta($product_id, '_lty_maximum_tickets', true);
$sold_tickets = method_exists($product, 'get_purchased_ticket_count')
  ? (int) $product->get_purchased_ticket_count()
  : 0;
$progress = $max_tickets ? (int) min(100, round($sold_tickets / $max_tickets * 100)) : 0;

$lottery_status = get_post_meta($product_id, '_lty_lottery_status', true);
$won_count = function_exists('nera_get_closed_lottery_won_instant_prize_count')
  ? nera_get_closed_lottery_won_instant_prize_count($product_id)
  : 0;

$show_tickets_counter = function_exists('nera_show_tickets_counter')
  ? nera_show_tickets_counter($product_id)
  : true;
$show_tickets_bar = function_exists('nera_show_tickets_bar')
  ? nera_show_tickets_bar($product_id)
  : true;
$bar_label = trim(taxi_comps_fill(taxi_comps_setting($show_tickets_counter ? 'tc_progress_label' : 'tc_progress_label_pct'), $product_id, $now));

$cta_label = function_exists('lty_get_entry_list_view_participants_label')
  ? lty_get_entry_list_view_participants_label()
  : __('View Participants', 'nera-competitions');
if (!$cta_label) {
  $cta_label = __('View Participants', 'nera-competitions');
}

$image_url = $image_id ? wp_get_attachment_image_url($image_id, 'large') : '';
?>

<article
  class="tc-card tc-entry ncs-entry-list-card<?php echo $closed ? ' tc-card--closed' : ''; ?>"
  data-product-id="<?php echo esc_attr($product_id); ?>"
  data-entry-fallback-url="<?php echo esc_url($entry_list_url); ?>">
  <a
    href="<?php echo esc_url($entry_list_url); ?>"
    class="tc-entry__media"
    aria-label="<?php echo esc_attr($title); ?>"
    @click.prevent="<?php echo esc_attr($open_event); ?>"
  >
    <?php if ($image_url) : ?>
      <img class="tc-card__img" src="<?php echo esc_url($image_url); ?>" alt="" loading="lazy">
    <?php else : ?>
      <span class="tc-card__img tc-card__img--empty" aria-hidden="true"></span>
    <?php endif; ?>
  </a>

  <div class="tc-card__body">
    <div class="tc-card__top">
      <?php if ($badge !== '') : ?>
        <span class="tc-badge tc-badge--<?php echo esc_attr($state); ?>"><?php echo esc_html($badge); ?></span>
      <?php endif; ?>
      <?php if ($date !== '') : ?>
        <span class="tc-fm tc-card__date"><?php echo esc_html($date); ?></span>
      <?php endif; ?>
    </div>

    <h3 class="tc-card__title">
      <a href="<?php echo esc_url($entry_list_url); ?>" @click.prevent="<?php echo esc_attr($open_event); ?>"><?php echo esc_html($title); ?></a>
    </h3>

    <?php if ($won_count > 0 && $lottery_status === 'lty_lottery_finished') : ?>
      <p class="tc-card__line">
        <?php
        echo esc_html(
          sprintf(
            _n('%d Prize Awarded', '%d Prizes Awarded', $won_count, 'nera-competitions'),
            $won_count,
          ),
        );
        ?>
      </p>
    <?php endif; ?>

    <?php if ($show_tickets_counter || $show_tickets_bar) : ?>
      <div class="tc-card__prog">
        <?php if ($show_tickets_bar) : ?>
          <div class="tc-card__track" role="img" aria-label="<?php echo esc_attr($bar_label); ?>"><div class="tc-card__fill" style="width: <?php echo (int) $progress; ?>%"></div></div>
        <?php endif; ?>
        <?php if ($show_tickets_counter) : ?>
          <div class="tc-fm tc-card__pct"><span><?php echo esc_html(number_format($sold_tickets)); ?> of <?php echo esc_html(number_format($max_tickets)); ?></span><span><?php echo esc_html($progress); ?>%</span></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="tc-entry__cta">
      <a
        href="<?php echo esc_url($entry_list_url); ?>"
        role="button"
        class="tc-alt tc-card__btn"
        @click.prevent="<?php echo esc_attr($open_event); ?>"
      ><?php echo esc_html($cta_label); ?></a>
    </div>
  </div>
</article>
