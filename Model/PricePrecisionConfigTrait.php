<?php

declare(strict_types=1);

namespace Lillik\PriceDecimal\Model;

trait PricePrecisionConfigTrait
{


    /**
     * @return \Lillik\PriceDecimal\Model\ConfigInterface
     */
    public function getConfig()
    {
        return $this->moduleConfig;
    }

    /**
     * @return int|mixed
     */
    public function getPricePrecision(): int
    {
        if ($this->getConfig()->canShowPriceDecimal()) {
            return (int) $this->getConfig()->getPricePrecision();
        }

        return 0;
    }
}
