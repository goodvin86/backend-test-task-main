<?php

namespace Raketa\BackendTestTask\Service;

use Raketa\BackendTestTask\Interfaces\CartServiceInterface;
use Raketa\BackendTestTask\Data\AddToCartData;

class CartService implements CartServiceInterface {
    public function __construct(
        private ProductRepository $productRepository,
        private CartManager $cartManager
    ) {}

    public function addItemToCart(AddToCartData $data): void {
        $product = $this->productRepository->getByUuid($data['productUuid']);
        $cart = $this->cartManager->getCart();
        $cart->addItem(new CartItem(
            Uuid::uuid4()->toString(),
            $product->getUuid(),
            $product->getPrice(),
            $data['quantity']
        ));
    }

    public function getCart(): array {
        $cart = $this->cartManager->getCart();
        return [
            'items' => $cart->getItems(), // Предполагаем, что Cart возвращает массив items
            'total' => $cart->getTotalPrice()
        ];
    }
}