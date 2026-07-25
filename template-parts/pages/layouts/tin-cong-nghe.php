<?php
/**
 * Technology magazine layout.
 *
 * @package MyLabs
 */

$page_items = $page['items'] ?? mylabs_page_item_defaults()['tin-cong-nghe'];
$featured_article = array_shift($page_items);
$articles = $page_items;
?>
<section class="border-b border-slate-800 bg-[#F2EEE7] text-[#111827]">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="flex gap-2 text-xs text-slate-500" aria-label="Breadcrumb"><a class="hover:text-[#FF5722]" href="<?php echo esc_url(mylabs_url()); ?>">Trang chủ</a><span>/</span><span>Tin tức công nghệ</span></nav>
        <div class="mt-12 grid gap-8 border-b border-slate-300 pb-10 lg:grid-cols-[1.25fr_.75fr] lg:items-end">
            <div><p class="text-xs font-bold uppercase tracking-[.22em] text-[#FF5722]">MyLabs Journal / Weekly</p><h1 class="mt-5 text-5xl font-black leading-[.95] tracking-[-0.06em] sm:text-7xl"><?php echo esc_html($page['title']); ?><span class="block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span></h1></div>
            <p class="text-lg leading-8 text-slate-600"><?php echo esc_html($page['description']); ?></p>
        </div>
        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 text-xs uppercase tracking-[.16em] text-slate-500">
            <span>Issue 024 · <?php echo esc_html(date_i18n('d.m.Y')); ?></span>
            <span>AI · Cloud · Security · Product</span>
        </div>
    </div>
</section>

<section class="bg-[#F2EEE7] pb-20 text-[#111827]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <article class="grid border-b border-slate-300 py-12 lg:grid-cols-[1.35fr_.65fr]">
            <div class="min-h-96 bg-[#101827] p-8 text-white sm:p-10">
                <span class="inline-flex rounded-full bg-[#FF5722] px-3 py-1 text-xs font-semibold"><?php echo esc_html($featured_article['eyebrow']); ?></span>
                <div class="mt-16 max-w-2xl">
                    <p class="font-mono text-xs text-[#FF7043]"><?php echo esc_html($featured_article['meta']); ?></p>
                    <h2 class="mt-4 text-4xl font-bold tracking-[-0.04em] sm:text-5xl"><?php echo esc_html($featured_article['title']); ?></h2>
                    <p class="mt-5 leading-8 text-slate-300"><?php echo esc_html($featured_article['description']); ?></p>
                </div>
            </div>
            <div class="flex flex-col justify-between border border-l-0 border-slate-300 p-7">
                <div><?php mylabs_layout_metrics($page); ?></div>
                <a class="mt-10 inline-flex items-center gap-2 font-semibold text-[#FF5722] !no-underline" href="<?php echo esc_url(mylabs_content_url((string) $featured_article['url'])); ?>"><?php echo esc_html($featured_article['value']); ?> <i data-lucide="arrow-right" class="size-4" aria-hidden="true"></i></a>
            </div>
        </article>

        <div class="grid md:grid-cols-2">
            <?php foreach ($articles as $index => $article) : ?>
                <article class="<?php echo esc_attr(0 === $index % 2 ? 'md:border-r' : ''); ?> border-b border-slate-300 py-8 md:px-8 md:first:pl-0">
                    <span class="text-xs font-bold uppercase tracking-[.18em] text-[#FF5722]"><?php echo esc_html($article['eyebrow']); ?></span>
                    <h2 class="mt-4 text-2xl font-bold tracking-tight"><?php echo esc_html($article['title']); ?></h2>
                    <div class="mt-8 flex items-center justify-between text-xs text-slate-500"><span><?php echo esc_html($article['value']); ?></span><span><?php echo esc_html($article['meta']); ?></span></div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>
