<?php
/**
 * Template Name: Text Page
 * Template Post Type: page
 *
 * FORKED FROM nera-competitions-standard/page.php @ 1.3.71
 *
 * DIVERGENCE FROM PARENT:
 * - Page Components rows render inside the <article id post_class> wrapper, so the rows keep the
 *   default page's box. The parent renders rows straight inside <main> and skips the article.
 * - Without rows the parent's body renders as before: page header, the_content() and wp_link_pages().
 * - Dropped: the logged-out account hero, the cart/checkout and front-page conditionals, the featured
 *   image block and the comments block. A text page is none of those pages, has no featured image
 *   and takes no comments.
 * - A page locked for visitors (inc/text-page-lock.php) shows only its title (its NeraLegalHead rows, or
 *   the page header) and its message in the legal card; no other row, the_content() or wp_link_pages()
 *   is printed. Editors see the page as usual, with a lock note above the text.
 *
 * @package Taxi_Comps
 */

if (!defined('ABSPATH')) {
  exit();
}

get_header();
?>

<main id="primary" class="site-main bg-background-secondary min-h-screen">

    <?php while (have_posts()):
      the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <?php if (taxi_comps_page_lock_hides(get_the_ID())):
              $heads = 0;
              $rows = function_exists('get_field') ? get_field('page_components') : null;
              foreach (is_array($rows) ? $rows : [] as $row) {
                if (($row['acf_fc_layout'] ?? '') === 'NeraLegalHead' && function_exists('nera_render_component')) {
                  nera_render_component('NeraLegalHead', ['acf_row' => $row]);
                  $heads++;
                }
              } ?>

                <?php if (!$heads): ?>
                <header class="mb-8">
                    <?php the_title(
                      '<h1 class="text-4xl md:text-5xl font-bold text-text-primary">',
                      '</h1>',
                    ); ?>
                </header>
                <?php endif; ?>

                <div class="tc-legal">
                    <div class="tc-legal__card">
                        <p><?php echo esc_html(taxi_comps_page_lock_message(get_the_ID())); ?></p>
                    </div>
                </div>

            <?php elseif (!(function_exists('nera_render_page_components') && nera_render_page_components())): ?>

                <header class="mb-8">
                    <?php the_title(
                      '<h1 class="text-4xl md:text-5xl font-bold text-text-primary">',
                      '</h1>',
                    ); ?>
                </header>

                <?php if (taxi_comps_page_locked(get_the_ID())): ?>
                    <div class="tc-legal">
                        <p class="tc-legal__locknote"><?php echo esc_html(taxi_comps_page_lock_note(get_the_ID())); ?></p>
                    </div>
                <?php endif; ?>

                <?php the_content(); ?>

                <?php wp_link_pages([
                  'before' =>
                    '<div class="page-links mt-8 py-4 border-t border-gray-200"><span class="text-text-primary font-semibold mr-4">' .
                    esc_html__('Pages:', 'nera-competitions') .
                    '</span>',
                  'after' => '</div>',
                  'link_before' =>
                    '<span class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200 transition-colors">',
                  'link_after' => '</span>',
                ]); ?>

            <?php endif; ?>

        </article>

    <?php
    endwhile; ?>

</main>

<?php get_footer();
