<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('beranda'));
Route::get('/data-guru', fn () => view('dataguru'));
Route::get('/tentang', fn () => view('tentang'));