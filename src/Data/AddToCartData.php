<?php

namespace Raketa\BackendTestTask\Data;

class AddToCartData {
    public function __construct(
        public string $productUuid,
        public int $quantity
    ) {}
}