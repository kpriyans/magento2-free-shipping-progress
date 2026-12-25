<?php
declare(strict_types=1);

namespace Priyanshu\FreeShippingProgress\Test\Unit\Model;

use PHPUnit\Framework\TestCase;
use Priyanshu\FreeShippingProgress\Model\Calculator;

class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    public function testBelowThreshold(): void
    {
        $result = $this->calculator->calculate(499.0, 999.0);

        $this->assertSame(500.0, $result['remaining']);
        $this->assertEqualsWithDelta(49.95, $result['percent'], 0.01);
        $this->assertFalse($result['reached']);
    }

    public function testExactlyAtThreshold(): void
    {
        $result = $this->calculator->calculate(999.0, 999.0);

        $this->assertSame(0.0, $result['remaining']);
        $this->assertSame(100.0, $result['percent']);
        $this->assertTrue($result['reached']);
    }

    public function testAboveThresholdIsCappedAtHundredPercent(): void
    {
        $result = $this->calculator->calculate(2500.0, 999.0);

        $this->assertSame(100.0, $result['percent']);
        $this->assertTrue($result['reached']);
    }

    public function testZeroThresholdMeansAlreadyUnlocked(): void
    {
        $result = $this->calculator->calculate(100.0, 0.0);

        $this->assertSame(0.0, $result['remaining']);
        $this->assertTrue($result['reached']);
    }

    public function testNegativeSubtotalIsTreatedAsZero(): void
    {
        $result = $this->calculator->calculate(-50.0, 999.0);

        $this->assertSame(0.0, $result['subtotal']);
        $this->assertSame(0.0, $result['percent']);
        $this->assertFalse($result['reached']);
    }
}
