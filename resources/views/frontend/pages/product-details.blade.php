@extends('frontend.layout.master')

@push('meta')
    <meta name="description"
          content="Online shopping in Bangladesh for beauty products, men, women, kids, fashion items, clothes, electronics, home appliances, gadgets, watch, many more.">
    <meta name="keywords"
          content="rajshop, online store bd, online shop bd, Organic fruits, Thai, UK, Korea, China, cosmetics, Jewellery, bags, dress, mobile, accessories, automation Products,">


    <meta itemprop="name" content="Best Online Shopping in Bangladesh | rajshop">
    <meta itemprop="description"
          content="Best online shopping in Bangladesh for beauty products, men, women, kids, fashion items, clothes, electronics, home appliances, gadgets, watch, many more.">
    <meta itemprop="image" content="{{ route('index') }}/{{ $settings->white_logo }}">

    <meta property="og:url" content="{{ route('index') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Best Online Shopping in Bangladesh | rajshop">
    <meta property="og:description"
          content="Online shopping in BD for beauty products, men, women, kids, fashion items, clothes, electronics, home appliances, gadgets, watch, many more.">
    <meta property="og:image" content="{{ route('index') }}/{{ $settings->white_logo }}">
    <meta property="image" content="{{ route('index') }}/{{ $settings->white_logo }}"/>
    <meta property="url" content="{{ route('index') }}">
    <meta itemprop="image" content="{{ route('index') }}/{{ $settings->white_logo }}">
    <meta property="twitter:card" content="{{ route('index') }}/{{ $settings->white_logo }}"/>
    <meta property="twitter:title" content="Best Online Shopping in Bangladesh | {{ $setting->name ?? '' }}"/>
    <meta property="twitter:url" content="{{ route('index') }}">
    <meta name="twitter:image" content="{{ route('index') }}/{{ $settings->white_logo }}">
@endpush

@push('css')

@endpush

