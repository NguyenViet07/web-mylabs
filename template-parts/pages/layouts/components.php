<?php
/**
 * Shared, intentionally small components for individual page layouts.
 *
 * @package MyLabs
 */

if (! function_exists('mylabs_layout_breadcrumb')) {
    function mylabs_layout_breadcrumb(array $page): void
    {
        ?>
        <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
            <a class="transition hover:text-[#FF7043]" href="<?php echo esc_url(mylabs_url()); ?>">Trang chủ</a>
            <span aria-hidden="true">/</span>
            <span><?php echo esc_html($page['group']); ?></span>
            <span aria-hidden="true">/</span>
            <span class="text-slate-300"><?php echo esc_html($page['eyebrow']); ?></span>
        </nav>
        <?php
    }
}

if (! function_exists('mylabs_layout_metrics')) {
    function mylabs_layout_metrics(array $page, string $class = ''): void
    {
        ?>
        <div class="<?php echo esc_attr('grid grid-cols-3 gap-3 ' . $class); ?>">
            <?php foreach ($page['metrics'] as $metric) : ?>
                <div class="rounded-2xl border border-slate-800 bg-slate-950/55 p-4">
                    <strong class="block text-xl font-semibold text-white sm:text-2xl"><?php echo esc_html($metric[0]); ?></strong>
                    <span class="mt-1 block text-[10px] uppercase tracking-[0.13em] text-slate-500"><?php echo esc_html($metric[1]); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }
}

if (! function_exists('mylabs_layout_cta')) {
    function mylabs_layout_cta(array $page): void
    {
        ?>
        <section class="relative overflow-hidden border-t border-slate-800 bg-[#070C18] px-4 py-20 text-center sm:px-6 lg:px-8 lg:py-24">
            <div class="absolute inset-0 circuit-surface opacity-40" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-3xl">
                <p class="section-eyebrow">Bắt đầu cùng MyLabs</p>
                <h2 class="mt-4 text-3xl font-bold leading-tight tracking-[-0.04em] text-white sm:text-4xl"><?php echo esc_html($page['cta']); ?></h2>
                <a class="mt-8 inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-[#FF5722] px-7 py-3.5 font-semibold text-white shadow-xl shadow-[#FF5722]/20 transition-all hover:-translate-y-1 hover:bg-[#E0481D]" href="<?php echo esc_url(mylabs_contact_url()); ?>">
                    Trao đổi cùng MyLabs
                    <i data-lucide="arrow-right" class="size-4" aria-hidden="true"></i>
                </a>
            </div>
        </section>
        <?php
    }
}

if (! function_exists('mylabs_page_route')) {
    function mylabs_page_route(array $page): string
    {
        return match ($page['group']) {
            'Dịch vụ' => 'dich-vu/' . $page['slug'],
            'Dự án'   => 'du-an/' . $page['slug'],
            'Blog'    => 'blog/' . $page['slug'],
            default   => $page['slug'],
        };
    }
}

if (! function_exists('mylabs_layout_related')) {
    function mylabs_layout_related(array $page): void
    {
        $related = [];

        foreach (mylabs_page_registry() as $slug => $candidate) {
            if ($slug !== $page['slug'] && $candidate['group'] === $page['group']) {
                $candidate['slug'] = $slug;
                $related[] = $candidate;
            }
        }

        $related = array_slice($related, 0, 3);

        if (! $related) {
            return;
        }
        ?>
        <section class="border-t border-slate-800 bg-[#080E1B] py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="section-eyebrow"><?php echo esc_html($page['group']); ?></p>
                        <h2 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">Khám phá thêm</h2>
                    </div>
                    <a class="text-sm font-semibold text-[#FF7043] !no-underline" href="<?php echo esc_url(mylabs_url()); ?>">Trang chủ</a>
                </div>
                <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <?php foreach ($related as $candidate) : ?>
                        <a class="group rounded-2xl border border-slate-800 bg-slate-900/45 p-5 !no-underline transition hover:-translate-y-1 hover:border-[#FF5722]/45" href="<?php echo esc_url(mylabs_url(mylabs_page_route($candidate))); ?>">
                            <span class="flex items-center justify-between">
                                <span class="grid size-10 place-items-center rounded-xl bg-[#FF5722]/10 text-[#FF7043]">
                                    <i data-lucide="<?php echo esc_attr($candidate['icon']); ?>" class="size-5" aria-hidden="true"></i>
                                </span>
                                <i data-lucide="arrow-up-right" class="size-4 text-slate-600 transition group-hover:text-[#FF5722]" aria-hidden="true"></i>
                            </span>
                            <strong class="mt-4 block text-white"><?php echo esc_html($candidate['eyebrow']); ?></strong>
                            <span class="mt-2 block text-sm leading-6 text-slate-400"><?php echo esc_html($candidate['description']); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}

