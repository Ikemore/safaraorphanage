<?php

declare(strict_types=1);

class AuthController
{
    public function login(array $data): array
    {
        if (!isset($data['csrf_token']) || !is_valid_csrf((string) $data['csrf_token'])) {
            return ['success' => false, 'errors' => ['general' => 'Your session expired. Refresh the page and try again.']];
        }

        $errors = validate_required(['email', 'password'], $data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        if (!validate_email((string) $data['email'])) {
            return ['success' => false, 'errors' => ['email' => 'Please provide a valid email address.']];
        }

        if (!rate_limit('admin-login:' . strtolower((string) $data['email']), 5, 300)) {
            return ['success' => false, 'errors' => ['email' => 'Too many attempts. Please wait a few minutes and try again.']];
        }

        $admin = Admin::findByEmail((string) $data['email']);
        if (!$admin || !verify_password((string) $data['password'], (string) $admin['password_hash'])) {
            return ['success' => false, 'errors' => ['email' => 'Invalid email or password.']];
        }

        if (($admin['status'] ?? 'active') !== 'active') {
            return ['success' => false, 'errors' => ['email' => 'This account is not active.']];
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['admin_id'];
        $_SESSION['admin_name'] = trim((string) ($admin['first_name'] ?? '')) . ' ' . trim((string) ($admin['last_name'] ?? ''));
        $_SESSION['admin_email'] = (string) $admin['email'];

        return ['success' => true, 'redirect' => '/admin/dashboard.php'];
    }

    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();
        redirect('/admin/login.php');
    }

    public function passwordResetRequest(string $email): bool
    {
        $admin = Admin::findByEmail($email);
        if (!$admin) {
            return false;
        }

        $token = bin2hex(random_bytes(16));
        $db = db();
        $stmt = $db->prepare('INSERT INTO password_resets (admin_id, token, created_at, expires_at, is_used) VALUES (:admin_id, :token, NOW(), DATE_ADD(NOW(), INTERVAL 1 HOUR), 0)');
        $stmt->execute([':admin_id' => (int) $admin['admin_id'], ':token' => $token]);

        return true;
    }
}
