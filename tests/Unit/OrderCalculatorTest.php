<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\OrderCalculator;
use InvalidArgumentException;

class OrderCalculatorTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $this->assertTrue(true);
    }
    public function test_calculate_total_price(): void
    {
        $calculator = new OrderCalculator();

        $result = $calculator->calculate(100, 2);

        $this->assertSame(200.0, $result);
    }

    public function test_negative_price_is_rejected(): void
    {
        $calculator = new OrderCalculator();

        $this->expectException(
            InvalidArgumentException::class
        );

        $calculator->calculate(-100, 2);
    }
}
