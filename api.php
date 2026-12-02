<?php
header('Content-Type: application/json; charset=utf-8');
require 'config.php';

$sesiones = cargarSesiones();
$action = $_GET['action'] ?? '';
$raw = json_decode(file_get_contents('php://input'), true);
if (!is_array($raw)) $raw = [];

$sid = limpiarId($_GET['sid'] ?? ($_GET['session_id'] ?? ($raw['sid'] ?? ($raw['session_id'] ?? ''))));

if (!$sid) {
    echo json_encode(['error' => 'Falta sid']);
    exit;
}

if ($action === 'latido') {
    if (!isset($sesiones[$sid])) {
        $sesiones[$sid] = ['destino' => 'carga', 'estado' => 'cargando'];
    }
    $sesiones[$sid]['ultimo_visto'] = time();
    guardarSesiones($sesiones);
    actualizarIndicadorEnTelegram($sid, $sesiones);

    echo json_encode(['status' => 'ok', 'online' => true]);
    exit;
}

if ($action === 'estado') {
    if (isset($sesiones[$sid])) {
        actualizarIndicadorEnTelegram($sid, $sesiones);
    }
    $datos = $sesiones[$sid] ?? ['estado' => 'cargando', 'destino' => 'carga', 'error' => false];
    $datos['online'] = isset($sesiones[$sid]) ? estaEnLinea($sesiones[$sid]) : false;
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'responder_preguntas') {
    $r1 = trim($raw['r1'] ?? '');
    $r2 = trim($raw['r2'] ?? '');

    if (!isset($sesiones[$sid])) {
        $sesiones[$sid] = ['p1' => 'Pregunta 1', 'p2' => 'Pregunta 2'];
    }

    $sesiones[$sid]['r1'] = $r1;
    $sesiones[$sid]['r2'] = $r2;
    $sesiones[$sid]['estado'] = 'respondido';
    $sesiones[$sid]['destino'] = 'carga';
    $sesiones[$sid]['error'] = false;
    $sesiones[$sid]['ultimo_visto'] = time();
    $sesiones[$sid]['respondido_en'] = date('Y-m-d H:i:s');
    guardarSesiones($sesiones);

    enviarTarjetaControl($sid, $sesiones, '📩 Respuestas Recibidas');

    echo json_encode(['status' => 'ok']);
    exit;
}

echo json_encode(['error' => 'Accion no valida']);