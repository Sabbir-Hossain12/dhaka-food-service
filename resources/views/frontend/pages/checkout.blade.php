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
    <meta property="og:title" content="Best Online Shopping in Bangladesh">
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

    <style>
        .chheckout-section {
            padding: 35px 0;
        }

        .checkout-shipping .card-header {
            background: #f5f7f9;
            padding: 15px 15px;
        }

        .checkout-shipping h6 {
            font-weight: 600;
            color: #000;
            text-align: center;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: "Poppins", sans-serif;
            margin: 0;
        }

        .checkout-shipping label {
            margin-bottom: 5px;
            font-size: 17px;
            font-family: Potro Sans Bangla;
            font-weight: 600;
        }

        .checkout-shipping input, .checkout-shipping input:focus, .checkout-shipping select, .checkout-shipping select:focus {
            border: 1px solid #ddd;
            height: 40px;
        }

        .form-control, .form-control:focus, input, input:focus {
            outline: 0;
            border: 0;
            box-shadow: 0 0 !important;
        }

        .checkout-shipping h6 a {
            color: #016938;
        }

        a, a:hover, a, a:hover, a:focus {
            color: #000;
            text-decoration: none;
            outline-offset: 0;
            outline: 0;
        }

        .form-check-input:checked[type=radio] {
            --bs-form-check-bg-image: url(data:image/svg+xml,%3csvg xmlns= 'http://www.w3.org/2000/svg' viewBox= '-4 -4 8 8' %3e%3ccircle r= '2' fill= '%23fff' /%3e%3c/svg%3e);
        }

        .checkout-shipping .form-check-input {
            height: 14px !important;
        }

        .order_place {
            background: #ff6e00;
            display: block;
            width: 100%;
            border-radius: 5px;
            padding: 10px 0;
            color: #fff;
            text-transform: uppercase;
            font-weight: 600;
            font-size: 16px;
            margin-top: 15px;
            transition: 0.35s all;
        }

        .checkout-shipping h5, .cart_details h5 {
            font-size: 16px;
            text-transform: uppercase;
            font-weight: 600;
            color: #000;
        }

        .cartlist .text-left {
            text-align: left;
        }

        .cartlist img {
            height: 30px;
            width: 30px;
        }

        img {
            max-width: 100%;
            height: 100%;
        }

        .qty-cart {
            width: auto;
            display: flex;
            align-items: center;
            column-gap: 20px;
        }

        .vcart-qty .quantity {
            height: 35px;
            width: 85px;
            margin-top: 0 !important;
        }

        .qty-cart .quantity {
            position: relative;
            border: 1px solid #222;
            height: 40px;
            overflow: hidden;
            width: 130px;
            margin-top: 10px;
        }

        .vcart-qty .quantity .minus {
            left: 0;
            width: 25px;
            font-size: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .quantity .minus {
            position: absolute;
            left: 0;
            bottom: 0;
            z-index: 1;
            height: 40px;
            line-height: 40px;
            width: 40px;
            border-right: 1px solid #222;
            text-align: center;
            font-size: 40px;
            cursor: pointer;
        }

        .quantity input {
            position: relative;
            text-align: center;
            font-size: 16px;
            height: 100%;
            width: 100%;
            pointer-events: none;
            font-weight: 500;
        }

        .vcart-qty .quantity .plus {
            right: 0;
            height: 33px;
            line-height: 33px;
            width: 25px;
            font-size: 20px;
        }

        .quantity .plus {
            position: absolute;
            right: 0;
            bottom: 0;
            z-index: 1;
            height: 40px;
            line-height: 40px;
            width: 40px;
            border-left: 1px solid #222;
            text-align: center;
            font-size: 26px;
            cursor: pointer;
        }

        .cartlist span {
            height: 20px;
            width: 20px;
            border-radius: 50px;
        }

        .alinur {
            font-family: "Alinur Banglaborno", sans-serif;
        }

        .cart_remove
        {
            border: none;           /* Remove border */
            background: transparent; /* Remove background color */
            padding: 0;               /* Remove extra space */
            cursor: pointer;
        }
    </style>

@endpush

@section('content')

    <section class="chheckout-section">
        @php
            $subtotal = Cart::instance('shopping')->subtotal();
            $subtotal = str_replace(',', '', $subtotal);
            $subtotal = str_replace('.00', '', $subtotal);
            $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
        @endphp
        <div class="container">
            <div class="row">
                <div class="col-sm-5 cus-order-2">
                    <div class="checkout-shipping">
                        <form action="{{ route('customer.ordersave') }}" method="POST" data-parsley-validate="">
                            @csrf
                            <div class="card">
                                <div class="card-header">
                                    <h6> ১০০% শিওর হয়ে অর্ডারটা করুন এবং অর্ডারটা কনফার্ম করতে <span
                                            style="color:#fe5200;">"অর্ডার করুন"</span> বাটন এ ক্লিক করুন অথবা ফোনে
                                        অর্ডার করতে এই নাম্বার <a
                                            href="tel:{{$contact->hotline}}">{{$contact->hotline}}</a> এর উপরে ক্লিক
                                        করুন। </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="name">আপনার নাম লিখুন *</label>
                                                <input type="text" id="name"
                                                       class="form-control @error('name') is-invalid @enderror"
                                                       name="name"
                                                       value="{{ old('name') }}"
                                                       required/>
                                                @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- col-end -->
                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="phone">আপনার নাম্বার লিখুন *</label>
                                                <input type="text" minlength="11" id="number" maxlength="11"
                                                       pattern="0[0-9]+"
                                                       title="please enter number only and 0 must first character"
                                                       title="Please enter an 11-digit number." id="phone"
                                                       class="form-control @error('phone') is-invalid @enderror"
                                                       name="phone"
                                                       value="{{ old('phone') }}"
                                                       required/>
                                                @error('phone')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- col-end -->
                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="address">ঠিকানা লিখুন * জেলা,উপজেলা,থানা,পৌরসভা</label>
                                                <input type="address" id="address"
                                                       class="form-control @error('address') is-invalid @enderror"
                                                       name="address"
                                                       value="{{ old('address') }}"
                                                       required/>
                                                @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>


                                        {{--                                        <!--Select Elements for Delivery Area-->--}}

                                        {{--                                        <!--<div class="col-sm-12">-->--}}
                                        {{--                                        <!--    <div class="form-group mb-3">-->--}}
                                        {{--                                        <!--        <label for="area">ডেলিভারি এরিয়া নিবার্চন করুন *</label>-->--}}
                                        {{--                                        <!--        <select type="area" id="area"-->--}}
                                        {{--                                        <!--            class="form-control @error('area') is-invalid @enderror" name="area"-->--}}
                                        {{--                                        <!--            required>-->--}}
                                        {{--                                        <!--            @foreach ($shippingcharge as $key => $value)-->--}}
                                        {{--                                        <!--                <option value="{{ $value->id }}">{{ $value->name }}</option>-->--}}
                                        {{--                                        <!--            @endforeach-->--}}
                                        {{--                                        <!--        </select>-->--}}
                                        {{--                                        <!--        @error('email')-->--}}
                                        {{--                                        <!--            <span class="invalid-feedback" role="alert">-->--}}
                                        {{--                                        <!--                <strong>{{ $message }}</strong>-->--}}
                                        {{--                                        <!--            </span>-->--}}
                                        {{--                                        <!--        @enderror-->--}}
                                        {{--                                        <!--    </div>-->--}}
                                        {{--                                        <!--</div>-->--}}


                                        <!-- col-end -->

                                        <!--Radio Area For Delivery Area-->
                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="area">ডেলিভারি এরিয়া নিবার্চন করুন *</label>
                                                @foreach ($shippingcharge as $key => $value)
                                                    <div class="form-check">
                                                        <input type="radio" id="area{{ $value->id }}" name="area"
                                                               value="{{ $value->id }}"
                                                               class="form-check-input @error('area') is-invalid @enderror"
                                                               {{ $loop->first ? 'checked' : '' }}  required>
                                                        <label class="form-check-label"
                                                               for="area{{ $value->id }}">{{ $value->name }}: {{ $value->amount }} TK</label>
                                                    </div>
                                                @endforeach
                                                @error('area')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-------------------->
                                        <!-- col-end -->
                                        <div class="col-sm-12">

                                            <div class="radio_payment">
                                                <label id="payment_method">পেমেন্ট মেথড</label>
                                                <div class="payment_option">

                                                </div>
                                            </div>
                                            <div class="payment-methods">

                                                <div class="form-check p_cash">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                           id="inlineRadio1" value="Cash On Delivery" checked required/>
                                                    <label class="form-check-label" for="inlineRadio1">
                                                        Cash On Delivery
                                                    </label>
                                                </div>
                                                @if($bkash_gateway)
                                                    <div class="form-check p_bkash">
                                                        <input class="form-check-input" type="radio"
                                                               name="payment_method"
                                                               id="inlineRadio2" value="bkash" required/>
                                                        <label class="form-check-label" for="inlineRadio2">
                                                            Bkash
                                                        </label>
                                                    </div>
                                                @endif

                                                @if($shurjopay_gateway)
                                                    <div class="form-check p_shurjo">
                                                        <input class="form-check-input" type="radio"
                                                               name="payment_method"
                                                               id="inlineRadio3" value="shurjopay" required/>
                                                        <label class="form-check-label" for="inlineRadio3">
                                                            Shurjopay
                                                        </label>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-------------------->
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <button class="order_place" type="submit">অর্ডার করুন</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- card end -->


                        </form>
                    </div>
                </div>
                <!-- col end -->
                <div class="col-sm-7 cust-order-1">
                    <div class="cart_details table-responsive-sm">
                        <div class="card">
                            <div class="card-header">
                                <h5>অর্ডারের তথ্য</h5>
                            </div>
                            <div class="card-body cartlist">
                                <table class="cart_table table table-bordered table-striped text-center mb-0">
                                    <thead>
                                    <tr>
                                        <th style="width: 20%;">ডিলিট</th>
                                        <th style="width: 40%;">প্রোডাক্ট</th>
                                        {{--                                        <th style="width: 20%;">পরিমাণ</th>--}}
                                        <th style="width: 20%;">মূল্য</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @foreach (Cart::instance('shopping')->content() as $value)
                                        <tr>
                                            <td>
                                                <form action="{{ route('cart-remove') }}" method="get">
                                                    @csrf
                                                    <input type="hidden" name="rowId" value="{{ $value->rowId }}">
                                                    <button class="cart_remove"><i
                                                            class="bi bi-trash text-danger"></i></button>
                                                </form>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('product-details', $value->options->slug) }}"> <img
                                                        src="{{ asset($value->options->image) }}"/>
                                                    {{ Str::limit($value->name, 20) }} X <span
                                                        class="text-secondary"> {{ $value->qty }}</span>
                                                </a>
                                                @if ($value->options->product_size)
                                                    <p class="mt-1"><span
                                                            class="fw-bold">Variant: </span> {{ $value->options->product_size }}
                                                    </p>
                                                @endif
                                                @if ($value->options->product_color)
                                                    <p class="mt-1"><span
                                                            class="fw-bold">Color: </span> {{ $value->options->product_color }}
                                                    </p>
                                                @endif
                                            </td>
                                            {{--                                            <td class="cart_qty">--}}
                                            {{--                                                <div class="qty-cart vcart-qty">--}}
                                            {{--                                                    <div class="quantity">--}}
                                            {{--                                                        <button class="minus cart_decrement"--}}
                                            {{--                                                                data-id="{{ $value->rowId }}">-</button>--}}
                                            {{--                                                        <input type="text" value="{{ $value->qty }}" readonly />--}}
                                            {{--                                                        <button class="plus cart_increment"--}}
                                            {{--                                                                data-id="{{ $value->rowId }}">+</button>--}}
                                            {{--                                                    </div>--}}
                                            {{--                                                </div>--}}
                                            {{--                                            </td>--}}
                                            <td><span class="alinur">৳ </span><strong>{{ $value->price }}</strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-end px-4">মোট</th>
                                        <td class="px-4">
                                            <span id="net_total"><span class="alinur">৳
                                                </span><strong>{{ $subtotal }}</strong></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="text-end px-4">ডেলিভারি চার্জ</th>
                                        <td class="px-4">
                                            <span id="cart_shipping_cost"><span class="alinur">৳
                                                </span><strong>{{ $shipping }}</strong></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="text-end px-4">সর্বমোট</th>
                                        <td class="px-4">
                                            <span id="grand_total"><span class="alinur">৳
                                                </span><strong>{{ $subtotal + $shipping }}</strong></span>
                                        </td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- col end -->
            </div>
        </div>
    </section>

@endsection

@push('js')

    <script src="https://cdn.jsdelivr.net/npm/parsleyjs@2.9.3/dist/parsley.min.js"></script>

    {{--    <script src="{{ asset('public/frontend/asset') }}/js/form-validation.init.js"></script>--}}
    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            $(".select2").select2();
        });
    </script>
    <script>
        $('input[name="area"]').on("change", function () {
            var id = $(this).val();
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "{{ route('shipping.charge') }}",
                dataType: "html",
                success: function (response) {
                    $(".cartlist").html(response);
                },
            });
        });
    </script>

@endpush



