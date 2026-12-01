<?php
use App\Http\Controllers\{CategoryController,DashboardController,OrderController,PaymentController,PhotoController,ProductController,ProfileController,PurchaseController,ReportController,SaleController,UserController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth','role:admin,pegawai,customer'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class,'update'])->name('profile.update');
    Route::get('/foto', [PhotoController::class,'edit'])->name('photo.edit');
    Route::post('/foto', [PhotoController::class,'update'])->name('photo.update')->middleware('throttle:10,1');
    Route::get('payments/{payment}/proof', [PaymentController::class,'proof'])->name('payments.proof');
    
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });

    Route::middleware('role:admin,pegawai')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('products', ProductController::class)->except('show');
        Route::resource('purchases', PurchaseController::class)->only(['index','create','store']);
        Route::resource('sales', SaleController::class)->only(['index','create','store','show']);
        Route::patch('sales/{sale}/status', [SaleController::class,'status'])->name('sales.status');
        Route::post('sales/{sale}/cash', [PaymentController::class,'cash'])->name('sales.cash');
        Route::patch('payments/{payment}', [PaymentController::class,'verify'])->name('payments.verify');
        Route::get('reports', [ReportController::class,'index'])->name('reports.index');
        Route::get('reports/pdf', [ReportController::class,'pdf'])->name('reports.pdf');
    });

    Route::middleware('role:customer')->group(function () {
        Route::resource('orders', OrderController::class)->only(['index','create','store','show'])->parameters(['orders'=>'sale']);
        Route::post('orders/{sale}/pay', [PaymentController::class,'pay'])->name('orders.pay')->middleware('throttle:10,1');
    });
});
require __DIR__.'/auth.php';