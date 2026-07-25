<?php
/**
 * Bottom call to action.
 *
 * @package MyLabs
 */

$home_content = mylabs_home_content();
$cta = $home_content['cta'];
?>
<section class="relative overflow-hidden border-b border-slate-800 bg-[#070C18] py-20 sm:py-24">
    <div class="absolute inset-0 circuit-surface opacity-60" aria-hidden="true"></div>
    <div class="absolute left-1/2 top-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#FF5722]/10 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <p class="section-eyebrow"><?php echo esc_html($cta['eyebrow']); ?></p>
        <h2 class="text-4xl font-bold tracking-[-0.035em] text-white sm:text-5xl">
            <?php echo esc_html($cta['title']); ?>
            <span class="mt-1 block text-[#FF5722]"><?php echo esc_html($cta['accent']); ?></span>
        </h2>
        <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-400">
            <?php echo esc_html($cta['description']); ?>
        </p>
        <a class="mt-8 inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-[#FF5722] px-7 py-3.5 font-semibold text-white shadow-xl shadow-[#FF5722]/20 transition-all hover:-translate-y-1 hover:bg-[#E0481D] hover:shadow-[#FF5722]/30 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722] focus-visible:ring-offset-2 focus-visible:ring-offset-[#070C18]" href="<?php echo esc_url(mylabs_content_url((string) $cta['button_url'])); ?>">
            <?php echo esc_html($cta['button_label']); ?>
            <i data-lucide="arrow-up-right" class="size-4" aria-hidden="true"></i>
        </a>
    </div>
</section>
