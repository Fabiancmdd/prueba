<?php
/**
 * API de Participación
 * Actualización rápida de tipos de participación
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

try {
    $pdo = getConnection();
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['id']) || !isset($data['tipo']) || !isset($data['valor'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID, tipo y valor son obligatorios']);
        exit;
    }

    $tiposValidos = ['participacion_presencial', 'participacion_monetario', 'participacion_especie'];
    if (!in_array($data['tipo'], $tiposValidos)) {
        http_response_code(400);
        echo json_encode(['error' => 'Tipo de participación inválido']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE usuarios SET {$data['tipo']} = ? WHERE id = ?");
    $stmt->execute([(int) $data['valor'], (int) $data['id']]);

    $userStmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $userStmt->execute([(int) $data['id']]);
    $user = $userStmt->fetch();

    $porcentaje = 0;
    if ($user) {
        if ((int) $user['participacion_presencial']) $porcentaje += 33.33;
        if ((int) $user['participacion_monetario']) $porcentaje += 33.33;
        if ((int) $user['participacion_especie']) $porcentaje += 33.34;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Participación actualizada',
        'porcentaje' => round($porcentaje, 2)
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
