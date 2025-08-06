    import template from './sw-cms-el-config-product-slider.html.twig';

    const{ Mixin} = Shopware;
    const { EntityCollection ,Criteria } = Shopware.Data;
    Shopware.Component.override('sw-cms-el-config-product-slider',{
        template,

        compatConfig: Shopware.compatConfig,

        inject: [
            'repositoryFactory',
            'feature',
        ],

        mixins: [
            Mixin.getByName('cms-element')
        ],

        data(){
            return{
                productCollection: null,
                productStream: null,
                showProductStreamPreview: false,
                productId : null,

                // Temporary values to store the previous selection in case the user changes the assignment type.
                tempProductIds: [],
                tempStreamId: null,
            }
        },
        computed: {
            productAssignmentTypes() {
                const superCallResult = this.$super('productAssignmentTypes');
                return [
                    {
                        label: this.$tc('InsRecentlyViewed.productSlider.productsNumber'),
                        value: 'default',
                    },
                    ...superCallResult,
                ];
            },
            productRepository(){
                return this.repositoryFactory.create('product');
            }
        },

        created() {
            this.createdComponent();
        },

        methods:{
            createdComponent() {
                this.initElementConfig('product-slider');
                this.productCollection = new EntityCollection('/product', 'product', Shopware.Context.api);

                if (this.element.config.products.value.length <= 0 ) {
                    return;
                }

                if (this.element.config.products.source === 'product_stream') {
                    this.loadProductStream();
                } else {
                    const criteria = new Criteria(1, 100);
                    criteria.addAssociation('cover');
                    criteria.addAssociation('options.group');
                    criteria.setIds(this.element.config.products.value);

                    this.productRepository
                        .search(criteria, {
                            ...Shopware.Context.api,
                            inheritance: true,
                        })
                        .then((result) => {
                            this.productCollection = result;
                        });
                }
                this.$emit('element-update', this.element);
            },
             onChangeAssignmentType(type) {
                 if (type === 'product_stream') {
                    this.tempProductIds = this.element.config.products.value;
                    this.element.config.products.value = this.tempStreamId;
                     this.element.config.insRecentlyViewed.value = false;
                }else if(type === 'default'){
                     this.element.config.insRecentlyViewed.value = true;
                } else {
                    this.tempStreamId = this.element.config.products.value;
                    this.element.config.products.value = this.tempProductIds;
                     this.element.config.insRecentlyViewed.value = false;
                }
                 this.$emit('element-update', this.element);
            }
        }
    });