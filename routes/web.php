<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\HubController;
use App\Http\Controllers\TributacaoEmpresaController;
use Illuminate\Support\Facades\Route;

// Central de Empresas (Hub)
Route::get('/', [HubController::class, 'index'])->name('hub.index');

// Busca instantânea para o modal "Selecionar Empresa"
Route::get('/empresas/buscar', [EmpresaController::class, 'buscar'])->name('empresas.buscar');

// CRUD completo de Empresas
Route::get('/empresas', [EmpresaController::class, 'index'])->name('empresas.index');
Route::get('/empresas/nova', [EmpresaController::class, 'create'])->name('empresas.create');
Route::post('/empresas', [EmpresaController::class, 'store'])->name('empresas.store');
Route::get('/empresas/{empresa}/editar', [EmpresaController::class, 'edit'])->name('empresas.edit');
Route::put('/empresas/{empresa}', [EmpresaController::class, 'update'])->name('empresas.update');
Route::get('/empresas/{empresa}/excluir', [EmpresaController::class, 'confirmDelete'])->name('empresas.confirm-delete');
Route::delete('/empresas/{empresa}', [EmpresaController::class, 'destroy'])->name('empresas.destroy');
Route::post('/empresas/{empresa}/selecionar', [EmpresaController::class, 'selecionar'])->name('empresas.selecionar');

// Histórico Tributário da Empresa (TRIBUTACAO_EMPRESA)
Route::post('/empresas/{empresa}/tributacoes', [TributacaoEmpresaController::class, 'store'])->name('empresas.tributacoes.store');
Route::put('/empresas/{empresa}/tributacoes/{tributacao}', [TributacaoEmpresaController::class, 'update'])->name('empresas.tributacoes.update');
Route::delete('/empresas/{empresa}/tributacoes/{tributacao}', [TributacaoEmpresaController::class, 'destroy'])->name('empresas.tributacoes.destroy');

// Dashboard Fiscal (com dados fictícios/demonstrativos por enquanto)
Route::get('/empresas/{empresa}/dashboard', [DashboardController::class, 'show'])->name('dashboard.show');
