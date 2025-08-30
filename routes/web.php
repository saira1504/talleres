<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TallerController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rutas públicas
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Rutas de autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rutas protegidas
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    
    // Perfil de usuario
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Talleres
    Route::get('/talleres', [TallerController::class, 'index'])->name('talleres.index');
    Route::get('/talleres/{taller}', [TallerController::class, 'show'])->name('talleres.show');
    
    // Inscripciones
    Route::post('/talleres/{taller}/inscribir', [TallerController::class, 'inscribir'])->name('talleres.inscribir');
    Route::post('/talleres/{taller}/cancelar-inscripcion', [TallerController::class, 'cancelarInscripcion'])->name('talleres.cancelar-inscripcion');
    Route::get('/mis-inscripciones', [InscripcionController::class, 'misInscripciones'])->name('inscripciones.mis-inscripciones');
    Route::post('/inscripciones/{inscripcion}/calificar', [InscripcionController::class, 'calificar'])->name('inscripciones.calificar');
    Route::post('/inscripciones/{inscripcion}/asistencia', [InscripcionController::class, 'registrarAsistencia'])->name('inscripciones.asistencia');
});

// Rutas de administrador
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Gestión de usuarias
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Gestión de talleres
    Route::get('/workshops', [AdminController::class, 'workshops'])->name('workshops.index');
    Route::get('/workshops/create', [AdminController::class, 'createWorkshop'])->name('workshops.create');
    Route::post('/workshops', [AdminController::class, 'storeWorkshop'])->name('workshops.store');
    Route::get('/workshops/{taller}', [AdminController::class, 'showWorkshop'])->name('workshops.show');
    Route::get('/workshops/{taller}/edit', [AdminController::class, 'editWorkshop'])->name('workshops.edit');
    Route::put('/workshops/{taller}', [AdminController::class, 'updateWorkshop'])->name('workshops.update');
    Route::delete('/workshops/{taller}', [AdminController::class, 'deleteWorkshop'])->name('workshops.delete');
    Route::post('/workshops/{taller}/finalizar', [AdminController::class, 'finalizarTaller'])->name('workshops.finalizar');
    
    // Estadísticas y reportes
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});
