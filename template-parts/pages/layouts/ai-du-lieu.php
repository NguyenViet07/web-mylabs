<?php
/**
 * Data control-room layout.
 *
 * @package MyLabs
 */
?>
<section class="relative overflow-hidden border-b border-emerald-500/15 bg-[#06130F]">
    <div class="absolute inset-0 bg-[linear-gradient(rgba(52,211,153,.06)_1px,transparent_1px),linear-gradient(90deg,rgba(52,211,153,.06)_1px,transparent_1px)] bg-[size:42px_42px]" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-12 grid gap-10 lg:grid-cols-[.85fr_1.15fr] lg:items-center">
            <div>
                <p class="font-mono text-xs uppercase tracking-[.2em] text-emerald-400">// AI & DATA ENGINE</p>
                <h1 class="mt-5 text-5xl font-bold leading-[1.03] tracking-[-0.05em] text-white sm:text-6xl"><?php echo esc_html($page['title']); ?><span class="block text-emerald-400"><?php echo esc_html($page['accent']); ?></span></h1>
                <p class="mt-6 text-lg leading-8 text-emerald-50/60"><?php echo esc_html($page['description']); ?></p>
                <a class="mt-8 inline-flex items-center gap-2 rounded-lg bg-emerald-400 px-6 py-3 font-semibold text-[#06130F] !no-underline hover:bg-emerald-300" href="<?php echo esc_url(mylabs_contact_url()); ?>">Khởi động AI pilot <i data-lucide="arrow-right" class="size-4" aria-hidden="true"></i></a>
            </div>

            <div class="rounded-3xl border border-emerald-500/20 bg-[#071A14]/85 p-5 shadow-[0_30px_90px_rgba(0,0,0,.45)]">
                <div class="flex items-center justify-between border-b border-emerald-500/15 pb-4">
                    <span class="font-mono text-xs text-emerald-400">DATA CONTROL ROOM</span>
                    <span class="text-xs text-emerald-300">● LIVE</span>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-3">
                    <?php foreach ($page['metrics'] as $metric) : ?>
                        <div class="rounded-xl border border-emerald-500/15 bg-black/20 p-3"><strong class="text-lg text-white"><?php echo esc_html($metric[0]); ?></strong><span class="mt-1 block text-[9px] uppercase text-emerald-100/40"><?php echo esc_html($metric[1]); ?></span></div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4 grid gap-4 sm:grid-cols-[1.2fr_.8fr]">
                    <div class="flex h-48 items-end gap-2 rounded-2xl border border-emerald-500/15 bg-black/20 p-4">
                        <?php foreach ([38, 52, 45, 70, 63, 84, 94] as $height) : ?>
                            <span class="flex-1 rounded-t bg-gradient-to-t from-emerald-900 to-emerald-400" style="height: <?php echo esc_attr((string) $height); ?>%"></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="space-y-3">
                        <?php foreach ($page['roadmap'] as $index => $step) : ?>
                            <div class="rounded-xl border border-emerald-500/15 bg-black/20 p-3"><span class="font-mono text-[9px] text-emerald-500">PIPE_0<?php echo esc_html((string) ($index + 1)); ?></span><strong class="mt-1 block text-xs text-white"><?php echo esc_html($step); ?></strong></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-shell bg-[#07110E]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-5 lg:grid-cols-3">
            <?php foreach ($page['cards'] as $index => $card) : ?>
                <article class="relative overflow-hidden rounded-3xl border border-emerald-500/15 bg-emerald-500/[.04] p-7">
                    <span class="absolute right-5 top-4 font-mono text-5xl font-bold text-emerald-400/[.06]">0<?php echo esc_html((string) ($index + 1)); ?></span>
                    <i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-7 text-emerald-400" aria-hidden="true"></i>
                    <h2 class="mt-6 text-xl font-semibold text-white"><?php echo esc_html($card[1]); ?></h2>
                    <p class="mt-3 leading-7 text-emerald-50/55"><?php echo esc_html($card[2]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>

