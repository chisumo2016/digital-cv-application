<?php

use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ResumeController::class, 'index'])->name('resume') ;
Route::post('/download', [ResumeController::class, 'download'])->name('download.store');
