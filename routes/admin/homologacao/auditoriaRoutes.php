<?php
namespace Routes\Admin\Homologacao;

use App\Http\Controllers\RegistroAuditoriaController;
use Illuminate\Support\Facades\Route;

Route::prefix('/app/adm')->group(function ($router) {
    /***
     * DEDICADO A AUDITORIA DO SISTEMA
     */
    Route::prefix('/auditoria')->group(function ($router) {
        // Route::get('/', [RegistroAuditoriaController::class, 'viewRegistrosAuditorias'])->name("registro.auditoria");
    });
})->middleware('auth');
