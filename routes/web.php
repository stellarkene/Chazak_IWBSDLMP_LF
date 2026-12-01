<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Manager\{OrderController, DeliveryController};
use App\Http\Controllers\Admin\{UserController, RoleController};
use App\Http\Controllers\Manager\ReportController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\DashboardController;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');
/* 
Route::get('/dashboard', function () {
    $u = auth()->user();

    return match (true) {
        $u->can('orders.view')      => redirect()->route('manager.orders.index'),
        $u->can('deliveries.view')  => redirect()->route('manager.deliveries.index'),
        $u->can('users.manage')     => redirect()->route('admin.users.index'),
        $u->can('roles.manage')     => redirect()->route('admin.roles.index'),
        $u->can('reports.view') => redirect()->route('manager.reports.index'),
        $u->can('audit.view')   => redirect()->route('admin.audit.index'),
        default                     => abort(403, 'No access has been assigned to this account.'),
    };
})->middleware('auth')->name('dashboard');
*/

Route::middleware(['auth', 'permission:users.manage'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->except('show');
});


Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->except('show')->middleware('permission:users.manage');
    Route::resource('roles', RoleController::class)->except('show')->middleware('permission:roles.manage');
    Route::get('audit', [AuditLogController::class, 'index'])->middleware('permission:audit.view')->name('audit.index');
});

Route::middleware(['auth'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('orders',                  [OrderController::class, 'index'])->middleware('permission:orders.view')->name('orders.index');
    Route::post('orders',                 [OrderController::class, 'store'])->middleware('permission:orders.create')->name('orders.store');
    Route::get('orders/{order}/qr',       [OrderController::class, 'qr'])->middleware('permission:orders.qr')->name('orders.qr');
    Route::patch('orders/{order}/assign', [OrderController::class, 'assign'])->middleware('permission:orders.assign')->name('orders.assign');
    Route::get('orders/{order}/edit', [OrderController::class, 'edit'])->middleware('permission:orders.update')->name('orders.edit');
    Route::put('orders/{order}',      [OrderController::class, 'update'])->middleware('permission:orders.update')->name('orders.update');
    Route::delete('orders/{order}',   [OrderController::class, 'destroy'])->middleware('permission:orders.delete')->name('orders.destroy');

    Route::get('deliveries',                      [DeliveryController::class, 'index'])->middleware('permission:deliveries.view')->name('deliveries.index');
    Route::get('deliveries/{delivery}/signature', [DeliveryController::class, 'signature'])->middleware('permission:deliveries.view')->name('deliveries.signature');

    Route::get('reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
    Route::get('reports/export/{type}', [ReportController::class, 'export'])->middleware('permission:reports.view')->name('reports.export');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
