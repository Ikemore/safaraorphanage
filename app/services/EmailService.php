<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailService
{
    public function send(array $data): bool
    {
        if (!class_exists(PHPMailer::class)) {
            return false;
        }

        $mailer = new PHPMailer(true);
        try {
            $mailer->isSMTP();
            $mailer->Host = (string) config('smtp.host', 'localhost');
            $mailer->SMTPAuth = !empty(config('smtp.username', ''));
            $mailer->Username = (string) config('smtp.username', '');
            $mailer->Password = (string) config('smtp.password', '');
            $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mailer->Port = (int) config('smtp.port', 587);

            $mailer->setFrom((string) config('smtp.from_email', 'no-reply@example.com'), (string) config('smtp.from_name', 'SafaraOrphanage'));
            $mailer->addAddress($data['to'] ?? 'donor@example.com');
            $mailer->Subject = $data['subject'] ?? 'Notification';
            $mailer->Body = $data['message'] ?? '';
            $mailer->AltBody = strip_tags((string) $data['message']);
            return $mailer->send();
        } catch (Exception $e) {
            error_log('Email error: ' . $e->getMessage());
            return false;
        }
    }
}
