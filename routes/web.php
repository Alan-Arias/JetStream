<?php

use App\Livewire\CrudPersona;
use App\Livewire\PersonaForm;
use App\Http\Controllers\PersonaController;

    Route::get('/', function () {
        return view('welcome');
    })->name('welcome');
    
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::resource('personas', PersonaController::class)->except(['show']);
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
        Route::get('/personas/create', PersonaForm::class)->name('personas.create');
    Route::get('/personas/{id}/edit', PersonaForm::class)->name('personas.edit');
    });
