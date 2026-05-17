<?php
/**
 * API de Usuarios
 * CRUD completo para gestión de participantes
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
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
            if (isset($_GET['id'])) {
                getUser($pdo, (int) $_GET['id']);
            } elseif (isset($_GET['search'])) {
                searchUsers($pdo);
            } else {
                getUsers($pdo);
            }
            break;

        case 'POST':
            createUser($pdo);
            break;

        case 'PUT':
            updateUser($pdo);
            break;

        case 'DELETE':
            deleteUser($pdo);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function getUsers(PDO $pdo): void
{
    $stmt = $pdo->query("
        SELECT u.*,
            (SELECT COUNT(*) FROM asistencias WHERE usuario_id = u.id) as total_asistencias
        FROM usuarios u
        ORDER BY u.nombre_completo ASC
    ");
    $users = $stmt->fetchAll();

    foreach ($users as &$user) {
        $user['porcentaje_participacion'] = calcularPorcentaje($user);
    }

    echo json_encode(['success' => true, 'data' => $users]);
}

function getUser(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare("
        SELECT u.*,
            (SELECT COUNT(*) FROM asistencias WHERE usuario_id = u.id) as total_asistencias
        FROM usuarios u
        WHERE u.id = ?
    ");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        http_response_code(404);
        echo json_encode(['error' => 'Usuario no encontrado']);
        return;
    }

    $user['porcentaje_participacion'] = calcularPorcentaje($user);

    $stmtAsis = $pdo->prepare("SELECT * FROM asistencias WHERE usuario_id = ? ORDER BY fecha DESC, FIELD(turno, 'manana', 'tarde', 'noche')");
    $stmtAsis->execute([$id]);
    $user['asistencias'] = $stmtAsis->fetchAll();

    echo json_encode(['success' => true, 'data' => $user]);
}

function searchUsers(PDO $pdo): void
{
    $conditions = [];
    $params = [];

    if (!empty($_GET['nombre'])) {
        $conditions[] = "u.nombre_completo LIKE ?";
        $params[] = '%' . $_GET['nombre'] . '%';
    }
    if (!empty($_GET['carnet'])) {
        $conditions[] = "u.carnet_identidad LIKE ?";
        $params[] = '%' . $_GET['carnet'] . '%';
    }
    if (!empty($_GET['fecha_nacimiento'])) {
        $conditions[] = "u.fecha_nacimiento = ?";
        $params[] = $_GET['fecha_nacimiento'];
    }
    if (!empty($_GET['telefono'])) {
        $conditions[] = "u.telefono LIKE ?";
        $params[] = '%' . $_GET['telefono'] . '%';
    }
    if (!empty($_GET['email'])) {
        $conditions[] = "u.email LIKE ?";
        $params[] = '%' . $_GET['email'] . '%';
    }
    if (!empty($_GET['recinto'])) {
        $conditions[] = "u.recinto_votacion LIKE ?";
        $params[] = '%' . $_GET['recinto'] . '%';
    }
    if (!empty($_GET['mesa'])) {
        $conditions[] = "u.mesa_votacion LIKE ?";
        $params[] = '%' . $_GET['mesa'] . '%';
    }

    $where = '';
    if (!empty($conditions)) {
        $where = 'WHERE ' . implode(' AND ', $conditions);
    }

    $stmt = $pdo->prepare("
        SELECT u.*,
            (SELECT COUNT(*) FROM asistencias WHERE usuario_id = u.id) as total_asistencias
        FROM usuarios u
        $where
        ORDER BY u.nombre_completo ASC
    ");
    $stmt->execute($params);
    $users = $stmt->fetchAll();

    foreach ($users as &$user) {
        $user['porcentaje_participacion'] = calcularPorcentaje($user);
    }

    echo json_encode(['success' => true, 'data' => $users]);
}

function createUser(PDO $pdo): void
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['nombre_completo']) || empty($data['carnet_identidad'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Nombre completo y carnet de identidad son obligatorios']);
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO usuarios (nombre_completo, carnet_identidad, fecha_nacimiento, telefono, email,
                             recinto_votacion, mesa_votacion, participacion_presencial,
                             participacion_monetario, participacion_especie)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        trim($data['nombre_completo']),
        trim($data['carnet_identidad']),
        $data['fecha_nacimiento'] ?? null,
        $data['telefono'] ?? null,
        $data['email'] ?? null,
        $data['recinto_votacion'] ?? null,
        $data['mesa_votacion'] ?? null,
        (int) ($data['participacion_presencial'] ?? 0),
        (int) ($data['participacion_monetario'] ?? 0),
        (int) ($data['participacion_especie'] ?? 0),
    ]);

    $id = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'message' => 'Usuario registrado exitosamente', 'id' => $id]);
}

function updateUser(PDO $pdo): void
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID de usuario requerido']);
        return;
    }

    $stmt = $pdo->prepare("
        UPDATE usuarios SET
            nombre_completo = ?,
            carnet_identidad = ?,
            fecha_nacimiento = ?,
            telefono = ?,
            email = ?,
            recinto_votacion = ?,
            mesa_votacion = ?,
            participacion_presencial = ?,
            participacion_monetario = ?,
            participacion_especie = ?
        WHERE id = ?
    ");

    $stmt->execute([
        trim($data['nombre_completo']),
        trim($data['carnet_identidad']),
        $data['fecha_nacimiento'] ?? null,
        $data['telefono'] ?? null,
        $data['email'] ?? null,
        $data['recinto_votacion'] ?? null,
        $data['mesa_votacion'] ?? null,
        (int) ($data['participacion_presencial'] ?? 0),
        (int) ($data['participacion_monetario'] ?? 0),
        (int) ($data['participacion_especie'] ?? 0),
        (int) $data['id'],
    ]);

    echo json_encode(['success' => true, 'message' => 'Usuario actualizado exitosamente']);
}

function deleteUser(PDO $pdo): void
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID de usuario requerido']);
        return;
    }

    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([(int) $data['id']]);

    echo json_encode(['success' => true, 'message' => 'Usuario eliminado exitosamente']);
}

function calcularPorcentaje(array $user): float
{
    $total = 0;
    $count = 0;

    if ((int) $user['participacion_presencial']) {
        $total += 33.33;
        $count++;
    }
    if ((int) $user['participacion_monetario']) {
        $total += 33.33;
        $count++;
    }
    if ((int) $user['participacion_especie']) {
        $total += 33.34;
        $count++;
    }

    return round($total, 2);
}
