<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Controller\Adminhtml\Version;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Grinet\CmsVersion\Model\PageVersionFactory;
use Magento\Cms\Api\PageRepositoryInterface;
use Magento\Framework\Controller\Result\RedirectFactory;

class RestorePage extends Action
{
    /**
     * Authorization level of a basic admin session
     */
    const ADMIN_RESOURCE = 'Grinet_CmsVersion::restore';

    /**
     * @var PageVersionFactory
     */
    protected $pageVersionFactory;

    /**
     * @var PageRepositoryInterface
     */
    protected $pageRepository;

    /**
     * @param Context $context
     * @param PageVersionFactory $pageVersionFactory
     * @param PageRepositoryInterface $pageRepository
     */
    public function __construct(
        Context $context,
        PageVersionFactory $pageVersionFactory,
        PageRepositoryInterface $pageRepository
    ) {
        parent::__construct($context);
        $this->pageVersionFactory = $pageVersionFactory;
        $this->pageRepository = $pageRepository;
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
            return $resultRedirect->setPath('cms/page/index');
        }

        try {
            $version = $this->pageVersionFactory->create()->load($versionId);
            if (!$version->getId()) {
                throw new \Exception(__('Version not found.'));
            }

            $pageId = $version->getPageId();
            $page = $this->pageRepository->getById($pageId);
            
            $data = $version->getData();
            // Remove version specific fields
            unset($data['version_id']);
            unset($data['admin_id']);
            unset($data['admin_user']);
            unset($data['admin_ip']);
            unset($data['cms_version_created_at']);
            
            // Handle store IDs
            if (isset($data['store_ids'])) {
                $data['stores'] = explode(',', $data['store_ids']);
                unset($data['store_ids']);
            }

            $page->setData($data);
            $this->pageRepository->save($page);

            $this->messageManager->addSuccessMessage(__('The page has been restored to the selected version.'));
            return $resultRedirect->setPath('cms/page/edit', ['page_id' => $pageId]);
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            return $resultRedirect->setPath('cms/page/index');
        }
    }
}
