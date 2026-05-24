<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private CartInterface $cartService
    ) {}

    public function addToCart(int $productId, int $quantity): void
    {
        $this->cartService->addItem($productId, $quantity);
    }

    public function removeFromCart(int $productId): void
    {
        $this->cartService->removeItem($productId);
    }

    public function getFullCart(): array
    {
        return [
            'items' => $this->cartService->getItems(),
            'total' => $this->cartService->getTotal()
        ];
    }

    public function clearCart(): void
    {
        $this->cartService->clear();
    }
}