@section('content')
    <!-- Product Details Section Start -->
    <section class="product-details">
        <div class="container">
            <!-- Breadcrumb -->
            <nav class="breadcrumb-nav">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">{{ $productdetails->category->name ?? '' }}</a></li>
                    <li class="breadcrumb-item active">{{ $productdetails->name ?? '' }}</li>
                </ol>
            </nav>

            <div class="product-wrapper">
                <!-- Product Image -->
                <div class="product-image">
                    <div class="image-container">
                        <img src="{{ asset($productdetails->image->image) }}" alt="পাবনার বিশেষ গাওয়া ঘি"
                             class="main-image"/>
                        <button class="zoom-btn" aria-label="Zoom Image">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </button>
                    </div>
                </div>

                <!-- Product Info -->

                <div class="product-info">


                    <h1 class="product-title">{{ $productdetails->name ?? '' }}</h1>

                    @if($productdetails->type == 0)

                        <div class="price-range">৳ {{ $productdetails->new_price }}</div>

                    @else
                        @if($productdetails->procolors->count() > 0)
                            @php
                                $minPrice = $productdetails->procolors->min('vPrice');
                                $maxPrice = $productdetails->procolors->max('vPrice');
                            @endphp

                            <div class="price-range">৳ {{ $minPrice }} – ৳ {{ $maxPrice }}</div>

                        @elseif($productdetails->prosizes->count() > 0)
                            @php
                                $minPrice = $productdetails->prosizes->min('SalePrice');
                                $maxPrice = $productdetails->prosizes->max('SalePrice');
                            @endphp

                            <div class="price-range">৳ {{ $minPrice }} – ৳ {{ $maxPrice }}</div>

                        @endif
                    @endif

                    <div class="pro-desc">
                        {!! $productdetails->description !!}
                    </div>

                    <!-- Weight Options -->
                    @if($productdetails->type == 0)

                    @else
                        @if($productdetails->procolors->count() > 0)

                            <div class="product-options">
                                <label class="option-label">কালার:</label>
                                <div class="color-options">
                                    @forelse($productdetails->procolors as $key=>$color)
                                        <button class="color-btn @if($key==0) active @endif"
                                                data-color="{{ $color->color }}"
                                                data-price="{{ $color->vPrice }}">{{ $color->color }}</button>
                                    @empty
                                    @endforelse
                                </div>
{{--                                <button class="clear-btn">✕ Clear</button>--}}
                            </div>
                        @endif


                        @if($productdetails->prosizes->count() > 0)
                            <div class="product-options">
                                <label class="option-label">পরিমাণ:</label>
                                <div class="weight-options">
                                    @forelse($productdetails->prosizes as $key=>$size)
                                        <button class="weight-btn @if($key==0) active @endif"
                                                data-weight="{{ $size->size }}"
                                                data-price="{{ $size->SalePrice }}">{{ $size->size }}</button>
                                    @empty
                                    @endforelse
                                </div>
{{--                                <button class="clear-btn">✕ Clear</button>--}}
                            </div>
                        @endif
                    @endif

                    <!-- Current Price -->
                    @if($productdetails->type == 0)

                        <div class="current-pricing">
                            <span class="original-price">৳ {{ $productdetails->old_price }}</span>
                            <span class="sale-price">৳ {{ $productdetails->new_price }}</span>
                        </div>

                    @else
                        @if($productdetails->procolors->count() > 0)
                            <div class="current-pricing">
                                <span class="sale-price">৳ {{ $productdetails->procolors->first()->vPrice }}</span>
                            </div>

                        @elseif($productdetails->prosizes->count() > 0)
                            <div class="current-pricing">
                                    <span class="sale-price">৳ {{ $productdetails->prosizes->first()->SalePrice }}</span>
                            </div>
                        @endif
                    @endif


                    <!-- Quantity Selector -->
                    <div class="quantity-section">
                        <div class="quantity-controls">
                            <button class="qty-btn minus">-</button>
                            <input type="number" class="qty-input" value="1" min="1"/>
                            <button class="qty-btn plus">+</button>
                        </div>

                        <div class="action-buttons">
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $productdetails->id }}">
                                <input type="hidden" name="qty" class="qty" min="1" value="1">

                                @if($productdetails->type == 0)

                                @else
                                    @if($productdetails->procolors->count() > 0)
                                        <input type="hidden" class="productColor" name="product_color" value="{{ $productdetails->procolors->first()->color }}">
                                    @endif

                                    @if($productdetails->prosizes->count() > 0)
                                        <input type="hidden" class="productSize" name="product_size" value="{{ $productdetails->prosizes->first()->size }}">
                                    @endif
                                @endif
                                <button class="add-to-cart-btn">ADD TO CART</button>

                            </form>

                            <form action="{{ route('buy-now') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $productdetails->id }}">
                                <input type="hidden" name="qty" class="qty" min="1" value="1">

                                @if($productdetails->type == 0)

                                @else
                                    @if($productdetails->procolors->count() > 0)
                                        <input type="hidden" class="productColor" name="product_color" value="{{ $productdetails->procolors->first()->color }}">
                                    @endif

                                    @if($productdetails->prosizes->count() > 0)
                                        <input type="hidden" class="productSize" name="product_size" value="{{ $productdetails->prosizes->first()->size }}">
                                    @endif
                                @endif
                                <button type="submit" class="buy-now-btn">BUY NOW</button>

                            </form>

                        </div>
                    </div>

                    <!-- Contact Buttons -->
                    <div class="contact-buttons">
                        <a href="tel:{{ $contact->phone ?? '' }}" class="contact-btn call-btn">
                            <i class="bi bi-telephone-fill"></i>
                            <span class="contact-text">Call us now</span>
                            <span class="contact-number">{{ $contact->phone ?? '' }}</span>
                        </a>
                        <a href="https://wa.me/+88{{ $contact->phone ?? '' }}" class="contact-btn whatsapp-btn">
                            <i class="bi bi-whatsapp"></i>
                            <span class="contact-text">Whatsapp now</span>
                            <span class="contact-number">+88{{ $contact->phone ?? '' }}</span>
                        </a>
                    </div>

                    {{--                    <!-- Compare Option -->--}}
                    {{--                    <div class="compare-section">--}}
                    {{--                        <label class="compare-checkbox">--}}
                    {{--                            <input type="checkbox"/>--}}
                    {{--                            <i class="bi bi-arrow-left-right"></i>--}}
                    {{--                            Compare--}}
                    {{--                        </label>--}}
                    {{--                    </div>--}}

                    <!-- Product Meta -->
                    <div class="product-meta">
                        {{--                        <div class="meta-item">--}}
                        {{--                            <span class="meta-label">SKU:</span>--}}
                        {{--                            <span class="meta-value">N/A</span>--}}
                        {{--                        </div>--}}
                        <div class="meta-item">
                            <span class="meta-label">Category:</span>
                            <span class="meta-value">{{ $productdetails->category->name ?? '' }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- Product Details Section End -->

    <!-- Product Tabs Section Start -->
    <section class="product-tabs">
        <div class="container">
            <div class="tabs-wrapper">
                <!-- Tab Navigation -->
                <nav class="tab-nav">
                    <button class="tab-btn active" data-tab="shipping">Shipping & Delivery</button>
                </nav>

                <!-- Tab Content -->
                <div class="tab-content">
                    <div class="tab-pane active" id="shipping">
                        <div class="shipping-info">
                            <h3>Shipping & Delivery Information</h3>
                            <ul class="shipping-list">
                                @forelse($shipping as $ship)
                                    <li><strong>{{ $ship->name }}:</strong> {{ $ship->amount }} টাকা</li>
                                @empty
                                @endforelse

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Product Tabs Section End -->

    {{--  Related Products  --}}
    <section class="products-grid">
        <div class="container">
            <h2 class="section-title text-center">আমাদের পণ্যসমূহ</h2>
            <div class="grid">
                @forelse($relatedproducts as $product)
                    <article class="product-card">
                        <span class="badge hot">HOT</span>
                        <span class="badge discount"></span>
                        <div class="thumb">
                            <img src="{{  asset($product->image->image) }}" alt="Product"/>
                        </div>
                        <h3 class="product-title">
                            <a href="">{{ $product->name }}</a>
                        </h3>
                        @if($product->type == 0)

                            <div class="price">
                                <span class="current">৳ {{ $product->new_price }}</span>
                            </div>

                        @else
                            @if($product->procolors->count() > 0)
                                @php
                                    $minPrice = $product->procolors->min('vPrice');
                                    $maxPrice = $product->procolors->max('vPrice');
                                @endphp

                                <div class="price">
                                    <span class="current">৳ {{ $minPrice }}</span>
                                    <span class="sep">–</span>
                                    <span class="current">৳ {{ $maxPrice }}</span>
                                </div>

                            @elseif($product->prosizes->count() > 0)
                                @php
                                    $minPrice = $product->prosizes->min('SalePrice');
                                    $maxPrice = $product->prosizes->max('SalePrice');
                                @endphp

                                <div class="price">
                                    <span class="current">৳{{ $minPrice }}</span>
                                    <span class="sep">–</span>
                                    <span class="current">৳{{ $maxPrice }}</span>
                                </div>
                            @endif
                        @endif
                        <button class="add-to-cart">ADD TO CART</button>
                    </article>
                @empty
                @endforelse
            </div>
        </div>
    </section>
    {{--  Related Products Ends --}}

@endsection

@push('js')

    <script>
        $(document).ready(function () {

            /** ----------------------------
             *  Weight Option Selection
             * ---------------------------- */
            const $weightBtns = $('.weight-btn');
            const $salePriceEl = $('.sale-price');

            $weightBtns.on('click', function () {
                // Remove 'active' from all, then add to clicked
                $weightBtns.removeClass('active');
                $(this).addClass('active');

                // Update price from data-price attribute
                const price = $(this).data('price');
                let weight = $(this).data('weight');
                if (price) {
                    $salePriceEl.text(`৳ ${price}.00`);
                    $('.productSize').val(weight);

                }

            });

            /** ----------------------------
             *  Color Option Selection
             * ---------------------------- */
            const $colorBtns = $('.color-btn');

            $colorBtns.on('click', function () {
                // Remove 'active' from all, then add to clicked
                $colorBtns.removeClass('active');
                $(this).addClass('active');

                // Update price from data-price attribute
                const price = $(this).data('price');
                let color = $(this).data('color');
                if (price) {
                    $salePriceEl.text(`৳ ${price}.00`);
                    $('.productColor').val(color);
                }
            });





            /** ----------------------------
             *  Quantity Controls
             * ---------------------------- */
            const $qtyInput = $('.qty-input');
            const $minusBtn = $('.qty-btn.minus');
            const $plusBtn = $('.qty-btn.plus');

            $minusBtn.on('click', function () {
                let currentValue = parseInt($qtyInput.val()) || 1;
                if (currentValue > 1) {
                    $qtyInput.val(currentValue - 1);
                    $('.qty').val(currentValue - 1);
                }
            });

            $plusBtn.on('click', function () {
                let currentValue = parseInt($qtyInput.val()) || 1;
                $qtyInput.val(currentValue + 1);
                $('.qty').val(currentValue + 1);
            });

            /** ----------------------------
             *  Clear Button
             * ---------------------------- */
            $('.clear-btn').on('click', function () {
                $weightBtns.removeClass('active');
                $salePriceEl.text('৳ 890.00');
            });

            /** ----------------------------
             *  Star Rating System
             * ---------------------------- */
            const $stars = $('.star');
            let selectedRating = 0;

            // Hover highlight
            $stars.on('mouseover', function () {
                const index = $(this).index();
                highlightStars(index + 1);
            });

            // Click to set rating
            $stars.on('click', function () {
                selectedRating = $(this).index() + 1;
                setRating(selectedRating);
            });

            // Mouse leave container resets to selected rating
            $('.star-rating').on('mouseleave', function () {
                if (selectedRating > 0) {
                    setRating(selectedRating);
                } else {
                    clearStars();
                }
            });

            function highlightStars(rating) {
                $stars.each(function (i) {
                    $(this).toggleClass('active', i < rating)
                        .text(i < rating ? '★' : '☆');
                });
            }

            function setRating(rating) {
                $stars.each(function (i) {
                    $(this).toggleClass('filled', i < rating)
                        .text(i < rating ? '★' : '☆');
                });
            }

            function clearStars() {
                $stars.removeClass('active filled').text('☆');
            }

            /** ----------------------------
             *  Review Form Submission
             * ---------------------------- */
            $('.review-form').on('submit', function (e) {
                e.preventDefault();

                // Must select a rating
                if (selectedRating === 0) {
                    alert('দয়া করে একটি রেটিং নির্বাচন করুন।');
                    return;
                }

                // Get form data
                const reviewText = $('#review-text').val().trim();
                const reviewerName = $('#reviewer-name').val().trim();
                const reviewerEmail = $('#reviewer-email').val().trim();

                // Validate fields
                if (!reviewText || !reviewerName || !reviewerEmail) {
                    alert('দয়া করে সব প্রয়োজনীয় ফিল্ড পূরণ করুন।');
                    return;
                }

                // Show success
                alert('আপনার রিভিউ সফলভাবে জমা দেওয়া হয়েছে!');

                // Reset form and stars
                this.reset();
                selectedRating = 0;
                clearStars();
            });

        });
    </script>
@endpush



