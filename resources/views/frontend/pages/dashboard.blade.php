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




<div class="outer-top-xs outer-bottom-xs" style="margin-bottom: 200px">
    <div class="container pt-4 mt-4">
        <div class="container">
            <div class="row">

                <div class="col-lg-2 col-6 mb-2">
                    <div class="card text-center bg-light">
                        <i class="fa-solid fa-cart-shopping text-dark pt-4" style="font-size: 26px;"></i>
                        <p class="text-dark mb-0 pt-4 pb-3"> <span>{{ Cart::instance('shopping')->count() }}</span> Cart</p>
                    </div>
                </div>

                <div class="col-lg-2 col-6 mb-2">
                    <div class="card text-center bg-light">
                        <i class="fa-solid fa-cart-shopping text-dark pt-4" style="font-size: 26px;"></i>
                        <p class="text-dark mb-0 pt-4 pb-3"> <span>{{ App\Models\Order::where('customer_id', Auth::guard('customer')->user()->id)->get()->count() }}</span> Orders</p>
                    </div>
                </div>

{{--                <div class="col-lg-2 col-6 mb-2">--}}
{{--                    <a href="{{ url('user/purchase_history') }}">--}}
{{--                        <div class="card text-center bg-light pt-4" style="font-size: 26px;">--}}
{{--                            <i class="fa-solid fa-building text-dark"></i>--}}
{{--                            <p class="text-dark mb-0 pt-4 pb-3">--}}
{{--                                <span>{{ App\Models\Order::where('customer_id', Auth::guard('customer')->user()->id)->get()->count() }}</span>--}}
{{--                                Order--}}
{{--                            </p>--}}
{{--                        </div>--}}
{{--                    </a>--}}
{{--                </div>--}}

            </div>
        </div>
    </div>
</div>
@endsection

@push('js')

@endpush
