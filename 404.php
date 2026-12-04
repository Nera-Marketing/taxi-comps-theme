<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * FORKED FROM nera-competitions-standard/404.php @ 1.3.71
 *
 * DIVERGENCE FROM PARENT:
 * - The site logo replaces the large "404" numeral.
 * - Title and line use the inner page header (.tc-pagehead) type, centred inside the inner page width.
 * - Back to Home and Go Back use the site's amber and outlined button helpers, without icons.
 * - The "Try searching instead" card and its search form are removed.
 * - No full-height flex wrapper, so the footer follows the content.
 * Diff against the parent 404.php on each parent release.
 *
 * @package Nera_Competitions
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
  exit();
}

get_header();
?>

<main id="primary" class="site-main tc-404">
    <section class="tc-pagehead tc-404__head">

        <?php $logo = taxi_comps_logo('taxi_comps_header_logo', 'taxi-comps-logo-straight-no-domain.svg', 118, 76); ?>
        <img class="tc-404__logo" src="<?php echo esc_url($logo['src']); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">

        <h1 class="tc-pagehead__title tc-fd tc-silver">
            <?php esc_html_e('Page Not Found', 'nera-competitions'); ?>
        </h1>

        <p class="tc-pagehead__intro">
            <?php esc_html_e(
              'Oops! The page you\'re looking for doesn\'t exist or has been moved.',
              'nera-competitions',
            ); ?>
        </p>

        <div class="tc-404__actions">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="tc-404__btn tc-go">
                <?php esc_html_e('Back to Home', 'nera-competitions'); ?>
            </a>

            <button type="button" onclick="history.back()" class="tc-404__btn tc-alt">
                <?php esc_html_e('Go Back', 'nera-competitions'); ?>
            </button>
        </div>

    </section>
</main>

<?php get_footer();
