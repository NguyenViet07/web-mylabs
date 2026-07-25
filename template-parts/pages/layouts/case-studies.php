<?php
/**
 * Outcome-focused case study report layout.
 *
 * @package MyLabs
 */

$cases = $page['items'] ?? mylabs_page_item_defaults()['case-studies'];
?>
<section class="relative overflow-hidden border-b border-slate-800 bg-[#0A0A0B]">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_85%_10%,rgba(255,87,34,.12),transparent_34%)]" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-14 grid gap-10 lg:grid-cols-[1.15fr_.85fr] lg:items-end">
            <div><p class="section-eyebrow">Evidence, not promises</p><h1 class="mt-5 text-5xl font-bold tracking-[-0.055em] text-white sm:text-7xl"><?php echo esc_html($page['title']); ?><span class="block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span></h1></div>
            <div><p class="text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p><div class="mt-7 flex items-center gap-3 text-xs uppercase tracking-[.16em] text-slate-600"><span class="h-px flex-1 bg-slate-800"></span>Impact report 2026</div></div>
        </div>
    </div>
</section>

<section class="bg-[#0A0A0B] pb-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <?php foreach ($cases as $index => $case) : ?>
            <article class="grid gap-6 border-t border-slate-800 py-10 lg:grid-cols-[100px_.65fr_1fr_150px] lg:items-center">
                <span class="font-mono text-4xl font-bold text-slate-800">0<?php echo esc_html((string) ($index + 1)); ?></span>
                <div><span class="text-xs font-semibold uppercase tracking-[.18em] text-[#FF7043]"><?php echo esc_html($case['eyebrow']); ?></span><h2 class="mt-3 text-2xl font-semibold text-white"><?php echo esc_html($case['title']); ?></h2></div>
                <p class="leading-7 text-slate-400"><?php echo esc_html($case['description']); ?></p>
                <div class="flex items-center justify-between rounded-2xl border border-[#FF5722]/25 bg-[#FF5722]/[.06] p-5 lg:block lg:text-center"><i data-lucide="<?php echo esc_attr($case['icon']); ?>" class="size-6 text-[#FF7043] lg:mx-auto" aria-hidden="true"></i><strong class="text-3xl text-white lg:mt-3 lg:block"><?php echo esc_html($case['value']); ?></strong></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section-shell border-y border-slate-800 bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[.7fr_1.3fr]">
            <div><p class="section-eyebrow">Case study anatomy</p><h2 class="mt-4 text-3xl font-bold text-white"><?php echo esc_html($page['overview'][0]); ?></h2><p class="mt-5 leading-8 text-slate-400"><?php echo esc_html($page['overview'][1]); ?></p></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <?php foreach ($page['roadmap'] as $index => $step) : ?>
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/45 p-6"><span class="font-mono text-xs text-[#FF7043]">STEP_0<?php echo esc_html((string) ($index + 1)); ?></span><strong class="mt-3 block text-lg text-white"><?php echo esc_html($step); ?></strong><p class="mt-3 text-sm leading-6 text-slate-500"><?php echo esc_html($page['cards'][$index % 3][2]); ?></p></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>
