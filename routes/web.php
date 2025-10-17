<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarefaController;

Route::get('/', function () {
    return view('home');
});


Route::get('/', [TarefaController::class, 'index'])->name('home');
Route::get('/tarefa1', [TarefaController::class, 'tarefa1'])->name('tarefa1');
Route::post('/tarefa1/result', [TarefaController::class, 'tarefa1Result'])->name('tarefa1.result');
Route::get('/tarefa2', [TarefaController::class, 'tarefa2'])->name('tarefa2');
Route::post('/tarefa2/result', [TarefaController::class, 'tarefa2Result'])->name('tarefa2.result');
Route::get('/tarefa2/partec2', [TarefaController::class, 'tarefa2Parte2'])->name('tarefa2.partec2');
Route::post('/tarefa2/partec2/result', [TarefaController::class, 'tarefa2Parte2Result'])->name('tarefa2.partec2.result');
Route::get('/tarefa3', [TarefaController::class, 'tarefa3'])->name('tarefa3');
Route::post('/tarefa3/result', [TarefaController::class, 'tarefa3Result'])->name('tarefa3.result');



