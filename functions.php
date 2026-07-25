<?php
/**
 * MyLabs theme bootstrap.
 *
 * @package MyLabs
 */

require_once __DIR__ . '/inc/environment.php';
mylabs_load_environment(__DIR__ . '/.env');

$mylabs_autoloader = __DIR__ . '/vendor/autoload_packages.php';

if (is_file($mylabs_autoloader)) {
    require_once $mylabs_autoloader;
}

require_once __DIR__ . '/inc/admin-content.php';
require_once __DIR__ . '/inc/site-content.php';
require_once __DIR__ . '/inc/contact-form.php';

/**
 * Register the TailPress framework when Composer dependencies are installed.
 */
if (class_exists(TailPress\Framework\Theme::class)) {
    function mylabs_tailpress(): TailPress\Framework\Theme
    {
        return TailPress\Framework\Theme::instance()
            ->assets(fn($manager) => $manager
                ->withCompiler(new TailPress\Framework\Assets\ViteCompiler, fn($compiler) => $compiler
                    ->registerAsset('resources/css/app.css')
                    ->registerAsset('resources/js/app.js')
                    ->editorStyleFile('resources/css/editor-style.css')
                )
                ->enqueueAssets()
            )
            ->features(fn($manager) => $manager
                ->add(TailPress\Framework\Features\MenuOptions::class)
            )
            ->menus(fn($manager) => $manager
                ->add('primary', __('Điều hướng chính', 'mylabs'))
                ->add('footer', __('Điều hướng chân trang', 'mylabs'))
            )
            ->themeSupport(fn($manager) => $manager->add([
                'title-tag',
                'custom-logo' => [
                    'height'      => 64,
                    'width'       => 240,
                    'flex-height' => true,
                    'flex-width'  => true,
                ],
                'post-thumbnails',
                'align-wide',
                'wp-block-styles',
                'responsive-embeds',
                'html5' => [
                    'search-form',
                    'comment-form',
                    'comment-list',
                    'gallery',
                    'caption',
                    'style',
                    'script',
                ],
            ]))
            ->withTextdomain('mylabs');
    }

    mylabs_tailpress();
} else {
    /**
     * Graceful fallback: the theme can still be previewed with compiled assets
     * before Composer dependencies are installed.
     */
    add_action('after_setup_theme', function (): void {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('custom-logo', [
            'height'      => 64,
            'width'       => 240,
            'flex-height' => true,
            'flex-width'  => true,
        ]);
        add_theme_support('responsive-embeds');
        register_nav_menus([
            'primary' => __('Điều hướng chính', 'mylabs'),
            'footer'  => __('Điều hướng chân trang', 'mylabs'),
        ]);
    });

    add_action('wp_enqueue_scripts', 'mylabs_enqueue_compiled_assets');
}

/**
 * Enqueue Vite build files without the framework as a safe local fallback.
 */
function mylabs_enqueue_compiled_assets(): void
{
    $manifest_path = get_template_directory() . '/dist/.vite/manifest.json';

    if (! is_file($manifest_path)) {
        return;
    }

    $manifest = json_decode((string) file_get_contents($manifest_path), true);

    if (! is_array($manifest)) {
        return;
    }

    $theme_uri = get_template_directory_uri() . '/dist/';
    $version   = wp_get_theme()->get('Version');

    if (! empty($manifest['resources/css/app.css']['file'])) {
        wp_enqueue_style(
            'mylabs-app',
            $theme_uri . $manifest['resources/css/app.css']['file'],
            [],
            $version
        );
    }

    if (! empty($manifest['resources/js/app.js']['file'])) {
        wp_enqueue_script(
            'mylabs-app',
            $theme_uri . $manifest['resources/js/app.js']['file'],
            [],
            $version,
            true
        );
        wp_script_add_data('mylabs-app', 'type', 'module');
    }
}

/**
 * Print the MyLabs wordmark. The footer intentionally omits the repeated icon.
 */
function mylabs_brand(bool $show_mark = true): void
{
    $site_defaults = function_exists('mylabs_site_defaults') ? mylabs_site_defaults() : [];
    $brand_primary = function_exists('mylabs_site_option')
        ? (string) mylabs_site_option('mylabs_brand_primary', $site_defaults['brand_primary'] ?? 'My')
        : 'My';
    $brand_accent = function_exists('mylabs_site_option')
        ? (string) mylabs_site_option('mylabs_brand_accent', $site_defaults['brand_accent'] ?? 'Labs')
        : 'Labs';
    $brand_label = trim($brand_primary . $brand_accent) . ' - ' . __('Trang chủ', 'mylabs');
    $custom_logo_id = function_exists('get_theme_mod') ? (int) get_theme_mod('custom_logo') : 0;

    if ($custom_logo_id > 0 && function_exists('wp_get_attachment_image')) {
        $logo_class = $show_mark
            ? 'h-11 w-auto max-w-[220px] object-contain'
            : 'h-10 w-auto max-w-[200px] object-contain';
        $logo_image = wp_get_attachment_image(
            $custom_logo_id,
            'full',
            false,
            [
                'class'    => $logo_class,
                'loading'  => $show_mark ? 'eager' : 'lazy',
                'decoding' => 'async',
                'alt'      => trim($brand_primary . $brand_accent),
            ]
        );

        if ('' !== $logo_image) {
            ?>
            <a class="inline-flex items-center !no-underline" href="<?php echo esc_url(mylabs_url()); ?>" aria-label="<?php echo esc_attr($brand_label); ?>">
                <?php echo wp_kses_post($logo_image); ?>
            </a>
            <?php
            return;
        }
    }
    ?>
    <a class="inline-flex items-center gap-3 !no-underline" href="<?php echo esc_url(mylabs_url()); ?>" aria-label="<?php echo esc_attr($brand_label); ?>">
        <?php if ($show_mark) : ?>
            <span class="mylabs-mark" aria-hidden="true">
                <span class="mylabs-mark__pixel mylabs-mark__pixel--1"></span>
                <span class="mylabs-mark__pixel mylabs-mark__pixel--2"></span>
                <span class="mylabs-mark__pixel mylabs-mark__pixel--3"></span>
                <span class="mylabs-mark__pixel mylabs-mark__pixel--4"></span>
                <span class="mylabs-mark__pixel mylabs-mark__pixel--5"></span>
                <span class="mylabs-mark__base"></span>
            </span>
        <?php endif; ?>
        <span class="text-xl font-bold tracking-tight text-white sm:text-2xl">
            <?php echo esc_html($brand_primary); ?><span class="text-[#FF5722]"><?php echo esc_html($brand_accent); ?></span>
        </span>
    </a>
    <?php
}

/**
 * Keep the frontend dark even when WordPress adds page-specific body classes.
 *
 * @param string[] $classes WordPress body classes.
 * @return string[]
 */
function mylabs_body_classes(array $classes): array
{
    $classes[] = 'bg-[#070C18]';
    $classes[] = 'text-slate-100';
    $classes[] = 'antialiased';

    return $classes;
}
add_filter('body_class', 'mylabs_body_classes');
