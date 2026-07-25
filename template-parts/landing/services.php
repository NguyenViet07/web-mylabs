<?php
/**
 * Core technology services.
 *
 * @package MyLabs
 */

$home_content = mylabs_home_content();
$section = $home_content['services'];

$services = [
    [
        'slug'  => 'dich-vu-so',
        'icon'  => 'code-2',
        'title' => 'Phát triển phần mềm',
        'text'  => 'Xây dựng ứng dụng web, mobile và hệ thống doanh nghiệp với hiệu suất cao, bảo mật và dễ mở rộng.',
        'url'   => mylabs_url('dich-vu/dich-vu-so'),
    ],
    [
        'slug'  => 'ai-du-lieu',
        'icon'  => 'brain-circuit',
        'title' => 'Giải pháp AI & dữ liệu',
        'text'  => 'Khai thác sức mạnh dữ liệu và AI để tối ưu vận hành, dự báo và đưa ra quyết định thông minh.',
        'url'   => mylabs_url('dich-vu/ai-du-lieu'),
    ],
    [
        'slug'  => 'server-hosting',
        'icon'  => 'cloud-cog',
        'title' => 'Server Hosting',
        'text'  => 'Gói hosting 3GB SSD, băng thông không giới hạn với chi phí 2.200.000đ mỗi năm.',
        'url'   => mylabs_url('dich-vu/server-hosting'),
    ],
];

if (function_exists('mylabs_overlay_service_card')) {
    $services = array_map(
        static fn(array $service): array => mylabs_overlay_service_card($service['slug'], $service),
        $services
    );
}
?>
<section id="dich-vu" class="section-shell circuit-surface border-b border-slate-800/70">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="section-eyebrow"><?php echo esc_html($section['eyebrow']); ?></p>
            <h2 class="section-title">
                <?php echo esc_html($section['title']); ?>
                <span class="mt-1 block text-[#FF5722]"><?php echo esc_html($section['accent']); ?></span>
            </h2>
            <p class="section-description mx-auto">
                <?php echo esc_html($section['description']); ?>
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
            <?php foreach ($services as $service) : ?>
                <article class="group rounded-xl border border-slate-800 bg-slate-900/50 p-6 transition-all duration-300 hover:-translate-y-1.5 hover:border-[#FF5722]/50 hover:shadow-[0_22px_60px_rgba(0,0,0,.35)] lg:p-8">
                    <div class="grid size-14 place-items-center rounded-2xl border border-[#FF5722]/30 bg-[#FF5722]/10 text-[#FF5722] shadow-[0_0_25px_rgba(255,87,34,.08)] transition group-hover:bg-[#FF5722] group-hover:text-white">
                        <i data-lucide="<?php echo esc_attr($service['icon']); ?>" class="size-7" aria-hidden="true"></i>
                    </div>
                    <h3 class="mt-7 text-xl font-semibold text-white"><?php echo esc_html($service['title']); ?></h3>
                    <p class="mt-4 text-sm leading-7 text-slate-400"><?php echo esc_html($service['text']); ?></p>
                    <a class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-[#FF7043] !no-underline transition group-hover:gap-3 group-hover:text-[#FF8A65]" href="<?php echo esc_url($service['url']); ?>">
                        <?php echo esc_html($section['card_cta']); ?>
                        <i data-lucide="arrow-right" class="size-4" aria-hidden="true"></i>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
