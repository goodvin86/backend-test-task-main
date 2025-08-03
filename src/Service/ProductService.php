<?php
declare(strict_types=1);

namespace Raketa\BackendTestTask\Service;

use Raketa\BackendTestTask\Interfaces\ProductServiceInterface;
use Raketa\BackendTestTask\Data\ProductListData;
use Raketa\BackendTestTask\Repository\ProductRepositoryInterface;

class ProductService implements ProductServiceInterface
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    public function getProductsByCategory(ProductListData $data): array
    {
        if (!$this->isCategoryAvailable($data->category)) {
            throw new \InvalidArgumentException('Invalid product category');
        }

        return $this->productRepository->findByCategory(
            $data->category,
            $data->limit,
            $data->offset
        );
    }

    public function isCategoryAvailable(string $category): bool
    {
        return $this->productRepository->hasCategory($category);
    }
}