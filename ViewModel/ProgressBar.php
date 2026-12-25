<?php
declare(strict_types=1);

namespace Priyanshu\FreeShippingProgress\ViewModel;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\Phrase;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Priyanshu\FreeShippingProgress\Api\Data\ProgressInterface;
use Priyanshu\FreeShippingProgress\Api\FreeShippingProgressInterface;
use Priyanshu\FreeShippingProgress\Model\Config;

class ProgressBar implements ArgumentInterface
{
    public function __construct(
        private readonly CheckoutSession $checkoutSession,
        private readonly FreeShippingProgressInterface $progressService,
        private readonly Config $config,
        private readonly PriceCurrencyInterface $priceCurrency
    ) {
    }

    public function isEnabled(): bool
    {
        return $this->config->isEnabled() && $this->getCartSubtotal() > 0;
    }

    public function getProgress(): ProgressInterface
    {
        return $this->progressService->getProgress($this->getCartSubtotal());
    }

    public function getMessage(): Phrase
    {
        $progress = $this->getProgress();

        if ($progress->isThresholdReached()) {
            return __($this->config->getSuccessMessage());
        }

        return __(
            $this->config->getProgressMessage(),
            $this->priceCurrency->format($progress->getRemainingAmount(), false)
        );
    }

    private function getCartSubtotal(): float
    {
        $quote = $this->checkoutSession->getQuote();

        return $quote ? (float)$quote->getSubtotal() : 0.0;
    }
}
