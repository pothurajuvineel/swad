<?php
// SMTP configuration - edit these values to set Gmail credentials directly.
// WARNING: Storing credentials in source is convenient but less secure than environment variables.
// Replace the placeholders below with your Gmail address and App Password.
if (!defined('GMAIL_SMTP_USER')) define('GMAIL_SMTP_USER', 'your@gmail.com');
if (!defined('GMAIL_SMTP_PASS')) define('GMAIL_SMTP_PASS', 'your_app_password');

// Simple Gmail SMTP sender using implicit SSL (smtp.gmail.com:465)
function smtp_send_gmail($smtp_user, $smtp_pass, $to, $subject, $htmlBody, $from_name = '', $reply_to = null, &$error = null)
{
    $host = 'ssl://smtp.gmail.com';
    $port = 465;
    $timeout = 30;

    $fp = @stream_socket_client($host . ':' . $port, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT);
    if (!$fp) {
        $error = "Connection failed: $errstr ($errno)";
        return false;
    }

    stream_set_timeout($fp, $timeout);

    $read = function () use ($fp) {
        $data = '';
        while ($str = fgets($fp, 515)) {
            $data .= $str;
            if (substr($str, 3, 1) === ' ') break;
        }
        return $data;
    };

    $expect = function ($code) use ($read, &$error) {
        $res = $read();
        if (strpos($res, (string)$code) !== 0) {
            $error = trim($res);
            return false;
        }
        return true;
    };

    // Server greeting
    if (!$expect(220)) { fclose($fp); return false; }

    $localhost = 'localhost';
    fwrite($fp, "EHLO $localhost\r\n");
    if (!$expect(250)) { fclose($fp); return false; }

    // Auth LOGIN
    fwrite($fp, "AUTH LOGIN\r\n");
    if (!$expect(334)) { fclose($fp); return false; }

    fwrite($fp, base64_encode($smtp_user) . "\r\n");
    if (!$expect(334)) { fclose($fp); return false; }

    fwrite($fp, base64_encode($smtp_pass) . "\r\n");
    if (!$expect(235)) { fclose($fp); return false; }

    // Use authenticated user as MAIL FROM to avoid rejections
    fwrite($fp, "MAIL FROM:<" . $smtp_user . ">\r\n");
    if (!$expect(250)) { fclose($fp); return false; }

    fwrite($fp, "RCPT TO:<" . $to . ">\r\n");
    if (!$expect(250)) { fclose($fp); return false; }

    fwrite($fp, "DATA\r\n");
    if (!$expect(354)) { fclose($fp); return false; }

    $headers = [];
    $headers[] = 'From: ' . ($from_name ? "$from_name <{$smtp_user}>" : $smtp_user);
    $headers[] = 'To: ' . $to;
    if ($reply_to) $headers[] = 'Reply-To: ' . $reply_to;
    $headers[] = 'Subject: ' . $subject;
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-Type: text/html; charset=UTF-8';

    $data = implode("\r\n", $headers) . "\r\n\r\n" . $htmlBody . "\r\n.\r\n";
    fwrite($fp, $data);

    // Expect message accepted
    if (!$expect(250)) { fclose($fp); return false; }

    fwrite($fp, "QUIT\r\n");
    fclose($fp);
    return true;
}

// Helper to fetch configured credentials (constants first, then environment)
function mail_get_smtp_credentials()
{
    $user = defined('GMAIL_SMTP_USER') && GMAIL_SMTP_USER !== 'your@gmail.com' ? GMAIL_SMTP_USER : getenv('GMAIL_SMTP_USER');
    $pass = defined('GMAIL_SMTP_PASS') && GMAIL_SMTP_PASS !== 'your_app_password' ? GMAIL_SMTP_PASS : getenv('GMAIL_SMTP_PASS');
    return [$user, $pass];
}

