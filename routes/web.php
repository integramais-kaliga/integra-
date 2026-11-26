<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/cadastro', function () {
    return view('auth.cadastro');
})->name('cadastro');

Route::get('/aluno', function () {
    return view('aluno');
})->name('aluno');