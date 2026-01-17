<?php 
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

if (!function_exists('is_valid_email')) {
    function is_valid_email(string $email): bool
    {
        return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}

if (!function_exists('clean_line')) {
    function clean_line(string $s): string
    {
        // Prevent header injection / weird newlines in email fields
        return trim(str_replace(["\r", "\n"], ' ', $s));
    }
}

if (!function_exists('send_mail_safe')) {
    function send_mail_safe(
        array $cfg,
        string $to,
        string $subject,
        string $body,
        string $replyToEmail = '',
        string $replyToName = ''
    ): bool {
        $to = clean_line($to);
        $subject = clean_line($subject);

        $from = $cfg['from_email'] ?? '';
        $from = clean_line($from);

        $headers = [];

        if ($from && is_valid_email($from)) {
            $headers[] = 'From: ' . $from;
        }

        if ($replyToEmail && is_valid_email($replyToEmail)) {
            $rn = $replyToName ? clean_line($replyToName) : '';
            $headers[] = $rn ? ("Reply-To: {$rn} <{$replyToEmail}>") : ("Reply-To: {$replyToEmail}");
        }

        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';

        // Suppress warnings in shared hosting environments
        return @mail($to, $subject, $body, implode("\r\n", $headers));
    }
}
