<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SAMLController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UnitsController;
use App\Http\Controllers\QuartalController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\TypeitemController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\DetailitemController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\SublocationController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\SourceincomeController;
use App\Http\Controllers\StoreSettingController;
use App\Http\Controllers\NewsWarehouseController;
use App\Http\Controllers\WarehouseCodeController;
use App\Http\Controllers\DocumentHistoryController;
use App\Http\Controllers\ReportWarehouseController;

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

Route::post('/saml/acs', [SAMLController::class, 'acs'])->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
Route::get('/saml/metadata', [SAMLController::class, 'metadata']);
Route::get('/saml/logout', [SAMLController::class, 'logout']);

Route::group(['middleware' => ['web', 'guest']], function () {
  Route::get('/login', [AuthController::class, 'index'])->name('login');
});

Route::group(['middleware' => ['web', 'auth']], function () {
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
  Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('lang/{locale}', [LocalizationController::class, 'index']);

  Route::resource('source', SourceincomeController::class)->except('create', 'show', 'edit', 'update');
  Route::resource('item-detail', DetailitemController::class)->except('create', 'show', 'edit', 'update');
  Route::resource('item-type', TypeitemController::class)->except('create', 'show', 'edit', 'update');
  Route::resource('category', CategoryController::class)->except('create', 'show', 'edit', 'update');
  Route::resource('warehouse', WarehouseController::class)->except('store', 'update');
  Route::resource('unit', UnitsController::class)->except('create', 'show', 'edit', 'update');
  Route::resource('quartal', QuartalController::class)->except('create', 'show', 'edit', 'update');
  Route::get('/order/{invoice}/pdf', [OrderController::class, 'pdf'])->name('order.pdf');
  Route::post('/order/{id}', [OrderController::class, 'approved'])->name('approved');
  Route::resource('order', OrderController::class)->except('create', 'store');
  Route::resource('banner', NewsWarehouseController::class)->except('create', 'show', 'edit', 'update',)->name('index', 'settings.banner');
  Route::resource('/warehouse-codes', WarehouseCodeController::class)->except('create','show','edit','update');
  Route::get('/reports', [ReportWarehouseController::class, 'index'])->name('reports.index');
  Route::post('/reports/export-order-by-units', [ReportWarehouseController::class, 'exportOrderByUnits'])->name('reports.export-order-by-units');
  Route::post('/reports/export-order-by-positons', [ReportWarehouseController::class, 'exportOrderByPositions'])->name('reports.export-order-by-positions');
  Route::post('/reports/export-warehouse-report', [ReportWarehouseController::class, 'exportWarehouseReport'])->name('reports.export-warehouse-report');
  Route::post('/reports/export-stock-book-report', [ReportWarehouseController::class, 'exportStockBookReport'])->name('reports.export-stock-book-report');
  Route::get('/document-history', [DocumentHistoryController::class, 'index'])->name('document-history.index');
  Route::get('/document-history/export', [DocumentHistoryController::class, 'export'])->name('document-history.export');
  Route::get('/document-history/print', [DocumentHistoryController::class, 'print'])->name('document-history.print');
  Route::get('/document-history/word', [DocumentHistoryController::class, 'word'])->name('document-history.word');
  Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-log.index');
  Route::get('/store-settings', [StoreSettingController::class, 'index'])->name('settings.store-settings');
});
