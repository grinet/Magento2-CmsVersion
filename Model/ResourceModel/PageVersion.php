<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class PageVersion extends AbstractDb
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init('cms_page_version', 'version_id');
    }
}
