<?php
declare(strict_types=1);

namespace Raketa\BackendTestTask\Interfaces;

use Raketa\BackendTestTask\Data\AddToCartData;

interface CartServiceInterface {
    public function addItemToCart(AddToCartData $data): void;
    public function getCart(): array; // Пример другого метода
}