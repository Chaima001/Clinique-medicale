<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/rendezvous', [App\Http\Controllers\RendezvousController::class, 'create'])->name('rendezvous.create');
Route::post('/rendezvous', [App\Http\Controllers\RendezvousController::class, 'store'])->name('rendezvous.store');
