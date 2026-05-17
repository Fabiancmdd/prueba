<?php
/**
 * API de Estadísticas
 * Dashboard y métricas del sistema
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getConnection();

    $totalUsers = $pdo->query("SELECT COUNT(*) as total FROM usuarios")->fetch()['total'];
    $totalAttendance = $pdo->query("SELECT COUNT(*) as total FROM asistencias")->fetch()['total'];

    $presencial = $pdo->query("SELECT COUNT(*) as total FROM usuarios WHERE participacion_presencial = 1")->fetch()['total'];
    $monetario = $pdo->query("SELECT COUNT(*) as total FROM usuarios WHERE participacion_monetario = 1")->fetch()['total'];
    $especie = $pdo->query("SELECT COUNT(*) as total FROM usuarios WHERE participacion_especie = 1")->fetch()['total'];

    $avgParticipation = 0;
    if ($totalUsers > 0) {
        $stmt = $pdo->query("
            SELECT AVG(
                (participacion_presencial * 33.33) +
                (participacion_monetario * 33.33) +
                (participacion_especie * 33.34)
            ) as promedio
            FROM usuarios
        ");
        $avgParticipation = round($stmt->fetch()['promedio'] ?? 0, 2);
    }

    $recentAttendance = $pdo->query("
        SELECT a.fecha, a.turno, u.nombre_completo
        FROM asistencias a
        JOIN usuarios u ON a.usuario_id = u.id
        ORDER BY a.created_at DESC
        LIMIT 10
    ")->fetchAll();

    $attendanceByTurno = $pdo->query("
        SELECT turno, COUNT(*) as total
        FROM asistencias
        GROUP BY turno
    ")->fetchAll();

    echo json_encode([
        'success' => true,
        'data' => [
            'total_usuarios' => (int) $totalUsers,
            'total_asistencias' => (int) $totalAttendance,
            'participacion_presencial' => (int) $presencial,
            'participacion_monetario' => (int) $monetario,
            'participacion_especie' => (int) $especie,
            'promedio_participacion' => $avgParticipation,
            'asistencias_recientes' => $recentAttendance,
            'asistencias_por_turno' => $attendanceByTurno,
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
