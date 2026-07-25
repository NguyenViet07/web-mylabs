<?php
/**
 * Server control-panel inspired hosting layout.
 *
 * @package MyLabs
 */

$hosting_price = (string) ($page['price'] ?? '2.200.000đ');
$hosting_period = (string) ($page['billing_period'] ?? 'năm');
?>
<section class="relative overflow-hidden border-b border-cyan-400/15 bg-[#050914]">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_24%,rgba(0,242,254,.12),transparent_32%),radial-gradient(circle_at_18%_65%,rgba(255,87,34,.12),transparent_35%)]" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-[linear-gradient(rgba(56,189,248,.045)_1px,transparent_1px),linear-gradient(90deg,rgba(56,189,248,.045)_1px,transparent_1px)] bg-[size:48px_48px]" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-[.9fr_1.1fr] lg:items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-cyan-400/[.06] px-4 py-2 font-mono text-xs uppercase tracking-[.18em] text-cyan-300">
                    <span class="size-2 rounded-full bg-emerald-400 shadow-[0_0_14px_rgba(52,211,153,.9)]" aria-hidden="true"></span>
                    MyLabs infrastructure
                </div>
                <h1 class="mt-6 text-5xl font-bold leading-[1.03] tracking-[-0.05em] text-white sm:text-6xl">
                    <?php echo esc_html($page['title']); ?>
                    <span class="block bg-gradient-to-r from-[#FF7043] to-cyan-300 bg-clip-text text-transparent"><?php echo esc_html($page['accent']); ?></span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p>

                <div class="mt-8 flex flex-wrap items-end gap-x-3 gap-y-2">
                    <strong class="text-4xl font-bold tracking-[-0.04em] text-white sm:text-5xl"><?php echo esc_html($hosting_price); ?></strong>
                    <span class="pb-1 text-sm font-medium uppercase tracking-[.14em] text-slate-500">/ <?php echo esc_html($hosting_period); ?></span>
                </div>
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-[#FF5722] px-6 py-3 font-semibold text-white !no-underline shadow-xl shadow-[#FF5722]/20 transition hover:-translate-y-1 hover:bg-[#E0481D]" href="<?php echo esc_url(mylabs_contact_url()); ?>">
                        Đăng ký hosting
                        <i data-lucide="arrow-right" class="size-4" aria-hidden="true"></i>
                    </a>
                    <a class="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-700 bg-slate-900/55 px-6 py-3 font-semibold text-slate-200 !no-underline transition hover:border-cyan-400/40 hover:text-white" href="#bang-gia">
                        Xem cấu hình gói
                    </a>
                </div>
            </div>

            <div class="relative rounded-[2rem] border border-cyan-400/20 bg-[#08111F]/90 p-4 shadow-[0_35px_100px_rgba(0,0,0,.5),0_0_60px_rgba(0,242,254,.06)] sm:p-6">
                <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                    <div class="flex items-center gap-2">
                        <span class="size-2.5 rounded-full bg-[#FF5722]"></span>
                        <span class="size-2.5 rounded-full bg-amber-400"></span>
                        <span class="size-2.5 rounded-full bg-emerald-400"></span>
                    </div>
                    <span class="font-mono text-[10px] uppercase tracking-[.18em] text-cyan-300">Hosting control / online</span>
                </div>

                <div class="mt-5 space-y-3">
                    <?php
                    $server_rows = [
                        ['STORAGE', '3GB SSD', 68],
                        ['BANDWIDTH', 'UNLIMITED', 92],
                        ['SERVICE CYCLE', '12 MONTHS', 82],
                    ];
                    ?>
                    <?php foreach ($server_rows as $index => $row) : ?>
                        <div class="rounded-2xl border border-slate-800 bg-slate-950/65 p-4">
                            <div class="flex items-center gap-4">
                                <div class="grid size-11 shrink-0 place-items-center rounded-xl border border-cyan-400/15 bg-cyan-400/[.07]">
                                    <span class="flex gap-1" aria-hidden="true">
                                        <span class="h-4 w-1 rounded-full bg-cyan-300"></span>
                                        <span class="h-4 w-1 rounded-full bg-cyan-300/60"></span>
                                        <span class="h-4 w-1 rounded-full bg-cyan-300/30"></span>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="font-mono text-[10px] tracking-[.14em] text-slate-500"><?php echo esc_html($row[0]); ?></span>
                                        <strong class="font-mono text-xs text-white"><?php echo esc_html($row[1]); ?></strong>
                                    </div>
                                    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-800">
                                        <span class="block h-full rounded-full bg-gradient-to-r from-cyan-400 to-[#FF5722]" style="width: <?php echo esc_attr((string) $row[2]); ?>%"></span>
                                    </div>
                                </div>
                                <span class="size-2 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,.75)]" aria-label="Sẵn sàng"></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/55 p-4">
                        <span class="font-mono text-[10px] uppercase tracking-[.14em] text-slate-500">Dung lượng</span>
                        <strong class="mt-2 block text-2xl text-white">3GB</strong>
                        <span class="text-xs text-cyan-300">SSD Storage</span>
                    </div>
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/55 p-4">
                        <span class="font-mono text-[10px] uppercase tracking-[.14em] text-slate-500">Băng thông</span>
                        <strong class="mt-2 block text-2xl text-white">∞</strong>
                        <span class="text-xs text-cyan-300">Không giới hạn</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="bang-gia" class="section-shell border-b border-slate-800 bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="section-eyebrow">Bảng giá Server Hosting</p>
            <h2 class="section-title">
                Một gói dịch vụ.
                <span class="mt-1 block text-[#FF7043]">Thông tin rõ ràng.</span>
            </h2>
            <p class="section-description mx-auto">Cấu hình hiện có của MyLabs, thanh toán theo chu kỳ 12 tháng.</p>
        </div>

        <article class="mx-auto mt-12 max-w-3xl overflow-hidden rounded-[2rem] border border-cyan-400/20 bg-slate-900/65 shadow-[0_30px_90px_rgba(0,0,0,.4)]">
            <div class="grid lg:grid-cols-[.8fr_1.2fr]">
                <div class="relative overflow-hidden border-b border-slate-800 bg-[linear-gradient(145deg,rgba(0,242,254,.12),rgba(255,87,34,.08))] p-7 lg:border-b-0 lg:border-r lg:p-9">
                    <span class="inline-flex rounded-full border border-[#FF7043]/30 bg-[#FF5722]/10 px-3 py-1 text-xs font-semibold uppercase tracking-[.14em] text-[#FF8A65]">Gói hiện tại</span>
                    <h3 class="mt-6 text-2xl font-semibold text-white">MyLabs Hosting</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-400">Dành cho nhu cầu lưu trữ và vận hành website.</p>
                    <div class="mt-8">
                        <strong class="block text-4xl font-bold tracking-tight text-white"><?php echo esc_html($hosting_price); ?></strong>
                        <span class="mt-1 block text-sm text-slate-500">mỗi <?php echo esc_html($hosting_period); ?></span>
                    </div>
                    <a class="mt-8 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#FF5722] px-5 py-3 font-semibold text-white !no-underline transition hover:bg-[#E0481D]" href="<?php echo esc_url(mylabs_contact_url()); ?>">
                        Liên hệ đăng ký
                        <i data-lucide="arrow-up-right" class="size-4" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="p-7 lg:p-9">
                    <p class="text-sm font-semibold uppercase tracking-[.14em] text-slate-500">Thông số trong gói</p>
                    <div class="mt-6 space-y-5">
                        <?php foreach ($page['cards'] as $card) : ?>
                            <div class="flex gap-4">
                                <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-cyan-400/15 bg-cyan-400/[.07] text-cyan-300">
                                    <i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-5" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <h4 class="font-semibold text-white"><?php echo esc_html($card[1]); ?></h4>
                                    <p class="mt-1 text-sm leading-6 text-slate-400"><?php echo esc_html($card[2]); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="mt-7 rounded-xl border border-slate-800 bg-slate-950/50 p-4 text-xs leading-5 text-slate-500">
                        Các thông số hoặc yêu cầu kỹ thuật ngoài danh sách trên sẽ được MyLabs xác nhận trực tiếp trước khi đăng ký.
                    </p>
                </div>
            </div>
        </article>
    </div>
</section>

<?php mylabs_layout_related($page); ?>
<?php mylabs_layout_cta($page); ?>
