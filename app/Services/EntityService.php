<?php

declare(strict_types=1);

function checkStock(int $stock, int $quantity): bool
{
    return $quantity > 0 && $stock >= $quantity;
}

function applyDiscount(float $price, float $discount): float
{
    if ($discount < 0 || $discount > 100) {
        throw new Exception('Неприпустиме значення знижки!');
    }

    return $price - ($price * $discount / 100);
}
