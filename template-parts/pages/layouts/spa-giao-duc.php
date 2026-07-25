<?php
/**
 * Dual-industry vertical product layout.
 *
 * @package MyLabs
 */
?>
<section class="relative overflow-hidden border-b border-slate-800 bg-[#0B0D18]">
    <div class="absolute inset-y-0 left-0 w-1/2 bg-gradient-to-br from-rose-500/[.08] to-transparent" aria-hidden="true"></div>
    <div class="absolute inset-y-0 right-0 w-1/2 bg-gradient-to-bl from-violet-500/[.08] to-transparent" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-12 text-center">
            <p class="section-eyebrow"><?php echo esc_html($page['eyebrow']); ?></p>
            <h1 class="mx-auto mt-5 max-w-5xl text-5xl font-bold tracking-[-0.05em] text-white sm:text-6xl"><?php echo esc_html($page['title']); ?><span class="block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span></h1>
            <p class="mx-auto mt-6 max-w-3xl text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p>
        </div>

        <div class="mt-14 grid gap-6 lg:grid-cols-[1fr_.55fr_1fr] lg:items-center">
            <article class="rounded-3xl border border-rose-400/20 bg-rose-400/[.05] p-7">
                <span class="inline-flex rounded-full bg-rose-400/10 px-3 py-1 text-xs font-semibold text-rose-300">SPA & WELLNESS</span>
                <h2 class="mt-5 text-3xl font-bold text-white">Chăm sóc cá nhân hóa</h2>
                <div class="mt-7 space-y-4">
                    <?php foreach (['Lịch hẹn & liệu trình', 'Kỹ thuật viên & phòng', 'Hội viên & loyalty'] as $item) : ?>
                        <div class="flex items-center gap-3 rounded-xl bg-slate-950/45 p-4"><span class="size-2 rounded-full bg-rose-400"></span><span class="text-sm text-slate-300"><?php echo esc_html($item); ?></span></div>
                    <?php endforeach; ?>
                </div>
            </article>

            <div class="mx-auto w-52 rounded-[2.5rem] border-[6px] border-slate-800 bg-white p-3 shadow-2xl">
                <div class="rounded-[1.8rem] bg-gradient-to-br from-[#FF5722] to-violet-500 px-4 pb-6 pt-8 text-white">
                    <span class="text-[10px] opacity-75">MyLabs Industry App</span>
                    <strong class="mt-2 block text-lg">Hôm nay</strong>
                    <div class="mt-5 rounded-xl bg-white/15 p-3"><span class="text-[9px]">Lịch tiếp theo</span><strong class="mt-1 block text-sm">09:30 · Phòng 02</strong></div>
                </div>
                <div class="space-y-3 bg-slate-100 p-3">
                    <?php for ($index = 0; $index < 3; $index++) : ?><div class="h-14 rounded-xl bg-white shadow-sm"></div><?php endfor; ?>
                </div>
            </div>

            <article class="rounded-3xl border border-violet-400/20 bg-violet-400/[.05] p-7">
                <span class="inline-flex rounded-full bg-violet-400/10 px-3 py-1 text-xs font-semibold text-violet-300">EDUCATION</span>
                <h2 class="mt-5 text-3xl font-bold text-white">Học tập liền mạch</h2>
                <div class="mt-7 space-y-4">
                    <?php foreach (['Lớp học & giáo viên', 'Học viên & tiến độ', 'Học phí & nhắc lịch'] as $item) : ?>
                        <div class="flex items-center gap-3 rounded-xl bg-slate-950/45 p-4"><span class="size-2 rounded-full bg-violet-400"></span><span class="text-sm text-slate-300"><?php echo esc_html($item); ?></span></div>
                    <?php endforeach; ?>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section-shell bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <?php mylabs_layout_metrics($page, 'mx-auto max-w-3xl'); ?>
        <div class="mt-12 grid gap-5 md:grid-cols-3">
            <?php foreach ($page['cards'] as $card) : ?>
                <article class="rounded-2xl border border-slate-800 bg-slate-900/45 p-6"><i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-6 text-[#FF7043]" aria-hidden="true"></i><h3 class="mt-4 text-lg font-semibold text-white"><?php echo esc_html($card[1]); ?></h3><p class="mt-3 text-sm leading-6 text-slate-400"><?php echo esc_html($card[2]); ?></p></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>

