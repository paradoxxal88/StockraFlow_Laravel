<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notifications
    Route::get('/notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // My Account
    Route::get('/account', [AccountController::class, 'show'])->name('account.show');
    Route::patch('/account/profile', [AccountController::class, 'updateProfile'])->name('account.update.profile');
    Route::patch('/account/avatar', [AccountController::class, 'updateAvatar'])->name('account.update.avatar');
    Route::patch('/account/password', [AccountController::class, 'updatePassword'])->name('account.update.password');
    Route::post('/account/prefs', [AccountController::class, 'updatePrefs'])->name('account.update.prefs');
    Route::delete('/account/sessions/{session}', [AccountController::class, 'revokeSession'])->name('account.sessions.revoke');

    // Inventory — shared (read) routes
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/low-stock', [InventoryController::class, 'lowStock'])->name('inventory.low-stock');

    // Categories — shared (index only)
    Route::resource('categories', CategoryController::class)->only(['index']);

    // Purchase Orders — staff can create, view, and edit/delete their own drafts
    Route::resource('purchase-orders', PurchaseOrderController::class)
        ->only(['index', 'show', 'edit', 'update', 'destroy']);
    Route::get('/purchase-orders/create', [PurchaseOrderController::class, 'create'])
        ->name('purchase-orders.create');
    Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])
        ->name('purchase-orders.store')
        ->middleware('throttle:20,1');

    // Deliveries — shared
    Route::resource('deliveries', DeliveryController::class)
        ->only(['index', 'show', 'create'])
        ->middleware([]);
    Route::post('/deliveries', [DeliveryController::class, 'store'])
        ->name('deliveries.store')
        ->middleware('throttle:20,1');

    // Stock Movements — shared (staff can log stock-out)
    Route::post('/stock-movements', [StockMovementController::class, 'store'])
        ->name('stock-movements.store')
        ->middleware('throttle:30,1');

    // Reports — export registered before index so the more-specific URI resolves first
    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export')
        ->middleware('role:admin');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Admin-only routes
    Route::middleware(['role:admin'])->group(function () {

        // Products full CRUD
        Route::resource('products', ProductController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);

        // Categories full CRUD
        Route::resource('categories', CategoryController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);

        // Suppliers
        Route::resource('suppliers', SupplierController::class);

        // Users
        Route::resource('users', UserController::class);

        // Purchase Order approval workflow
        Route::patch('/purchase-orders/{purchase_order}/approve', [PurchaseOrderController::class, 'approve'])
            ->name('purchase-orders.approve');
        Route::patch('/purchase-orders/{purchase_order}/reject', [PurchaseOrderController::class, 'reject'])
            ->name('purchase-orders.reject');
    });
});

require __DIR__ . '/auth.php';
