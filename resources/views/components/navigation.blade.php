<ul class="site-header__nav"
    :class="{'site-header__nav--desktop': !showOnMobile, 'site-header__nav--mobile': showOnMobile}"
    x-data="{active: location.pathname, showOnMobile: {{ $showOnMobile }}}">
    <li>
        <a href="{{ route('home') }}" class="site-header__nav__link" :class="{ 'active': active === '/' }">Home</a>
    </li>
    <li>
        <a href="{{ route('products') }}" class="site-header__nav__link" :class="{ 'active': active === '/products' }">
            Products
        </a>
    </li>
    <li>
        <a href="{{ route('contact') }}" class="site-header__nav__link"
            :class="{ 'active': active === '/contact' }">Contact</a>
    </li>
</ul>
