<?php
declare(strict_types=1);

namespace Raketa\BackendTestTask\Service;

use Raketa\BackendTestTask\Interfaces\BasketRepositoryInterface;

class BasketService {
    private BasketRepositoryInterface $repository;

    // Типы в аргументах и свойствах проверяются строго
    public function __construct(BasketRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    // Метод гарантированно получит int и вернет void
    public function addToBasket(int $userId, int $productId): void {
        $this->repository->addItem($userId, $productId);
    }
}