<!-- Top Header Section Start -->
<div class="topbar">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="brand-text">Fresh Food, Fresh Living</div>
        <div class="social-icons d-flex align-items-center">
            <a class="social-link" href="{{ $facebook->link ?? '#' }}" aria-label="Facebook"><i
                    class="bi bi-facebook"></i></a>
            <a class="social-link" href="{{ $instagram->link ?? '#' }}" aria-label="Instagram"><i
                    class="bi bi-instagram"></i></a>
        </div>
    </div>
</div>
<!-- Top Header Section End -->

<!-- Header Section Start -->
<header class="site-header">
    <div id="mySidepanel" class="sidepanel d-none" style="width: 280px;">
        <div class="side-menu-header ">
            <div class="side-menu-close" onclick="closeNav()">
                <svg class="svg-inline--fa fa-xmark" aria-hidden="true" focusable="false" data-prefix="fas"
                     data-icon="xmark" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                     data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M310.6 361.4c12.5 12.5 12.5 32.75 0 45.25C304.4 412.9 296.2 416 288 416s-16.38-3.125-22.62-9.375L160 301.3L54.63 406.6C48.38 412.9 40.19 416 32 416S15.63 412.9 9.375 406.6c-12.5-12.5-12.5-32.75 0-45.25l105.4-105.4L9.375 150.6c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L160 210.8l105.4-105.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-105.4 105.4L310.6 361.4z"></path>
                </svg><!-- <i class="fas fa-close"></i> Font Awesome fontawesome.com -->
            </div>
            <div class="side-login px-3 pb-3" style="padding-top: 12px;padding-bottom: 15px; padding-left: 10px;">
                <a href=""></a>
                <a style="font-size: 16px" href="#">Categories</a>
            </div>
        </div>
        <ul class="level1-styles collapse show" id="id0">

            @forelse($sidecategories as $category)
                <li>
                    <a href="{{ route('categoryProduct', $category->slug ) }}">{{ $category->name }} </a>
                </li>
            @empty
            @endforelse

        </ul>
    </div>

    <div class="container d-flex align-items-center">
        <div class="mobile-menu">
            <i class="bi bi-list"></i>
            <span>Menu</span>
        </div>

        <a href="{{ url('/') }}" class="header-logo d-flex align-items-center">
            <img src="{{ asset($settings->white_logo) }}" alt="Dhaka Food Service"/>
        </a>

        <nav class="header-nav">
            <ul class="nav-list d-flex align-items-center mb-0">
                <li><a href="{{ route('index') }}"
                       class="nav-link @if(Route::currentRouteName() == 'index') active @endif">Home</a></li>
                <li><a href="{{ route('shop') }}"
                       class="nav-link @if(Route::currentRouteName() == 'shop') active @endif">Shop</a></li>

                @forelse($frontCategories as $category)
                    <li><a href="{{ route('categoryProduct', $category->slug ) }}" class="nav-link">{{ $category->name }} </a></li>
                @empty
                @endforelse

                <li><a href="{{ route('info','about-us') }}"
                       class="nav-link  @if(Route::currentRouteName() == 'info' && request()->route('slug') == 'about-us') active @endif">About</a>
                </li>
                <li><a href="{{ route('info','contact-us') }}"
                       class="nav-link  @if(Route::currentRouteName() == 'info' && request()->route('slug') == 'contact-us') active @endif">Contact</a>
                </li>
            </ul>
        </nav>

        <div class="header-actions d-flex align-items-center">
{{--            <button class="search-btn" aria-label="Search">--}}
{{--                <i class="bi bi-search"></i>--}}
{{--            </button>--}}
            <div class="vr-line"></div>
            <div class="cart-wrapper cart-box">
                <i class="bi bi-bag cart-icon" aria-hidden="true"></i>
                <span class="cart-badge">{{ Cart::instance('shopping')->count() }}</span>
            </div>
            <div class="vr-line-2"></div>
            <div class="price text-end">
                <div class="amount">৳ {{ Cart::instance('shopping')->subtotal() }}</div>
                <div class="count">{{ Cart::instance('shopping')->count() }} item</div>
            </div>
        </div>
    </div>
    <div class="header-divider"></div>
</header>
<!-- Header Section End -->

{{--sidebar shopping cart--}}

<div class="cart-menu shadow-sm">
    <div class="mobile-menu-logo">

        <div class="logo-image">
            {{--            <img src="{{asset($generalsetting->dark_logo)}}" alt="" />--}}
            <h3 class="card-title">Shopping Cart ({{Cart::instance('shopping')->count()}})</h3>
        </div>

        <div class="mobile-menu-close" style="cursor: pointer">
            <i class="bi bi-x-lg" style="font-size:18px"></i>
        </div>

    </div>


    <div class="cart-item-list">

        @if(Cart::instance('shopping')->content()->count() == 0)
            <div class="text-center p-3">
                <h3 class="cart__empty-text">Your Cart is Empty</h3>
                <a href="{{ route('shop') }}" class="btn btn-primary mt-4 continue-shop-btn">Return to Shop</a>
                <p class="cart__login-title h4 text-center mt-3">Have an account?</p>

                <p class="cart__login-paragraph text-center h5">
                    <a href="{{route('login')}}" class="text-decoration-underline">Log in</a> to check out faster.
                </p>
            </div>

        @else
            @forelse(Cart::instance('shopping')->content() as $key=>$value)
                <div class="cart-item-details my-2 d-flex justify-content-between align-items-center gap-3">
                    <div class="cart-item-description">
                        <img class="mx-2" src="{{asset($value->options->image)}}" height="70px" width="70px" alt="">
                        <div class="cart-item-title">
                            <h2 style="font-size: 13px;
                                    color: black;
                            line-height: 24px; font-weight: bold;">{{$value->name}} ({{ $value->options->product_color}}
                                )
                                ({{ $value->options->product_size}})</h2>
                            <p>{{$value->qty}} X <span>৳{{$value->price}}</span></p>
                        </div>
                    </div>
                    {{--            <i class="fa-solid fa-x"></i>--}}
                    <form action="{{ route('cart-remove') }}" method="get">
                        @csrf
                        <input type="hidden" name="rowId" value="{{ $value->rowId }}">
                        <button type="submit" class="remove-cart cart_remove"><i class="bi bi-x-lg"></i>
                        </button>
                    </form>
                </div>
                <hr>
            @empty
            @endforelse
        @endif

    </div>

    @if(Cart::instance('shopping')->content()->count() == 0)
    @else
        <div class="cart-buttons">
            <div class="cart-price">
                <p>{{Cart::instance('shopping')->count()}} Product</p>
                <span>{{ Cart::instance('shopping')->subtotal()  }}</span>
            </div>

            <div class="text-center">
                <a href="{{ route('customer.checkout') }}" class="btns default_btn mb-2 f-w d-block btn btn-danger">Checkout</a>
            </div>
        </div>
    @endif
</div>

