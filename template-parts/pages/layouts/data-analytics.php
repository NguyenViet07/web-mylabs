<?php
/**
 * Full-width analytics dashboard layout.
 *
 * @package MyLabs
 */
?>
<section class="bg-[#050A12]">
    <div class="mx-auto max-w-[1480px] px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-10 flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-4xl">
                <p class="font-mono text-xs uppercase tracking-[.2em] text-cyan-400">ANALYTICS / OVERVIEW</p>
                <h1 class="mt-4 text-5xl font-bold tracking-[-0.05em] text-white sm:text-6xl"><?php echo esc_html($page['title']); ?><span class="block text-cyan-400"><?php echo esc_html($page['accent']); ?></span></h1>
            </div>
            <p class="max-w-xl text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p>
        </div>

        <div class="mt-12 rounded-3xl border border-cyan-500/20 bg-[#08111F] p-4 shadow-[0_30px_100px_rgba(0,0,0,.5)] sm:p-6">
            <div class="flex flex-col gap-4 border-b border-slate-800 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div><span class="text-xs text-slate-500">Executive command center</span><strong class="mt-1 block text-xl text-white">Business performance</strong></div>
                <span class="inline-flex items-center gap-2 text-xs text-emerald-400"><span class="size-2 rounded-full bg-emerald-400"></span> Data synced 2m ago</span>
            </div>
            <div class="mt-5 grid gap-4 md:grid-cols-3">
                <?php foreach ($page['metrics'] as $index => $metric) : ?>
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/50 p-5">
                        <span class="text-[10px] uppercase tracking-[.14em] text-slate-500"><?php echo esc_html($metric[1]); ?></span>
                        <strong class="mt-3 block text-3xl text-white"><?php echo esc_html($metric[0]); ?></strong>
                        <span class="mt-3 block text-xs text-emerald-400">↗ <?php echo esc_html((string) (12 + $index * 7)); ?>.4%</span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4 grid gap-4 lg:grid-cols-[1.4fr_.6fr]">
                <div class="rounded-2xl border border-slate-800 bg-slate-950/50 p-5">
                    <div class="flex items-center justify-between"><strong class="text-sm text-white">Revenue intelligence</strong><span class="text-[10px] text-slate-500">Last 12 months</span></div>
                    <div class="mt-8 flex h-56 items-end gap-2">
                        <?php foreach ([32, 46, 41, 58, 52, 70, 64, 78, 73, 86, 82, 96] as $height) : ?>
                            <span class="flex-1 rounded-t bg-gradient-to-t from-cyan-950 to-cyan-400" style="height: <?php echo esc_attr((string) $height); ?>%"></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="space-y-4">
                    <?php foreach ($page['cards'] as $card) : ?>
                        <div class="rounded-2xl border border-slate-800 bg-slate-950/50 p-4">
                            <i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-5 text-cyan-400" aria-hidden="true"></i>
                            <strong class="mt-3 block text-sm text-white"><?php echo esc_html($card[1]); ?></strong>
                            <p class="mt-2 text-xs leading-5 text-slate-500"><?php echo esc_html($card[2]); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="border-y border-slate-800 bg-[#080E1B] py-16">
    <div class="mx-auto grid max-w-7xl gap-5 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
        <?php foreach ($page['roadmap'] as $index => $step) : ?>
            <div class="rounded-2xl border border-cyan-500/15 bg-cyan-500/[.04] p-5"><span class="font-mono text-xs text-cyan-400">DATA_0<?php echo esc_html((string) ($index + 1)); ?></span><strong class="mt-3 block text-white"><?php echo esc_html($step); ?></strong></div>
        <?php endforeach; ?>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>

