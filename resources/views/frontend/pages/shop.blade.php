@extends('frontend.layout.master')

@push('meta')
    <meta name="description" content="Online shopping in Bangladesh for beauty products, men, women, kids, fashion items, clothes, electronics, home appliances, gadgets, watch, many more.">
    <meta name="keywords" content="online store bd, online shop bd, Organic fruits, Thai, UK, Korea, China, cosmetics, Jewellery, bags, dress, mobile, accessories, automation Products,">


    <meta itemprop="name" content="Best Online Shopping in Bangladesh | rajshop">
    <meta itemprop="description" content="Best online shopping in Bangladesh for beauty products, men, women, kids, fashion items, clothes, electronics, home appliances, gadgets, watch, many more.">
    <meta itemprop="image" content="{{ route('index') }}/{{ $settings->white_logo }}">

    <meta property="og:url" content="{{ route('index') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Best Online Shopping in Bangladesh | rajshop">
    <meta property="og:description" content="Online shopping in BD for beauty products, men, women, kids, fashion items, clothes, electronics, home appliances, gadgets, watch, many more.">
    <meta property="og:image" content="{{ route('index') }}/{{ $settings->white_logo }}">
    <meta property="image" content="{{ route('index') }}/{{ $settings->white_logo }}" />
    <meta property="url" content="{{ route('index') }}">
    <meta itemprop="image" content="{{ route('index') }}/{{ $settings->white_logo }}">
    <meta property="twitter:card" content="{{ route('index') }}/{{ $settings->white_logo }}" />
    <meta property="twitter:title" content="Best Online Shopping in Bangladesh | {{ $setting->name ?? '' }}" />
    <meta property="twitter:url" content="{{ route('index') }}">
    <meta name="twitter:image" content="{{ route('index') }}/{{ $settings->white_logo }}">
@endpush

@push('css')

@endpush

@section('content')

    <section class="products-grid mt-3">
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
                                CART
                            </a>
                        </div>
                    </article>
                @empty
                @endforelse
            </div>
        </div>
    </section>

@endsection

@push('js')

@endpush



