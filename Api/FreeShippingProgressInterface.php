<?php
declare(strict_types=1);

namespace Priyanshu\FreeShippingProgress\Api;

use Priyanshu\FreeShippingProgress\Api\Data\ProgressInterface;

/**
 * Service contract: calculate free-shipping progress for a cart subtotal.
 */
interface FreeShippingProgressInterface
{
    /**
     * @param float $subtotal Cart subtotal in store currency.
     * @param int|null $storeId Store scope for threshold config; null = current store.
     */
    public function getProgress(float $subtotal, ?int $storeId = null): ProgressInterface;
}
