<?php
namespace Anymarket\Anymarket\Plugin;

use Anymarket\Anymarket\Model\ConnectorAuthorizer;

/**
 * Keeps the connector payment method available only to the connector integration.
 */
class AnymarketPaymentConnectorGuard
{
    /**
     * @var ConnectorAuthorizer
     */
    private $connectorAuthorizer;

    /**
     * @param ConnectorAuthorizer $connectorAuthorizer
     */
    public function __construct(ConnectorAuthorizer $connectorAuthorizer)
    {
        $this->connectorAuthorizer = $connectorAuthorizer;
    }

    /**
     * The guard runs only when the method was already considered available.
     *
     * @param \Anymarket\Anymarket\Model\Anymarketpayment $subject
     * @param bool $result
     * @return bool
     */
    public function afterIsAvailable($subject, $result)
    {
        return $result && $this->connectorAuthorizer->isTrustedConnectorRequest();
    }
}
