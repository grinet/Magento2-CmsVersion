<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Plugin\Cms;

use Magento\Cms\Api\PageRepositoryInterface;
use Magento\Cms\Api\Data\PageInterface;
use Grinet\CmsVersion\Model\PageVersionFactory;
use Grinet\CmsVersion\Helper\AdminData;
use Magento\Cms\Model\PageFactory;

class PageSavePlugin
{
    /**
     * @var PageVersionFactory
     */
    protected $pageVersionFactory;

    /**
     * @var AdminData
     */
    protected $adminData;

    /**
     * @var PageFactory
     */
    protected $pageFactory;

    /**
     * @var array
     */
    protected static $processedIds = [];

    /**
     * @param PageVersionFactory $pageVersionFactory
     * @param AdminData $adminData
     * @param PageFactory $pageFactory
     */
    public function __construct(
        PageVersionFactory $pageVersionFactory,
        AdminData $adminData,
        PageFactory $pageFactory
    ) {
        $this->pageVersionFactory = $pageVersionFactory;
        $this->adminData = $adminData;
        $this->pageFactory = $pageFactory;
    }

    /**
     * @param PageRepositoryInterface $subject
     * @param PageInterface $page
     * @return array
     */
    public function beforeSave(PageRepositoryInterface $subject, PageInterface $page)
    {
        if ($page->getId() && !isset(self::$processedIds[$page->getId()])) {
            self::$processedIds[$page->getId()] = true;
            try {
                // Load the current data from DB before it's updated
                $currentPage = $this->pageFactory->create()->load($page->getId());
                
                if ($currentPage->getId()) {
                    $version = $this->pageVersionFactory->create();
                    $data = $currentPage->getData();
                    
                    // Remove primary key of the original table to avoid confusion
                    // but we store it in page_id column
                    $data['page_id'] = $currentPage->getId();
                    unset($data['version_id']); // Just in case
                    
                    // Add admin metadata
                    $data['admin_id'] = $this->adminData->getAdminId();
                    $data['admin_user'] = $this->adminData->getAdminUser();
                    $data['admin_ip'] = $this->adminData->getAdminIp();
                    $data['cms_version_created_at'] = date('Y-m-d H:i:s');
                    
                    // Handle store IDs
                    $storeIds = $currentPage->getStoreId();
                    if (is_array($storeIds)) {
                        $data['store_ids'] = implode(',', $storeIds);
                    } else {
                        $data['store_ids'] = $storeIds;
                    }

                    $version->setData($data);
                    $version->save();
                }
            } catch (\Exception $e) {
                // Log error or ignore to not block the main save process
            }
        }
        return [$page];
    }
}
