<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\Interfaces\ProductServiceInterface;
use Raketa\BackendTestTask\View\ProductsView;

readonly class GetProductsController
{
    public function __construct(
        private ProductServiceInterface $productService,
        private ProductsView $productsView
    ) {}

    public function get(RequestInterface $request): ResponseInterface
    {
        try {
            $data = new ProductListData(
                category: $request->getQueryParams()['category'] ?? '',
                limit: (int)($request->getQueryParams()['limit'] ?? 0),
                offset: (int)($request->getQueryParams()['offset'] ?? 0)
            );

            $products = $this->productService->getProductsByCategory($data);
            return $this->productsView->render($products);

        } catch (\InvalidArgumentException $e) {
            return $this->productsView->renderError($e->getMessage(), 400);
        }
    }
}
