<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_indian_and_us_formatting(): void
    {
        require_once __DIR__.'/../../app/helpers.php';
        $this->assertSame('₹1,49,999', money(149999, 'INR'));
        $this->assertSame('₹999', money(999, 'INR'));
        $this->assertSame('₹4,718.82', money(4718.82, 'INR'));
        $this->assertSame('$1,899', money(1899, 'USD'));
        $this->assertSame('$49.50', money(49.5, 'USD'));
    }
}
