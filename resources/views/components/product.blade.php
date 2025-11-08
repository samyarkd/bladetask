<div class="products__item" @click="modalProductId={{ $product['id'] }}">
    <div>
        <!-- image -->
        <img loading="lazy" alt="{{ $product['title'] }}" src="{{ $product['image'] }}" />
        <!-- title -->
        <h2 class="section-title">{{ $product['title'] }}</h2>
        <!-- price and like -->
        <div class="products__item--like">
            <p>${{ $product['price'] }}</p>
            <div data-react-component="LikeButton" data-react-props='@json(["iconSvg" => svg("css-heart")->toHtml()])'>
            </div>
        </div>
        <!-- desc -->
        <p class="section-subtitle">{{ $product['description'] }}</p>
    </div>
    <!-- Actions -->
    <button x-show="!cart.includes({{ $product['id'] }})" class="button button--dark"
        @click="addToCart({{ $product['id'] }}, $event)">Add
        to
        cart</button>

    <button x-show="cart.includes({{ $product['id'] }})" class="button "
        @click="removeFromCart({{ $product['id'] }}, $event)">Remove
        from cart</button>
</div>
