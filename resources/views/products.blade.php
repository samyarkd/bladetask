@extends('layouts.app')

@php
    $widgetProps = [
        'heading' => 'React Stats',
        'initialCount' => 5,
    ];
@endphp

@section('content')
    <script>
        (function registerProductsContext() {
            const register = () => {
                Alpine.data('productscontext', () => ({
                    products: @json($data),
                    modalProductId: null,


                    get cartItems() {
                        const cart = this.cart
                        const products = this.products

                        return products.filter(p => cart.includes(p.id))
                    },

                    get total() {
                        const cart = this.cart
                        const products = this.products

                        return Math.round((products.filter(p => cart.includes(p.id)).reduce((p, c) => p + c.price, 0) * 100)) / 100
                    },

                    get modalProduct() {
                        const modalProductId = this.modalProductId
                        return this.products.find(p => p.id === modalProductId)
                    },

                    addToCart(pId, e) {
                        e.stopPropagation()
                        if (!this.cart.includes(pId)) {
                            this.cart.push(pId)
                        }
                    },

                    removeFromCart(pId, e) {
                        e.stopPropagation()
                        if (this.cart.includes(pId)) {
                            this.cart = this.cart.filter(id => id !== pId)
                        }
                    }
                }));
            };

            if (window.Alpine) {
                register();
            } else {
                document.addEventListener('alpine:init', register);
            }
        })();
    </script>
    <div class="content-grid" x-data="productscontext">

        <!-- Products -->
        <section class="products">
            <template x-for="product in products">
                <div class="products__item" @click="modalProductId=product.id">
                    <div>
                        <!-- image -->
                        <img loading="lazy" :alt="product.title" :src="product.image" />
                        <!-- title -->
                        <h2 class="section-title" x-text="product.title"></h2>
                        <!-- price and like -->
                        <div class="products__item--like">
                            <p x-text="'$'+product.price"></p>
                            <div data-react-component="LikeButton"
                                data-react-props='@json(["iconSvg" => svg("css-heart")->toHtml()])'></div>
                        </div>
                        <!-- desc -->
                        <p class="section-subtitle" x-text="product.description"></p>
                    </div>

                    <!-- Actions -->
                    <button x-show="!cart.includes(product.id)" class="button button--dark"
                        @click="addToCart(product.id, $event)">Add to
                        cart</button>

                    <button x-show="cart.includes(product.id)" class="button "
                        @click="removeFromCart(product.id, $event)">Remove
                        from cart</button>
                </div>
            </template>
            <!-- backdrop -->
            <div x-show="modalProductId !== null" class="products__modal--backdrop"></div>
            <!-- modal -->
            <div x-show="modalProductId !== null" class="products__modal" @click.outside="modalProductId=null">
                <img :src="modalProduct?.image" :alt="modalProduct?.title" />
                <div>
                    <h2 x-text="modalProduct?.title"></h2>
                    <p x-text="'$' + modalProduct?.price"></p>
                    <button x-show="!cart.includes(modalProduct.id)" class="button button--dark"
                        @click="addToCart(modalProduct.id, $event)">Add to
                        cart</button>

                    <button x-show="cart.includes(modalProduct.id)" class="button "
                        @click="removeFromCart(modalProduct.id, $event)">Remove
                        from cart</button>
                    <p x-text="modalProduct?.description"></p>
                </div>
            </div>
        </section>

        <!-- Cart Items -->
        <aside class="cart">
            <div class="cart__heading">
                <h2>Cart Items</h2>
                <span x-text="'$' + total"></span>
            </div>
            <hr />
            <div class="cart__list">
                <template x-for="item in cartItems">
                    <div class="cart__list--item">
                        <div>
                            <h5 x-text="item.title"></h5>
                            <span x-text="'$'+item.price"></span>
                        </div>
                        <button @click="removeFromCart(item.id, $event)" class="button button--icon">
                            <x-css-trash />
                        </button>
                    </div>
                </template>
            </div>
        </aside>
    </div>
@endsection
