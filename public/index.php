<?php
// ARCHIVO: public/index.php
// Este es el PRIMER archivo que ejecuta el servidor

// 1. Marca el inicio
define('LARAVEL_START', microtime(true));

// 2. Carga las herramientas de Laravel
require __DIR__.'/../vendor/autoload.php';

// 3. Prepara la aplicación
$app = require_once __DIR__.'/../bootstrap/app.php';

// 4. Maneja la solicitud del visitante
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

// 5. Envía la respuesta al navegador
$response->send();

// 6. Finaliza
$kernel->terminate($request, $response);