<?php
declare(strict_types=1);

namespace Priyanshu\FreeShippingProgress\Model;

/**
 * Pure calculation logic, kept framework-independent so it is easy to unit test.
 */
class Calculator
{
    /**
     * @return array{subtotal: float, threshold: float, remaining: float, percent: float, reached: bool}
     */
    public function calculate(float $subtotal, float $threshold): array
    {
        $subtotal = max(0.0, $subtotal);
        $threshold = max(0.0, $threshold);

        if ($threshold <= 0.0) {
            // No threshold configured: treat free shipping as already unlocked.
            return [
                'subtotal' => $subtotal,
                'threshold' => $threshold,
                'remaining' => 0.0,
                'percent' => 100.0,
                'reached' => true,
            ];
        }

        $remaining = max(0.0, $threshold - $subtotal);
        $percent = min(100.0, ($subtotal / $threshold) * 100.0);

        return [
            'subtotal' => $subtotal,
            'threshold' => $threshold,
            'remaining' => round($remaining, 2),
            'percent' => round($percent, 2),
            'reached' => $subtotal >= $threshold,
        ];
    }
}
