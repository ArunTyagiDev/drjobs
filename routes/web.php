<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DbjobsController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/jobs', [DbjobsController::class, 'index'])->name('jobs.index');
Route::get('/jobs/edit/{id}', [DbjobsController::class, 'edit'])->name('jobs.edit');
Route::get('/jobs/view/{id}', [DbjobsController::class, 'view'])->name('jobs.view');
Route::get('/jobs/delete/{id}', [DbjobsController::class, 'delete'])->name('jobs.delete');