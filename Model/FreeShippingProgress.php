<?php
declare(strict_types=1);

namespace MageKraft\FreeShippingProgress\Model;

use MageKraft\FreeShippingProgress\Api\Data\ProgressInterface;
use MageKraft\FreeShippingProgress\Api\FreeShippingProgressInterface;
use MageKraft\FreeShippingProgress\Model\Data\Progress;

class FreeShippingProgress implements FreeShippingProgressInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly Calculator $calculator
    ) {
    }

    public function getProgress(float $subtotal, ?int $storeId = null): ProgressInterface
    {
        $result = $this->calculator->calculate(
            $subtotal,
            $this->config->getThreshold($storeId)
        );

        return new Progress(
            $result['subtotal'],
            $result['threshold'],
            $result['remaining'],
            $result['percent'],
            $result['reached']
        );
    }
}
