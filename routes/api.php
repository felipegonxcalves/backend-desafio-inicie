<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AuthController;

// Rotas de autenticação (públicas)
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);           // POST /api/auth/login
    Route::post('/registrar', [AuthController::class, 'registrar']);   // POST /api/auth/registrar

    // Rotas protegidas por autenticação
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);     // POST /api/auth/logout
        Route::get('/me', [AuthController::class, 'me']);              // GET /api/auth/me
    });
});

// Rotas para gerenciamento de alunos
Route::prefix('alunos')->group(function () {
    Route::get('/', [AlunoController::class, 'index']);          // GET /api/alunos - Listar todos
    Route::get('/{id}', [AlunoController::class, 'show']);       // GET /api/alunos/{id} - Buscar por ID
    Route::post('/', [AlunoController::class, 'store']);         // POST /api/alunos - Criar novo
    Route::put('/{id}', [AlunoController::class, 'update']);     // PUT /api/alunos/{id} - Atualizar
    Route::delete('/{id}', [AlunoController::class, 'destroy']); // DELETE /api/alunos/{id} - Excluir
});

// Rotas para chat em tempo real (protegidas por autenticação)
Route::prefix('chat')->middleware('auth:sanctum')->group(function () {
    Route::post('/enviar', [ChatController::class, 'enviarMensagem']);                           // POST /api/chat/enviar
    Route::get('/conversa/{usuario1Id}/{usuario2Id}', [ChatController::class, 'buscarConversa']); // GET /api/chat/conversa/{id1}/{id2}
    Route::get('/conversas/{usuarioId}', [ChatController::class, 'listarConversas']);           // GET /api/chat/conversas/{id}
    Route::put('/marcar-lida/{remetenteId}/{destinatarioId}', [ChatController::class, 'marcarComoLida']); // PUT /api/chat/marcar-lida/{id1}/{id2}
});
