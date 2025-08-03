<?php
declare(strict_types=1);

namespace Raketa\BackendTestTask\Data;

class ProductListData
{
    public function __construct(
        public readonly string $category,
        public readonly int $limit = 0,
        public readonly int $offset = 0
    ) {
        if (empty($category)) {
            throw new \InvalidArgumentException('Category cannot be empty');
        }
    }
}