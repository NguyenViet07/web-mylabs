<?php
/**
 * Small environment loader shared by WordPress and the local preview router.
 *
 * Process-level variables take precedence over values declared in `.env`.
 *
 * @package MyLabs
 */

declare(strict_types=1);

if (! function_exists('mylabs_load_environment')) {
    function mylabs_load_environment(string $filePath): void
    {
        if (! is_readable($filePath)) {
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (! is_array($lines)) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);

            if ('' === $line || str_starts_with($line, '#') || ! str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = array_map('trim', explode('=', $line, 2));

            if (! preg_match('/^[A-Z_][A-Z0-9_]*$/i', $key) || false !== getenv($key)) {
                continue;
            }

            $length = strlen($value);

            if ($length >= 2) {
                $first = $value[0];
                $last = $value[$length - 1];

                if (('"' === $first && '"' === $last) || ("'" === $first && "'" === $last)) {
                    $value = substr($value, 1, -1);
                }
            }

            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

if (! function_exists('mylabs_env')) {
    function mylabs_env(string $key, string $default = ''): string
    {
        $value = getenv($key);

        return false === $value || '' === trim((string) $value)
            ? $default
            : trim((string) $value);
    }
}

if (! function_exists('mylabs_url')) {
    function mylabs_url(string $path = ''): string
    {
        $baseUrl = rtrim(mylabs_env('MYLABS_SITE_URL', 'https://mylabs.vn'), '/');

        if ('' === $path) {
            return $baseUrl . '/';
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return $baseUrl . '/' . ltrim($path, '/');
    }
}

if (! function_exists('mylabs_contact_url')) {
    function mylabs_contact_url(): string
    {
        $default = function_exists('mylabs_site_option')
            ? (string) mylabs_site_option('mylabs_header_cta_url', 'lien-he')
            : 'lien-he';

        return mylabs_env(
            'MYLABS_CONTACT_URL',
            function_exists('mylabs_content_url') ? mylabs_content_url($default, 'lien-he') : mylabs_url($default)
        );
    }
}

if (! function_exists('mylabs_contact_email')) {
    function mylabs_contact_email(): string
    {
        $default = function_exists('mylabs_site_option')
            ? (string) mylabs_site_option('mylabs_contact_email', 'info@mylabs.vn')
            : 'info@mylabs.vn';

        return mylabs_env('MYLABS_CONTACT_EMAIL', $default);
    }
}

if (! function_exists('mylabs_contact_form_action')) {
    function mylabs_contact_form_action(): string
    {
        if (function_exists('admin_url')) {
            return admin_url('admin-post.php');
        }

        return 'mailto:' . mylabs_contact_email();
    }
}
