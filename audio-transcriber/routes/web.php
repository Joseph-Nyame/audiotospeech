<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AudioTranscriber;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [AudioTranscriber::class, 'index'])->name('home');
Route::post('/transcribe', [AudioTranscriber::class, 'transcribe'])->name('transcribe');
