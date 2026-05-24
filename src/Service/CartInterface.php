<?php

namespace App\Service;

interface CartInterface
{
    public function addItem(int $productId, int $quantity = 1): void;
    public function removeItem(int $productId): void;
    public function getItems(): array;
    public function clear(): void;
    public function getTotal(): float;
}
