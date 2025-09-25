<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

Route::get('/', function () {
    return view('welcome');
});

// Rota para autenticação de canais privados do broadcasting
Broadcast::routes(['middleware' => ['auth:sanctum']]);
