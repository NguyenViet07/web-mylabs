<?php
/**
 * Mobile-first Zalo Mini App showcase.
 *
 * @package MyLabs
 */
?>
<section class="relative overflow-hidden border-b border-slate-800 bg-[#07152E]">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_20%,rgba(0,104,255,.22),transparent_42%)]" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-10 grid items-center gap-12 lg:grid-cols-[.85fr_1.15fr]">
            <div>
                <span class="inline-flex rounded-full bg-[#0068FF] px-3 py-1.5 text-xs font-semibold text-white">Zalo ecosystem</span>
                <h1 class="mt-6 text-5xl font-bold leading-[1.04] tracking-[-0.05em] text-white sm:text-6xl">
                    <?php echo esc_html($page['title']); ?>
                    <span class="block text-[#55A2FF]"><?php echo esc_html($page['accent']); ?></span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-blue-100/65"><?php echo esc_html($page['description']); ?></p>
                <?php mylabs_layout_metrics($page, 'mt-9'); ?>
            </div>

            <div class="relative mx-auto min-h-[560px] w-full max-w-xl">
                <div class="absolute left-0 top-16 w-48 rounded-2xl border border-blue-400/20 bg-blue-950/60 p-5 backdrop-blur">
                    <i data-lucide="calendar" class="size-6 text-[#55A2FF]" aria-hidden="true"></i>
                    <strong class="mt-4 block text-white">Đặt lịch 1 chạm</strong>
                    <p class="mt-2 text-xs leading-5 text-blue-100/55">Chọn dịch vụ và khung giờ ngay trong Zalo.</p>
                </div>
                <div class="absolute bottom-16 right-0 w-48 rounded-2xl border border-blue-400/20 bg-blue-950/60 p-5 backdrop-blur">
                    <i data-lucide="gift" class="size-6 text-[#55A2FF]" aria-hidden="true"></i>
                    <strong class="mt-4 block text-white">Loyalty realtime</strong>
                    <p class="mt-2 text-xs leading-5 text-blue-100/55">Điểm, hạng thành viên và ưu đãi cá nhân.</p>
                </div>
                <div class="absolute left-1/2 top-0 w-64 -translate-x-1/2 rounded-[2.8rem] border-[7px] border-slate-900 bg-white shadow-[0_35px_90px_rgba(0,0,0,.55)]">
                    <div class="rounded-t-[2.2rem] bg-[#0068FF] px-5 pb-5 pt-7 text-white">
                        <div class="flex items-center justify-between text-xs"><strong>MyLabs Mini App</strong><span>•••</span></div>
                        <p class="mt-6 text-xs text-blue-100">Xin chào, Minh Anh</p>
                        <strong class="mt-1 block text-lg">Hôm nay bạn cần gì?</strong>
                    </div>
                    <div class="space-y-4 bg-slate-100 p-4">
                        <div class="rounded-2xl bg-gradient-to-r from-[#FF5722] to-orange-400 p-4 text-white">
                            <span class="text-[10px] opacity-80">Ưu đãi thành viên</span>
                            <strong class="mt-1 block">Giảm 20% dịch vụ mới</strong>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <?php foreach (['Đặt lịch', 'Ưu đãi', 'Lịch sử'] as $label) : ?>
                                <span class="rounded-xl bg-white p-3 text-center text-[9px] font-semibold text-slate-700 shadow-sm"><?php echo esc_html($label); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="h-28 rounded-2xl bg-white p-4 shadow-sm">
                            <span class="block h-2 w-2/3 rounded bg-slate-200"></span>
                            <span class="mt-3 block h-2 rounded bg-slate-100"></span>
                            <span class="mt-3 block h-2 w-4/5 rounded bg-slate-100"></span>
                        </div>
                    </div>
                    <div class="h-12 rounded-b-[2.2rem] border-t border-slate-200 bg-white"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-shell bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-3">
            <?php foreach ($page['cards'] as $card) : ?>
                <article class="rounded-3xl border border-slate-800 bg-slate-900/45 p-7">
                    <i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-7 text-[#55A2FF]" aria-hidden="true"></i>
                    <h2 class="mt-5 text-xl font-semibold text-white"><?php echo esc_html($card[1]); ?></h2>
                    <p class="mt-3 leading-7 text-slate-400"><?php echo esc_html($card[2]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="mt-10 flex flex-col items-center justify-between gap-6 rounded-3xl border border-blue-500/20 bg-blue-500/[.06] p-7 md:flex-row">
            <div><p class="text-sm text-blue-300">Từ ý tưởng đến Mini App được duyệt</p><strong class="mt-2 block text-2xl text-white"><?php echo esc_html(implode(' → ', $page['roadmap'])); ?></strong></div>
            <a class="button-primary shrink-0 px-6" href="<?php echo esc_url(mylabs_contact_url()); ?>">Tư vấn Mini App</a>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>

