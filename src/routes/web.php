<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/debug', function () {
    return [
        'ip' => request()->ip(),
        'secure' => request()->secure(),
        'url' => request()->fullUrl(),
    ];
});

Route::get('/upload', [UploadController::class, 'index']);
Route::post('/upload', [UploadController::class, 'store']);
Route::delete('/upload/{upload}', [UploadController::class, 'destroy'])->name('upload.destroy');
