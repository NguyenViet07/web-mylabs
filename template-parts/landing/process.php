<?php
/**
 * Four-step product process.
 *
 * @package MyLabs
 */

$home_content = mylabs_home_content();
$process = $home_content['process'];
$steps = $process['steps'];
?>
<section id="quy-trinh" class="section-shell circuit-surface border-b border-slate-800/70">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="section-eyebrow"><?php echo esc_html($process['eyebrow']); ?></p>
            <h2 class="section-title">
                <?php echo esc_html($process['title']); ?>
                <span class="mt-1 block text-[#FF5722]"><?php echo esc_html($process['accent']); ?></span>
            </h2>
            <p class="section-description mx-auto">
                <?php echo esc_html($process['description']); ?>
            </p>
        </div>

        <div class="relative mt-14">
            <div class="absolute left-[12.5%] right-[12.5%] top-8 hidden h-px bg-gradient-to-r from-transparent via-[#FF5722]/70 to-transparent lg:block" aria-hidden="true"></div>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <?php foreach ($steps as $step) : ?>
                    <article class="group relative rounded-2xl border border-slate-800 bg-[#0B1120]/70 p-5 text-center backdrop-blur-md transition-all hover:-translate-y-1 hover:border-[#FF5722]/40 sm:p-6">
                        <span class="absolute left-4 top-4 font-mono text-sm font-semibold text-[#FF5722]"><?php echo esc_html($step['number']); ?></span>
                        <span class="relative mx-auto grid size-16 place-items-center rounded-full border border-slate-700 bg-[#0F172A] text-slate-200 shadow-xl transition group-hover:border-[#FF5722]/70 group-hover:text-[#FF5722] group-hover:shadow-[0_0_30px_rgba(255,87,34,.18)]">
                            <i data-lucide="<?php echo esc_attr($step['icon']); ?>" class="size-6" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-5 font-semibold text-white"><?php echo esc_html($step['title']); ?></h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400"><?php echo esc_html($step['text']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
