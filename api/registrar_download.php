<?php
require_once __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}
$recurso = trim((string) ($_POST['recurso'] ?? ''));
$tipo = preg_replace('/[^a-z0-9]/', '', strtolower((string) ($_POST['tipo'] ?? 'arquivo')));
if ($recurso !== '') {
    registrarDownload($recurso, $tipo ?: 'arquivo');
}
header('Content-Type: application/json');
echo json_encode(['ok' => true]);
