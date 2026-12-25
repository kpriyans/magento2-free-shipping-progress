<?php
declare(strict_types=1);

namespace Priyanshu\FreeShippingProgress\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_PATH_ENABLED = 'priyanshu_freeshippingprogress/general/enabled';
    private const XML_PATH_THRESHOLD = 'priyanshu_freeshippingprogress/general/threshold';
    private const XML_PATH_PROGRESS_MESSAGE = 'priyanshu_freeshippingprogress/general/progress_message';
    private const XML_PATH_SUCCESS_MESSAGE = 'priyanshu_freeshippingprogress/general/success_message';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function getThreshold(?int $storeId = null): float
    {
        return (float)$this->scopeConfig->getValue(
            self::XML_PATH_THRESHOLD,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function getProgressMessage(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(
            self::XML_PATH_PROGRESS_MESSAGE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function getSuccessMessage(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(
            self::XML_PATH_SUCCESS_MESSAGE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
