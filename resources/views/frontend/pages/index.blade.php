@extends('frontend.layout.master')

@push('meta')
    <meta name="description"
          content="Online shopping in Bangladesh for beauty products, men, women, kids, fashion items, clothes, electronics, home appliances, gadgets, watch, many more.">
    <meta name="keywords"
          content="online store bd, online shop bd, Organic fruits, Thai, UK, Korea, China, cosmetics, Jewellery, bags, dress, mobile, accessories, automation Products,">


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

    <!-- Banner Section Start -->
    <section class="banner">
        <div class="container">
            <div class="banner-card owl-carousel">
                @forelse($sliders as $slider)
                    <img class="banner-img" src="{{ asset($slider->image) }}" alt="Banner"/>
                @empty
                @endforelse

            </div>
        </div>
    </section>
    <!-- Banner Section End -->

    <!-- Features Section Start -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-patch-check"></i>
                    </div>
                    <h3 class="feature-title">সাধ্যের মধ্যে খাঁটি পন্য</h3>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <h3 class="feature-title">অগ্রিম পেমেন্টেই ছাড় পন্য</h3>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <h3 class="feature-title">সবক পন্যে মূল্য ছাড়</h3>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h3 class="feature-title">পছন্দ না হলে রিটার্ন সুবিধা</h3>
                </div>
            </div>
        </div>
    </section>
    <!-- Features Section End -->

    {{--  বিশেষ পণ্যসমূহ  --}}
    <section class="products">
        <div class="container">
            <h2 class="section-title text-center">বিশেষ পণ্যসমূহ</h2>
            <div class="slider">
                <div class="slides owl-carousel" tabindex="0">
                    @forelse($specialproducts as $product)
                        <article class="product-card">
                            <span class="badge hot">HOT</span>
                            <span class="badge discount"></span>
                            <div class="thumb">
                                <img src="{{  $product->image->image }}" alt="Product"/></div>
                            <h3 class="product-title">
                                <a href="{{ route('product-details', $product->slug) }}">{{ $product->name }}</a>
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
                            <div class="mt-3">
                                <a href="{{ route('product-details', $product->slug) }}" class="add-to-cart">ADD TO
                                    CART</a>
                            </div>
                        </article>
                    @empty
                    @endforelse
                </div>
                {{--                <button class="slider-arrow next" aria-label="Next">--}}
                {{--                    <i class="bi bi-chevron-right"></i>--}}
                {{--                </button>--}}
            </div>
        </div>
    </section>

    <section class="products">
        <div class="container">
            <h2 class="section-title text-center">নতুন পন্যসমূহ</h2>
            <div class="slider">
                {{--                <button class="slider-arrow prev" aria-label="Previous">--}}
                {{--                    <i class="bi bi-chevron-left"></i>--}}
                {{--                </button>--}}
                <div class="slides owl-carousel" tabindex="0">
                    @forelse($newproducts as $product)
                        <article class="product-card">
                            <span class="badge hot">HOT</span>
                            <span class="badge discount"></span>
                            <div class="thumb">
                                <img src="{{  $product->image->image }}" alt="Product"/></div>
                            <h3 class="product-title">
                                <a href="{{ route('product-details', $product->slug) }}">{{ $product->name }}</a>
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
                            <div class="mt-3">
                                <a href="{{ route('product-details', $product->slug) }}" class="add-to-cart">ADD TO
                                    CART</a>
                            </div>
                        </article>
                    @empty
                    @endforelse

                </div>
                {{--                <button class="slider-arrow next" aria-label="Next">--}}
                {{--                    <i class="bi bi-chevron-right"></i>--}}
                {{--                </button>--}}
            </div>
        </div>
    </section>

    <section class="products">
        <div class="container">
            <h2 class="section-title text-center">পপুলার পন্যসমূহ</h2>
            <div class="slider">
                {{--                <button class="slider-arrow prev" aria-label="Previous">--}}
                {{--                    <i class="bi bi-chevron-left"></i>--}}
                {{--                </button>--}}
                <div class="slides owl-carousel" tabindex="0">
                    @forelse($topproducts as $product)
                        <article class="product-card">
                            <span class="badge hot">HOT</span>
                            <span class="badge discount"></span>
                            <div class="thumb">
                                <img src="{{  $product->image->image }}" alt="Product"/>
                            </div>
                            <h3 class="product-title">
                                <a href="{{ route('product-details', $product->slug) }}">{{ $product->name }}</a>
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
                            <div class="mt-3">
                                <a href="{{ route('product-details', $product->slug) }}" class="add-to-cart">ADD TO
                                    CART</a>
                            </div>
                        </article>
                    @empty
                    @endforelse
                </div>
                {{--                <button class="slider-arrow next" aria-label="Next">--}}
                {{--                    <i class="bi bi-chevron-right"></i>--}}
                {{--                </button>--}}
            </div>
        </div>
    </section>
    <!-- Products Section End -->

    <section class="products-grid">
        <div class="container">
            <h2 class="section-title text-center">আমাদের পণ্যসমূহ</h2>
            <div class="grid">
                @forelse($products as $product)
                    <article class="product-card">
                        <span class="badge hot">HOT</span>
                        <span class="badge discount"></span>
                        <div class="thumb">
                            <img src="{{  asset($product->image->image) }}" alt="Product"/>
                        </div>
                        <h3 class="product-title">
                            <a href="{{ route('product-details', $product->slug) }}">{{ $product->name }}</a>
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
                        <div class="mt-3">
                            <a href="{{ route('product-details', $product->slug) }}" class="add-to-cart">ADD TO
                                CART</a>
                        </div>
                    </article>
                @empty
                @endforelse
            </div>
        </div>
    </section>
    <!-- Reviews Section Start -->
    <section class="reviews">
        <div class="container">
            <h2 class="section-title text-center">কাস্টোমার রিভিউ</h2>
            <div class="reviews-grid owl-carousel">
                @forelse($testimonials as $testimonial)
                    <div class="review-item">
                        <img src="{{ asset($testimonial->image) }}" alt="Review"/>
                    </div>
                @empty
                @endforelse

            </div>
        </div>
    </section>
    <!-- Reviews Section End -->
