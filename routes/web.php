<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ConsumableController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetailitemController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ItemtypeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\SourceincomeController;
use App\Http\Controllers\SublocationController;
use App\Http\Controllers\TypeitemController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WarehouseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('inventory/detail/{number_inventory}', [InventoryController::class, 'detail'])->name('inventory.detail');

Route::group(['middleware' => ['web', 'guest']], function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.login');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::get('/forgot-password', [ResetPasswordController::class, 'index'])->name('password.request');
    Route::post('/forgot-password', [ResetPasswordController::class, 'send'])->name('password.email');
    Route::get('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'submit'])->name('password.update');
});

Route::group(['middleware' => ['web', 'auth']], function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('lang/{locale}', [LocalizationController::class, 'index']);

    Route::get('/profile/account', [ProfileController::class, 'account'])->name('profile.account');
    Route::get('/profile/security', [ProfileController::class, 'security'])->name('profile.security');
    Route::post('/profile/change-password', [ProfileController::class, 'change_password'])->name('profile.change-password');
    Route::post('/profile/change-avatar', [ProfileController::class, 'change_avatar'])->name('profile.change-avatar');
    Route::put('/profile/change-profile', [ProfileController::class, 'changeName']);

    Route::get('/contact-us', [ContactUsController::class, 'index'])->name('contact');
    Route::post('/contact-us', [ContactUsController::class, 'send'])->name('send.email');

    Route::get('/inventory/{number_inventory}/print', [InventoryController::class, 'print'])->name('inventory.print');
    Route::post('inventory/import', [InventoryController::class, 'import'])->name('inventory.import');
    Route::resource('inventory', InventoryController::class)->except('update', 'show');
    Route::resource('location', LocationController::class)->except('create', 'show', 'edit', 'update');
    Route::resource('sublocation', SublocationController::class)->except('create', 'show', 'edit', 'update');
    Route::resource('source', SourceincomeController::class)->except('create', 'show', 'edit', 'update');
    Route::resource('item-detail', DetailitemController::class)->except('create', 'show', 'edit', 'update');
    Route::resource('item-type', TypeitemController::class)->except('create', 'show', 'edit', 'update');
    Route::resource('category', CategoryController::class)->except('create', 'show', 'edit', 'update');
    Route::resource('vendor', VendorController::class)->except('create', 'store');
    Route::resource('warehouse', WarehouseController::class);
    Route::get('/order/{id}/print', [OrderController::class, 'print'])->name('order.print');
    Route::resource('order', OrderController::class)->except('create', 'store', 'edit', 'destroy');
});
