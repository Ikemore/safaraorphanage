<?php

declare(strict_types=1);

class AdminController
{
    public function dashboardStats(): array
    {
        $db = db();
        $summary = [
            'total_donations' => 0,
            'donations_today' => 0,
            'donations_this_month' => 0,
            'successful_transactions' => 0,
            'pending_transactions' => 0,
            'failed_transactions' => 0,
            'active_campaigns' => 0,
            'registered_donors' => 0,
            'volunteer_applications' => 0,
        ];

        $summary['total_donations'] = (int) $db->query('SELECT COUNT(*) FROM donations')->fetchColumn();
        $summary['donations_today'] = (int) $db->query('SELECT COUNT(*) FROM donations WHERE DATE(created_at) = CURDATE()')->fetchColumn();
        $summary['donations_this_month'] = (int) $db->query('SELECT COUNT(*) FROM donations WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())')->fetchColumn();
        $summary['successful_transactions'] = (int) $db->query('SELECT COUNT(*) FROM transactions WHERE transaction_status = "successful"')->fetchColumn();
        $summary['pending_transactions'] = (int) $db->query('SELECT COUNT(*) FROM transactions WHERE transaction_status = "pending"')->fetchColumn();
        $summary['failed_transactions'] = (int) $db->query('SELECT COUNT(*) FROM transactions WHERE transaction_status = "failed"')->fetchColumn();
        $summary['active_campaigns'] = (int) $db->query('SELECT COUNT(*) FROM campaigns WHERE status = "active"')->fetchColumn();
        $summary['registered_donors'] = (int) $db->query('SELECT COUNT(*) FROM donors')->fetchColumn();
        $summary['volunteer_applications'] = (int) $db->query('SELECT COUNT(*) FROM volunteer_applications')->fetchColumn();

        return $summary;
    }
}
