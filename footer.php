<?php
/**
 * MyLabs footer.
 *
 * @package MyLabs
 */

$mylabs_contact_email = mylabs_contact_email();
$mylabs_site_defaults = function_exists('mylabs_site_defaults') ? mylabs_site_defaults() : [];
$mylabs_footer_slogan = function_exists('mylabs_site_option')
    ? (string) mylabs_site_option('mylabs_footer_slogan', $mylabs_site_defaults['footer_slogan'] ?? '')
    : "Công nghệ có mục đích.\nGiá trị có chiều sâu.";
$mylabs_social_links = function_exists('mylabs_social_links') ? mylabs_social_links() : [];
$mylabs_footer_columns = function_exists('mylabs_footer_columns') ? mylabs_footer_columns() : [];
$mylabs_copyright = function_exists('mylabs_site_option')
    ? (string) mylabs_site_option('mylabs_footer_copyright', $mylabs_site_defaults['copyright'] ?? '© {year} MyLabs. All rights reserved.')
    : '© {year} MyLabs. All rights reserved.';
$mylabs_copyright = str_replace('{year}', date_i18n('Y'), $mylabs_copyright);
$mylabs_privacy_label = function_exists('mylabs_site_option')
    ? (string) mylabs_site_option('mylabs_footer_privacy_label', $mylabs_site_defaults['privacy_label'] ?? 'Chính sách bảo mật')
    : 'Chính sách bảo mật';
$mylabs_privacy_url = function_exists('mylabs_site_option')
    ? mylabs_content_url((string) mylabs_site_option('mylabs_footer_privacy_url', $mylabs_site_defaults['privacy_url'] ?? 'chinh-sach-bao-mat'))
    : mylabs_url('chinh-sach-bao-mat');
$mylabs_terms_label = function_exists('mylabs_site_option')
    ? (string) mylabs_site_option('mylabs_footer_terms_label', $mylabs_site_defaults['terms_label'] ?? 'Điều khoản sử dụng')
    : 'Điều khoản sử dụng';
$mylabs_terms_url = function_exists('mylabs_site_option')
    ? mylabs_content_url((string) mylabs_site_option('mylabs_footer_terms_url', $mylabs_site_defaults['terms_url'] ?? 'dieu-khoan'))
    : mylabs_url('dieu-khoan');
?>
    </main>

    <footer class="border-t border-slate-800 bg-[#070C18]" role="contentinfo">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-5">
                <div class="sm:col-span-2 lg:col-span-1">
                    <?php mylabs_brand(false); ?>
                    <p class="mt-4 max-w-xs text-sm leading-6 text-slate-400"><?php echo nl2br(esc_html($mylabs_footer_slogan)); ?></p>
                    <div class="mt-6 flex gap-3">
                        <?php foreach ($mylabs_social_links as $social) : ?>
                            <a class="grid size-10 place-items-center rounded-full border border-slate-800 text-slate-400 transition hover:-translate-y-0.5 hover:border-[#FF5722]/60 hover:text-[#FF5722]" href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noreferrer" aria-label="<?php echo esc_attr($social['label']); ?>">
                                <?php if ('linkedin' === $social['icon']) : ?>
                                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M5.2 7.4A2.2 2.2 0 1 0 5.2 3a2.2 2.2 0 0 0 0 4.4ZM3.3 21h3.8V9H3.3v12Zm6.2 0h3.8v-6.7c0-1.8.3-3.5 2.5-3.5 2.1 0 2.2 2 2.2 3.6V21h3.8v-7.4c0-3.6-.8-6.4-5-6.4-2 0-3.4 1.1-4 2.1h-.1V9H9.5v12Z"/>
                                    </svg>
                                <?php elseif ('facebook' === $social['icon']) : ?>
                                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M14 21v-8h2.7l.4-3H14V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3V10H7.8v3h2.8v8H14Z"/>
                                    </svg>
                                <?php elseif ('zalo' === $social['icon']) : ?>
                                    <span class="text-[9px] font-bold leading-none" aria-hidden="true">Zalo</span>
                                <?php else : ?>
                                    <i data-lucide="<?php echo esc_attr($social['icon']); ?>" class="size-4" aria-hidden="true"></i>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php foreach ($mylabs_footer_columns as $column_index => $column) : ?>
                    <div>
                        <h2 class="text-sm font-semibold text-white"><?php echo esc_html($column['title']); ?></h2>
                        <ul class="mt-5 space-y-3 text-sm text-slate-400">
                            <?php foreach ($column['links'] as $link) : ?>
                                <li>
                                    <a class="footer-link" href="<?php echo esc_url(mylabs_content_url((string) ($link['url'] ?? ''))); ?>">
                                        <?php echo esc_html((string) ($link['label'] ?? '')); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <?php if (3 === $column_index) : ?>
                                <li>
                                    <a class="inline-flex items-center gap-2 text-slate-300 !no-underline transition hover:text-[#FF5722]" href="mailto:<?php echo esc_attr($mylabs_contact_email); ?>">
                                        <i data-lucide="mail" class="size-4 text-[#FF5722]" aria-hidden="true"></i>
                                        <?php echo esc_html($mylabs_contact_email); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-12 flex flex-col gap-3 border-t border-slate-800 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <p><?php echo esc_html($mylabs_copyright); ?></p>
                <div class="flex gap-5">
                    <a class="hover:text-slate-300" href="<?php echo esc_url($mylabs_privacy_url); ?>"><?php echo esc_html($mylabs_privacy_label); ?></a>
                    <a class="hover:text-slate-300" href="<?php echo esc_url($mylabs_terms_url); ?>"><?php echo esc_html($mylabs_terms_label); ?></a>
                </div>
            </div>
        </div>
    </footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
