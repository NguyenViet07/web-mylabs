<?php
/**
 * Brand story and idea-to-product diagram.
 *
 * @package MyLabs
 */

$home_content = mylabs_home_content();
$story = $home_content['story'];
?>
<section id="gioi-thieu" class="section-shell border-b border-slate-800/70 bg-[#080E1B]">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">
        <div>
            <p class="section-eyebrow"><?php echo esc_html($story['eyebrow']); ?></p>
            <h2 class="section-title max-w-xl">
                <?php echo esc_html($story['title']); ?>
                <span class="mt-1 block text-[#FF5722]"><?php echo esc_html($story['accent']); ?></span>
            </h2>
            <div class="mt-6 max-w-xl space-y-4 text-base leading-8 text-slate-400">
                <p><?php echo esc_html($story['body_primary']); ?></p>
                <p><?php echo esc_html($story['body_secondary']); ?></p>
            </div>
            <a class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#FF7043] !no-underline hover:text-[#FF8A65]" href="<?php echo esc_url(mylabs_content_url((string) $story['link_url'])); ?>">
                <?php echo esc_html($story['link_label']); ?>
                <i data-lucide="arrow-up-right" class="size-4" aria-hidden="true"></i>
            </a>
        </div>

        <div class="relative overflow-hidden rounded-3xl border border-slate-800 bg-[#0B1120]/80 p-6 shadow-2xl sm:p-8">
            <div class="absolute inset-0 opacity-50 circuit-surface" aria-hidden="true"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-xs uppercase tracking-[0.2em] text-slate-500"><?php echo esc_html($story['pipeline_label']); ?></span>
                    <span class="flex items-center gap-2 text-xs text-emerald-400">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        <?php echo esc_html($story['pipeline_status']); ?>
                    </span>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-[1fr_auto_1fr_auto_1fr] sm:items-center">
                    <?php foreach ($story['nodes'] as $node_index => $node) : ?>
                        <div class="diagram-node<?php echo $node_index === array_key_last($story['nodes']) ? ' diagram-node--active' : ''; ?>">
                            <span class="diagram-node__icon"><i data-lucide="<?php echo esc_attr($node['icon']); ?>" class="size-6" aria-hidden="true"></i></span>
                            <span class="mt-4 block text-sm font-semibold text-white"><?php echo esc_html($node['title']); ?></span>
                            <span class="mt-1 block text-xs text-slate-500"><?php echo esc_html($node['text']); ?></span>
                        </div>
                        <?php if ($node_index !== array_key_last($story['nodes'])) : ?>
                            <i data-lucide="arrow-right" class="mx-auto hidden size-5 text-[#FF5722] sm:block" aria-hidden="true"></i>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="mt-8 rounded-2xl border border-slate-800 bg-slate-950/60 p-4">
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <?php foreach ($story['results'] as $result_index => $result) : ?>
                            <div class="<?php echo 1 === $result_index ? 'border-x border-slate-800' : ''; ?>">
                                <span class="block text-lg font-semibold <?php echo $result_index === array_key_last($story['results']) ? 'text-[#FF7043]' : 'text-white'; ?>"><?php echo esc_html($result['value']); ?></span>
                                <span class="mt-1 block text-[11px] uppercase tracking-wider text-slate-500"><?php echo esc_html($result['label']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
