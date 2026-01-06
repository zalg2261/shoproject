<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

Route::post('/produk/list', [ProdukController::class, 'list']);
