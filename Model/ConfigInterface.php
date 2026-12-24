<?php

declare(strict_types=1);

namespace Lillik\PriceDecimal\Model;

interface ConfigInterface
{
    /**
     * @return \Magento\Framework\App\Config\ScopeConfigInterface
     */
    public function getScopeConfig();

    /**
     * @return mixed
     */
    public function isEnable();

    /**
     * @return bool
     */
    public function canShowPriceDecimal();

    /**
     * @return int
     */
    public function getPricePrecision();
}
