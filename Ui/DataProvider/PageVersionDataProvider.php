<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Ui\DataProvider;

use Grinet\CmsVersion\Model\ResourceModel\PageVersion\CollectionFactory;
use Magento\Framework\App\RequestInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class PageVersionDataProvider extends AbstractDataProvider
{
    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param RequestInterface $request
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        RequestInterface $request,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
        $this->collection = $collectionFactory->create();
        $this->request = $request;
    }

    /**
     * @return array
     */
    public function getData()
    {
        $pageId = $this->request->getParam('page_id');
        if ($pageId) {
            $this->collection->addFieldToFilter('page_id', $pageId);
        }
        
        $items = $this->collection->toArray();
        return [
            'totalRecords' => $this->collection->getSize(),
            'items' => array_values($items['items'])
        ];
    }
}
