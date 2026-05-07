<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShoeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});


//DASHBOARD


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//authenticated routes

Route::middleware('auth')->group(function () {

    //profile(Default brreze)

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');



    //shoes routes

    Route::get('/shoes', [ShoeController::class, 'index'])
        ->name('shoes.index');

    Route::get('/shoes/create', [ShoeController::class, 'create'])
        ->name('shoes.create');

    Route::post('/shoes', [ShoeController::class, 'store'])
        ->name('shoes.store');

    Route::get('/shoes/{shoe}/edit', [ShoeController::class, 'edit'])
        ->name('shoes.edit');

    Route::put('/shoes/{shoe}', [ShoeController::class, 'update'])
        ->name('shoes.update');

    Route::delete('/shoes/{shoe}', [ShoeController::class, 'destroy'])
        ->name('shoes.destroy');



    //orders routes

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])
        ->name('orders.edit');

    Route::put('/orders/{order}', [OrderController::class, 'update'])
        ->name('orders.update');

    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
        ->name('orders.destroy');



    //payments routes

    Route::get('/payments', [PaymentController::class, 'index'])
        ->name('payments.index');

    Route::get('/payments/create', [PaymentController::class, 'create'])
        ->name('payments.create');

    Route::post('/payments', [PaymentController::class, 'store'])
        ->name('payments.store');

    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])
        ->name('payments.edit');

    Route::put('/payments/{payment}', [PaymentController::class, 'update'])
        ->name('payments.update');

    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])
        ->name('payments.destroy');

});



require __DIR__.'/auth.php';