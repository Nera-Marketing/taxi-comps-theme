<?php
/**
 * FORKED FROM nera-competitions-standard/template-parts/winners/winner-card.php @ 1.3.71
 *
 * Winner card on the manual winners grid, in the competition card's shell.
 *
 * DIVERGENCE FROM PARENT:
 * - Root is article.tc-card.tc-winner (border, square corners, surface ground of the competition card);
 *   no rounded corners, shadow or hover zoom.
 * - The photo is an img.tc-card__img (4:3, cover) instead of a background image; without one, the
 *   empty image block of the competition card with a trophy icon.
 * - The winner type is a .tc-badge in the card's top row beside the date (.tc-badge--instant for
 *   instant wins, .tc-badge--live for the other types), not a pill over the image.
 * - Name as .tc-card__title, prize as .tc-card__line, date in the mono face; no calendar icon.
 * - The quote shows at every width as a plain italic line under a rule; no quote mark icon.
 * Diff against the parent file on each parent release.
 *
 * @package taxi-comps
 */

if (!defined('ABSPATH')) {
  exit();
}

$winner = $args['winner'] ?? [];
$show_quotes = !empty($args['show_quotes']);

$name = $winner['name'] ?? '';
$prize = $winner['prize'] ?? '';
$date = $winner['date'] ?? '';
$quote = $winner['quote'] ?? '';
$image_url = $winner['image'] ?? '';
$category = $winner['category'] ?? 'live-draw';
$category_label = $winner['category_label'] ?? __('Live Draw', 'nera-competitions');
$badge_class = $category === 'instant-win' ? 'tc-badge--instant' : 'tc-badge--live';
?>

<article class="tc-card tc-winner nera-winner-card">
    <?php if ($image_url): ?>
        <img class="tc-card__img" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
    <?php else: ?>
        <div class="tc-card__img tc-card__img--empty tc-winner__empty" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" focusable="false"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94.63 1.5 1.98 2.63 3.61 2.96V19H7v2h10v-2h-4v-3.1c1.63-.33 2.98-1.46 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2zM5 8V7h2v3.82C5.84 10.4 5 9.3 5 8zm14 0c0 1.3-.84 2.4-2 2.82V7h2v1z"/></svg>
        </div>
    <?php endif; ?>

    <div class="tc-card__body">
        <div class="tc-card__top">
            <span class="tc-badge <?php echo esc_attr($badge_class); ?>"><?php echo esc_html($category_label); ?></span>
            <?php if ($date): ?>
                <span class="tc-fm tc-card__date"><?php echo esc_html($date); ?></span>
            <?php endif; ?>
        </div>

        <h3 class="tc-card__title"><?php echo esc_html($name); ?></h3>

        <?php if ($prize): ?>
            <p class="tc-card__line"><?php echo esc_html($prize); ?></p>
        <?php endif; ?>

        <?php if ($show_quotes && !empty($quote)): ?>
            <p class="tc-winner__quote"><?php echo esc_html($quote); ?></p>
        <?php endif; ?>
    </div>
</article>
