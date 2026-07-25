<?php
/**
 * Contact and project enquiry layout.
 *
 * @package MyLabs
 */

$contact_email = mylabs_contact_email();
$social_links = function_exists('mylabs_social_links') ? mylabs_social_links() : [];
$facebook_url = 'https://web.facebook.com/mylabs.vn';

foreach ($social_links as $social_link) {
    if ('facebook' === ($social_link['icon'] ?? '')) {
        $facebook_url = (string) ($social_link['url'] ?? $facebook_url);
        break;
    }
}

$form_content = function_exists('mylabs_contact_form_content')
    ? mylabs_contact_form_content()
    : mylabs_site_defaults()['contact_form'];
$form_action = mylabs_contact_form_action();
$is_wordpress_form = function_exists('wp_nonce_field') && function_exists('admin_url');
$contact_status = isset($_GET['contact_status'])
    ? strtolower(trim((string) $_GET['contact_status']))
    : '';

if (! in_array($contact_status, ['success', 'invalid', 'error'], true)) {
    $contact_status = '';
}
?>
<section class="relative overflow-hidden border-b border-slate-800 bg-[#070C18]">
    <div class="absolute inset-0 circuit-surface opacity-55" aria-hidden="true"></div>
    <div class="absolute -left-24 top-1/3 size-80 rounded-full bg-[#FF5722]/10 blur-3xl" aria-hidden="true"></div>
    <div class="absolute -right-20 top-16 size-96 rounded-full bg-cyan-400/[.07] blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <?php mylabs_layout_breadcrumb($page); ?>

        <div class="mt-12 grid gap-12 lg:grid-cols-[.82fr_1.18fr] lg:items-start">
            <div class="lg:sticky lg:top-28">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#FF5722]/25 bg-[#FF5722]/10 px-4 py-2 font-mono text-xs uppercase tracking-[.16em] text-[#FF8A65]">
                    <span class="size-2 rounded-full bg-[#FF5722] shadow-[0_0_14px_rgba(255,87,34,.8)]" aria-hidden="true"></span>
                    <?php echo esc_html($page['eyebrow']); ?>
                </span>
                <h1 class="mt-6 text-5xl font-bold leading-[1.02] tracking-[-0.055em] text-white sm:text-6xl">
                    <?php echo esc_html($page['title']); ?>
                    <span class="block text-[#FF5722]"><?php echo esc_html($page['accent']); ?></span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-400"><?php echo esc_html($page['description']); ?></p>

                <div class="mt-9 grid gap-3 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                    <a class="group rounded-2xl border border-slate-800 bg-slate-900/55 p-5 !no-underline transition hover:-translate-y-1 hover:border-[#FF5722]/45" href="mailto:<?php echo esc_attr($contact_email); ?>">
                        <span class="grid size-11 place-items-center rounded-xl bg-[#FF5722]/10 text-[#FF7043]">
                            <i data-lucide="mail" class="size-5" aria-hidden="true"></i>
                        </span>
                        <span class="mt-4 block text-xs uppercase tracking-[.15em] text-slate-500">Email</span>
                        <strong class="mt-1 block text-sm text-white"><?php echo esc_html($contact_email); ?></strong>
                    </a>
                    <a class="group rounded-2xl border border-slate-800 bg-slate-900/55 p-5 !no-underline transition hover:-translate-y-1 hover:border-[#FF5722]/45" href="<?php echo esc_url($facebook_url); ?>" target="_blank" rel="noreferrer">
                        <span class="grid size-11 place-items-center rounded-xl bg-[#FF5722]/10 text-[#FF7043]">
                            <i data-lucide="message-circle" class="size-5" aria-hidden="true"></i>
                        </span>
                        <span class="mt-4 block text-xs uppercase tracking-[.15em] text-slate-500">Facebook</span>
                        <strong class="mt-1 block text-sm text-white"><?php echo esc_html($form_content['facebook_name']); ?></strong>
                    </a>
                </div>

                <div class="mt-8 flex items-start gap-3 rounded-2xl border border-emerald-400/15 bg-emerald-400/[.05] p-4 text-sm leading-6 text-emerald-50/65">
                    <i data-lucide="shield-check" class="mt-0.5 size-5 shrink-0 text-emerald-400" aria-hidden="true"></i>
                    <p><?php echo esc_html($form_content['privacy_text']); ?></p>
                </div>
            </div>

            <div class="rounded-[2rem] border border-slate-800 bg-[#0B1120]/90 p-5 shadow-[0_30px_100px_rgba(0,0,0,.45)] backdrop-blur-xl sm:p-8 lg:p-10">
                <div class="flex flex-col gap-3 border-b border-slate-800 pb-7 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="section-eyebrow"><?php echo esc_html($form_content['eyebrow']); ?></p>
                        <h2 class="mt-3 text-3xl font-bold tracking-[-0.04em] text-white"><?php echo esc_html($form_content['title']); ?></h2>
                    </div>
                    <span class="font-mono text-xs text-slate-600">PROJECT_BRIEF_01</span>
                </div>

                <?php if ('success' === $contact_status) : ?>
                    <div class="mt-6 rounded-xl border border-emerald-400/25 bg-emerald-400/10 p-4 text-sm leading-6 text-emerald-200" role="status">
                        <?php echo esc_html($form_content['success']); ?>
                    </div>
                <?php elseif ('invalid' === $contact_status) : ?>
                    <div class="mt-6 rounded-xl border border-amber-400/25 bg-amber-400/10 p-4 text-sm leading-6 text-amber-200" role="alert">
                        <?php echo esc_html($form_content['invalid']); ?>
                    </div>
                <?php elseif ('error' === $contact_status) : ?>
                    <div class="mt-6 rounded-xl border border-red-400/25 bg-red-400/10 p-4 text-sm leading-6 text-red-200" role="alert">
                        <?php echo esc_html($form_content['error']); ?> <?php echo esc_html($contact_email); ?>.
                    </div>
                <?php endif; ?>

                <form class="mt-7 space-y-5" action="<?php echo esc_url($form_action); ?>" method="post"<?php echo $is_wordpress_form ? '' : ' enctype="text/plain"'; ?>>
                    <?php if ($is_wordpress_form) : ?>
                        <input type="hidden" name="action" value="mylabs_contact">
                        <?php wp_nonce_field('mylabs_contact_form', 'mylabs_contact_nonce'); ?>
                    <?php endif; ?>

                    <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                        <label for="contact-website">Website</label>
                        <input id="contact-website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-2 block text-sm font-medium text-slate-300"><?php echo esc_html($form_content['name_label']); ?> <span class="text-[#FF7043]">*</span></span>
                            <input class="min-h-12 w-full rounded-xl border border-slate-700 bg-slate-950/65 px-4 text-white outline-none transition placeholder:text-slate-600 focus:border-[#FF5722] focus:ring-2 focus:ring-[#FF5722]/15" name="contact_name" type="text" autocomplete="name" placeholder="<?php echo esc_attr($form_content['name_placeholder']); ?>" required>
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-sm font-medium text-slate-300"><?php echo esc_html($form_content['email_label']); ?> <span class="text-[#FF7043]">*</span></span>
                            <input class="min-h-12 w-full rounded-xl border border-slate-700 bg-slate-950/65 px-4 text-white outline-none transition placeholder:text-slate-600 focus:border-[#FF5722] focus:ring-2 focus:ring-[#FF5722]/15" name="contact_email" type="email" autocomplete="email" placeholder="<?php echo esc_attr($form_content['email_placeholder']); ?>" required>
                        </label>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-2 block text-sm font-medium text-slate-300"><?php echo esc_html($form_content['phone_label']); ?></span>
                            <input class="min-h-12 w-full rounded-xl border border-slate-700 bg-slate-950/65 px-4 text-white outline-none transition placeholder:text-slate-600 focus:border-[#FF5722] focus:ring-2 focus:ring-[#FF5722]/15" name="contact_phone" type="tel" autocomplete="tel" placeholder="<?php echo esc_attr($form_content['phone_placeholder']); ?>">
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-sm font-medium text-slate-300"><?php echo esc_html($form_content['service_label']); ?></span>
                            <select class="min-h-12 w-full rounded-xl border border-slate-700 bg-slate-950/65 px-4 text-white outline-none transition focus:border-[#FF5722] focus:ring-2 focus:ring-[#FF5722]/15" name="contact_service">
                                <?php foreach ($form_content['services'] as $service_option) : ?>
                                    <option><?php echo esc_html($service_option['label']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>

                    <label class="block">
                        <span class="mb-2 block text-sm font-medium text-slate-300"><?php echo esc_html($form_content['message_label']); ?> <span class="text-[#FF7043]">*</span></span>
                        <textarea class="min-h-40 w-full resize-y rounded-xl border border-slate-700 bg-slate-950/65 px-4 py-3 text-white outline-none transition placeholder:text-slate-600 focus:border-[#FF5722] focus:ring-2 focus:ring-[#FF5722]/15" name="contact_message" placeholder="<?php echo esc_attr($form_content['message_placeholder']); ?>" required></textarea>
                    </label>

                    <button class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#FF5722] px-6 py-3.5 font-semibold text-white shadow-xl shadow-[#FF5722]/20 transition hover:-translate-y-0.5 hover:bg-[#E0481D] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FF7043]" type="submit">
                        <?php echo esc_html($form_content['submit_label']); ?>
                        <i data-lucide="arrow-right" class="size-4" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section-shell border-b border-slate-800 bg-[#080E1B]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-3">
            <?php foreach ($page['cards'] as $index => $card) : ?>
                <article class="rounded-2xl border border-slate-800 bg-slate-900/45 p-6">
                    <div class="flex items-center justify-between">
                        <span class="grid size-11 place-items-center rounded-xl bg-[#FF5722]/10 text-[#FF7043]">
                            <i data-lucide="<?php echo esc_attr($card[0]); ?>" class="size-5" aria-hidden="true"></i>
                        </span>
                        <span class="font-mono text-xs text-slate-600">0<?php echo esc_html((string) ($index + 1)); ?></span>
                    </div>
                    <h2 class="mt-5 text-xl font-semibold text-white"><?php echo esc_html($card[1]); ?></h2>
                    <p class="mt-3 text-sm leading-7 text-slate-400"><?php echo esc_html($card[2]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
