<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\Admin\AdminCategoryController;
use App\Http\Controllers\Api\Admin\AdminDashboardController;
use App\Http\Controllers\Api\Admin\AdminOrderController;
use App\Http\Controllers\Api\Admin\AdminProductController;
use App\Http\Controllers\Api\Admin\AdminReportController;
use App\Http\Controllers\Api\Admin\AdminSellerController;
use App\Http\Controllers\Api\Admin\AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderShopController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\ProductVariantController;
use App\Http\Controllers\Api\WholesalePriceController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\SellerController;
use App\Http\Controllers\Api\ShippingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes here are automatically prefixed with /api.
| Route middleware group 'api' is applied.
|
*/

// ── Public Routes ──────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Public Duitku callback – no auth:sanctum (server-to-server call from Duitku)
Route::post('/payments/callback', [PaymentController::class, 'callback']);

// Public product & category browsing
Route::get('/categories',          [CategoryController::class, 'index']);
Route::get('/products',            [ProductController::class, 'index']);
Route::get('/products/{product}',  [ProductController::class, 'show']);
Route::get('/products/{product}/reviews', [ReviewController::class, 'index']);

// ── Authenticated Routes (Sanctum) ─────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    [AuthController::class, 'me']);

    // Seller application (any authenticated user)
    Route::post('/seller/apply', [SellerController::class, 'apply']);

    // Addresses
    Route::get('/addresses',  [AddressController::class, 'index']);
    Route::post('/addresses', [AddressController::class, 'store']);

    // Shipping (uses RajaOngkir – authenticated to prevent abuse)
    Route::get('/shipping/cities',  [ShippingController::class, 'cities']);
    Route::post('/shipping/cost',   [ShippingController::class, 'cost']);

    // Cart
    Route::get('/cart',              [CartController::class, 'index']);
    Route::post('/cart',             [CartController::class, 'addItem']);
    Route::put('/cart/{item}',       [CartController::class, 'updateItem']);
    Route::delete('/cart/{item}',    [CartController::class, 'removeItem']);

    // Orders
    Route::post('/orders',          [OrderController::class, 'store']);
    Route::get('/orders',           [OrderController::class, 'index']);
    Route::get('/orders/{order}',   [OrderController::class, 'show']);

    // Payments
    Route::post('/payments',                [PaymentController::class, 'initiate']);
    Route::get('/payments/{order}',         [PaymentController::class, 'show']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);

    // Notifications
    Route::get('/notifications',                       [NotificationController::class, 'index']);
    Route::put('/notifications/read-all',              [NotificationController::class, 'markAllRead']);
    Route::put('/notifications/{id}/read',             [NotificationController::class, 'markRead']);

    // ── Seller-only Routes ───────────────────────────────────────────────────
    Route::middleware('role:seller')->group(function () {

        // Products (seller manages own products freely – no admin approval per product)
        Route::post('/products',                              [ProductController::class, 'store']);
        Route::put('/products/{product}',                     [ProductController::class, 'update']);
        Route::delete('/products/{product}',                  [ProductController::class, 'destroy']);

        // Variants & pricing
        Route::post('/products/{product}/variants',           [ProductVariantController::class, 'store']);
        Route::put('/variants/{variant}',                     [ProductVariantController::class, 'update']);
        Route::post('/variants/{variant}/wholesale-prices',   [WholesalePriceController::class, 'store']);

        // Product images (multipart/form-data)
        Route::post('/products/{product}/images',             [ProductImageController::class, 'store']);

        // Order fulfilment
        Route::put('/order-shops/{orderShop}/status', [OrderShopController::class, 'updateStatus']);
    });

    // ── Admin-only Routes ────────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index']);

        // Seller management
        Route::get('/sellers',                     [AdminSellerController::class, 'index']);
        Route::put('/sellers/{user}/approve',      [AdminSellerController::class, 'approve']);
        Route::put('/sellers/{user}/reject',       [AdminSellerController::class, 'reject']);
        Route::put('/sellers/{user}/suspend',      [AdminSellerController::class, 'suspend']);

        // User/buyer management
        Route::get('/users',                       [AdminUserController::class, 'index']);
        Route::put('/users/{user}/suspend',        [AdminUserController::class, 'suspend']);
        Route::put('/users/{user}/activate',       [AdminUserController::class, 'activate']);

        // Product monitoring
        Route::get('/products',                              [AdminProductController::class, 'index']);
        Route::put('/products/{product}/deactivate',         [AdminProductController::class, 'deactivate']);

        // Category management
        Route::get('/categories',                  [AdminCategoryController::class, 'index']);
        Route::post('/categories',                 [AdminCategoryController::class, 'store']);
        Route::put('/categories/{category}',       [AdminCategoryController::class, 'update']);
        Route::delete('/categories/{category}',    [AdminCategoryController::class, 'destroy']);

        // Order monitoring
        Route::get('/orders',                      [AdminOrderController::class, 'index']);
        Route::get('/orders/{order}',              [AdminOrderController::class, 'show']);

        // Sales reports
        Route::get('/reports/sales',               [AdminReportController::class, 'sales']);
    });
});
