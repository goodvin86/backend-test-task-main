<?php

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\Interfaces\CartServiceInterface;
use Raketa\BackendTestTask\View\CartView;

readonly class AddToCartController
{
    public function __construct(
        private CartServiceInterface $cartService,
        private CartView $cartView
    ) {}

    public function get(RequestInterface $request): ResponseInterface
    {
        $data = json_decode($request->getBody()->getContents(), true);

        $this->cartService->addItemToCart($data);

        return $this->cartView->render([
            'status' => 'success',
            'cart' => $this->cartService->getCart()
        ]);
    }
}