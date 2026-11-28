<?php
declare(strict_types=1);

/**
 * Reusable mail sender with PHPMailer integration (Section 14).
 * Falls back safely to standard mail() or application log if PHPMailer is not yet installed.
 */
function send_mail(string $to, string $to_name, string $subject, string $html_body): bool
{
    $cfg = (require __DIR__ . '/../config/config.php')['mail'];

    // Check if Composer vendor autoloader exists
    $autoload_file = __DIR__ . '/../vendor/autoload.php';
    if (file_exists($autoload_file)) {
        require_once $autoload_file;
    }

    if (class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = $cfg['host'];
            $mail->Port = (int) $cfg['port'];

            if (!empty($cfg['username'])) {
                $mail->SMTPAuth = true;
                $mail->Username = $cfg['username'];
                $mail->Password = $cfg['password'];
            }

            if (($cfg['encryption'] ?? '') === 'tls') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPAutoTLS = false;
            }

            $mail->CharSet = 'UTF-8';
            $mail->setFrom($cfg['from_email'], $cfg['from_name']);
            $mail->addAddress($to, $to_name);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $html_body;
            $mail->AltBody = strip_tags($html_body);

            $mail->send();
            return true;
        } catch (\Exception $ex) {
            app_log('PHPMailer failed: ' . $mail->ErrorInfo . ' / ' . $ex->getMessage());
            return false;
        }
    }

    // Fallback: If PHPMailer is not installed, record to log and attempt standard mail()
    app_log("Simulated Email To: {$to_name} <{$to}> | Subject: {$subject}");
    $headers = "From: {$cfg['from_name']} <{$cfg['from_email']}>\r\n" .
               "Reply-To: {$cfg['from_email']}\r\n" .
               "MIME-Version: 1.0\r\n" .
               "Content-Type: text/html; charset=UTF-8\r\n";
    return @mail($to, $subject, $html_body, $headers);
}
