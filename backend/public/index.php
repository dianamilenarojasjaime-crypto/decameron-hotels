<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Registrar el autoloader de Composer
require __DIR__.'/../vendor/autoload.php';

// Ejecutar la aplicacion y procesar la solicitud
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
