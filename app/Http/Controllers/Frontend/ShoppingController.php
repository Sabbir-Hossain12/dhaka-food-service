<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\ShippingCharge;
use Illuminate\Http\Request;
use App\Models\Productprice;
use App\Models\Product;
use App\Models\Productcolor;
use App\Models\Productsize;
use Illuminate\Support\Facades\Session;
use Toastr;
use Cart;
use DB;

class ShoppingController extends Controller
{

    public function addTocartGet($id, Request $request)
    {
        $qty = 1;
        $productInfo = DB::table('products')->where('id', $id)->first();
        $productImage = DB::table('productimages')->where('product_id', $id)->first();
        $cartinfo = Cart::instance('shopping')->add([
            'id' => $productInfo->id,
            'name' => $productInfo->name,
            'qty' => $qty,
            'price' => $productInfo->new_price,
            'options' => [
                'image' => $productImage->image,
                'old_price' => $productInfo->old_price,
                'slug' => $productInfo->slug,
                'purchase_price' => $productInfo->purchase_price,
            ]
        ]);

        // return redirect()->back();
        return response()->json($cartinfo);
    }

    public function cart_store(Request $request)
    {
//        dd($request->all());
        $product = Product::where(['id' => $request->id])->first();
        if ($product->type == 0) {
            Cart::instance('shopping')->add([
                'id' => $product->id,
                'name' => $product->name,
                'qty' => $request->qty,
                'price' => $product->new_price,
                'options' => [
                    'slug' => $product->slug,
                    'image' => $product->image->image,
                    'price' => $product->new_price,
                    'purchase_price' => $product->purchase_price,

                ],
            ]);
        } else {
            $size = Productsize::where('product_id', $product->id)->where('size', $request->product_size)->first();
            $color = Productcolor::where('product_id', $product->id)->where('color', $request->product_color)->first();
            Cart::instance('shopping')->add([
                'id' => $product->id,
                'name' => $product->name,
                'qty' => $request->qty,
                'price' => $color->vPrice,
                'options' => [
                    'slug' => $product->slug,
                    'image' => $color->Image,
                    'purchase_price' => $product->purchase_price ?? null,
                    'product_size' => $request->product_size,
                    'product_color' => $request->product_color,
                ],
            ]);
        }
        Toastr::success('Product successfully added to cart', 'Success!');
        return redirect()->back();
    }


    public function buyNow(Request $request)
    {
        $product = Product::where(['id' => $request->id])->first();
        $shippingcharge = ShippingCharge::where('status',1)->get();
        $select_charge = ShippingCharge::where('status',1)->first();
        $bkash_gateway = PaymentGateway::where(['status'=> 1, 'type'=>'bkash'])->first();
        $shurjopay_gateway = PaymentGateway::where(['status'=> 1, 'type'=>'shurjopay'])->first();
        Session::put('shipping',$select_charge->amount);

        if ($product->type == 0) {
            Cart::instance('shopping')->add([
                'id' => $product->id,
                'name' => $product->name,
                'qty' => $request->qty,
                'price' => $product->new_price,
                'options' => [
                    'slug' => $product->slug,
                    'image' => $product->image->image,
                    'price' => $product->new_price,
                    'purchase_price' => $product->purchase_price,

                ],
            ]);
        } else {
            $size = Productsize::where('product_id', $product->id)->where('size', $request->product_size)->first();
            $color = Productcolor::where('product_id', $product->id)->where('color', $request->product_color)->first();
            Cart::instance('shopping')->add([
                'id' => $product->id,
                'name' => $product->name,
                'qty' => $request->qty,
                'price' => $color->vPrice,
                'options' => [
                    'slug' => $product->slug,
                    'image' => $color->Image,
                    'purchase_price' => $product->purchase_price ?? null,
                    'product_size' => $request->product_size,
                    'product_color' => $request->product_color,
                ],
            ]);
        }
        Toastr::success('Product successfully added to cart', 'Success!');
        return view('frontEnd.pages.checkout', compact('shippingcharge','select_charge','bkash_gateway','shurjopay_gateway'));
    }
    public function cart_remove(Request $request)
    {
        $remove = Cart::instance('shopping')->update($request->id, 0);
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.ajax.cart', compact('data'));
    }
    public function cart_increment(Request $request)
    {
        $item = Cart::instance('shopping')->get($request->id);
        $qty = $item->qty + 1;
        $increment = Cart::instance('shopping')->update($request->id, $qty);
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.ajax.cart', compact('data'));
    }
    public function cart_decrement(Request $request)
    {
        $item = Cart::instance('shopping')->get($request->id);
        $qty = $item->qty - 1;
        $decrement = Cart::instance('shopping')->update($request->id, $qty);
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.ajax.cart', compact('data'));
    }
    public function cart_count(Request $request)
    {
        $data = Cart::instance('shopping')->count();
        return view('frontEnd.layouts.ajax.cart_count', compact('data'));
    }
    public function mobilecart_qty(Request $request)
    {
        $data = Cart::instance('shopping')->count();
        return view('frontEnd.layouts.ajax.mobilecart_qty', compact('data'));
    }
}
