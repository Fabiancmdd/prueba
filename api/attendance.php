<?php
/**
 * API de Asistencias
 * Gestión de registros de asistencia por usuario
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    $pdo = getConnection();

    switch ($method) {
        case 'GET':
            if (isset($_GET['usuario_id'])) {
                getAttendance($pdo, (int) $_GET['usuario_id']);
            } else {
                getAllAttendance($pdo);
            }
            break;

        case 'POST':
            createAttendance($pdo);
            break;

        case 'DELETE':
            deleteAttendance($pdo);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function getAllAttendance(PDO $pdo): void
{
    $stmt = $pdo->query("
        SELECT a.*, u.nombre_completo
        FROM asistencias a
        JOIN usuarios u ON a.usuario_id = u.id
        ORDER BY a.fecha DESC, FIELD(a.turno, 'manana', 'tarde', 'noche')
    ");
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
}

function getAttendance(PDO $pdo, int $userId): void
{
    $stmt = $pdo->prepare("
        SELECT a.*, u.nombre_completo
        FROM asistencias a
        JOIN usuarios u ON a.usuario_id = u.id
        WHERE a.usuario_id = ?
        ORDER BY a.fecha DESC, FIELD(a.turno, 'manana', 'tarde', 'noche')
    ");
    $stmt->execute([$userId]);
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
}

function createAttendance(PDO $pdo): void
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['usuario_id']) || empty($data['fecha']) || empty($data['turno'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Usuario, fecha y turno son obligatorios']);
        return;
    }

    $validTurnos = ['manana', 'tarde', 'noche'];
    if (!in_array($data['turno'], $validTurnos)) {
        http_response_code(400);
        echo json_encode(['error' => 'Turno inválido. Use: manana, tarde o noche']);
        return;
    }

    $checkStmt = $pdo->prepare("SELECT id FROM asistencias WHERE usuario_id = ? AND fecha = ? AND turno = ?");
    $checkStmt->execute([(int) $data['usuario_id'], $data['fecha'], $data['turno']]);

    if ($checkStmt->fetch()) {
        http_response_code(409);
        echo json_encode(['error' => 'Ya existe un registro de asistencia para este usuario en esta fecha y turno']);
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO asistencias (usuario_id, fecha, turno, observaciones)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        (int) $data['usuario_id'],
        $data['fecha'],
        $data['turno'],
        $data['observaciones'] ?? null,
    ]);

    $id = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'message' => 'Asistencia registrada exitosamente', 'id' => $id]);
}

function deleteAttendance(PDO $pdo): void
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID de asistencia requerido']);
        return;
    }

    $stmt = $pdo->prepare("DELETE FROM asistencias WHERE id = ?");
    $stmt->execute([(int) $data['id']]);

    echo json_encode(['success' => true, 'message' => 'Asistencia eliminada exitosamente']);
}
