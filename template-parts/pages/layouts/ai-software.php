<?php
/**
 * Technical documentation and code-reader layout.
 *
 * @package MyLabs
 */
?>
<section class="border-b border-slate-800 bg-[#07101C]">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <?php mylabs_layout_breadcrumb($page); ?>
        <div class="mt-12 grid gap-10 lg:grid-cols-[.9fr_1.1fr] lg:items-center">
            <div>
                <span class="font-mono text-xs text-[#FF7043]">docs.mylabs.vn / knowledge</span>
                <h1 class="mt-6 text-5xl font-bold leading-[1.03] tracking-[-0.05em] text-white sm:text-6xl"><?php echo esc_html($page['title']); ?><span class="block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span></h1>
                <p class="mt-6 text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p>
                <div class="mt-8 flex gap-3"><span class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 font-mono text-xs text-slate-300">#architecture</span><span class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 font-mono text-xs text-slate-300">#applied-ai</span><span class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 font-mono text-xs text-slate-300">#ux</span></div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-700 bg-[#050A12] shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-800 px-4 py-3"><span class="flex gap-1.5"><span class="size-2 rounded-full bg-[#FF5722]"></span><span class="size-2 rounded-full bg-amber-400"></span><span class="size-2 rounded-full bg-emerald-400"></span></span><span class="font-mono text-[10px] text-slate-600">decision-engine.ts</span></div>
                <div class="grid grid-cols-[44px_1fr] font-mono text-xs leading-7">
                    <div class="select-none border-r border-slate-800 py-5 text-right text-slate-700"><?php for ($line = 1; $line <= 12; $line++) : ?><span class="block pr-3"><?php echo esc_html((string) $line); ?></span><?php endfor; ?></div>
                    <div class="overflow-x-auto p-5 text-slate-300">
                        <p><span class="text-violet-400">type</span> <span class="text-cyan-300">ProductDecision</span> = {'{'}</p>
                        <p class="pl-5"><span class="text-blue-300">problem</span>: <span class="text-amber-300">'user-need'</span>;</p>
                        <p class="pl-5"><span class="text-blue-300">evidence</span>: <span class="text-amber-300">'measurable'</span>;</p>
                        <p class="pl-5"><span class="text-blue-300">solution</span>: <span class="text-amber-300">'maintainable'</span>;</p>
                        <p>{'}'}</p>
                        <p class="mt-4"><span class="text-violet-400">export async function</span> <span class="text-emerald-300">buildValue</span>() {'{'}</p>
                        <p class="pl-5"><span class="text-violet-400">const</span> insight = <span class="text-violet-400">await</span> discover();</p>
                        <p class="pl-5"><span class="text-violet-400">const</span> product = design(insight);</p>
                        <p class="pl-5"><span class="text-violet-400">return</span> ship(product);</p>
                        <p>{'}'}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-shell bg-[#080E1B]">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[260px_1fr] lg:px-8">
        <aside class="lg:sticky lg:top-28 lg:self-start">
            <p class="font-mono text-xs uppercase tracking-[.16em] text-slate-600">On this page</p>
            <div class="mt-5 space-y-2">
                <?php foreach ($page['roadmap'] as $index => $item) : ?><a class="block rounded-lg border-l-2 border-slate-800 px-4 py-2 text-sm text-slate-400 !no-underline hover:border-[#FF5722] hover:text-white" href="#knowledge-<?php echo esc_attr((string) $index); ?>"><?php echo esc_html($item); ?></a><?php endforeach; ?>
            </div>
        </aside>
        <div>
            <p class="section-eyebrow">Technical deep dives</p>
            <h2 class="mt-4 text-3xl font-bold text-white"><?php echo esc_html($page['overview'][0]); ?></h2>
            <p class="mt-5 max-w-3xl leading-8 text-slate-400"><?php echo esc_html($page['overview'][1]); ?></p>
            <div class="mt-10 space-y-5">
                <?php foreach ($page['cards'] as $index => $card) : ?>
                    <article id="knowledge-<?php echo esc_attr((string) $index); ?>" class="rounded-2xl border border-slate-800 bg-slate-900/45 p-7"><div class="flex items-start gap-5"><span class="grid size-12 shrink-0 place-items-center rounded-xl bg-[#FF5722]/10 text-[#FF7043]"><i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-6" aria-hidden="true"></i></span><div><h3 class="text-xl font-semibold text-white"><?php echo esc_html($card[1]); ?></h3><p class="mt-3 leading-7 text-slate-400"><?php echo esc_html($card[2]); ?></p></div></div></article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>

