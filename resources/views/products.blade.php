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

                    addToCart(pId, e) {
                        e.stopPropagation()
                        if (!this.cart.includes(pId)) {
                            this.cart.push(pId)
                        }
                    },

                    removeFromCart(pId) {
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
                <div class="products__item">
                    <div>
                        <!-- image -->
                        <img loading="lazy" :alt="product.title" :src="product.image" />
                        <!-- title -->
                        <h2 class="section-title" x-text="product.title"></h2>
                        <!-- price -->
                        <p x-text="'$'+product.price"></p>
                        <!-- desc -->
                        <p class="section-subtitle" x-text="product.description"></p>
                    </div>
                    <button x-show="!cart.includes(product.id)" class="button button--dark"
                        @click="addToCart(product.id, $event)">Add to
                        cart</button>

                    <button x-show="cart.includes(product.id)" class="button " @click="removeFromCart(product.id)">Remove
                        from cart</button>
                </div>
            </template>
        </section>

        <!-- Cart Items -->
        <aside class="cart">
            <div class="cart__heading">
                <h1>Cart Items</h1>
                <span
                    x-text="'$' + Math.round((products.filter(p => cart.includes(p.id)).reduce((p,c) => p + c.price, 0)*100))/100"></span>
            </div>
            <hr />
            <div class="cart__list">
                <template x-for="item in products">
                    <div class="cart__list--item" x-transition x-show="cart.includes(item.id)">
                        <div>
                            <h5 x-text="item.title"></h5>
                            <span x-text="'$'+item.price"></span>
                        </div>
                        <button @click="removeFromCart(item.id)" class="button button--icon">
                            <x-css-trash />
                        </button>
                    </div>
                </template>
            </div>
        </aside>
    </div>
@endsection
