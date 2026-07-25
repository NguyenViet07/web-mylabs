<?php
/**
 * People-first team overview layout.
 *
 * @package MyLabs
 */
?>
<section class="circuit-surface border-b border-slate-800">
    <div class="mx-auto max-w-7xl px-4 py-14 text-center sm:px-6 lg:px-8 lg:py-20">
        <div class="text-left"><?php mylabs_layout_breadcrumb($page); ?></div>
        <span class="mx-auto mt-12 grid size-16 place-items-center rounded-2xl border border-[#FF5722]/35 bg-[#FF5722]/10 text-[#FF7043]">
            <i data-lucide="users" class="size-8" aria-hidden="true"></i>
        </span>
        <p class="section-eyebrow mt-6"><?php echo esc_html($page['eyebrow']); ?></p>
        <h1 class="mx-auto mt-4 max-w-4xl text-4xl font-bold tracking-[-0.05em] text-white sm:text-6xl">
            <?php echo esc_html($page['title']); ?>
            <span class="mt-1 block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span>
        </h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p>
    </div>
</section>

<section class="section-shell bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[1.1fr_.9fr]">
            <div class="rounded-3xl border border-slate-800 bg-slate-900/45 p-7 sm:p-9">
                <p class="section-eyebrow">One team</p>
                <h2 class="mt-4 text-3xl font-bold text-white"><?php echo esc_html($page['overview'][0]); ?></h2>
                <p class="mt-5 leading-8 text-slate-400"><?php echo esc_html($page['overview'][1]); ?></p>
                <div class="mt-8 grid gap-4 sm:grid-cols-3">
                    <?php foreach ($page['cards'] as $card) : ?>
                        <div class="rounded-xl bg-slate-950/55 p-4">
                            <i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-5 text-[#FF7043]" aria-hidden="true"></i>
                            <strong class="mt-3 block text-sm text-white"><?php echo esc_html($card[1]); ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="rounded-3xl border border-[#FF5722]/25 bg-[#FF5722]/[.07] p-7 sm:p-9">
                <p class="font-mono text-xs uppercase tracking-[0.18em] text-[#FF7043]">Working agreement</p>
                <div class="mt-7 space-y-5">
                    <?php foreach ($page['roadmap'] as $index => $value) : ?>
                        <div class="flex items-center gap-4">
                            <span class="font-mono text-2xl font-bold text-[#FF5722]/50"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                            <span class="font-semibold text-white"><?php echo esc_html($value); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>
