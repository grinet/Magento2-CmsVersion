<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Controller\Adminhtml\Version;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Grinet\CmsVersion\Model\BlockVersionFactory;
use Magento\Cms\Api\BlockRepositoryInterface;

class RestoreBlock extends Action
{
    /**
     * Authorization level of a basic admin session
     */
    const ADMIN_RESOURCE = 'Grinet_CmsVersion::restore';

    /**
     * @var BlockVersionFactory
     */
    protected $blockVersionFactory;

    /**
     * @var BlockRepositoryInterface
     */
    protected $blockRepository;

    /**
     * @param Context $context
     * @param BlockVersionFactory $blockVersionFactory
     * @param BlockRepositoryInterface $blockRepository
     */
    public function __construct(
        Context $context,
        BlockVersionFactory $blockVersionFactory,
        BlockRepositoryInterface $blockRepository
    ) {
        parent::__construct($context);
        $this->blockVersionFactory = $blockVersionFactory;
        $this->blockRepository = $blockRepository;
    }

    /**
     * @return \Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        $versionId = $this->getRequest()->getParam('version_id');
        $resultRedirect = $this->resultRedirectFactory->create();
        
        if (!$versionId) {
            $this->messageManager->addErrorMessage(__('Invalid version ID.'));
            return $resultRedirect->setPath('cms/block/index');
        }

        try {
            $version = $this->blockVersionFactory->create()->load($versionId);
            if (!$version->getId()) {
                throw new \Exception(__('Version not found.'));
            }

            $blockId = $version->getBlockId();
            $block = $this->blockRepository->getById($blockId);
            
            $data = $version->getData();
            unset($data['version_id']);
            unset($data['admin_id']);
            unset($data['admin_user']);
            unset($data['admin_ip']);
            unset($data['cms_version_created_at']);
            
            if (isset($data['store_ids'])) {
                $data['stores'] = explode(',', $data['store_ids']);
                unset($data['store_ids']);
            }

            $block->setData($data);
            $this->blockRepository->save($block);

            $this->messageManager->addSuccessMessage(__('The block has been restored to the selected version.'));
            return $resultRedirect->setPath('cms/block/edit', ['block_id' => $blockId]);
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            return $resultRedirect->setPath('cms/block/index');
        }
    }
}
