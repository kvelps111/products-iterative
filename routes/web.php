<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\ProductController;

=======
>>>>>>> 1aeead6264c7e71d4b8455c93ba195d66e41dec4

Route::get('/', function () {
    return view('welcome');
});
<<<<<<< HEAD

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::post('/products/{product}/increase', [ProductController::class, 'increaseQuantity'])
    ->name('products.increase');

Route::post('/products/{product}/decrease', [ProductController::class, 'decreaseQuantity'])
    ->name('products.decrease');
Route::post('/products/{product}/tags', [ProductController::class, 'attachTags'])
    ->name('products.attachTags');

    // Autocomplete meklēšana
Route::get('/tags/search', [TagController::class, 'search'])->name('tags.search');

// Birku dzēšana no produkta
Route::post('/products/{product}/tags/remove', [ProductController::class, 'removeTag'])
    ->name('products.removeTag');



=======
>>>>>>> 1aeead6264c7e71d4b8455c93ba195d66e41dec4
