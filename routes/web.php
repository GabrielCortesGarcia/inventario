<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{DashboardController,ProductController,CategoryController,SupplierController,InventoryMovementController,ReportController};

Route::get('/', fn()=>redirect()->route('dashboard'));

Route::middleware(['auth','verified'])->group(function(){
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->only(['index','store','update','destroy']);
    Route::resource('suppliers', SupplierController::class)->only(['index','store','update','destroy']);

    Route::get('inventory', [InventoryMovementController::class,'index'])->name('inventory.index');
    Route::post('inventory', [InventoryMovementController::class,'store'])->middleware('role:admin')->name('inventory.store');

    // Reportes
    Route::get('reports/products.xlsx', [ReportController::class,'productsExcel'])->name('reports.products.xlsx');
    Route::get('reports/products.pdf',  [ReportController::class,'productsPdf'])->name('reports.products.pdf');
    Route::get('reports/movements.xlsx',[ReportController::class,'movementsExcel'])->name('reports.movements.xlsx');
});

require __DIR__.'/auth.php';
