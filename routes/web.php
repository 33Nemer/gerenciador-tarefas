<?php
 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
 
// Redireciona raiz para login
Route::get('/', fn () => redirect()->route('login'));
 
// ── Rotas públicas (visitantes) ───────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});
 
// ── Rotas protegidas (usuário autenticado) ────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
 
    // CRUD de tarefas
    Route::resource('tasks', TaskController::class);
 
    // Marcar / desmarcar tarefa como concluída
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggleStatus'])
        ->name('tasks.toggle');
});
