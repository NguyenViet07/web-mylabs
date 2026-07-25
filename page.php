<?php
/**
 * Data-driven secondary page template.
 *
 * WordPress pages should use one of the slugs declared in
 * `inc/page-content.php`.
 *
 * @package MyLabs
 */

require_once __DIR__ . '/inc/page-content.php';

$mylabs_page_slug = $GLOBALS['mylabs_preview_slug'] ?? '';

if ('' === $mylabs_page_slug && function_exists('get_queried_object_id') && function_exists('get_post_field')) {
    $mylabs_page_slug = (string) get_post_field('post_name', get_queried_object_id());
}

$mylabs_page = mylabs_page_data($mylabs_page_slug);

get_header();

if (is_array($mylabs_page)) {
    $mylabs_page['slug'] = $mylabs_page_slug;
    get_template_part('template-parts/pages/detail', null, ['page' => $mylabs_page]);
} elseif (function_exists('have_posts')) {
    ?>
    <section class="section-shell circuit-surface min-h-[70vh]">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <?php while (have_posts()) : the_post(); ?>
                <p class="section-eyebrow">MyLabs</p>
                <h1 class="section-title"><?php the_title(); ?></h1>
                <div class="prose prose-invert mt-8 max-w-none text-slate-300"><?php the_content(); ?></div>
            <?php endwhile; ?>
        </div>
    </section>
    <?php
}

get_footer();

