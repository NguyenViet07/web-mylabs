<?php
/**
 * Product portfolio showcase.
 *
 * @package MyLabs
 */

$home_content = mylabs_home_content();
$portfolio = $home_content['portfolio'];
$portfolio_cards = $portfolio['cards'];
$dashboard_card = $portfolio_cards[0] ?? mylabs_home_defaults()['portfolio']['cards'][0];
$mobile_card = $portfolio_cards[1] ?? mylabs_home_defaults()['portfolio']['cards'][1];
?>
<section id="du-an" class="section-shell border-b border-slate-800/70 bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-3xl">
                <p class="section-eyebrow"><?php echo esc_html($portfolio['eyebrow']); ?></p>
                <h2 class="section-title">
                    <?php echo esc_html($portfolio['title']); ?>
                    <span class="mt-1 block text-[#FF5722]"><?php echo esc_html($portfolio['accent']); ?></span>
                </h2>
                <p class="section-description">
                    <?php echo esc_html($portfolio['description']); ?>
                </p>
            </div>
            <a class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-[#FF7043] !no-underline hover:text-[#FF8A65]" href="<?php echo esc_url(mylabs_content_url((string) $portfolio['link_url'])); ?>">
                <?php echo esc_html($portfolio['link_label']); ?>
                <i data-lucide="arrow-up-right" class="size-4" aria-hidden="true"></i>
            </a>
        </div>

        <div class="mx-auto mt-12 grid max-w-5xl grid-cols-1 gap-6 lg:grid-cols-2">
            <a class="portfolio-card group block !no-underline" href="<?php echo esc_url(mylabs_content_url((string) $dashboard_card['url'])); ?>">
                <div class="portfolio-window">
                    <div class="flex items-center justify-between border-b border-slate-800 px-4 py-3">
                        <div class="flex gap-1.5"><span></span><span></span><span></span></div>
                        <span class="font-mono text-[9px] uppercase tracking-wider text-slate-500"><?php echo esc_html($dashboard_card['window_label']); ?></span>
                    </div>
                    <div class="grid grid-cols-[72px_1fr]">
                        <div class="space-y-3 border-r border-slate-800 p-3">
                            <span class="block h-2 rounded bg-[#FF5722]/70"></span>
                            <span class="block h-2 rounded bg-slate-700"></span>
                            <span class="block h-2 rounded bg-slate-700"></span>
                            <span class="block h-2 rounded bg-slate-700"></span>
                        </div>
                        <div class="p-4">
                            <div class="grid grid-cols-3 gap-2">
                                <div class="rounded-lg bg-slate-800 p-2"><span class="block h-2 w-7 rounded bg-slate-600"></span><span class="mt-3 block text-sm font-semibold text-white">18</span></div>
                                <div class="rounded-lg bg-slate-800 p-2"><span class="block h-2 w-9 rounded bg-slate-600"></span><span class="mt-3 block text-sm font-semibold text-white">06</span></div>
                                <div class="rounded-lg bg-slate-800 p-2"><span class="block h-2 w-8 rounded bg-slate-600"></span><span class="mt-3 block text-sm font-semibold text-[#FF7043]">+12%</span></div>
                            </div>
                            <div class="mt-4 flex h-24 items-end gap-2 rounded-lg border border-slate-800 p-3">
                                <span class="h-1/3 flex-1 rounded-t bg-slate-700"></span>
                                <span class="h-2/3 flex-1 rounded-t bg-slate-600"></span>
                                <span class="h-1/2 flex-1 rounded-t bg-[#FF5722]/50"></span>
                                <span class="h-4/5 flex-1 rounded-t bg-[#FF5722]/70"></span>
                                <span class="h-full flex-1 rounded-t bg-[#FF5722]"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#FF7043]"><?php echo esc_html($dashboard_card['eyebrow']); ?></p>
                            <h3 class="mt-2 text-xl font-semibold text-white"><?php echo esc_html($dashboard_card['title']); ?></h3>
                        </div>
                        <i data-lucide="arrow-up-right" class="size-5 text-slate-600 transition group-hover:text-[#FF5722]" aria-hidden="true"></i>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-slate-400"><?php echo esc_html($dashboard_card['description']); ?></p>
                </div>
            </a>

            <a class="portfolio-card group block !no-underline" href="<?php echo esc_url(mylabs_content_url((string) $mobile_card['url'])); ?>">
                <div class="portfolio-window grid place-items-center py-5">
                    <div class="w-48 overflow-hidden rounded-[1.75rem] border-[5px] border-slate-800 bg-white shadow-2xl">
                        <div class="flex items-center justify-between bg-[#0068FF] px-3 py-2 text-[9px] text-white">
                            <span><?php echo esc_html($mobile_card['window_label']); ?></span>
                            <i data-lucide="bell" class="size-3" aria-hidden="true"></i>
                        </div>
                        <div class="space-y-3 bg-slate-100 p-3">
                            <div class="rounded-xl bg-gradient-to-r from-[#FF5722] to-orange-400 p-3 text-white">
                                <span class="text-[9px] opacity-80">Xin chào!</span>
                                <span class="mt-1 block text-xs font-semibold">Đặt lịch nhanh hôm nay</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <span class="h-12 rounded-lg bg-white shadow-sm"></span>
                                <span class="h-12 rounded-lg bg-white shadow-sm"></span>
                                <span class="h-12 rounded-lg bg-white shadow-sm"></span>
                            </div>
                            <div class="space-y-2 rounded-xl bg-white p-3 shadow-sm">
                                <span class="block h-2 w-2/3 rounded bg-slate-200"></span>
                                <span class="block h-2 rounded bg-slate-100"></span>
                                <span class="block h-2 w-5/6 rounded bg-slate-100"></span>
                            </div>
                        </div>
                        <div class="grid grid-cols-4 border-t border-slate-200 bg-white py-2">
                            <i data-lucide="home" class="mx-auto size-3 text-[#0068FF]" aria-hidden="true"></i>
                            <i data-lucide="calendar" class="mx-auto size-3 text-slate-400" aria-hidden="true"></i>
                            <i data-lucide="gift" class="mx-auto size-3 text-slate-400" aria-hidden="true"></i>
                            <i data-lucide="user" class="mx-auto size-3 text-slate-400" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#FF7043]"><?php echo esc_html($mobile_card['eyebrow']); ?></p>
                            <h3 class="mt-2 text-xl font-semibold text-white"><?php echo esc_html($mobile_card['title']); ?></h3>
                        </div>
                        <i data-lucide="arrow-up-right" class="size-5 text-slate-600 transition group-hover:text-[#FF5722]" aria-hidden="true"></i>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-slate-400"><?php echo esc_html($mobile_card['description']); ?></p>
                </div>
            </a>

        </div>
    </div>
</section>
