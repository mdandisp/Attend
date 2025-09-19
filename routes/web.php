<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
Route::get('/attendances/view/pdf', [AttendanceController::class, 'viewPdf'])->name('attendances.viewPdf');
Route::get('/attendances/download/pdf', [AttendanceController::class, 'exportPdf'])->name('attendances.exportPdf');

