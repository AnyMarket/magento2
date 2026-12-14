<?php
namespace Anymarket\Anymarket\Model;

use Magento\Authorization\Model\UserContextInterface;
use Magento\Framework\AuthorizationInterface;

/**
 * Decides whether the current request is made by the connector integration.
 */
class ConnectorAuthorizer
{
    /**
     * ACL resource required by the module API routes (see etc/acl.xml and etc/webapi.xml).
     */
    const RESOURCE = 'Anymarket_Anymarket::api';

    /**
     * @var UserContextInterface
     */
    private $userContext;

    /**
     * @var AuthorizationInterface
     */
    private $authorization;

    /**
     * @param UserContextInterface $userContext
     * @param AuthorizationInterface $authorization
     */
    public function __construct(
        UserContextInterface $userContext,
        AuthorizationInterface $authorization
    ) {
        $this->userContext = $userContext;
        $this->authorization = $authorization;
    }

    /**
     * True only for an Integration that holds the module API resource.
     * Admin, customer and guest are never trusted.
     *
     * @return bool
     */
    public function isTrustedConnectorRequest()
    {
        if ((int) $this->userContext->getUserType() !== UserContextInterface::USER_TYPE_INTEGRATION) {
            return false;
        }
        return (bool) $this->authorization->isAllowed(self::RESOURCE);
    }
}
