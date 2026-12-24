<?php

declare(strict_types=1);

namespace Lillik\PriceDecimal\Model\Plugin;

class Currency extends PriceFormatPluginAbstract
{

    /**
     * {@inheritdoc}
     *
     * @param \Magento\Framework\CurrencyInterface $subject
     * @param array                                ...$args
     *
     * @return array
     */
    public function beforeToCurrency(
        $subject,
        ...$arguments
    ) {
        if ($this->getConfig()->isEnable()) {
            $options = isset($arguments[1]) && is_array($arguments[1]) ? $arguments[1] : [];
            $options['precision'] = $subject->getPricePrecision();
            $arguments[1] = $options;
        }
        return $arguments;
    }
}
