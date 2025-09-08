<?php
// globals.php — calcula BASE_URL de forma robusta e SEM barras duplicadas
$scheme = (
  (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
  || (isset($_SERVER['REQUEST_SCHEME']) && $_SERVER['REQUEST_SCHEME'] === 'https')
) ? 'https' : 'http';

$host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost'; // já inclui porta se houver (ex.: localhost:8080)

// Use SCRIPT_NAME para basear no caminho do arquivo chamado (ex.: /sitecybermais/index.php)
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')); // normaliza
$scriptDir = $scriptDir === '/' ? '' : $scriptDir; // raiz fica vazia

$BASE_URL = rtrim($scheme . '://' . $host . $scriptDir, '/') . '/';
