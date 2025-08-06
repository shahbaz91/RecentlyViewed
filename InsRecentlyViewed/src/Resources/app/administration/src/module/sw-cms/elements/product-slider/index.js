import './config';

let productConfig = Shopware.Service('cmsService').getCmsElementConfigByName('product-slider');

productConfig.defaultConfig.description = {
    source: 'static',
    value: false,
};
productConfig.defaultConfig.insRecentlyViewed = {
    source:'static',
    value: false,
};
productConfig.defaultConfig.products = {
    source: 'static',
    value: [],
    required: false,
    entity: {
        name: 'product',
        criteria: new Shopware.Data.Criteria(1, 25).addAssociation('cover'),
    },
};
Shopware.Service('cmsService').registerCmsElement(productConfig);