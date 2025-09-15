<?php

use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CustomerController;
use App\Http\Controllers\Frontend\GoogleController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\ShoppingController;
use App\Http\Controllers\Frontend\StockController;

use App\Http\Controllers\Frontend\WebviewController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//Auth::routes();

Route::get('/cc', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    return "Cleared!";
});

Route::get('/controller', function () {
    Artisan::call('make:controller Admin/TagManagerController');
    return "Controller Done!";
});


//New Routes
Route::get('/', function () {
    return view('frontend.pages.index');
})->name('index');

//Shop
Route::get('/shop', [WebviewController::class, 'shop'])->name('shop');
//Category Products
Route::get('products/category/{slug}', [WebviewController::class, 'categoryProduct'])->name('categoryProduct');

//Frontend
Route::post('/buy-now', [ShoppingController::class, 'buyNow'])->name('buy-now');
Route::get('/cart-remove', [WebviewController::class, 'cartRemove'])->name('cart-remove');
Route::get('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');


//Campaign
Route::post('cart/store', [ShoppingController::class, 'cart_store'])->name('cart.store');
Route::get('cart/count', [ShoppingController::class, 'cart_count'])->name('cart.count');
Route::get('/campaign/{slug}', [WebviewController::class, 'campaign'])->name('campaign');
Route::post('/order-save', [CustomerController::class, 'order_save'])->name('customer.ordersave');
Route::get('/shipping-charge', [WebviewController::class, 'shipping_charge'])->name('shipping.charge');
Route::get('cart/remove', [WebviewController::class, 'cart_remove'])->name('cart.remove');
Route::get('cart/decrement', [WebviewController::class, 'cart_decrement'])->name('cart.decrement');
Route::get('cart/increment', [WebviewController::class, 'cart_increment'])->name('cart.increment');

// web view
Route::get('/set-value/city/{id}', [StockController::class, 'getCityByCurier']);
Route::get('info/{slug}', [WebviewController::class, 'index'])->name('info');
Route::get('menu/{slug}', [WebviewController::class, 'menuindex']);
Route::get('product/{slug}', [WebviewController::class, 'productdetails'])->name('product-details');

Route::get('products/brand/{slug}', [WebviewController::class, 'brandproduct']);
Route::get('get/products/by-category', [WebviewController::class, 'getcategoryproduct']);
Route::get('get/products/by-subcategory', [WebviewController::class, 'getsubcategoryproduct']);
Route::get('products/sub/category/{slug}', [WebviewController::class, 'subcategoryproduct']);
Route::get('/search', [WebviewController::class, 'search'])->name('search');
Route::get('/combo-offer', [WebviewController::class, 'combo'])->name('combo');
// Route::get('give/like', [WebviewController::class, 'givelike']);
Route::get('give/react/{slug}', [WebviewController::class, 'givereact']);

//promotional product list
Route::get('promotional/products', [WebviewController::class, 'getPromotional']);
Route::get('get/slug/products', [WebviewController::class, 'getslugproduct']);
Route::get('view/categories', [WebviewController::class, 'allcategories']);
Route::post('review/store', [WebviewController::class, 'review'])->name('review.store');
Route::get('load/review', [WebviewController::class, 'loadreview']);
Route::get('give/like', [WebviewController::class, 'givelike']);
Route::get('give/share', [WebviewController::class, 'giveshare']);
Route::get('replay/review', [WebviewController::class, 'repalyreview']);
Route::get('check-coupon', [WebviewController::class, 'couponcheck']);
Route::get('reset-coupon', [WebviewController::class, 'resetcoupon']);
Route::get('give/react/{slug}', [WebviewController::class, 'givereact']);

// cart
Route::post('add-to-cart', [CartController::class, 'addtocart']);
Route::post('add-to-cart2', [CartController::class, 'addtocart2']);

Route::post('order-to-cart', [CartController::class, 'ordertocart']);
Route::get('get-cart-content', [CartController::class, 'getcartcontent']);
Route::post('remove-cart', [CartController::class, 'destroy']);
Route::get('update-cart', [CartController::class, 'cartcontent']);
Route::get('get-checkcart-content', [CartController::class, 'getcheckcartcontent']);
Route::get('cart', [CartController::class, 'cart']);

Route::get('order-received', [CartController::class, 'payment'])->name('payment.methood');
Route::get('order/complete', [CartController::class, 'complete']);
Route::post('/update-cart', [CartController::class, 'updatecart']);
Route::get('load-cart', [CartController::class, 'loadcart']);
Route::post('press/order', [OrderController::class, 'pressorder']);
Route::post('update/paymentmethood', [OrderController::class, 'updatepaymentmethood']);
Route::get('get-search-content', [WebviewController::class, 'searchcontent']);
Route::get('track-order', [WebviewController::class, 'orderTraking']);
Route::get('order-details/{slug}', [WebviewController::class, 'vieworder']);
Route::post('track-now', [WebviewController::class, 'orderTrakingNow']);

Route::group(['middleware' => ['customer']], function () {
    Route::get('user/profile', [WebviewController::class, 'profile']);
    Route::post('update/profile', [WebviewController::class, 'updateprofile']);
    Route::get('user/purchase_history', [WebviewController::class, 'orderhistory']);
    Route::get('user/wallets', [WebviewController::class, 'wallets']);

});

//Route::post('sslcommerz/success','PaymentController@success')->name('payment.success');
//Route::post('sslcommerz/failure','PaymentController@failure')->name('failure');
//Route::post('sslcommerz/cancel','PaymentController@cancel')->name('cancel');
//Route::post('sslcommerz/ipn','PaymentController@ipn')->name('payment.ipn');


Route::get('auth/google', [GoogleController::class, 'signInwithGoogle']);
Route::get('callback/google', [GoogleController::class, 'callbackToGoogle']);

Route::get('user/dashboard', function () {
    return view('frontend.pages.dashboard');
})->middleware(['customer'])->name('dashboard');

require __DIR__.'/auth.php';
include __DIR__.'/admin.php';
