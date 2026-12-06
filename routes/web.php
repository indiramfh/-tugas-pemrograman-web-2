<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartemenController;

Route::redirect('/', '/employees');

// Route untuk Karyawan (Employees)
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show'); // Tambahan Route Show Karyawan
Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

// Route untuk Departemen
Route::get('/departemen', [DepartemenController::class, 'index'])->name('departemen.index');
Route::get('/departemen/create', [DepartemenController::class, 'create'])->name('departemen.create');
Route::post('/departemen', [DepartemenController::class, 'store'])->name('departemen.store');
Route::get('/departemen/{departemen}', [DepartemenController::class, 'show'])->name('departemen.show'); // Tambahan Route Show Departemen
Route::get('/departemen/{departemen}/edit', [DepartemenController::class, 'edit'])->name('departemen.edit');
Route::put('/departemen/{departemen}', [DepartemenController::class, 'update'])->name('departemen.update');
Route::delete('/departemen/{departemen}', [DepartemenController::class, 'destroy'])->name('departemen.destroy');