<?php
/**
 * Blog posts index (when a static front page is set and a "Posts page" is assigned).
 *
 * FORKED FROM nera-competitions-standard/home.php @ 1.3.71
 *
 * DIVERGENCE FROM PARENT:
 * - When the posts page has page_components rows, they render inside the same <main>, read from
 *   the posts page by ID: on the posts index the bare get_field() call would read the loop's first post.
 * - Without rows, the parent's markup renders unchanged (shared page-hero + blog/loop).
 * Diff against the parent home.php on each parent release.
 *
 * @package Nera_Competitions
 */

if (!defined('ABSPATH')) {
  exit();
}

get_header();

$_blog_page_id = (int) get_option('page_for_posts');
$_blog_rows    = ($_blog_page_id && function_exists('get_field')) ? get_field('page_components', $_blog_page_id) : null;

if (is_array($_blog_rows) && !empty($_blog_rows)) : ?>

<main id="main" class="nera-blog-home" role="main">
    <?php nera_render_page_components($_blog_page_id); ?>
</main>

<?php else :
$_blog_title   = $_blog_page_id ? get_the_title($_blog_page_id) : '';
$_blog_title   = $_blog_title ?: __('Blog', 'nera-competitions');
$_blog_desc    = $_blog_page_id ? get_the_excerpt($_blog_page_id) : '';
?>

<main id="main" class="nera-blog-home" role="main">
    <?php
    get_template_part('template-parts/components/shared/page-hero', null, [
        'title'         => $_blog_title,
        'description'   => $_blog_desc,
    ]);
    ?>
    <div class="bg-background-secondary min-h-screen">
        <div class="max-w-7xl mx-auto px-4 py-10 md:py-12">

            <?php get_template_part('template-parts/blog/loop'); ?>

        </div>
    </div>
</main>

<?php endif;

get_footer();
