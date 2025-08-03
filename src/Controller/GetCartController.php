<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\Interfaces\CartServiceInterface;
use Raketa\BackendTestTask\View\CartView;

readonly class GetCartController
{
    public function __construct(
        private CartServiceInterface $cartService,
        private CartView $cartView
    ) {}

    public function get(RequestInterface $request): ResponseInterface
    {
        try {
            $cartData = $this->cartService->getCart();

            if (empty($cartData)) {
                return $this->cartView->renderError('Cart not found', 404);
            }

            return $this->cartView->render($cartData);

        } catch (\Exception $e) {
            return $this->cartView->renderError('Server error', 500);
        }
    }
}
