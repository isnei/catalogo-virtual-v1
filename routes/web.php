<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\TabelaPrecoController;
use App\Http\Controllers\PrazoTabelaPrecoController;
use App\Http\Controllers\RepresentanteController;
use App\Http\Controllers\ModeloController;
use App\Http\Controllers\CorModeloController;
use App\Http\Controllers\ImagemCorModeloController;
use App\Http\Controllers\ConstrucaoController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\GradeItemController;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('grupos', GrupoController::class);
    Route::resource('tabelas-precos', TabelaPrecoController::class);
    
    Route::resource('tabelas-precos.prazos',PrazoTabelaPrecoController::class);
    Route::resource('representantes',RepresentanteController::class);
    Route::resource('modelos', ModeloController::class);
    Route::resource('modelos.cores',CorModeloController::class);
    Route::resource('modelos.cores.imagens',ImagemCorModeloController::class);
    Route::resource('construcoes',ConstrucaoController::class)->parameters(['construcoes' => 'construcao',]);
    Route::resource('grades',GradeController::class);
    Route::resource('grades.itens',GradeItemController::class);

});

require __DIR__.'/auth.php';
