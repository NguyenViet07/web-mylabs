<?php
/**
 * Editorial origin-story layout.
 *
 * @package MyLabs
 */
?>
<section class="relative overflow-hidden border-b border-slate-800 bg-[#070C18]">
    <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-b from-[#FF5722]/10 to-transparent" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-14 grid gap-12 lg:grid-cols-[1.25fr_.75fr] lg:items-end">
            <div>
                <p class="section-eyebrow"><?php echo esc_html($page['eyebrow']); ?></p>
                <h1 class="mt-5 text-5xl font-bold leading-[1.02] tracking-[-0.055em] text-white sm:text-6xl lg:text-7xl">
                    <?php echo esc_html($page['title']); ?>
                    <span class="block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span>
                </h1>
            </div>
            <div class="border-l-2 border-[#FF5722] pl-6">
                <p class="text-lg leading-8 text-slate-300"><?php echo esc_html($page['description']); ?></p>
                <a class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#FF7043] !no-underline" href="<?php echo esc_url(mylabs_contact_url()); ?>">
                    Bắt đầu một câu chuyện mới
                    <i data-lucide="arrow-up-right" class="size-4" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <?php mylabs_layout_metrics($page, 'mt-14 max-w-3xl'); ?>
    </div>
</section>

<section class="section-shell bg-[#080E1B]">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[.8fr_1.2fr] lg:px-8">
        <div class="lg:sticky lg:top-28 lg:self-start">
            <p class="section-eyebrow">Origin story</p>
            <h2 class="mt-4 text-4xl font-bold tracking-[-0.04em] text-white"><?php echo esc_html($page['overview'][0]); ?></h2>
            <p class="mt-6 leading-8 text-slate-400"><?php echo esc_html($page['overview'][1]); ?></p>
        </div>
        <div class="relative space-y-5 border-l border-slate-800 pl-7 sm:pl-10">
            <?php foreach ($page['roadmap'] as $index => $step) : ?>
                <article class="relative rounded-2xl border border-slate-800 bg-slate-900/45 p-6">
                    <span class="absolute -left-[2.3rem] top-7 grid size-7 place-items-center rounded-full border border-[#FF5722]/40 bg-[#0B1120] font-mono text-[10px] text-[#FF7043] sm:-left-[3.2rem]">
                        <?php echo esc_html((string) ($index + 1)); ?>
                    </span>
                    <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-slate-500">Chương <?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                    <h3 class="mt-2 text-xl font-semibold text-white"><?php echo esc_html($step); ?></h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400"><?php echo esc_html($page['cards'][$index % 3][2]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>

