<?php
/**
 * @author Grinet
 * @copyright Copyright (c) Grinet
 * @package Grinet_CmsVersion
 */

namespace Grinet\CmsVersion\Ui\DataProvider;

use Grinet\CmsVersion\Model\ResourceModel\BlockVersion\CollectionFactory;
use Magento\Framework\App\RequestInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class BlockVersionDataProvider extends AbstractDataProvider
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
        $blockId = $this->request->getParam('block_id');
        if ($blockId) {
            $this->collection->addFieldToFilter('block_id', $blockId);
        }
        
        $items = $this->collection->toArray();
        return [
            'totalRecords' => $this->collection->getSize(),
            'items' => array_values($items['items'])
        ];
    }
}
