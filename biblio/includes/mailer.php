<?php
/**
 * Wrapper mail : utilise PHPMailer si disponible et MAIL_ENABLED, sinon fallback vers mail().
 */
if (session_status() === PHP_SESSION_NONE) session_start();

function send_mail($to, $subject, $body, $fromEmail = null, $fromName = null) {
    // Charger config si nécessaire
    if (file_exists(__DIR__ . '/../config/mail.php')) include_once __DIR__ . '/../config/mail.php';

    // Utiliser PHPMailer si disponible et configuré
    if (defined('MAIL_ENABLED') && MAIL_ENABLED && class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = MAIL_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = MAIL_USERNAME;
            $mail->Password = MAIL_PASSWORD;
            $mail->SMTPSecure = MAIL_SMTP_SECURE ?: '';
            $mail->Port = MAIL_PORT;

            $from = $fromEmail ?: MAIL_FROM;
            $fromName = $fromName ?: MAIL_FROM_NAME;
            $mail->setFrom($from, $fromName);
            $mail->addAddress($to);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->AltBody = strip_tags($body);

            return $mail->send();
        } catch (Exception $e) {
            error_log('PHPMailer error: ' . $e->getMessage());
            return false;
        }
    }

    // Fallback natif
    $headers = "From: " . ($fromEmail ?: (defined('MAIL_FROM') ? MAIL_FROM : 'no-reply@localhost')) . "\r\n";
    $headers .= "Reply-To: " . ($fromEmail ?: '') . "\r\n";
    return @mail($to, $subject, $body, $headers);
}
