<?php
/**
 * Landing page hero.
 *
 * @package MyLabs
 */

$home_content = mylabs_home_content();
$hero = $home_content['hero'];
?>
<section id="trang-chu" class="circuit-surface relative overflow-hidden border-b border-slate-800/70">
    <div class="hero-orb hero-orb--one" aria-hidden="true"></div>
    <div class="hero-orb hero-orb--two" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-14 sm:px-6 lg:px-8 lg:pb-20 lg:pt-20">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2 lg:gap-8">
            <div class="relative z-10">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-[#FF5722]/20 bg-[#FF5722]/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-[#FF8A65]">
                    <span class="size-1.5 rounded-full bg-[#FF5722] shadow-[0_0_12px_#FF5722]"></span>
                    <?php echo esc_html($hero['badge']); ?>
                </div>
                <h1 class="max-w-3xl text-5xl font-bold leading-[1.05] tracking-[-0.045em] text-white sm:text-6xl lg:text-7xl">
                    <?php echo esc_html($hero['title']); ?>
                    <span class="mt-2 block bg-gradient-to-r from-[#FF8A3D] to-[#FF5722] bg-clip-text text-transparent">
                        <?php echo esc_html($hero['accent']); ?>
                    </span>
                </h1>
                <p class="mt-7 max-w-xl text-base leading-8 text-slate-400 sm:text-lg">
                    <?php echo esc_html($hero['description']); ?>
                </p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-[#FF5722] px-6 py-3 font-semibold text-white shadow-lg shadow-[#FF5722]/20 transition-all hover:-translate-y-0.5 hover:bg-[#E0481D] hover:shadow-[#FF5722]/30 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722] focus-visible:ring-offset-2 focus-visible:ring-offset-[#070C18]" href="<?php echo esc_url(mylabs_content_url((string) $hero['primary_url'])); ?>">
                        <?php echo esc_html($hero['primary_label']); ?>
                        <i data-lucide="arrow-right" class="size-4" aria-hidden="true"></i>
                    </a>
                    <a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg border border-slate-700 bg-slate-900/40 px-6 py-3 font-semibold text-white backdrop-blur-md transition-all hover:-translate-y-0.5 hover:border-[#FF5722]/60 hover:bg-slate-800/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722]" href="<?php echo esc_url(mylabs_content_url((string) $hero['secondary_url'])); ?>">
                        <?php echo esc_html($hero['secondary_label']); ?>
                        <i data-lucide="sparkles" class="size-4 text-[#FF5722]" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="relative mx-auto aspect-square w-full max-w-[590px]" aria-label="Minh họa hệ sinh thái công nghệ MyLabs">
                <div class="absolute inset-[10%] rounded-full border border-slate-800/80"></div>
                <div class="absolute inset-[20%] rounded-full border border-dashed border-[#FF5722]/20"></div>
                <div class="absolute inset-0 animate-[spin_40s_linear_infinite] rounded-full border border-transparent border-t-[#FF5722]/30 motion-reduce:animate-none"></div>

                <div class="absolute left-[8%] top-[19%] w-40 rounded-xl border border-slate-700/80 bg-[#0F172A]/85 p-4 shadow-2xl backdrop-blur-md sm:w-48">
                    <div class="flex items-center justify-between text-[10px] uppercase tracking-wider text-slate-500">
                        <?php echo esc_html($hero['code_label']); ?>
                        <i data-lucide="code-2" class="size-4 text-[#FF5722]" aria-hidden="true"></i>
                    </div>
                    <div class="mt-4 space-y-2 font-mono text-[10px]">
                        <div class="h-1.5 w-3/4 rounded bg-[#FF5722]/80"></div>
                        <div class="h-1.5 w-full rounded bg-slate-700"></div>
                        <div class="h-1.5 w-1/2 rounded bg-slate-700"></div>
                        <div class="h-1.5 w-4/5 rounded bg-[#FF5722]/40"></div>
                    </div>
                </div>

                <div class="absolute right-[2%] top-[13%] w-44 rounded-xl border border-slate-700/80 bg-[#0F172A]/85 p-4 shadow-2xl backdrop-blur-md sm:w-52">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] uppercase tracking-wider text-slate-500"><?php echo esc_html($hero['metric_label']); ?></span>
                        <span class="text-xs font-semibold text-emerald-400"><?php echo esc_html($hero['metric_value']); ?></span>
                    </div>
                    <div class="mt-5 flex h-16 items-end gap-2">
                        <span class="h-[35%] flex-1 rounded-t bg-slate-700"></span>
                        <span class="h-[52%] flex-1 rounded-t bg-slate-600"></span>
                        <span class="h-[66%] flex-1 rounded-t bg-[#FF5722]/50"></span>
                        <span class="h-[82%] flex-1 rounded-t bg-[#FF5722]/70"></span>
                        <span class="h-full flex-1 rounded-t bg-[#FF5722] shadow-[0_0_18px_rgba(255,87,34,.45)]"></span>
                    </div>
                </div>

                <div class="absolute bottom-[11%] right-[3%] w-40 rounded-xl border border-slate-700/80 bg-[#0F172A]/85 p-4 shadow-2xl backdrop-blur-md sm:w-48">
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-lg bg-emerald-400/10 text-emerald-400">
                            <i data-lucide="shield-check" class="size-5" aria-hidden="true"></i>
                        </span>
                        <span>
                            <span class="block text-xs text-slate-500"><?php echo esc_html($hero['status_label']); ?></span>
                            <span class="block text-sm font-semibold text-white"><?php echo esc_html($hero['status_value']); ?></span>
                        </span>
                    </div>
                </div>

                <div class="absolute left-1/2 top-1/2 grid size-56 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-[2.5rem] border border-[#FF5722]/30 bg-[#0B1120]/90 shadow-[0_0_80px_rgba(255,87,34,.16)] backdrop-blur-xl sm:size-64">
                    <div class="absolute -bottom-7 h-10 w-40 rounded-[50%] bg-[#FF5722]/15 blur-xl"></div>
                    <div class="hero-flame" aria-hidden="true">
                        <span class="hero-flame__pixel hero-flame__pixel--1"></span>
                        <span class="hero-flame__pixel hero-flame__pixel--2"></span>
                        <span class="hero-flame__pixel hero-flame__pixel--3"></span>
                        <span class="hero-flame__pixel hero-flame__pixel--4"></span>
                        <span class="hero-flame__pixel hero-flame__pixel--5"></span>
                        <span class="hero-flame__pixel hero-flame__pixel--6"></span>
                        <span class="hero-flame__circuit"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-12 grid grid-cols-1 overflow-hidden rounded-2xl border border-slate-800 bg-[#0B1120]/60 backdrop-blur-md sm:grid-cols-3 lg:mt-4">
            <?php foreach ($hero['values'] as $value) : ?>
                <article class="group flex gap-4 border-b border-slate-800 p-5 last:border-b-0 sm:border-b-0 sm:border-r sm:last:border-r-0 lg:p-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-[#FF5722]/30 bg-[#FF5722]/10 text-[#FF5722] transition group-hover:bg-[#FF5722] group-hover:text-white">
                        <i data-lucide="<?php echo esc_attr($value['icon']); ?>" class="size-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 class="font-semibold text-white"><?php echo esc_html($value['title']); ?></h2>
                        <p class="mt-1 text-sm leading-6 text-slate-400"><?php echo esc_html($value['text']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
