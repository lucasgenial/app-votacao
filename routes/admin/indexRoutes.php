<?php

namespace Routes\Admin;

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

//Route::get('/', [AuthController::class, 'sair'])->name("sairApp");
Route::get('/', function () {
    return redirect('/votacao');
});

/*

Route::get('/votacao', function () {
    return view('votacao.index');
})->name('votacao');

*/
