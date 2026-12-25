<?php
declare(strict_types=1);

namespace Priyanshu\FreeShippingProgress\Model\Data;

use Priyanshu\FreeShippingProgress\Api\Data\ProgressInterface;

class Progress implements ProgressInterface
{
    public function __construct(
        private readonly float $subtotal,
        private readonly float $threshold,
        private readonly float $remainingAmount,
        private readonly float $percent,
        private readonly bool $thresholdReached
    ) {
    }

    public function getSubtotal(): float
    {
        return $this->subtotal;
    }

    public function getThreshold(): float
    {
        return $this->threshold;
    }

    public function getRemainingAmount(): float
    {
        return $this->remainingAmount;
    }

    public function getPercent(): float
    {
        return $this->percent;
    }

    public function isThresholdReached(): bool
    {
        return $this->thresholdReached;
    }
}
