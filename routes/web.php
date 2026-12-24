<?php
use App\Http\Controllers\BusinessController as C;
use App\Http\Controllers\PageController as P;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [C::class, 'login'])->name('login');
    Route::post('login', [C::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('customers', [P::class, 'customers'])->name('customers');
    Route::get('customers/{customer}', [P::class, 'customer'])->name('customers.show');
    Route::get('reports', [P::class, 'reports'])->name('reports');
    Route::post('logout', [C::class, 'logout'])->name('logout');
    Route::get('/', [C::class, 'dashboard'])->name('dashboard');
    Route::get('purchases', [C::class, 'purchases'])->name('purchases');
    Route::get('purchases/create', [C::class, 'createPurchase'])->name('purchases.create');
    Route::post('purchases', [C::class, 'storePurchase'])->name('purchases.store');
    Route::get('sales/create', [C::class, 'createSale'])->name('sales.create');
    Route::post('sales', [C::class, 'storeSale'])->name('sales.store');
    Route::get('due', [C::class, 'sales'])->name('due');
    Route::get('paid', [C::class, 'sales'])->name('paid');
    Route::get('payments', [C::class, 'payments'])->name('payments');
    Route::get('sales/{sale}/pay', [C::class, 'createPayment'])->name('payments.create');
    Route::post('sales/{sale}/pay', [C::class, 'storePayment'])->name('payments.store');
});
