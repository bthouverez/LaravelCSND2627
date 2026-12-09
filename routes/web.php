<?php

use Illuminate\Support\Facades\Route;
use App\Models\Dragon;
use Illuminate\Validation\Rule;
use App\Http\Controllers\DragonController;
use App\Http\Controllers\HumanController;

/*
Une route attend "en paramètres" une URL et un type de requête HTTP
*/

Route::get('/test', function() {
    return view('layout-amber');
});

Route::get('/', function () {
    return redirect('/dragons');
});




////////////////////////
///// CRUD DRAGONS /////
////////////////////////

/*
Route::get('/dragons', [DragonController::class, 'index']);
Route::get('/dragons/create', [DragonController::class, 'create']);
Route::get('/dragons/{dragon}', [DragonController::class, 'show']);
Route::post('/dragons', [DragonController::class, 'store']);
Route::get('/dragons/{dragon}/edit', [DragonController::class, 'edit']);
Route::patch('/dragons/{dragon}', [DragonController::class, 'update']);
Route::delete('/dragons/{dragon}', [DragonController::class, 'destroy']);
*/

Route::resource('/dragons', DragonController::class);
Route::resource('/humans', HumanController::class);



//php artisan make:model Human -mfrc

