<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Campaign extends Model
{
    public static function findActive(int $limit = 6): array
    {
        $limit = max(1, min($limit, 50));
        $stmt = self::db()->query(
            'SELECT c.campaign_id, c.title, c.category, c.short_description, c.goal_amount,
                    COALESCE(SUM(CASE WHEN d.payment_status = "successful" AND d.currency = c.currency THEN d.amount ELSE 0 END), 0) AS amount_raised,
                    c.currency, c.target_date
             FROM campaigns c
             LEFT JOIN donations d ON d.campaign_id = c.campaign_id
             WHERE c.status = "active"
             GROUP BY c.campaign_id
             ORDER BY c.created_at DESC
             LIMIT ' . $limit
        );

        $campaigns = $stmt->fetchAll();
        foreach ($campaigns as &$campaign) {
            $goal = (float) $campaign['goal_amount'];
            $raised = (float) $campaign['amount_raised'];
            $campaign['progress_percent'] = $goal > 0
                ? (int) min(100, max(0, round(($raised / $goal) * 100)))
                : 0;
        }
        unset($campaign);

        return $campaigns;
    }

    public static function isActive(int $campaignId): bool
    {
        if ($campaignId < 1) {
            return false;
        }

        $stmt = self::db()->prepare('SELECT 1 FROM campaigns WHERE campaign_id = :campaign_id AND status = "active" LIMIT 1');
        $stmt->execute([':campaign_id' => $campaignId]);

        return $stmt->fetchColumn() !== false;
    }
}
