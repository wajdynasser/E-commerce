<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\Admin\Users\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\HomeController;
/*
|-----------------------------------------------------------
| Global route parameter constraints (defensive)
|-----------------------------------------------------------
*/

Route::pattern('user', '[0-9]+');
Route::pattern('product', '[0-9]+');
Route::pattern('image', '[0-9]+');
Route::pattern('variant', '[0-9]+');
Route::pattern('supplier', '[0-9]+');
Route::pattern('category', '[0-9]+');
Route::pattern('brand', '[0-9]+');
Route::pattern('size', '[0-9]+');
Route::pattern('color', '[0-9]+');
Route::pattern('role', '[0-9]+'); // <-- add this

Route::get('/', fn() => view('welcome'))->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', 'is_active'])->group(function () {   // <-- ensure inactive users are bounced
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |-----------------------------------------------------------
    | Admin area
    | - Now protected by role-based middleware
    |   (admins & super_admins only)
    |-----------------------------------------------------------
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['check.role:admin,super_admin']) // or simply 'admin' if you prefer AdminMiddleware
        ->scopeBindings()
        ->group(function () {

            // dashboards
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/stock-overview', [DashboardController::class, 'stockOverview'])->name('stock.overview');
            Route::get('/supplier-performance', [DashboardController::class, 'supplierPerformance'])->name('supplier.performance');
            Route::get('/product-status', [DashboardController::class, 'productStatus'])->name('product.status');

            // USERS
            Route::get('users/trashed', [UserController::class, 'trashed'])->name('users.trashed');
            Route::patch('users/restore/{user}', [UserController::class, 'restore'])->name('users.restore');
            Route::delete('users/force-delete/{user}', [UserController::class, 'forceDelete'])->name('users.forceDelete');
            Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggleActive');
            Route::resource('users', UserController::class);

            /*
        |-----------------------------------------------------------
        | ROLES (NEW)
        | - mirrors your soft-delete pattern
        | - includes simple permission sync endpoints
        |-----------------------------------------------------------
        */
            Route::get('roles/trashed', [RoleController::class, 'trashed'])->name('roles.trashed');
            Route::patch('roles/restore/{role}', [RoleController::class, 'restore'])->name('roles.restore');
            Route::delete('roles/force-delete/{role}', [RoleController::class, 'forceDelete'])->name('roles.forceDelete');

            // Permission assignment to roles (adjust to your controller methods)
            Route::get('roles/{role}/permissions', [RoleController::class, 'permissions'])->name('roles.permissions.index');        // list
            Route::post('roles/{role}/permissions', [RoleController::class, 'attachPermissions'])->name('roles.permissions.attach'); // attach multiple
            Route::delete('roles/{role}/permissions/{permission}', [RoleController::class, 'detachPermission'])->name('roles.permissions.detach');

            // If you want a single “sync” endpoint instead of attach/detach:
            // Route::put('roles/{role}/permissions', [RoleController::class, 'syncPermissions'])->name('roles.permissions.sync');

            Route::resource('roles', RoleController::class);

            /*
        |-----------------------------------------------------------
        | PRODUCTS — custom BEFORE resource
        |-----------------------------------------------------------
        */
            Route::get('/suppliers/{supplier}/categories', [ProductController::class, 'categoriesBySupplier'])->name('suppliers.categories');
            Route::get('products/trashed', [ProductController::class, 'trashed'])->name('products.trashed');
            Route::patch('products/restore/{product}', [ProductController::class, 'restore'])->name('products.restore');
            Route::delete('products/force-delete/{product}', [ProductController::class, 'forceDelete'])->name('products.forceDelete');
            Route::resource('products', ProductController::class);

            /*
        |-----------------------------------------------------------
        | PRODUCT IMAGES (shallow)
        |-----------------------------------------------------------
        */
            Route::post('products/{product}/images', [ProductImageController::class, 'store'])->name('products.images.store');
            Route::post('product-images/{image}/set-main', [ProductImageController::class, 'setAsMain'])->name('product_images.set-main');
            Route::delete('product-images/{image}', [ProductImageController::class, 'destroy'])->name('product_images.destroy');
            Route::get('product-images/trashed', [ProductImageController::class, 'trashed'])->name('product_images.trashed');
            Route::patch('product-images/restore/{image}', [ProductImageController::class, 'restore'])->name('product_images.restore');
            Route::delete('product-images/force-delete/{image}', [ProductImageController::class, 'forceDelete'])->name('product_images.forceDelete');

            /*
        |-----------------------------------------------------------
        | PRODUCT VARIANTS (shallow)
        |-----------------------------------------------------------
        */
            Route::post('products/{product}/variants', [ProductVariantController::class, 'store'])->name('products.variants.store');
            Route::put('product-variants/{variant}/stock', [ProductVariantController::class, 'updateStock'])->name('product_variants.update-stock');
            Route::delete('product-variants/{variant}', [ProductVariantController::class, 'destroy'])->name('product_variants.destroy');
            Route::get('product-variants/trashed', [ProductVariantController::class, 'trashed'])->name('product_variants.trashed');
            Route::patch('product-variants/restore/{variant}', [ProductVariantController::class, 'restore'])->name('product_variants.restore');
            Route::delete('product-variants/force-delete/{variant}', [ProductVariantController::class, 'forceDelete'])->name('product_variants.forceDelete');

            /*
        |-----------------------------------------------------------
        | SUPPLIERS
        |-----------------------------------------------------------
        */
            Route::get('suppliers/trashed', [SupplierController::class, 'trashed'])->name('suppliers.trashed');
            Route::patch('suppliers/restore/{supplier}', [SupplierController::class, 'restore'])->name('suppliers.restore');
            Route::delete('suppliers/force-delete/{supplier}', [SupplierController::class, 'forceDelete'])->name('suppliers.forceDelete');
            Route::resource('suppliers', SupplierController::class);

            /*
        |-----------------------------------------------------------
        | CATEGORIES
        |-----------------------------------------------------------
        */
            Route::get('categories/trashed', [CategoryController::class, 'trashed'])->name('categories.trashed');
            Route::patch('categories/restore/{category}', [CategoryController::class, 'restore'])->name('categories.restore');
            Route::delete('categories/force-delete/{category}', [CategoryController::class, 'forceDelete'])->name('categories.forceDelete');
            Route::resource('categories', CategoryController::class);

            /*
        |-----------------------------------------------------------
        | BRANDS
        |-----------------------------------------------------------
        */
            Route::get('brands/trashed', [BrandController::class, 'trashed'])->name('brands.trashed');
            Route::patch('brands/restore/{brand}', [BrandController::class, 'restore'])->name('brands.restore');
            Route::delete('brands/force-delete/{brand}', [BrandController::class, 'forceDelete'])->name('brands.forceDelete');
            Route::resource('brands', BrandController::class);

            /*
        |-----------------------------------------------------------
        | SIZES
        |-----------------------------------------------------------
        */
            Route::get('sizes/trashed', [SizeController::class, 'trashed'])->name('sizes.trashed');
            Route::patch('sizes/restore/{size}', [SizeController::class, 'restore'])->name('sizes.restore');
            Route::delete('sizes/force-delete/{size}', [SizeController::class, 'forceDelete'])->name('sizes.forceDelete');
            Route::post('/sizes/resolve', [SizeController::class, 'resolve'])->name('sizes.resolve');

            Route::resource('sizes', SizeController::class);

            /*
        |-----------------------------------------------------------
        | COLORS
        |-----------------------------------------------------------
        */
            Route::get('colors/trashed', [ColorController::class, 'trashed'])->name('colors.trashed');
            Route::patch('colors/restore/{color}', [ColorController::class, 'restore'])->name('colors.restore');
            Route::delete('colors/force-delete/{color}', [ColorController::class, 'forceDelete'])->name('colors.forceDelete');
            Route::resource('colors', ColorController::class);
        });
});
