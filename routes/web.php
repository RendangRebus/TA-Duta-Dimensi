<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StockCardController;
use App\Http\Controllers\IncomingMaterialController;
use App\Http\Controllers\ProcessMaterialController;
use App\Http\Controllers\SplitMaterialController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TeamMembersController;
use App\Http\Controllers\Warehouse\MaterialController;
use App\Http\Controllers\IncomingFormController;
use App\Http\Controllers\PartListInventoryController;
use App\Http\Controllers\MtfFormController;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\InviteController;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/accept-invite/{token}', [InviteController::class, 'showAcceptForm'])->name('accept-invite');
    Route::post('/accept-invite/{token}', [InviteController::class, 'processAccept'])->name('accept-invite.process');
});

Route::middleware(['auth', 'single.device'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'show')->name('profile');
        Route::put('/profile', 'update')->name('profile.update');
        Route::post('/profile/password', 'updatePassword')->name('profile.password');
        Route::post('/profile/photo', 'uploadPhoto')->name('profile.photo');
    });

    Route::get('/incoming-material', [IncomingMaterialController::class, 'index'])->name('incoming-material');

    Route::get('/process-material', [ProcessMaterialController::class, 'index'])->name('process-material');

    Route::get('/stock-card', [StockCardController::class, 'index'])->name('stock-card');
    Route::view('/warehouse-layout', 'warehouse-layout')->name('warehouse-layout');

    Route::get('/scan-rak', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan-rak/process', [ScanController::class, 'process'])->name('scan.process');

    Route::get('/form-list', [PageController::class, 'formList'])->name('form-list');

    Route::controller(IncomingFormController::class)->prefix('incoming-form')->group(function () {
        Route::get('/', 'index')->name('incoming-form.index');
    });

    Route::controller(PartListInventoryController::class)->prefix('part-list-inventory')->group(function () {
        Route::get('/', 'index')->name('part-list-inventory.index');
        Route::get('/export/excel', 'exportExcel')->name('part-list-inventory.export.excel');
        Route::get('/export/pdf', 'exportPdf')->name('part-list-inventory.export.pdf');
    });

    Route::controller(MtfFormController::class)->prefix('mtf-form')->group(function () {
        Route::get('/', 'index')->name('mtf-form.index');
        Route::get('/export/excel', 'exportExcel')->name('mtf-form.export.excel');
        Route::get('/export/pdf', 'exportPdf')->name('mtf-form.export.pdf');
    });

    Route::middleware('role:admin')->group(function () {

        Route::post('/incoming-material', [IncomingMaterialController::class, 'store'])->name('incoming-material.store');
        Route::put('/incoming-material/{id}', [IncomingMaterialController::class, 'update'])->name('incoming-material.update');
        Route::delete('/incoming-material/{id}', [IncomingMaterialController::class, 'destroy'])->name('incoming-material.destroy');

        Route::controller(SplitMaterialController::class)->prefix('split-material')->group(function () {
            Route::get('/', 'index')->name('split-material');
            Route::post('/', 'store')->name('split-material.store');
        });

        Route::prefix('warehouse')->group(function () {
            Route::resource('materials', MaterialController::class);
        });

        Route::controller(SupplierController::class)->prefix('supplier')->group(function () {
            Route::get('/', 'index')->name('supplier.index');
            Route::post('/', 'store')->name('supplier.store');
            Route::put('/{supplier}', 'update')->name('supplier.update');
            Route::patch('/{supplier}/toggle-status', 'toggleStatus')->name('supplier.toggle-status');
        });

        Route::post('/incoming-form', [IncomingFormController::class, 'store'])->name('incoming-form.store');
        Route::put('/incoming-form/{id}', [IncomingFormController::class, 'update'])->name('incoming-form.update');

        Route::post('/mtf-form', [MtfFormController::class, 'store'])->name('mtf-form.store');
        Route::post('/mtf-form/check-duplicate', [MtfFormController::class, 'checkDuplicate'])->name('mtf-form.check-duplicate');

        Route::get('/barcode-rak', [BarcodeController::class, 'index'])->name('barcode.index');
        Route::get('/barcode-rak/print', [BarcodeController::class, 'printAll'])->name('barcode.print');

        Route::get('/settings', [PageController::class, 'settings'])->name('settings');
        Route::get('/team-members', [TeamMembersController::class, 'index'])->name('team-members');
        Route::get('/roles', [TeamMembersController::class, 'index'])->name('roles');

        Route::controller(TeamMembersController::class)->prefix('team-members')->group(function () {
            Route::post('/invite', [InviteController::class, 'sendInvite'])->name('team-members.invite');
            Route::post('/', 'store')->name('team-members.store');
            Route::put('/{user}', 'update')->name('team-members.update');
            Route::delete('/{user}', 'destroy')->name('team-members.destroy');
            Route::patch('/{user}/toggle-status', 'toggleStatus')->name('team-members.toggle-status');
            Route::patch('/{user}/change-role', 'changeRole')->name('team-members.change-role');
        });

    });
});

Route::get('/debug/log', function () {
    $path = storage_path('logs/laravel.log');
    if (!file_exists($path)) {
        return response()->json(['lines' => []]);
    }
    return response()->json([
        'lines' => array_values(array_slice(file($path), -50))
    ]);
})->name('debug.log');