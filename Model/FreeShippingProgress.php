<?php
declare(strict_types=1);

namespace Priyanshu\FreeShippingProgress\Model;

use Priyanshu\FreeShippingProgress\Api\Data\ProgressInterface;
use Priyanshu\FreeShippingProgress\Api\FreeShippingProgressInterface;
use Priyanshu\FreeShippingProgress\Model\Data\Progress;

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
