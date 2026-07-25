<?php
/**
 * Portfolio index layout.
 *
 * @package MyLabs
 */

$projects = $page['items'] ?? mylabs_page_item_defaults()['du-an'];
?>
<section class="relative overflow-hidden border-b border-slate-800 bg-[#070C18]">
    <div class="absolute -right-24 top-16 size-96 rounded-full bg-[#FF5722]/10 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-14 grid gap-10 lg:grid-cols-[1.2fr_.8fr] lg:items-end">
            <div>
                <p class="section-eyebrow">Selected work</p>
                <h1 class="mt-5 text-5xl font-bold leading-[1] tracking-[-0.055em] text-white sm:text-7xl"><?php echo esc_html($page['title']); ?><span class="block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span></h1>
            </div>
            <p class="border-l border-slate-700 pl-6 text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p>
        </div>
        <?php mylabs_layout_metrics($page, 'mt-12 max-w-2xl'); ?>
    </div>
</section>

<section class="section-shell bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-5 lg:grid-cols-2">
            <?php foreach ($projects as $index => $project) : ?>
                <a class="<?php echo esc_attr('featured' === ($project['style'] ?? '') ? 'lg:col-span-2' : ''); ?> group overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/45 !no-underline transition hover:-translate-y-1 hover:border-[#FF5722]/45" href="<?php echo esc_url(mylabs_content_url((string) $project['url'])); ?>">
                    <div class="<?php echo esc_attr(0 === $index ? 'min-h-80' : 'min-h-64'); ?> relative overflow-hidden border-b border-slate-800 bg-[#0B1120] p-6">
                        <div class="absolute inset-0 circuit-surface opacity-30" aria-hidden="true"></div>
                        <span class="relative grid size-14 place-items-center rounded-2xl border border-[#FF5722]/30 bg-[#FF5722]/10 text-[#FF7043]"><i data-lucide="<?php echo esc_attr($project['icon']); ?>" class="size-7" aria-hidden="true"></i></span>
                        <?php if (0 === $index) : ?>
                            <div class="absolute bottom-6 left-6 right-6 grid grid-cols-3 gap-3">
                                <?php foreach ([64, 82, 48] as $height) : ?>
                                    <div class="flex h-28 items-end rounded-xl border border-slate-800 bg-slate-950/60 p-3"><span class="w-full rounded-t bg-gradient-to-t from-[#FF5722]/35 to-[#FF5722]" style="height: <?php echo esc_attr((string) $height); ?>%"></span></div>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <div class="absolute bottom-6 left-6 right-6 grid grid-cols-3 gap-2">
                                <?php for ($cell = 0; $cell < 6; $cell++) : ?><span class="h-12 rounded-xl border border-slate-800 bg-slate-950/55"></span><?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <span class="text-xs font-semibold uppercase tracking-[.16em] text-[#FF7043]"><?php echo esc_html($project['eyebrow']); ?></span>
                        <span class="mt-3 flex items-center justify-between"><strong class="text-2xl text-white"><?php echo esc_html($project['title']); ?></strong><i data-lucide="arrow-up-right" class="size-5 text-slate-600 transition group-hover:text-[#FF5722]" aria-hidden="true"></i></span>
                        <span class="mt-3 block text-sm leading-6 text-slate-400"><?php echo esc_html($project['description']); ?></span>
                    </div>
                </a>
            <?php endforeach; ?>

            <div class="rounded-3xl border border-[#FF5722]/25 bg-[#FF5722]/[.06] p-7">
                <p class="section-eyebrow">Cách đánh giá dự án</p>
                <div class="mt-6 grid grid-cols-2 gap-4">
                    <?php foreach ($page['roadmap'] as $index => $step) : ?>
                        <div class="rounded-xl bg-slate-950/45 p-4"><span class="font-mono text-xs text-[#FF7043]">0<?php echo esc_html((string) ($index + 1)); ?></span><strong class="mt-2 block text-sm text-white"><?php echo esc_html($step); ?></strong></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php mylabs_layout_cta($page); ?>
