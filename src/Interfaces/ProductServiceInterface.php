<?php
declare(strict_types=1);

namespace Raketa\BackendTestTask\Interfaces;

use Raketa\BackendTestTask\Data\ProductListData;

interface ProductServiceInterface
{
    /**
     * Получает товары по категории
     */
    public function getProductsByCategory(ProductListData $data): array;

    /**
     * Проверяет доступность категории
     */
    public function isCategoryAvailable(string $category): bool;
}