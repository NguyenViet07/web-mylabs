<?php
/**
 * MyLabs site header and responsive navigation.
 *
 * @package MyLabs
 */

$mylabs_navigation = function_exists('mylabs_site_navigation') ? mylabs_site_navigation() : [];
$mylabs_site_defaults = function_exists('mylabs_site_defaults') ? mylabs_site_defaults() : [];
$mylabs_header_cta_label = function_exists('mylabs_site_option')
    ? (string) mylabs_site_option('mylabs_header_cta_label', $mylabs_site_defaults['header_cta'] ?? 'Bắt đầu dự án')
    : 'Bắt đầu dự án';
$mylabs_header_cta_url = function_exists('mylabs_site_option')
    ? mylabs_content_url((string) mylabs_site_option('mylabs_header_cta_url', $mylabs_site_defaults['header_cta_url'] ?? 'lien-he'))
    : mylabs_contact_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#070C18">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php do_action('tailpress_site_before'); ?>

<div id="page" class="min-h-screen overflow-x-clip">
    <a class="sr-only z-[100] rounded-lg bg-[#FF5722] px-4 py-2 text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4" href="#main">
        <?php esc_html_e('Chuyển đến nội dung', 'mylabs'); ?>
    </a>

    <header id="site-header" class="sticky top-0 z-50 border-b border-slate-800/50 bg-[#0B1120]/80 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="shrink-0">
                <?php mylabs_brand(true); ?>
            </div>

            <nav class="hidden items-center gap-1 xl:flex" aria-label="<?php esc_attr_e('Điều hướng chính', 'mylabs'); ?>">
                <?php foreach ($mylabs_navigation as $item) : ?>
                    <?php $has_children = ! empty($item['children']); ?>
                    <div class="group relative" <?php echo $has_children ? 'data-dropdown' : ''; ?>>
                        <div class="flex items-center">
                            <a class="rounded-lg px-2 py-2 text-sm font-medium text-slate-300 transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722]" href="<?php echo esc_url($item['url']); ?>">
                                <?php echo esc_html($item['label']); ?>
                            </a>
                            <?php if ($has_children) : ?>
                                <button class="-ml-1 rounded-md p-1 text-slate-500 transition hover:text-[#FF5722] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722]" type="button" data-dropdown-toggle aria-expanded="false" aria-label="<?php echo esc_attr(sprintf(__('Mở menu %s', 'mylabs'), $item['label'])); ?>">
                                    <i data-lucide="chevron-down" class="size-3.5 transition-transform" aria-hidden="true"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                        <?php if ($has_children) : ?>
                            <div class="pointer-events-none invisible absolute left-1/2 top-full w-80 -translate-x-1/2 translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:pointer-events-auto group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:pointer-events-auto group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100" data-dropdown-menu>
                                <div class="rounded-xl border border-slate-800 bg-[#0F172A]/95 p-2 shadow-2xl shadow-black/40 backdrop-blur-xl">
                                    <?php foreach ($item['children'] as $child) : ?>
                                        <a class="group/item flex gap-3 rounded-lg p-3 !no-underline transition hover:bg-slate-800/80 focus-visible:bg-slate-800/80 focus-visible:outline-none" href="<?php echo esc_url($child['url']); ?>">
                                            <span class="grid size-9 shrink-0 place-items-center rounded-lg border border-[#FF5722]/20 bg-[#FF5722]/10 text-[#FF5722] transition group-hover/item:border-[#FF5722]/50">
                                                <i data-lucide="<?php echo esc_attr($child['icon']); ?>" class="size-4" aria-hidden="true"></i>
                                            </span>
                                            <span>
                                                <span class="block text-sm font-semibold text-white"><?php echo esc_html($child['label']); ?></span>
                                                <span class="mt-0.5 block text-xs leading-5 text-slate-400"><?php echo esc_html($child['description']); ?></span>
                                            </span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </nav>

            <div class="flex items-center gap-2">
                <a class="hidden rounded-lg bg-[#FF5722] px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#FF5722]/20 transition-all hover:-translate-y-0.5 hover:bg-[#E0481D] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0B1120] sm:inline-flex" href="<?php echo esc_url($mylabs_header_cta_url); ?>">
                    <?php echo esc_html($mylabs_header_cta_label); ?>
                </a>
                <button id="mobile-menu-toggle" class="grid size-11 place-items-center rounded-lg border border-slate-800 text-slate-200 transition hover:border-[#FF5722]/50 hover:text-[#FF5722] xl:hidden" type="button" aria-expanded="false" aria-controls="mobile-navigation" aria-label="<?php esc_attr_e('Mở menu', 'mylabs'); ?>">
                    <i data-lucide="menu" class="size-5" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div id="mobile-navigation" class="hidden max-h-[calc(100vh-5rem)] overflow-y-auto border-t border-slate-800 bg-[#0B1120] px-4 py-5 xl:hidden">
            <nav class="mx-auto max-w-7xl space-y-2" aria-label="<?php esc_attr_e('Điều hướng di động', 'mylabs'); ?>">
                <?php foreach ($mylabs_navigation as $index => $item) : ?>
                    <?php $has_children = ! empty($item['children']); ?>
                    <div class="rounded-xl border border-slate-800/80 bg-slate-900/40">
                        <div class="flex items-center">
                            <a class="grow px-4 py-3 text-sm font-semibold text-slate-100 !no-underline" href="<?php echo esc_url($item['url']); ?>">
                                <?php echo esc_html($item['label']); ?>
                            </a>
                            <?php if ($has_children) : ?>
                                <button class="m-1 grid size-10 place-items-center rounded-lg text-slate-400 hover:bg-slate-800 hover:text-[#FF5722]" type="button" data-mobile-submenu-toggle aria-expanded="false" aria-controls="mobile-submenu-<?php echo esc_attr((string) $index); ?>">
                                    <i data-lucide="chevron-down" class="size-4 transition-transform" aria-hidden="true"></i>
                                    <span class="sr-only"><?php echo esc_html(sprintf(__('Mở menu con %s', 'mylabs'), $item['label'])); ?></span>
                                </button>
                            <?php endif; ?>
                        </div>
                        <?php if ($has_children) : ?>
                            <div id="mobile-submenu-<?php echo esc_attr((string) $index); ?>" class="hidden border-t border-slate-800 p-2" data-mobile-submenu>
                                <?php foreach ($item['children'] as $child) : ?>
                                    <a class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-300 !no-underline hover:bg-slate-800 hover:text-white" href="<?php echo esc_url($child['url']); ?>">
                                        <i data-lucide="<?php echo esc_attr($child['icon']); ?>" class="size-4 text-[#FF5722]" aria-hidden="true"></i>
                                        <?php echo esc_html($child['label']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <a class="mt-4 flex w-full items-center justify-center rounded-lg bg-[#FF5722] px-5 py-3 font-semibold text-white !no-underline hover:bg-[#E0481D] sm:hidden" href="<?php echo esc_url($mylabs_header_cta_url); ?>">
                    <?php echo esc_html($mylabs_header_cta_label); ?>
                </a>
            </nav>
        </div>
    </header>

    <main id="main" class="relative">
