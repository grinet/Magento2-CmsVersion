<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Helper;

use Magento\Backend\Model\Auth\Session;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;

class AdminData
{
    /**
     * @var Session
     */
    protected $authSession;

    /**
     * @var RemoteAddress
     */
    protected $remoteAddress;

    /**
     * @param Session $authSession
     * @param RemoteAddress $remoteAddress
     */
    public function __construct(
        Session $authSession,
        RemoteAddress $remoteAddress
    ) {
        $this->authSession = $authSession;
        $this->remoteAddress = $remoteAddress;
    }

    /**
     * @return int|null
     */
    public function getAdminId()
    {
        $user = $this->authSession->getUser();
        return $user ? $user->getId() : null;
    }

    /**
     * @return string|null
     */
    public function getAdminUser()
    {
        $user = $this->authSession->getUser();
        return $user ? $user->getUsername() : null;
    }

    /**
     * @return string
     */
    public function getAdminIp()
    {
        return $this->remoteAddress->getRemoteAddress();
    }
}
