<?php

use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\BannerSectionController;
use App\Http\Controllers\Admin\CardSectionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CodSettingController;
use App\Http\Controllers\Admin\CustomerListController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OmtController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageGalleryController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\ProductVariantItemController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShippingRuleController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SocialLinkController;
use Illuminate\Support\Facades\Route;

Route::get('admin/login', [AuthenticatedSessionController::class, 'create'])
        ->name('admin.loginpage');

    Route::post('admin/login', [AuthenticatedSessionController::class, 'store']);


Route::get('/admin/dashboard', [DashboardController::class, 'index'])->middleware(['role:admin'])->name('admin.dashboard');


    /** Profile Routes */
    Route::get('admin/profile', [ProfileController::class, 'index'])->name('admin.profile.index')->middleware(['role:admin']);
    Route::put('admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update')->middleware(['role:admin']);
    Route::put('admin/password', [ProfileController::class, 'updatePassword'])->name('admin.password.update')->middleware(['role:admin']);



Route::middleware('role:admin')->prefix('admin')->as('admin.')->group(function () {

 /** Settings Route */
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('general-settings', [SettingController::class, 'updateGeneralSetting'])->name('settings.general.update');
    Route::get('commission-settings', [SettingController::class, 'commissionSetting'])->name('settings.commission.index');
    Route::put('commission-settings', [SettingController::class, 'updateCommissionSetting'])->name('settings.commission.update');

    Route::get('logo-settings', [SettingController::class, 'logoSetting'])->name('settings.logo.index');
    Route::put('logo-settings', [SettingController::class, 'updateLogoSetting'])->name('settings.logo.update');

    Route::get('appearance-settings', [SettingController::class, 'appearanceSetting'])->name('settings.appearance-setting.index');
    Route::put('appearance-settings', [SettingController::class, 'updateAppearanceSetting'])->name('settings.appearance-setting.update');


    Route::get('smtp-settings', [SettingController::class, 'smtpSetting'])->name('settings.smtp.index');
    Route::put('smtp-settings', [SettingController::class, 'updateSmtpSetting'])->name('settings.smtp.update');

 /** Category Route */
    Route::resource('categories', CategoryController::class);

    /** Slider Admin Route */
    Route::resource('slider', SliderController::class);

    /** Banners Admin Routes */
    Route::put('banner-one-update', [BannerSectionController::class, 'updateBannerOne'])->name('banner-one.update');
    Route::put('banner-two-update', [BannerSectionController::class, 'updateBannerTwo'])->name('banner-two.update');
    Route::resource('banner-section', BannerSectionController::class);

     /** Cards Admin Routes */
    Route::put('card-one-update', [CardSectionController::class, 'updateCardOne'])->name('card-one.update');
    Route::put('card-two-update', [CardSectionController::class, 'updateCardTwo'])->name('card-two.update');
    Route::resource('card-section', CardSectionController::class);


    /** Product Route */
    Route::resource('products', ProductController::class);

    /** Products Admin image gallery route */
Route::resource('products/{product}/image-gallery', ProductImageGalleryController::class)->names('products-image-gallery');;


/** Products Admin variant route */
Route::resource('products/{product}/variants', ProductVariantController::class)->names('products-variants')->parameters(['variants' => 'variant']);


/** Products Admin variant item route */
Route::get('products-variant-item/{productId}/{variantId}', [ProductVariantItemController::class, 'index'])->name('products-variant-item.index');
Route::get('products-variant-item/create/{productId}/{variantId}', [ProductVariantItemController::class, 'create'])->name('products-variant-item.create');
Route::post('products-variant-item', [ProductVariantItemController::class, 'store'])->name('products-variant-item.store');
Route::get('products-variant-item-edit/{variantItemId}', [ProductVariantItemController::class, 'edit'])->name('products-variant-item.edit');
Route::put('products-variant-item-update/{variantItemId}', [ProductVariantItemController::class, 'update'])->name('products-variant-item.update');
Route::delete('products-variant-item/{variantItemId}', [ProductVariantItemController::class, 'destroy'])->name('products-variant-item.destroy');


/** reviews routes */
Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
Route::put('reviews/change-status', [AdminReviewController::class, 'changeStatus'])->name('reviews.change-status');


/** shipping Rule Admin Routes */
Route::resource('shipping-rule', ShippingRuleController::class);

/** Payment settings routes */
Route::get('payment-settings', [PaymentSettingController::class, 'index'])->name('payment-settings.index');
Route::get('cod-setting', [CodSettingController::class, 'index'])->name('cod.index');
Route::put('cod-setting/{id}', [CodSettingController::class, 'update'])->name('cod-setting.update');
Route::get('omt', [OmtController::class, 'index'])->name('omt.index');
Route::put('omt/{id}', [OmtController::class, 'update'])->name('omt.update');


/** Order routes */
Route::get('payment-status', [OrderController::class, 'changePaymentStatus'])->name('payment.status');
Route::get('order-status', [OrderController::class, 'changeOrderStatus'])->name('order.status');

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::delete('orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');

/** Social links route */
    Route::resource('social-links', SocialLinkController::class);


    /** coustomer list routes */
Route::get('customer', [CustomerListController::class, 'index'])->name('customer.index');
Route::put('customer/status-change', [CustomerListController::class, 'changeStatus'])->name('customer.status-change');


});