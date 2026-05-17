<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isEmployee()) {
        return redirect()->route('employee.dashboard');
    }

    abort(403, 'Tu usuario no tiene un rol válido asignado.');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rutas del administrador
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    Route::get('/inventory', [\App\Http\Controllers\Admin\InventoryController::class, 'index'])
        ->name('inventory.index');

    Route::get('/inventory-movements', [\App\Http\Controllers\Admin\InventoryMovementController::class, 'index'])
        ->name('inventory-movements.index');

    Route::get('/inventory-movements/create', [\App\Http\Controllers\Admin\InventoryMovementController::class, 'create'])
        ->name('inventory-movements.create');

    Route::post('/inventory-movements', [\App\Http\Controllers\Admin\InventoryMovementController::class, 'store'])
        ->name('inventory-movements.store');

    Route::get('/inventory-movements/{inventoryMovement}', [\App\Http\Controllers\Admin\InventoryMovementController::class, 'show'])
        ->name('inventory-movements.show');

    Route::get('/cash-registers', [\App\Http\Controllers\Admin\CashRegisterController::class, 'index'])
        ->name('cash-registers.index');

    Route::get('/cash-registers/create', [\App\Http\Controllers\Admin\CashRegisterController::class, 'create'])
        ->name('cash-registers.create');

    Route::post('/cash-registers', [\App\Http\Controllers\Admin\CashRegisterController::class, 'store'])
        ->name('cash-registers.store');

    Route::get('/cash-registers/{cashRegister}', [\App\Http\Controllers\Admin\CashRegisterController::class, 'show'])
        ->name('cash-registers.show');

    Route::get('/cash-registers/{cashRegister}/close', [\App\Http\Controllers\Admin\CashRegisterController::class, 'close'])
        ->name('cash-registers.close');

    Route::patch('/cash-registers/{cashRegister}/close', [\App\Http\Controllers\Admin\CashRegisterController::class, 'closeStore'])
        ->name('cash-registers.close-store');

    Route::get('/sales', [\App\Http\Controllers\Admin\SaleController::class, 'index'])
        ->name('sales.index');

    Route::get('/sales/create', [\App\Http\Controllers\Admin\SaleController::class, 'create'])
        ->name('sales.create');

    Route::post('/sales', [\App\Http\Controllers\Admin\SaleController::class, 'store'])
        ->name('sales.store');

    Route::get('/sales/{sale}', [\App\Http\Controllers\Admin\SaleController::class, 'show'])
        ->name('sales.show');

    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/pdf/{period}', [\App\Http\Controllers\Admin\ReportController::class, 'downloadPdf'])
        ->name('reports.pdf');
});

/*
|--------------------------------------------------------------------------
| Rutas del empleado
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Employee\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/sales', [\App\Http\Controllers\Employee\SaleController::class, 'index'])
        ->name('sales.index');

    Route::get('/sales/create', [\App\Http\Controllers\Employee\SaleController::class, 'create'])
        ->name('sales.create');

    Route::post('/sales', [\App\Http\Controllers\Employee\SaleController::class, 'store'])
        ->name('sales.store');

    Route::get('/sales/{sale}', [\App\Http\Controllers\Employee\SaleController::class, 'show'])
        ->name('sales.show');

    Route::get('/cash-registers', [\App\Http\Controllers\Employee\CashRegisterController::class, 'index'])
        ->name('cash-registers.index');

    Route::get('/cash-registers/create', [\App\Http\Controllers\Employee\CashRegisterController::class, 'create'])
        ->name('cash-registers.create');

    Route::post('/cash-registers', [\App\Http\Controllers\Employee\CashRegisterController::class, 'store'])
        ->name('cash-registers.store');

    Route::get('/cash-registers/{cashRegister}', [\App\Http\Controllers\Employee\CashRegisterController::class, 'show'])
        ->name('cash-registers.show');

    Route::get('/cash-registers/{cashRegister}/close', [\App\Http\Controllers\Employee\CashRegisterController::class, 'close'])
        ->name('cash-registers.close');

    Route::patch('/cash-registers/{cashRegister}/close', [\App\Http\Controllers\Employee\CashRegisterController::class, 'closeStore'])
        ->name('cash-registers.close-store');
});

/*
|--------------------------------------------------------------------------
| Ruta POS general
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/pos', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.sales.create');
        }

        if ($user->isEmployee()) {
            return redirect()->route('employee.sales.create');
        }

        abort(403, 'Tu usuario no tiene un rol válido asignado.');
    })->name('pos.index');
});

/*
|--------------------------------------------------------------------------
| Perfil de usuario
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';