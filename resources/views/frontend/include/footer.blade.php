<!-- Footer Section Start -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand">
                <img class="footer-logo" src="{{ asset($settings->dark_logo) }}" alt="Dhaka Food Service" />
                <p>{{ $settings->product_overview }}</p>
            </div>

            <div class="footer-widget">
                <h4 class="footer-title">Best Selling Products</h4>
                <ul class="product-mini-list">
                    @forelse($bestseller as $product)
                    <li>
                        <img src="{{ asset($product->image->image) }}" alt="Mini" />
                        <div>
                            <span class="name">{{ $product->name }}</span>
{{--                            <span class="price">৳ 630.00</span>--}}
                        </div>
                    </li>
                    @empty
                    @endforelse
                </ul>
            </div>

            <div class="footer-widget">
                <h4 class="footer-title">Useful Links</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('shop') }}">Shop</a></li>
                    <li><a href="{{ route('dashboard') }}">My account</a></li>
                    @forelse($pages as $page)
                    <li>
                        <a href="{{ route('info', $page->slug) }}">{{ $page->title }}</a>
                    </li>
                    @empty
                    @endforelse
                </ul>
            </div>

            <div class="footer-widget">
                <h4 class="footer-title">Contact Info</h4>
                <ul class="contact-list">
                    <li>Address: {{ $contact->address }}</li>
                    <li>Email: {{ $contact->email }}</li>
                    <li>Call: {{ $contact->phone }}</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>CopyRight © 2025 Reserved | {{ $settings->name }} | Developed by <a href="https://danpite.tech">Danpite.Tech</a></p>
            <div class="footer-payments">
                <img src="https://dhakafoodservice.com/wp-content/uploads/2025/06/SSLCOMMERZ_Pay_With_logo_All_Size_Aug_21-02_1_2048x-700x82-1.webp" alt="Payment Methods" />
            </div>
        </div>
    </div>
</footer>
<!-- Footer Section End -->

<!-- Bottom Mobile Navigation Start -->
<nav class="bottom-nav">
    <ul class="bottom-nav-list">
        <li class="bottom-nav-item">
            <a href="{{ route('index') }}" class="bottom-nav-link active">
                <i class="bi bi-house-fill"></i>
                <span>Home</span>
            </a>
        </li>
        <li class="bottom-nav-item">
            <a href="{{  route('shop') }}" class="bottom-nav-link">
                <i class="bi bi-shop"></i>
                <span>Shop</span>
            </a>
        </li>
        <li class="bottom-nav-item">
            <a href="javascript:void(0)" class="bottom-nav-link cart-box">
                <i class="bi bi-bag-fill"></i>
                <span>Cart</span>
                <span class="nav-badge">{{ Cart::instance('shopping')->count() ?? 0 }}</span>
            </a>
        </li>

        <li class="bottom-nav-item">
            <a href="{{ route('dashboard') }}" class="bottom-nav-link">
                <i class="bi bi-person-fill"></i>
                <span>My account</span>
            </a>
        </li>
    </ul>
</nav>
<!-- Bottom Mobile Navigation End -->
