<?php
declare(strict_types=1);

namespace Priyanshu\FreeShippingProgress\Api\Data;

/**
 * Immutable result of a free-shipping progress calculation.
 */
interface ProgressInterface
{
    public function getSubtotal(): float;

    public function getThreshold(): float;

    /** Amount still needed to reach the threshold (0 when reached). */
    public function getRemainingAmount(): float;

    /** Progress towards the threshold, 0–100. */
    public function getPercent(): float;

    public function isThresholdReached(): bool;
}
