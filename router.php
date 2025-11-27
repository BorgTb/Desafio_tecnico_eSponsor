<?php

/**
 * Router para el servidor de desarrollo PHP
 * Este archivo redirige las peticiones correctamente cuando usas: php -S localhost:8000 -t public router.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Si el archivo existe, lo sirve directamente
if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    return false;
}

// De lo contrario, pasa por index.php
require_once __DIR__ . '/public/index.php';
