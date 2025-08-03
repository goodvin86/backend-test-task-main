<?php
declare(strict_types=1);

namespace Raketa\BackendTestTask\Interfaces;

interface BasketRepositoryInterface {
    public function addItem(int $userId, int $productId): void;
    public function getItems(int $userId): array;
    public function removeItem(int $userId, int $productId): void;
}