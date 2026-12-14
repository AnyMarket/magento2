<?php
namespace Anymarket\Anymarket\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Store\Model\ScopeInterface;

class CollectTotalsAfter implements ObserverInterface
{
    /**
     * @var ObjectManagerInterface
     */
    protected $_objectManager;

    /**
     * @var \Anymarket\Anymarket\Model\ConnectorAuthorizer
     */
    protected $connectorAuthorizer;

    /**
     * @param \Magento\Framework\ObjectManagerInterface $objectManager
     * @param \Anymarket\Anymarket\Model\ConnectorAuthorizer $connectorAuthorizer
     */
    public function __construct(
        \Magento\Framework\ObjectManagerInterface $objectManager,
        \Anymarket\Anymarket\Model\ConnectorAuthorizer $connectorAuthorizer
    )
    {
        $this->_objectManager = $objectManager;
        $this->connectorAuthorizer = $connectorAuthorizer;
    }

    /**
     * customer register event handler
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return void
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $totals = $observer->getData('total');
        $quote  = $observer->getData('quote');

        $shipPrefix = $quote->getShippingAddress()->getPrefix();
        $pos = strpos((string) $shipPrefix, 'ANYMARKET');
        if ($pos === false) {
            return $this;
        }

        if (!$this->connectorAuthorizer->isTrustedConnectorRequest()) {
            return $this;
        }

        //grand total
        $quoteGrandTotal     = $quote->getGrandTotal();
        $quoteBaseGrandTotal = $quote->getBaseGrandTotal();

        $totals->setGrandTotal($quoteGrandTotal);
        $totals->setBaseGrandTotal($quoteBaseGrandTotal);

        //shipp amount
        $shipAmount     = $quote->getShippingAddress()->getShippingAmount();
        $shipBaseAmount = $quote->getShippingAddress()->getBaseShippingAmount();

        $taxAmount     = $quote->getShippingAddress()->getTaxAmount();
        $baseTaxAmount = $quote->getShippingAddress()->getBaseTaxAmount();

        $totals->setTaxAmount($taxAmount);
        $totals->setBaseTaxAmount($baseTaxAmount);

        $totals->setShippingAmount($shipAmount);
        $totals->setBaseShippingAmount($shipBaseAmount);
        return $this;
    }

}
