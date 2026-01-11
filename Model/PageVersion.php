<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Model;

use Magento\Framework\Model\AbstractModel;

class PageVersion extends AbstractModel
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Grinet\CmsVersion\Model\ResourceModel\PageVersion::class);
    }
}
