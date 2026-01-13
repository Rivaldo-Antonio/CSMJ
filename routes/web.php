<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\CadastroController;


/**Cadastro */
Route::get('/', [CadastroController::class, 'index'])->name('site.cadastro');
Route::post('/cadastro', [CadastroController::class, 'store'])->name('site.cadastro.store');
Route::get('/provincias/{provincia}/comarcas', [CadastroController::class, 'getComarcas'])->name('site.comarcas');




/* inclui as rotas de autenticação do ficheiro auth.php */
require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';
