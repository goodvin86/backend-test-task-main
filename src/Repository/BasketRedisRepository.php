<?php
declare(strict_types=1);

namespace Raketa\BackendTestTask\Repository;

use Raketa\BackendTestTask\Interfaces\BasketRepositoryInterface;
use Redis;
use Psr\Log\LoggerInterface;

class BasketRedisRepository implements BasketRepositoryInterface {
    private Redis $redis;
    private LoggerInterface $logger;
    private int $ttl;

    public function __construct(Redis $redis, LoggerInterface $logger, int $ttl = 86400) {
        $this->redis = $redis;
        $this->logger = $logger;
        $this->ttl = $ttl;
    }

    public function addItem(int $userId, int $productId): void {
        try {
            $this->redis->hSet("basket:$userId", (string)$productId, time());
            $this->redis->expire("basket:$userId", $this->ttl);
        } catch (\Throwable $e) {
            $this->logger->error('Redis error', ['user_id' => $userId, 'exception' => $e]);
            throw new \RuntimeException('Failed to add item to basket');
        }
    }

    public function getItems(int $userId): array {
        return $this->redis->hGetAll("basket:$userId") ?: [];
    }

    public function removeItem(int $userId, int $productId): void {
        $this->redis->hDel("basket:$userId", (string)$productId);
    }
}