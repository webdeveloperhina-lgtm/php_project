<?php
if (!function_exists('app_mail_default_from')) {
    function app_mail_default_from(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost.localdomain');
        $host = strtolower(preg_replace('/:\d+$/', '', $host));
        $host = preg_replace('/^www\./', '', $host);

        if (strpos($host, '.') === false) {
            return 'no-reply@example.com';
        }

        return 'no-reply@' . $host;
    }
}

if (!function_exists('app_mail_log_failure')) {
    function app_mail_log_failure(string $context, string $detail): void
    {
        $line = sprintf(
            "[%s] %s | %s | SMTP=%s:%s | sendmail_path=%s%s",
            date('Y-m-d H:i:s'),
            $context,
            $detail,
            (string)ini_get('SMTP'),
            (string)ini_get('smtp_port'),
            (string)ini_get('sendmail_path'),
            PHP_EOL
        );
        error_log($line, 3, __DIR__ . '/mail_errors.log');
    }
}
