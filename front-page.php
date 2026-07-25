<?php
/**
 * MyLabs landing page.
 *
 * @package MyLabs
 */

get_header();

$mylabs_sections = [
    'hero',
    'services',
    'brand-story',
    'process',
    'portfolio',
    'utilities',
    'cta',
];

foreach ($mylabs_sections as $section) {
    get_template_part('template-parts/landing/' . $section);
}

get_footer();
