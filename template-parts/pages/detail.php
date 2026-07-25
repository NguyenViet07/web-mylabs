<?php
/**
 * Dispatch each secondary page to its own visual layout.
 *
 * @package MyLabs
 */

$page = $args['page'] ?? null;

if (! is_array($page) || empty($page['slug'])) {
    return;
}

require_once __DIR__ . '/layouts/components.php';

$layout_path = __DIR__ . '/layouts/' . basename((string) $page['slug']) . '.php';

if (is_file($layout_path)) {
    require $layout_path;
}

