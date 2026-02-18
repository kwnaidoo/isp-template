<?php

/**
 * Central mail config for homepage and contact page.
 * Update values here directly (no environment variables required).
 */
$MAIL_CONFIG = [
    'to_email' => 'support@blacknet.co.za',
    'from_email' => 'noreply@blacknet.co.za',
    'from_name' => 'BlackNet Website',
    'bcc_email' => 'kwnaidoo@gmail.com',
    'smtp_host' => 'mail.blacknet.co.za',
    'smtp_port' => 465,
    'smtp_username' => 'noreply@blacknet.co.za',
    'smtp_password' => 'gVeb&bZ{]Ip#ZEmu',
    'smtp_encryption' => 'ssl',
    'smtp_timeout' => 20,

    // Set true only if the hosting server has certificate validation issues.
    'smtp_allow_self_signed' => true,
];

function sendWebsiteEmail(string $to, string $subject, string $body, string $replyTo = '', string &$errorMessage = ''): bool
{
    global $MAIL_CONFIG;
    $errorMessage = '';

    $phpMailerPath = __DIR__ . '/phpmailer/src/PHPMailer.php';
    $phpMailerExceptionPath = __DIR__ . '/phpmailer/src/Exception.php';
    $phpMailerSmtpPath = __DIR__ . '/phpmailer/src/SMTP.php';

    if (file_exists($phpMailerPath) && file_exists($phpMailerExceptionPath) && file_exists($phpMailerSmtpPath)) {
        require_once $phpMailerExceptionPath;
        require_once $phpMailerPath;
        require_once $phpMailerSmtpPath;

        try {
            $mailerClass = 'PHPMailer\\PHPMailer\\PHPMailer';
            $mail = new $mailerClass(true);
            $mail->CharSet = 'UTF-8';

            if (
                $MAIL_CONFIG['smtp_host'] !== '' &&
                $MAIL_CONFIG['smtp_username'] !== '' &&
                $MAIL_CONFIG['smtp_password'] !== ''
            ) {
                $mail->isSMTP();
                $mail->Host = $MAIL_CONFIG['smtp_host'];
                $mail->Port = $MAIL_CONFIG['smtp_port'] > 0 ? (int) $MAIL_CONFIG['smtp_port'] : 465;
                $mail->SMTPAuth = true;
                $mail->Username = $MAIL_CONFIG['smtp_username'];
                $mail->Password = $MAIL_CONFIG['smtp_password'];
                $mail->Timeout = isset($MAIL_CONFIG['smtp_timeout']) ? (int) $MAIL_CONFIG['smtp_timeout'] : 20;
                $mail->SMTPSecure = strtolower((string) $MAIL_CONFIG['smtp_encryption']) === 'ssl' ? 'ssl' : 'tls';

                if (!empty($MAIL_CONFIG['smtp_allow_self_signed'])) {
                    $mail->SMTPOptions = [
                        'ssl' => [
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true,
                        ],
                    ];
                }
            } else {
                $mail->isMail();
            }

            $mail->setFrom($MAIL_CONFIG['from_email'], $MAIL_CONFIG['from_name']);
            $mail->addAddress($to);
            if ($MAIL_CONFIG['bcc_email'] !== '') {
                $mail->addBCC($MAIL_CONFIG['bcc_email']);
            }
            if ($replyTo !== '') {
                $mail->addReplyTo($replyTo);
            }
            $mail->Subject = $subject;
            $mail->Body = $body;
            return $mail->send();
        } catch (Throwable $e) {
            $errorMessage = $e->getMessage();
            return false;
        }
    }

    $headers = "From: {$MAIL_CONFIG['from_email']}\r\n";
    if ($replyTo !== '') {
        $headers .= "Reply-To: {$replyTo}\r\n";
    }
    if ($MAIL_CONFIG['bcc_email'] !== '') {
        $headers .= "Bcc: {$MAIL_CONFIG['bcc_email']}\r\n";
    }
    $headers .= "X-Mailer: PHP/" . phpversion();

    $sent = mail($to, $subject, $body, $headers);
    if (!$sent) {
        $errorMessage = 'PHP mail() returned false.';
    }
    return $sent;
}
