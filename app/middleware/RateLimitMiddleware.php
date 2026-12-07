<?php

declare(strict_types=1);

class RateLimitMiddleware
{
    public static function check(string $identifier, int $limit = 10): bool
    {
        return rate_limit($identifier, $limit, 300);
    }
}
