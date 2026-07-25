<?php
/**
 * Contact form submission handler for the MyLabs contact page.
 *
 * @package MyLabs
 */

declare(strict_types=1);

/**
 * Redirect back to the contact page with a submission status.
 */
function mylabs_contact_form_redirect(string $status): void
{
    $target = mylabs_contact_url();

    if (function_exists('add_query_arg')) {
        $target = add_query_arg('contact_status', $status, $target);
    } else {
        $target .= (str_contains($target, '?') ? '&' : '?') . 'contact_status=' . rawurlencode($status);
    }

    if (function_exists('wp_safe_redirect')) {
        wp_safe_redirect($target);
    } else {
        header('Location: ' . $target);
    }

    exit;
}

/**
 * Validate and send a project enquiry through WordPress mail.
 */
function mylabs_handle_contact_form(): void
{
    if (
        ! isset($_POST['mylabs_contact_nonce'])
        || ! function_exists('wp_verify_nonce')
        || ! wp_verify_nonce(
            sanitize_text_field(wp_unslash((string) $_POST['mylabs_contact_nonce'])),
            'mylabs_contact_form'
        )
    ) {
        mylabs_contact_form_redirect('invalid');
    }

    // A filled honeypot indicates an automated submission.
    if (! empty($_POST['website'])) {
        mylabs_contact_form_redirect('success');
    }

    $name = sanitize_text_field(wp_unslash((string) ($_POST['contact_name'] ?? '')));
    $email = sanitize_email(wp_unslash((string) ($_POST['contact_email'] ?? '')));
    $phone = sanitize_text_field(wp_unslash((string) ($_POST['contact_phone'] ?? '')));
    $service = sanitize_text_field(wp_unslash((string) ($_POST['contact_service'] ?? '')));
    $message = sanitize_textarea_field(wp_unslash((string) ($_POST['contact_message'] ?? '')));

    if (
        '' === $name
        || '' === $message
        || ! function_exists('is_email')
        || ! is_email($email)
    ) {
        mylabs_contact_form_redirect('invalid');
    }

    $allowed_services = [
        'Phát triển phần mềm',
        'Zalo Mini App',
        'Giải pháp AI & Dữ liệu',
        'Server Hosting',
        'Nhu cầu khác',
    ];

    if (! in_array($service, $allowed_services, true)) {
        $service = 'Nhu cầu khác';
    }

    $subject = sprintf('[MyLabs] Yêu cầu dự án từ %s', $name);
    $body = implode("\n", [
        'Họ và tên: ' . $name,
        'Email: ' . $email,
        'Số điện thoại: ' . ('' !== $phone ? $phone : 'Không cung cấp'),
        'Dịch vụ quan tâm: ' . $service,
        '',
        'Nội dung:',
        $message,
    ]);
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf('Reply-To: %s <%s>', $name, $email),
    ];

    $sent = function_exists('wp_mail')
        && wp_mail(mylabs_contact_email(), $subject, $body, $headers);

    mylabs_contact_form_redirect($sent ? 'success' : 'error');
}
add_action('admin_post_nopriv_mylabs_contact', 'mylabs_handle_contact_form');
add_action('admin_post_mylabs_contact', 'mylabs_handle_contact_form');
