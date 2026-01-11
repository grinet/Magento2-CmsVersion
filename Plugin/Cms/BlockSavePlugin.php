<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Plugin\Cms;

use Magento\Cms\Api\BlockRepositoryInterface;
use Magento\Cms\Api\Data\BlockInterface;
use Grinet\CmsVersion\Model\BlockVersionFactory;
use Grinet\CmsVersion\Helper\AdminData;
use Magento\Cms\Model\BlockFactory;

class BlockSavePlugin
{
    /**
     * @var BlockVersionFactory
     */
    protected $blockVersionFactory;

    /**
     * @var AdminData
     */
    protected $adminData;

    /**
     * @var BlockFactory
     */
    protected $blockFactory;

    /**
     * @var array
     */
    protected static $processedIds = [];

    /**
     * @param BlockVersionFactory $blockVersionFactory
     * @param AdminData $adminData
     * @param BlockFactory $blockFactory
     */
    public function __construct(
        BlockVersionFactory $blockVersionFactory,
        AdminData $adminData,
        BlockFactory $blockFactory
    ) {
        $this->blockVersionFactory = $blockVersionFactory;
        $this->adminData = $adminData;
        $this->blockFactory = $blockFactory;
    }

    /**
     * @param BlockRepositoryInterface $subject
     * @param BlockInterface $block
     * @return array
     */
    public function beforeSave(BlockRepositoryInterface $subject, BlockInterface $block)
    {
        if ($block->getId() && !isset(self::$processedIds[$block->getId()])) {
            self::$processedIds[$block->getId()] = true;
            try {
                // Load the current data from DB before it's updated
                $currentBlock = $this->blockFactory->create()->load($block->getId());
                
                if ($currentBlock->getId()) {
                    $version = $this->blockVersionFactory->create();
                    $data = $currentBlock->getData();
                    
                    $data['block_id'] = $currentBlock->getId();
                    unset($data['version_id']);
                    
                    $data['admin_id'] = $this->adminData->getAdminId();
                    $data['admin_user'] = $this->adminData->getAdminUser();
                    $data['admin_ip'] = $this->adminData->getAdminIp();
                    $data['cms_version_created_at'] = date('Y-m-d H:i:s');
                    
                    $storeIds = $currentBlock->getStoreId();
                    if (is_array($storeIds)) {
                        $data['store_ids'] = implode(',', $storeIds);
                    } else {
                        $data['store_ids'] = $storeIds;
                    }

                    $version->setData($data);
                    $version->save();
                }
            } catch (\Exception $e) {
                // Log error
            }
        }
        return [$block];
    }
}