@endsection

@push('js')

    <script>

        $(document).ready(function () {
            // slider/banner
            $(".banner-card").owlCarousel({
                items: 1,              // show one banner at a time
                loop: true,            // infinite loop
                autoplay: true,        // auto play
                autoplayTimeout: 3000, // 3 seconds
                autoplayHoverPause: true,
                nav: false,             // arrows
                dots: true,            // show dots
                // navText: ["←","→"]     // custom arrows
            })

            $(".slides").owlCarousel({
                items: 4,              // show one banner at a time
                loop: true,            // infinite loop
                autoplay: true,        // auto play
                autoplayTimeout: 3000, // 3 seconds
                autoplayHoverPause: true,
                nav: false,             // arrows
                dots: true,            // show dots
                // navText: ["←","→"]     // custom arrows
                responsive: {
                    0: {items: 2},     // 1 product on small screens
                    576: {items: 2},   // 2 products on mobile landscape
                    768: {items: 3},   // 3 products on tablets
                    992: {items: 4},   // 4 products on desktops
                    1200: {items: 4}   // 5 products on large screens
                }
            })

            $(".reviews-grid").owlCarousel({
                items: 4,              // show one banner at a time
                margin: 15,
                loop: true,            // infinite loop
                autoplay: true,        // auto play
                autoplayTimeout: 3000, // 3 seconds
                autoplayHoverPause: true,
                nav: false,             // arrows
                dots: true,            // show dots
                // navText: ["←","→"]     // custom arrows
                responsive: {
                    0: {items: 1},     // 1 product on small screens
                    576: {items: 2},   // 2 products on mobile landscape
                    768: {items: 3},   // 3 products on tablets
                    992: {items: 3},   // 4 products on desktops
                    1200: {items: 3}   // 5 products on large screens
                }
            })


        })
    </script>

@endpush



