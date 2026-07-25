<?php
/**
 * Manifesto and values layout.
 *
 * @package MyLabs
 */
?>
<section class="relative overflow-hidden bg-[#FF5722] text-white">
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(7,12,24,.12)_1px,transparent_1px),linear-gradient(rgba(7,12,24,.12)_1px,transparent_1px)] bg-[size:48px_48px]" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <nav class="flex gap-2 text-xs text-white/65" aria-label="Breadcrumb">
            <a class="hover:text-white" href="<?php echo esc_url(mylabs_url()); ?>">Trang chủ</a><span>/</span><span>Văn hóa</span>
        </nav>
        <div class="mt-16 max-w-5xl">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-white/70">Tuyên ngôn MyLabs</p>
            <h1 class="mt-5 text-5xl font-black leading-[.98] tracking-[-0.06em] sm:text-7xl lg:text-8xl">
                “<?php echo esc_html($page['title']); ?>
                <span class="block text-[#070C18]"><?php echo esc_html($page['accent']); ?>”</span>
            </h1>
        </div>
        <div class="mt-14 grid gap-8 border-t border-white/25 pt-8 lg:grid-cols-[.65fr_1.35fr]">
            <span class="font-mono text-sm text-white/60">MYLABS / CULTURE / 01</span>
            <p class="max-w-3xl text-xl leading-9 text-white/90"><?php echo esc_html($page['description']); ?></p>
        </div>
    </div>
</section>

<section class="section-shell bg-[#070C18]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-5 lg:grid-cols-3">
            <?php foreach ($page['cards'] as $index => $card) : ?>
                <article class="<?php echo esc_attr(1 === $index ? 'lg:translate-y-10' : ''); ?> min-h-80 rounded-3xl border border-slate-800 bg-slate-900/45 p-7">
                    <span class="font-mono text-6xl font-bold text-slate-800">0<?php echo esc_html((string) ($index + 1)); ?></span>
                    <i data-lucide="<?php echo esc_attr($card[0]); ?>" class="mt-8 size-7 text-[#FF7043]" aria-hidden="true"></i>
                    <h2 class="mt-5 text-2xl font-semibold text-white"><?php echo esc_html($card[1]); ?></h2>
                    <p class="mt-4 leading-7 text-slate-400"><?php echo esc_html($card[2]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="mt-24 border-y border-slate-800">
            <?php foreach ($page['roadmap'] as $index => $value) : ?>
                <div class="grid gap-3 border-b border-slate-800 py-6 last:border-b-0 sm:grid-cols-[100px_1fr_auto] sm:items-center">
                    <span class="font-mono text-sm text-[#FF7043]">0<?php echo esc_html((string) ($index + 1)); ?></span>
                    <strong class="text-xl text-white"><?php echo esc_html($value); ?></strong>
                    <span class="text-xs uppercase tracking-[0.16em] text-slate-600">Culture principle</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>
