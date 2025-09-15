@php
    $subtotal = Cart::instance('shopping')->subtotal();
    $subtotal = str_replace(',', '', $subtotal);
    $subtotal = str_replace('.00', '', $subtotal);
    $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
    $discount = Session::get('discount')?Session::get('discount'):0;
@endphp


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
