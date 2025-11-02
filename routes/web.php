<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\DB; // Import DB Facade


Route::get('/', function () {
  $todos = ['Learn Laravel', 'Learn Blade', 'Build Cool Stuff'];
  return view('welcome', ['todos' => $todos]);
});

Route::get('/products', [ProductsController::class, 'index']);
Route::get('/products/edit', [ProductsController::class, 'edit']);
Route::get('/products/create', [ProductsController::class, 'create']);