<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/boutique', function () {
    return view('boutique');
});
Route::get('/produits/{id}', [ProduitsController::class, "detail"]);
