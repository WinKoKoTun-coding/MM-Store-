<?php

namespace App\Services;

use InvalidArgumentException;

class OrderCalculator
{
    public function calculate(
        float $price,
        int $quantity
    ): float {

        if ($price < 0) {
            throw new InvalidArgumentException(
                'Price cannot be negative.'
            );
        }

        if ($quantity < 0) {
            throw new InvalidArgumentException(
                'Quantity cannot be negative.'
            );
        }

        return $price * $quantity;
    }
}
