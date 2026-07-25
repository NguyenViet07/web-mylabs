<?php
/**
 * Device-stack software service layout.
 *
 * @package MyLabs
 */
?>
<section class="circuit-surface overflow-hidden border-b border-slate-800">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-12 grid items-center gap-12 lg:grid-cols-2">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-[#FF5722]/25 bg-[#FF5722]/10 px-3 py-1.5 text-xs font-semibold text-[#FF8A65]">
                    <span class="size-1.5 rounded-full bg-[#FF5722]"></span> Build · Launch · Scale
                </span>
                <h1 class="mt-6 text-5xl font-bold leading-[1.04] tracking-[-0.05em] text-white sm:text-6xl">
                    <?php echo esc_html($page['title']); ?>
                    <span class="block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a class="button-primary px-6" href="<?php echo esc_url(mylabs_contact_url()); ?>">Nhận tư vấn kỹ thuật</a>
                    <a class="button-secondary px-6" href="<?php echo esc_url(mylabs_url('du-an')); ?>">Xem dự án</a>
                </div>
            </div>

            <div class="relative min-h-[440px]">
                <div class="absolute inset-x-0 top-4 overflow-hidden rounded-2xl border border-slate-700 bg-[#0B1120] shadow-2xl">
                    <div class="flex items-center justify-between border-b border-slate-800 px-4 py-3">
                        <span class="flex gap-1.5"><span class="size-2 rounded-full bg-[#FF5722]"></span><span class="size-2 rounded-full bg-slate-700"></span><span class="size-2 rounded-full bg-slate-700"></span></span>
                        <span class="font-mono text-[9px] text-slate-600">app.mylabs.local</span>
                    </div>
                    <div class="grid grid-cols-[88px_1fr]">
                        <div class="space-y-3 border-r border-slate-800 p-4">
                            <?php for ($index = 0; $index < 6; $index++) : ?>
                                <span class="block h-2 rounded <?php echo 0 === $index ? 'bg-[#FF5722]/70' : 'bg-slate-800'; ?>"></span>
                            <?php endfor; ?>
                        </div>
                        <div class="p-5">
                            <div class="grid grid-cols-3 gap-3">
                                <?php foreach (['Web', 'Mobile', 'API'] as $label) : ?>
                                    <div class="rounded-xl border border-slate-800 bg-slate-900 p-3"><span class="text-[9px] text-slate-500"><?php echo esc_html($label); ?></span><strong class="mt-3 block text-lg text-white">98%</strong></div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-4 h-28 rounded-xl border border-slate-800 bg-[linear-gradient(135deg,transparent_30%,rgba(255,87,34,.18)_31%,transparent_32%)]"></div>
                        </div>
                    </div>
                </div>
                <div class="absolute bottom-0 right-4 w-36 rounded-[2rem] border-[6px] border-slate-800 bg-slate-100 p-3 shadow-[0_25px_70px_rgba(0,0,0,.5)]">
                    <div class="h-4 rounded bg-[#FF5722]"></div>
                    <div class="mt-3 h-24 rounded-xl bg-slate-200"></div>
                    <div class="mt-3 grid grid-cols-2 gap-2"><span class="h-12 rounded-lg bg-white"></span><span class="h-12 rounded-lg bg-white"></span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-shell bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid auto-rows-[minmax(220px,auto)] gap-5 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($page['cards'] as $index => $card) : ?>
                <article class="<?php echo esc_attr(0 === $index ? 'md:col-span-2 lg:col-span-1 lg:row-span-2' : ''); ?> rounded-3xl border border-slate-800 bg-slate-900/45 p-7">
                    <i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-7 text-[#FF7043]" aria-hidden="true"></i>
                    <h2 class="mt-5 text-2xl font-semibold text-white"><?php echo esc_html($card[1]); ?></h2>
                    <p class="mt-4 leading-7 text-slate-400"><?php echo esc_html($card[2]); ?></p>
                    <?php if (0 === $index) : ?>
                        <div class="mt-8 space-y-3">
                            <?php foreach ($page['roadmap'] as $step_index => $step) : ?>
                                <div class="flex items-center gap-3 rounded-xl bg-slate-950/55 p-3">
                                    <span class="font-mono text-xs text-[#FF7043]">0<?php echo esc_html((string) ($step_index + 1)); ?></span>
                                    <span class="text-sm text-slate-300"><?php echo esc_html($step); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
            <article class="rounded-3xl border border-[#FF5722]/25 bg-[#FF5722]/[.07] p-7">
                <p class="font-mono text-xs uppercase tracking-[.16em] text-[#FF7043]">Delivery model</p>
                <strong class="mt-4 block text-3xl text-white">Product squad</strong>
                <p class="mt-3 leading-7 text-slate-400">Một đội ngũ xuyên suốt từ discovery đến vận hành.</p>
            </article>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>

