<?php

/**
 * DISCLAIMER
 * Do not edit or add to this file if you wish to upgrade this module to newer
 * versions in the future.
 *
 * @category  Smile
 * @package   Smile\RetailerService
 * @author    Fanny DECLERCK <fadec@smile.fr>
 * @copyright 2019 Smile
 * @license   Open Software License ("OSL") v. 3.0
 */

declare(strict_types=1);

namespace Smile\RetailerService\Controller\Adminhtml\Service;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Smile\RetailerService\Controller\Adminhtml\AbstractService;

/**
 * Retailer Service Creation Controller
 *
 * @category Smile
 * @package  Smile\RetailerService
 * @author   Fanny DECLERCK <fadec@smile.fr>
 */
class Create extends AbstractService implements HttpGetActionInterface
{
    /**
     * @inheritdoc
     */
    public function execute()
    {
        $this->coreRegistry->register("current_service", $this->serviceFactory->create([]));

        $resultPage = $this->createPage();

        $resultPage->setActiveMenu('Smile_RetailerService::retailer_service');
        $resultPage->getConfig()->getTitle()->prepend(__('New Retailer Service'));

        return $resultPage;
    }
}
