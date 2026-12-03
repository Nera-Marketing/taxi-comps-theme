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

            <?php if (!(function_exists('nera_render_page_components') && nera_render_page_components())): ?>

                <header class="mb-8">
                    <?php the_title(
                      '<h1 class="text-4xl md:text-5xl font-bold text-text-primary">',
                      '</h1>',
                    ); ?>
                </header>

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
