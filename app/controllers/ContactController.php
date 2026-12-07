<?php

declare(strict_types=1);

class ContactController
{
    public function submit(array $data): array
    {
        $required = ['name', 'email', 'message'];
        $errors = validate_required($required, $data);

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        if (!validate_email((string) $data['email'])) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $db = db();
        $stmt = $db->prepare('INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (:name, :email, :subject, :message, NOW())');
        $stmt->execute([
            ':name' => trim((string) $data['name']),
            ':email' => trim((string) $data['email']),
            ':subject' => trim((string) ($data['subject'] ?? 'General enquiry')),
            ':message' => trim((string) $data['message']),
        ]);

        return ['success' => true];
    }
}
