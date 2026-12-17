<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    CartController,
    CheckoutController,
    ContactController,
    HomeController,
    NewsletterController,
    OrderTrackingController,
    PageController,
    ShopController
};
use App\Http\Controllers\Admin\{
    ActivityLogController as AdminActivityLogController,
    AuthController as AdminAuthController,
    BannerController as AdminBannerController,
    CategoryController as AdminCategoryController,
    CustomerController as AdminCustomerController,
    DashboardController as AdminDashboardController,
    FaqController as AdminFaqController,
    HomepageSectionController as AdminHomepageSectionController,
    OrderController as AdminOrderController,
    PageController as AdminPageController,
    PermissionsController as AdminPermissionsController,
    ProductController as AdminProductController,
    ReportController as AdminReportController,
    RoleController as AdminRoleController,
    SettingController as AdminSettingController,
    TestimonialController as AdminTestimonialController,
    UserController as AdminUserController,
    NewsletterSubscriberController as AdminNewsletterSubscriberController,
    NotificationController as AdminNotificationController,
    ContactMessageController as AdminContactMessageController,
    CouponController as AdminCouponController,
    InventoryController as AdminInventoryController,
    ReviewController as AdminReviewController,
    ShippingMethodController as AdminShippingMethodController,
    PaymentTransactionController as AdminPaymentTransactionController,
    CustomerCardController as AdminCustomerCardController,
};

/*
|--------------------------------------------------------------------------
| Public Storefront Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::controller(ShopController::class)->group(function () {
    Route::get('/shop', 'index')->name('shop.index');
    Route::get('/categories/{category:slug}', 'category')->name('shop.category');
    Route::get('/products/{product:slug}', 'show')->name('shop.product');
    Route::post('/products/{product:slug}/reviews', 'storeReview')->name('shop.product.review');
});

Route::controller(CartController::class)->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/add', 'add')->name('add');
    Route::post('/update', 'update')->name('update');
    Route::post('/remove', 'remove')->name('remove');
});

Route::controller(CheckoutController::class)->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::post('/apply-coupon', 'applyCoupon')->name('apply-coupon');
    Route::post('/remove-coupon', 'removeCoupon')->name('remove-coupon');
    Route::post('/set-shipping-method', 'setShippingMethod')->name('set-shipping-method');
});

Route::get('/order-confirmation/{orderNumber}', [OrderTrackingController::class, 'confirmation'])->name('order.confirmation');
Route::get('/track-order', [OrderTrackingController::class, 'index'])->name('track-order.index');
Route::get('/customer-card/{token}', [AdminCustomerCardController::class, 'publicShow'])->name('customer-card.show');
Route::get('/customer-card/{token}/pdf', [AdminCustomerCardController::class, 'publicPdf'])->name('customer-card.pdf');

Route::controller(PageController::class)->group(function () {
    Route::get('/about-our-brand', 'about')->name('about');
    Route::get('/our-craftsmanship', 'craftsmanship')->name('craftsmanship');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/shipping-policy', 'shippingPolicy')->name('policy.shipping');
    Route::get('/return-policy', 'returnPolicy')->name('policy.return');
    Route::get('/privacy-policy', 'privacyPolicy')->name('policy.privacy');
});

Route::controller(ContactController::class)->group(function () {
    Route::get('/contact-us', 'show')->name('contact');
    Route::post('/contact-us', 'store')->name('contact.store');
});

Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store')->middleware('throttle:10,1');
    });

    Route::middleware(['auth'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Catalog
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::get('products/{product}/show', [AdminProductController::class, 'show'])->name('products.show');
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::controller(AdminProductController::class)->group(function () {
            Route::post('products/{product}/images', 'uploadImages')->name('products.images.store');
            Route::delete('product-images/{image}', 'destroyImage')->name('products.images.destroy');
            Route::patch('product-images/{image}/primary', 'makePrimaryImage')->name('products.images.primary');
        });

        // Sales
        Route::controller(AdminOrderController::class)->prefix('orders')->name('orders.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{order}', 'show')->name('show');
            Route::get('/{order}/invoice', 'invoice')->name('invoice');
            Route::patch('/{order}/status', 'updateStatus')->name('status');
        });

        Route::controller(AdminCustomerController::class)->prefix('customers')->name('customers.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{customer}', 'show')->name('show');
        });

        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');

        // CMS / Content
        Route::resource('banners', AdminBannerController::class)->except(['show']);
        Route::resource('pages', AdminPageController::class)->except(['show']);
        Route::resource('faqs', AdminFaqController::class)->except(['show']);
        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
        Route::resource('contact-messages', AdminContactMessageController::class)->only(['index','show','update','destroy']);
        Route::resource('coupons', AdminCouponController::class)->except(['create']);
        Route::resource('inventory', AdminInventoryController::class)->only(['index']);
        Route::resource('reviews', AdminReviewController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('reviews/{review}/make-testimonial', [AdminReviewController::class, 'makeTestimonial'])->name('reviews.make-testimonial');
        Route::resource('shipping-methods', AdminShippingMethodController::class)->except(['create', 'show']);
        Route::get('payments', [AdminPaymentTransactionController::class, 'index'])->name('payments.index');
        Route::patch('payments/{order}/status', [AdminPaymentTransactionController::class, 'updateStatus'])->name('payments.update-status');

        Route::resource('customer-cards', AdminCustomerCardController::class)->except(['create']);
        Route::post('customer-cards/{customer_card}/toggle-status', [AdminCustomerCardController::class, 'toggleStatus'])->name('customer-cards.toggle-status');
        Route::get('customer-cards/{customer_card}/pdf', [AdminCustomerCardController::class, 'downloadPdf'])->name('customer-cards.pdf');
        Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::post('notifications/read-all', [AdminNotificationController::class, 'markAllRead'])->name('notifications.readAll');
        Route::delete('notifications/bulk-delete', [AdminNotificationController::class, 'bulkDestroy'])->name('notifications.bulkDestroy');
        Route::post('notifications/{id}/read', [AdminNotificationController::class, 'markRead'])->name('notifications.read');
        Route::delete('notifications/{id}', [AdminNotificationController::class, 'destroy'])->name('notifications.destroy');

        Route::get('newsletter-subscribers', [AdminNewsletterSubscriberController::class, 'index'])->name('newsletter-subscribers.index');
        Route::patch('newsletter-subscribers/{newsletterSubscriber}/toggle', [AdminNewsletterSubscriberController::class, 'toggle'])->name('newsletter-subscribers.toggle');
        Route::delete('newsletter-subscribers/{newsletterSubscriber}', [AdminNewsletterSubscriberController::class, 'destroy'])->name('newsletter-subscribers.destroy');

        Route::controller(AdminHomepageSectionController::class)->prefix('homepage-sections')->name('homepage-sections.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/', 'update')->name('update');
        });

        Route::controller(AdminSettingController::class)->prefix('settings')->name('settings.')->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
        });

        // Administration
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('roles', AdminRoleController::class)->except(['show']);
        Route::resource('permissions', AdminPermissionsController::class)->except(['show']);

        Route::get('activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('activity-logs/{activity_log}', [AdminActivityLogController::class, 'show'])->name('activity-logs.show');
    });
});


