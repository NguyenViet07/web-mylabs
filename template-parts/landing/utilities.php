<?php
/**
 * Browser-based utility tools.
 *
 * @package MyLabs
 */

$home_content = mylabs_home_content();
$utilities = $home_content['utilities'];
$password_tool = mylabs_home_utility('password');
$slug_tool = mylabs_home_utility('slug');
$json_tool = mylabs_home_utility('json');
$counter_tool = mylabs_home_utility('counter');
?>
<section id="tien-ich" class="section-shell circuit-surface border-b border-slate-800/70">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <p class="section-eyebrow"><?php echo esc_html($utilities['eyebrow']); ?></p>
            <h2 class="section-title">
                <?php echo esc_html($utilities['title']); ?>
                <span class="mt-1 block text-[#FF5722]"><?php echo esc_html($utilities['accent']); ?></span>
            </h2>
            <p class="section-description mx-auto"><?php echo esc_html($utilities['description']); ?></p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2">
            <article class="utility-card" data-utility="password">
                <div class="utility-card__header">
                    <span class="utility-card__icon"><i data-lucide="<?php echo esc_attr($password_tool['icon']); ?>" class="size-5" aria-hidden="true"></i></span>
                    <div>
                        <h3 class="text-lg font-semibold text-white"><?php echo esc_html($password_tool['title']); ?></h3>
                        <p class="mt-1 text-sm leading-6 text-slate-400"><?php echo esc_html($password_tool['description']); ?></p>
                    </div>
                </div>

                <fieldset class="mt-6">
                    <legend class="text-xs font-semibold uppercase tracking-wider text-slate-500"><?php echo esc_html($password_tool['primary_label']); ?></legend>
                    <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <?php
                        $password_options = [
                            ['label' => 'A-Z', 'value' => 'uppercase'],
                            ['label' => 'a-z', 'value' => 'lowercase'],
                            ['label' => '0-9', 'value' => 'numbers'],
                            ['label' => '!@#', 'value' => 'symbols'],
                        ];
                        ?>
                        <?php foreach ($password_options as $option) : ?>
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-800 bg-slate-950/50 px-3 py-2.5 text-sm text-slate-300 hover:border-[#FF5722]/40">
                                <input class="size-4 accent-[#FF5722]" type="checkbox" value="<?php echo esc_attr($option['value']); ?>" data-password-option checked>
                                <?php echo esc_html($option['label']); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div class="mt-5 flex items-center gap-4">
                    <label class="text-sm text-slate-300" for="password-length"><?php echo esc_html($password_tool['secondary_label']); ?></label>
                    <input id="password-length" class="field-control w-24" type="number" value="16" min="8" max="64" inputmode="numeric">
                    <input id="password-length-range" class="min-w-0 grow accent-[#FF5722]" type="range" value="16" min="8" max="64" aria-label="Chọn độ dài mật khẩu">
                </div>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                    <output id="password-output" class="field-control min-h-12 grow overflow-x-auto font-mono text-sm text-[#FF8A65]" aria-live="polite"></output>
                    <button id="password-generate" class="button-primary shrink-0" type="button">
                        <i data-lucide="refresh-cw" class="size-4" aria-hidden="true"></i>
                        <?php echo esc_html($password_tool['primary_button']); ?>
                    </button>
                </div>
                <p id="password-status" class="mt-3 min-h-5 text-xs text-slate-500" aria-live="polite"></p>
            </article>

            <article class="utility-card" data-utility="slug">
                <div class="utility-card__header">
                    <span class="utility-card__icon"><i data-lucide="<?php echo esc_attr($slug_tool['icon']); ?>" class="size-5" aria-hidden="true"></i></span>
                    <div>
                        <h3 class="text-lg font-semibold text-white"><?php echo esc_html($slug_tool['title']); ?></h3>
                        <p class="mt-1 text-sm leading-6 text-slate-400"><?php echo esc_html($slug_tool['description']); ?></p>
                    </div>
                </div>
                <div class="mt-6 space-y-4">
                    <div>
                        <label class="field-label" for="slug-input"><?php echo esc_html($slug_tool['primary_label']); ?></label>
                        <input id="slug-input" class="field-control mt-2 w-full" type="text" placeholder="<?php echo esc_attr($slug_tool['placeholder']); ?>" autocomplete="off">
                    </div>
                    <div>
                        <label class="field-label" for="slug-output"><?php echo esc_html($slug_tool['secondary_label']); ?></label>
                        <div class="relative mt-2">
                            <input id="slug-output" class="field-control w-full pr-12 font-mono text-sm text-[#FF8A65]" type="text" value="slug-se-hien-thi-o-day" readonly>
                            <button id="slug-copy" class="absolute right-2 top-1/2 grid size-9 -translate-y-1/2 place-items-center rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white" type="button" aria-label="Sao chép slug">
                                <i data-lucide="copy" class="size-4" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <p id="slug-status" class="mt-3 min-h-5 text-xs text-slate-500" aria-live="polite"></p>
            </article>

            <article class="utility-card" data-utility="json">
                <div class="utility-card__header">
                    <span class="utility-card__icon"><i data-lucide="<?php echo esc_attr($json_tool['icon']); ?>" class="size-5" aria-hidden="true"></i></span>
                    <div>
                        <h3 class="text-lg font-semibold text-white"><?php echo esc_html($json_tool['title']); ?></h3>
                        <p class="mt-1 text-sm leading-6 text-slate-400"><?php echo esc_html($json_tool['description']); ?></p>
                    </div>
                </div>
                <div class="mt-6 grid gap-4 xl:grid-cols-2">
                    <div>
                        <label class="field-label" for="json-input"><?php echo esc_html($json_tool['primary_label']); ?></label>
                        <textarea id="json-input" class="field-control mt-2 min-h-44 w-full resize-y font-mono text-xs leading-6" spellcheck="false" placeholder="<?php echo esc_attr($json_tool['placeholder']); ?>"></textarea>
                    </div>
                    <div>
                        <label class="field-label" for="json-output"><?php echo esc_html($json_tool['secondary_label']); ?></label>
                        <textarea id="json-output" class="field-control mt-2 min-h-44 w-full resize-y font-mono text-xs leading-6 text-emerald-300" readonly spellcheck="false"></textarea>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <button id="json-format" class="button-primary" type="button">
                        <i data-lucide="wand-sparkles" class="size-4" aria-hidden="true"></i>
                        <?php echo esc_html($json_tool['primary_button']); ?>
                    </button>
                    <button id="json-copy" class="button-secondary" type="button">
                        <i data-lucide="copy" class="size-4" aria-hidden="true"></i>
                        <?php echo esc_html($json_tool['secondary_button']); ?>
                    </button>
                    <p id="json-status" class="min-h-5 text-xs text-slate-500" aria-live="polite"></p>
                </div>
            </article>

            <article class="utility-card" data-utility="counter">
                <div class="utility-card__header">
                    <span class="utility-card__icon"><i data-lucide="<?php echo esc_attr($counter_tool['icon']); ?>" class="size-5" aria-hidden="true"></i></span>
                    <div>
                        <h3 class="text-lg font-semibold text-white"><?php echo esc_html($counter_tool['title']); ?></h3>
                        <p class="mt-1 text-sm leading-6 text-slate-400"><?php echo esc_html($counter_tool['description']); ?></p>
                    </div>
                </div>
                <label class="field-label mt-6 block" for="counter-input"><?php echo esc_html($counter_tool['primary_label']); ?></label>
                <textarea id="counter-input" class="field-control mt-2 min-h-40 w-full resize-y leading-7" placeholder="<?php echo esc_attr($counter_tool['placeholder']); ?>"></textarea>
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4" aria-live="polite">
                    <div class="stat-box"><strong id="count-characters">0</strong><span><?php echo esc_html($utilities['stat_characters']); ?></span></div>
                    <div class="stat-box"><strong id="count-no-spaces">0</strong><span><?php echo esc_html($utilities['stat_no_spaces']); ?></span></div>
                    <div class="stat-box"><strong id="count-words">0</strong><span><?php echo esc_html($utilities['stat_words']); ?></span></div>
                    <div class="stat-box"><strong id="count-lines">0</strong><span><?php echo esc_html($utilities['stat_lines']); ?></span></div>
                </div>
            </article>
        </div>
    </div>
</section>
