<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'application' => 'Decameron Hotels API',
    'status' => 'ok',
]));
