<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEnd\HomeController;
use App\Http\Controllers\FrontEnd\CmsController;
use App\Http\Controllers\FrontEnd\ContactController;
use App\Http\Controllers\FrontEnd\LoginController;
use App\Http\Controllers\FrontEnd\UsersController;
use App\Http\Controllers\FrontEnd\BookingController;
use App\Http\Controllers\FrontEnd\OrderController;
use App\Http\Controllers\FrontEnd\CommentController;

Route::name('frontend.')->group(function () {

    Route::get('/', [HomeController::class, 'index'])
        ->name('home');

    Route::get('tin-tuc/{alias}', [CmsController::class, 'postCategory'])
        ->name('cms.post_category');

    Route::get('bai-viet/{alias_detail}', [CmsController::class, 'post'])
        ->name('cms.post');

    Route::get('intro/{alias}', [CmsController::class, 'postIntroduction'])
        ->name('cms.post_introduction');

    Route::get('gioi-thieu/{alias}', [CmsController::class, 'postIntroduction'])
        ->name('cms.post_introduction');
    // Contact
    Route::get('contact/{alias}', [ContactController::class, 'index'])
        ->name('contact');
    Route::post('contact-submit', [ContactController::class, 'store'])
        ->name('contact.store');

    Route::get('tour/{alias}', [CmsController::class, 'serviceCategory'])
        ->name('service_category');

    Route::get('dich-vu/{alias}', [CmsController::class, 'serviceCategory'])
        ->name('service_category');

    Route::get('detail/{alias_detail}', [CmsController::class, 'service'])
        ->name('service_detail');

    Route::get('xem-dv/{alias_detail}', [CmsController::class, 'service'])
        ->name('service_detail');


    Route::get('product/{alias}', [CmsController::class, 'productCategory'])
        ->name('cms.product_category');

    Route::get('san-pham/{alias}', [CmsController::class, 'productCategory'])
        ->name('cms.product_category');

    Route::get('chi-tiet/{alias_detail}', [CmsController::class, 'product'])
        ->name('cms.product');

    Route::get('/login', [LoginController::class, 'index'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.post');

    
    Route::get('/register', [LoginController::class, 'register'])
        ->name('register');

    Route::post('/register-post', [UsersController::class, 'register'])
        ->name('register.post');

    
    Route::post('/send-email-password', [UsersController::class, 'sendEmailPassword'])
        ->name('send.email.password');

    Route::get('/reset-password-view/{alias}', [UsersController::class, 'resetPasswordView'])
        ->name('reset.password.view');

    Route::post('/reset-password-post', [UsersController::class, 'resetPasswordPost'])
        ->name('reset.password.post');


    Route::get('auth/google', [LoginController::class, 'redirectToGoogle'])
        ->name('login.google');

    Route::get('auth/google/callback', [LoginController::class, 'handleGoogleCallback']);

    Route::get('auth/facebook', [LoginController::class, 'redirectToFacebook'])
        ->name('login.facebook');

    Route::get('auth/facebook/callback', [LoginController::class, 'handleFacebookCallback']);
    
    Route::get('search', [CmsController::class, 'search'])->name('search.index');
    Route::get('search-tour', [CmsController::class, 'searchService'])->name('search.tour');

    Route::post('edit-infor', [UsersController::class, 'editInfor'])->name('edit.infor');
    Route::post('change-password', [UsersController::class, 'changePassword'])->name('change.password');

    Route::post('ajax-menu', [UsersController::class, 'getSubmenu'])->name('ajax_menu');

    Route::post('tim-kiem', [CmsController::class, 'productSearch'])->name('cms.product_search');
    Route::get('tim-kiem', [CmsController::class, 'productSearch'])->name('cms.product_search');
    Route::post('booking', [BookingController::class, 'store'])->name('booking.store');

    Route::post('order-service', [OrderController::class, 'storeOrderService'])->name('order.store.service');
    // Cart
    Route::get('add-to-cart', [OrderController::class, 'addToCart'])->name('order.add_to_cart');
    Route::get('gio-hang', [OrderController::class, 'cart'])->name('order.cart');
    Route::get('update-cart', [OrderController::class, 'updateCart'])->name('order.cart.update');
    Route::get('remove-from-cart', [OrderController::class, 'removeCart'])->name('order.cart.remove');
    Route::post('order-product', [OrderController::class, 'storeOrderProduct'])->name('order.store.product');
    Route::get('clear-cart', [OrderController::class, 'clearCart'])->name('order.clear_cart');
    Route::get('return-cart', [OrderController::class, 'returnCart'])->name('order.return_cart');
    Route::get('save-cart', [OrderController::class, 'saveCart'])->name('order.save_cart');

    Route::get('order-tracking', [OrderController::class, 'orderTracking'])->name('order.tracking');
    Route::post('order-cancel{alias}', [OrderController::class, 'orderCancel'])->name('order.cancel');

    Route::get('status-order', [UsersController::class, 'statusOrder'])->name('status.order');

    Route::get('load-district', [CmsController::class, 'loadDistrict'])->name('load_district');
    Route::get('load-ward', [CmsController::class, 'loadWard'])->name('load_ward');
    Route::get('load-voucher', [CmsController::class, 'loadVoucher'])->name('load_voucher');

});

Route::prefix('user')
    ->middleware(['web', 'auth'])
    ->name('frontend.')
    ->group(function () {

        Route::get('profile', [UsersController::class, 'index'])
            ->name('user.index');

        Route::post('update_profile', [UsersController::class, 'update'])
            ->name('user.update');

        Route::post('comment', [CommentController::class, 'store'])
            ->name('comment.store');

        Route::post('addnew', [CmsController::class, 'addnew'])
            ->name('post.addnew');

        Route::get('logout', [LoginController::class, 'logout'])
            ->name('logout');
});

