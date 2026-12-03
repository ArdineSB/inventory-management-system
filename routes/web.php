<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Models\Products;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Order;

Route::get('/', function () {
    $featured = Products::whereHas('sizes', function ($query) {
        $query->where('quantity', '>', 0);
    })->with('sizes')->orderBy('id')->limit(6)->get();
    $categories = Category::all();
    $categoryCounts = Products::selectRaw('category_name, COUNT(*) as total')
        ->groupBy('category_name')
        ->pluck('total', 'category_name');
    $stats = [
        'products' => Products::count(),
        'categories' => Category::count(),
        'suppliers' => Supplier::count(),
        'orders' => Order::count(),
    ];

    return view('welcome', compact('featured', 'categories', 'categoryCounts', 'stats'));
});

Route::group(['middleware' => 'admin'], function () {

    Route::get('add_category', [AdminController::class, 'add_category'])
        ->name('admin.add_category');

    Route::post('add_category', [AdminController::class, 'post_add_category'])
        ->name('admin.post_add_category');

    Route::get('view_category', [AdminController::class, 'viewCategory'])->name('admin.view_category');

    Route::get('delete_category/{id}', [AdminController::class, 'deleteCategory'])->name('admin.delete_category');

    Route::get('update_category/{id}', [AdminController::class, 'updateCategory'])->name('admin.update_category');

    Route::post('post_update_category/{id}', [AdminController::class, 'postUpdateCategory'])->name('admin.post_update_category');

    Route::get('add_supplier', [AdminController::class, 'addSupplier'])->name('admin.add_supplier');

    Route::post('add_supplier', [AdminController::class, 'addSupplierPost'])->name('admin.post_add_supplier');

    Route::get('view_supplier', [AdminController::class, 'viewSupplier'])->name('admin.view_supplier');

    Route::get('delete_supplier/{id}', [AdminController::class, 'deleteSupplier'])->name('admin.delete_supplier');

    Route::get('update_supplier/{id}', [AdminController::class, 'supplierUpdate'])->name('admin.update_supplier');

    Route::post('post_update_supplier/{id}', [AdminController::class, 'supplierUpdatePost'])->name('admin.post_update_supplier');

    Route::get('add_product', [AdminController::class, 'addProduct'])->name('admin.add_product');

    Route::post('add_product', [AdminController::class, 'post_add_product'])->name('admin.post_add_product');

    Route::get('view_product', [AdminController::class, 'viewProduct'])->name('admin.view_product');

    Route::get('delete_product/{id}', [AdminController::class, 'delete_product'])->name('admin.delete_product');

    Route::get('update_product/{id}', [AdminController::class, 'update_product'])->name('admin.update_product');

    Route::post('post_update_product/{id}', [AdminController::class, 'post_update_product'])->name('admin.post_update_product');

    Route::get('orders', [AdminController::class, 'viewOrders'])->name('admin.view_orders');

    Route::get('post_orders/{id}/{size}', [AdminController::class, 'post_orders'])->name('admin.post_orders');

    Route::post('update_cart_quantity/{size}', [AdminController::class, 'update_cart_quantity'])->name('admin.update_cart_quantity');

    Route::get('remove_cart/{size}', [AdminController::class, 'remove_cart'])->name('admin.remove_cart');

    Route::post('place_order', [AdminController::class, 'place_order'])->name('admin.place_order');

    Route::get('view_order/{id}', [AdminController::class, 'view_order'])->name('admin.view_order');

    Route::post('update_quantity/{id}', [AdminController::class, 'update_quantity'])->name('admin.update_quantity');

    Route::get('remove_order/{id}', [AdminController::class, 'removeOrder'])->name('admin.remove_order');

    Route::post('update_status/{id}', [AdminController::class, 'update_status'])->name('admin.update_status');
    Route::post('mark_paid/{id}', [AdminController::class, 'mark_paid'])->name('admin.mark_paid');

    Route::post('cancel_order/{id}', [AdminController::class, 'cancel_order'])->name('admin.cancel_order');

    Route::get('export_orders', [AdminController::class, 'export_orders'])->name('admin.export_orders');

    Route::get('view_stock', [AdminController::class, 'viewStock'])->name('admin.view_stock');

    Route::post('restock/{id}', [AdminController::class, 'restock'])->name('admin.restock');

    Route::post('add_size/{id}', [AdminController::class, 'add_size'])->name('admin.add_size');
});

Route::get('/dashboard', [UserController::class, 'Dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('catalog', [UserController::class, 'catalog'])->name('user.catalog');

    Route::get('user/post_orders/{id}/{size}', [UserController::class, 'post_orders'])->name('user.post_orders');

    Route::post('user/update_cart_quantity/{size}', [UserController::class, 'update_cart_quantity'])->name('user.update_cart_quantity');

    Route::get('user/remove_cart/{size}', [UserController::class, 'remove_cart'])->name('user.remove_cart');

    Route::post('user/place_order', [UserController::class, 'place_order'])->name('user.place_order');

    Route::get('user/orders', [UserController::class, 'my_orders'])->name('user.orders');

    Route::get('user/orders/{id}', [UserController::class, 'view_my_order'])->name('user.view_order');

    Route::get('user/invoice/{id}', [UserController::class, 'invoice'])->name('user.invoice');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
