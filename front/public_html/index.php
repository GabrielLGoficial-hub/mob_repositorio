<?php
$pageMap = require_once __DIR__ . "/../../backend/mapaDePaginas.php";
$metod = $_SERVER['REQUEST_METHOD'] ?? null;
$requiredPage = $_SERVER['REQUEST_URI'] ?? null;


if (!isset($pageMap[$metod])) {
    http_response_code(404);
    exit;
}

foreach ($pageMap[$metod] as $pagina) {
    if ($pagina === $requiredPage) {
        require_once __DIR__ . "/../../backend" . $pagina;
        break;
    }
}
