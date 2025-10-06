<?php

use App\Http\Controllers\CaptionController;

Route::get('/', [CaptionController::class, 'index'])->name('home');
Route::post('/generate', [CaptionController::class, 'generate'])->name('generate.caption');

