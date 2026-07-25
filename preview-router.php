<?php
/**
 * Lightweight WordPress compatibility layer for local visual preview only.
 *
 * Run with:
 * php -S 127.0.0.1:8080 preview-router.php
 *
 * @package MyLabs
 */

declare(strict_types=1);

require_once __DIR__ . '/inc/environment.php';
require_once __DIR__ . '/inc/page-content.php';
mylabs_load_environment(__DIR__ . '/.env');

$themeRoot = __DIR__;
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$assetPath = realpath($themeRoot . DIRECTORY_SEPARATOR . ltrim($requestPath, '/'));

// Never expose environment files through the local web server.
if (preg_match('#^/\.env(?:\.|$)#', $requestPath)) {
    http_response_code(404);
    exit;
}

// Let the PHP development server return existing static assets directly.
if ('/' !== $requestPath && $assetPath && str_starts_with($assetPath, $themeRoot) && is_file($assetPath)) {
    return false;
}

function language_attributes(): void
{
    echo 'lang="vi"';
}

function bloginfo(string $show = ''): void
{
    echo 'charset' === $show ? 'UTF-8' : 'MyLabs';
}

function wp_head(): void
{
    $previewPage = $GLOBALS['mylabs_preview_page'] ?? null;
    $manifestPath = __DIR__ . '/dist/.vite/manifest.json';
    $manifest = is_file($manifestPath)
        ? json_decode((string) file_get_contents($manifestPath), true)
        : [];
    $cssFile = $manifest['resources/css/app.css']['file'] ?? '';
    $jsFile = $manifest['resources/js/app.js']['file'] ?? '';

    $title = is_array($previewPage)
        ? $previewPage['eyebrow'] . ' — MyLabs'
        : 'MyLabs — Thắp ý tưởng. Xây tương lai.';
    $description = is_array($previewPage)
        ? $previewPage['description']
        : 'MyLabs biến ý tưởng công nghệ thành sản phẩm số đáng tin cậy và có khả năng mở rộng.';

    printf('<title>%s</title>', htmlspecialchars($title, ENT_QUOTES, 'UTF-8'));
    printf('<meta name="description" content="%s">', htmlspecialchars($description, ENT_QUOTES, 'UTF-8'));

    if ($cssFile) {
        printf('<link rel="stylesheet" href="/dist/%s">', htmlspecialchars($cssFile, ENT_QUOTES));
    }

    if ($jsFile) {
        printf('<script type="module" src="/dist/%s"></script>', htmlspecialchars($jsFile, ENT_QUOTES));
    }
}

function body_class(): void
{
    echo 'class="bg-[#070C18] text-slate-100 antialiased"';
}

function wp_body_open(): void
{
}

function do_action(string $hook): void
{
}

function esc_html_e(string $text, string $domain = ''): void
{
    echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function esc_attr_e(string $text, string $domain = ''): void
{
    echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function __(string $text, string $domain = ''): string
{
    return $text;
}

function esc_html(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function esc_attr(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function esc_url(mixed $value): string
{
    return filter_var((string) $value, FILTER_SANITIZE_URL);
}

function date_i18n(string $format): string
{
    return date($format);
}

function wp_footer(): void
{
}

function get_header(): void
{
    require __DIR__ . '/header.php';
}

function get_footer(): void
{
    require __DIR__ . '/footer.php';
}

function get_template_part(string $slug, ?string $name = null, array $args = []): void
{
    $suffix = $name ? '-' . $name : '';
    $templatePath = __DIR__ . '/' . ltrim($slug, '/') . $suffix . '.php';

    if (is_file($templatePath)) {
        require $templatePath;
    }
}

function mylabs_brand(bool $showMark = true): void
{
    ?>
    <a class="inline-flex items-center gap-3 !no-underline" href="<?php echo esc_url(mylabs_url()); ?>" aria-label="MyLabs - Trang chủ">
        <?php if ($showMark) : ?>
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
            My<span class="text-[#FF5722]">Labs</span>
        </span>
    </a>
    <?php
}

$routePath = trim($requestPath, '/');

if ('' === $routePath) {
    require __DIR__ . '/front-page.php';
    return;
}

$routeAliases = [
    'dich-vu' => 'dich-vu-so',
    'blog'     => 'tin-cong-nghe',
];
$routeSlug = $routeAliases[$routePath] ?? basename($routePath);
$routePage = mylabs_page_data($routeSlug);

if (is_array($routePage)) {
    $GLOBALS['mylabs_preview_slug'] = $routeSlug;
    $GLOBALS['mylabs_preview_page'] = $routePage;
    require __DIR__ . '/page.php';
    return;
}

http_response_code(404);
echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>404 — MyLabs</title>';
echo '<body style="margin:0;background:#070c18;color:#fff;font-family:system-ui;display:grid;min-height:100vh;place-items:center">';
echo '<main style="text-align:center"><h1>Không tìm thấy trang</h1><p><a style="color:#ff7043" href="' . htmlspecialchars(mylabs_url(), ENT_QUOTES, 'UTF-8') . '">Quay về trang chủ</a></p></main>';
echo '</body></html>';
