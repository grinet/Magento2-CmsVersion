<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Model\ResourceModel\BlockVersion;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Grinet\CmsVersion\Model\BlockVersion::class,
            \Grinet\CmsVersion\Model\ResourceModel\BlockVersion::class
        );
    }
}
