<?php declare(strict_types=1);

    namespace InsRecentlyViewed\Subscriber;

    use SessionHandlerInterface;
    use Shopware\Core\Content\Cms\CmsPageEvents;
    use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsAnyFilter;
    use Symfony\Component\HttpFoundation\RequestStack;
    use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
    use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityLoadedEvent;
    use Shopware\Core\Defaults;
    use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityWrittenContainerEvent;
    use Symfony\Component\EventDispatcher\EventSubscriberInterface;
    use Shopware\Storefront\Page\Product\ProductPageLoadedEvent;
    use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
    use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
    use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
    use InsRecentlyViewed\Models\SessionHandling\SessionEntity;
    use Shopware\Core\System\SalesChannel\SalesChannelContext;
    use Shopware\Core\Content\Cms\Events\CmsPageLoadedEvent;
    use Shopware\Core\Framework\Struct\ArrayStruct;
    use Shopware\Core\Framework\Struct\Struct;
    use Shopware\Core\Content\Product\ProductCollection;
    use Shopware\Core\Content\Cms\Aggregate\CmsBlock\CmsBlockEntity;
    use Shopware\Core\System\SalesChannel\Entity\SalesChannelRepository;


    class AddProductData implements EventSubscriberInterface
    {
        private EntityRepository $sessionHandlerRepository;

        private SalesChannelRepository $productRepository;

        public array $token = [''];

        public function __construct(
            EntityRepository $sessionHandlerRepository,
            SalesChannelRepository $productRepository,
        )
        {
            $this->sessionHandlerRepository = $sessionHandlerRepository;
            $this->productRepository = $productRepository;
        }

        public static function getSubscribedEvents(): array
        {
            return [
                ProductPageLoadedEvent::class => 'onProductsLoaded',
                CmsPageLoadedEvent::class => 'onCmsPageLoadedEvent'
            ];
        }

        function onProductsLoaded(ProductPageLoadedEvent $event): void
        {
            $sessionId = $event->getRequest()->getSession()->getId();
            $session = $event->getRequest()->getSession();
            $context = $event->getContext();
            $token = $event->getSalesChannelContext()->getToken();
            $this->token[] = $token;
            $productIds = [];
            $criteria = new Criteria();
            $criteria->addAssociation('productIds');
            $criteria->addFilter(new EqualsFilter('token', $token));
            $result = $this->sessionHandlerRepository->search($criteria, $context)->first();
            if($result) {
                $productIds = $result->getProductIds();
            }
            $productId = $event->getPage()->getProduct()->getId();
            if(!in_array($productId, $productIds)) {
                array_push($productIds, $productId);
            }
            $this->sessionHandlerRepository->upsert([
                [
                    'token' => $token,
                    'sessionID' => $sessionId,
                    'productIds' => $productIds,
                ]
            ],$context);
        }

        public function onCmsPageLoadedEvent(CmsPageLoadedEvent $event): void
        {
            $pages = $event->getResult()->first();
            $token = $event->getSalesChannelContext()->getToken();
            $context = $event->getContext();
            $criteria = new Criteria();
            $criteria->addFilter(new EqualsFilter('token', $token));
            $result = $this->sessionHandlerRepository->search($criteria, $context)->first();
            if(!$result) {
                return;
            }
            $productIds = $result->getProductIds();

            if ($productIds) {
                    $criteria = new Criteria();
                    $criteria->setLimit(25);
                    $criteria->addAssociation('manufacturer');
                    $criteria->addFilter(new EqualsAnyFilter('id', $productIds));
                    $products = $this->productRepository->search($criteria, $event->getSalesChannelContext())->getEntities();
            } else {
                return;
            }
            foreach ($pages->getSections() as $section) {
                foreach ($section->getBlocks() as $block) {
                    if ($block->getType() === 'product-slider') {
                        foreach ($block->getSlots() as $slot) {
                            $value = $slot->getFieldConfig()->get('insRecentlyViewed')->getValue();
                            if($value == true) {
                                $block->addExtension('recentlyViewed', $products);
                            }
                        }
                    }
                }
            }
//            foreach ($pages->getSections() as $section) {
//                $productBlocks = $section->getBlocks()->filter(function (CmsBlockEntity $blockEntity) {
//                    return $blockEntity->getType() === 'product-slider';
//                });
//                $productBlocks->addExtension('recentlyViewed',$products);
//                if (count($productBlocks->getElements())) {
//
//                    //get slots from product slider,get manufacturer id and also add manufacturer
//                    $productslot =$productBlocks->getSlots()->filter(function(CmsSlotEntity $productslots){
//                        return $productslots->getType() ==='product-slider';
//                    });
////                    $productslot->assign(['recentlyViewed',$products]);
////                    var_dump($productslot);
////                    var_dump($productslot);
////                    $productslot->set();
//                }
//            }
        }
    }