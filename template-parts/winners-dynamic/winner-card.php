<?php
/**
 * FORKED FROM nera-competitions-standard/template-parts/winners-dynamic/winner-card.php @ 1.3.71
 *
 * Winner card on the automatic winners grid (first page, tab switches and Load More all render it),
 * in the competition card's shell.
 *
 * DIVERGENCE FROM PARENT:
 * - One vertical layout for both grid layouts: root is article.tc-card.tc-winner (border, square corners,
 *   surface ground of the competition card); no rounded corners, shadow, hover lift or side image column.
 * - The photo is an img.tc-card__img (4:3, cover) inside the product link instead of a background image;
 *   without one, the empty image block of the competition card with a trophy icon.
 * - The winner type is a .tc-badge in the card's top row beside the draw date (.tc-badge--live for main
 *   winners, .tc-badge--instant for instant winners, picked from the row type), not a pill over the image.
 * - Competition title as .tc-card__title (still the product link), prize as .tc-card__line, draw date in
 *   the mono face after the parent's "Draw:" label; ticket and winner as mono label/value lines.
 * - The participants button keeps its link, label and entry-list event, styled as the card's outlined button.
 * Diff against the parent file on each parent release.
 *
 * @package taxi-comps
 */

if (!defined('ABSPATH')) {
  exit();
}

$row = isset($args['row']) && is_array($args['row']) ? $args['row'] : [];
if ($row === []) {
  return;
}

$show_participants = !empty($args['show_participants_cta']);
$product_id        = isset($row['product_id']) ? (int) $row['product_id'] : 0;

$title    = isset($row['product_title']) ? (string) $row['product_title'] : '';
$url      = isset($row['product_url']) ? (string) $row['product_url'] : '#';
$image_id = isset($row['image_id']) ? (int) $row['image_id'] : 0;
$badge    = isset($row['badge_label']) ? (string) $row['badge_label'] : '';
$draw     = isset($row['draw_label']) ? (string) $row['draw_label'] : '';
$ticket   = isset($row['ticket_number']) ? (string) $row['ticket_number'] : '';
$name     = isset($row['winner_name']) ? (string) $row['winner_name'] : '';
$prize    = isset($row['prize_line']) ? (string) $row['prize_line'] : '';
$type     = isset($row['type']) ? (string) $row['type'] : '';

$badge_class = $type === 'instant' ? 'tc-badge--instant' : 'tc-badge--live';
$image_url   = $image_id ? wp_get_attachment_image_url($image_id, 'large') : '';

$entry_list_url = '';
$cta_label      = '';
if ($show_participants && $product_id > 0) {
  $entry_list_url = function_exists('nera_get_entry_list_url')
    ? nera_get_entry_list_url($product_id)
    : '';
  if (!$entry_list_url) {
    $entry_list_url = $url;
  }
  $cta_label = function_exists('lty_get_entry_list_view_participants_label')
    ? lty_get_entry_list_view_participants_label()
    : __('View Participants', 'nera-competitions');
  if (!$cta_label) {
    $cta_label = __('View Participants', 'nera-competitions');
  }
}
?>

<article class="tc-card tc-winner">
  <a href="<?php echo esc_url($url); ?>" class="tc-winner__media" tabindex="-1" aria-hidden="true">
    <?php if ($image_url) : ?>
      <img class="tc-card__img" src="<?php echo esc_url($image_url); ?>" alt="" loading="lazy">
    <?php else : ?>
      <span class="tc-card__img tc-card__img--empty tc-winner__empty">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" focusable="false"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94.63 1.5 1.98 2.63 3.61 2.96V19H7v2h10v-2h-4v-3.1c1.63-.33 2.98-1.46 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2zM5 8V7h2v3.82C5.84 10.4 5 9.3 5 8zm14 0c0 1.3-.84 2.4-2 2.82V7h2v1z"/></svg>
      </span>
    <?php endif; ?>
  </a>

  <div class="tc-card__body">
    <div class="tc-card__top">
      <?php if ($badge !== '') : ?>
        <span class="tc-badge <?php echo esc_attr($badge_class); ?>"><?php echo esc_html($badge); ?></span>
      <?php endif; ?>
      <?php if ($draw !== '') : ?>
        <span class="tc-fm tc-card__date"><?php esc_html_e('Draw', 'nera-competitions'); ?>: <?php echo esc_html($draw); ?></span>
      <?php endif; ?>
    </div>

    <h3 class="tc-card__title"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($title); ?></a></h3>

    <?php if ($prize !== '') : ?>
      <p class="tc-card__line"><?php echo esc_html($prize); ?></p>
    <?php endif; ?>

    <?php if ($ticket !== '' || $name !== '') : ?>
      <dl class="tc-winner__meta">
        <?php if ($ticket !== '') : ?>
          <div>
            <dt><?php esc_html_e('Ticket', 'nera-competitions'); ?></dt>
            <dd class="tc-fm"><?php echo esc_html($ticket); ?></dd>
          </div>
        <?php endif; ?>
        <?php if ($name !== '') : ?>
          <div>
            <dt><?php esc_html_e('Winner', 'nera-competitions'); ?></dt>
            <dd class="tc-fm"><?php echo esc_html($name); ?></dd>
          </div>
        <?php endif; ?>
      </dl>
    <?php endif; ?>

    <?php if ($show_participants && $product_id > 0) : ?>
      <div class="tc-winner__cta">
        <a
          href="<?php echo esc_url($entry_list_url); ?>"
          role="button"
          class="tc-alt tc-card__btn"
          @click.prevent="<?php echo esc_attr('$dispatch("nera-open-entry-list", { id: ' . (int) $product_id . ', title: ' . wp_json_encode($title) . ' })'); ?>"
        ><?php echo esc_html($cta_label); ?></a>
      </div>
    <?php endif; ?>
  </div>
</article>
