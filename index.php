<?php
$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
require_once 'includes/header.php';
?>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-primary">
            <div class="stat-card-body">
                <div class="stat-card-info">
                    <h6>Total Usuarios</h6>
                    <h2 id="statTotalUsers">0</h2>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-success">
            <div class="stat-card-body">
                <div class="stat-card-info">
                    <h6>Total Asistencias</h6>
                    <h2 id="statTotalAttendance">0</h2>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-warning">
            <div class="stat-card-body">
                <div class="stat-card-info">
                    <h6>Promedio Participación</h6>
                    <h2 id="statAvgParticipation">0%</h2>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card stat-card-info">
            <div class="stat-card-body">
                <div class="stat-card-info">
                    <h6>P. Presencial</h6>
                    <h2 id="statPresencial">0</h2>
                </div>
                <div class="stat-card-icon">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-6">
        <div class="card custom-card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-pie-chart-fill me-2"></i>Distribución de Participación</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="participationChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card custom-card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bar-chart-fill me-2"></i>Asistencia por Turno</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Attendance -->
<div class="row">
    <div class="col-12">
        <div class="card custom-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Asistencias Recientes</h6>
                <a href="asistencia.php" class="btn btn-sm btn-outline-primary">Ver todas</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Fecha</th>
                                <th>Turno</th>
                            </tr>
                        </thead>
                        <tbody id="recentAttendanceTable">
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Cargando...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$extraScripts = '<script src="assets/js/dashboard.js"></script>';
require_once 'includes/footer.php';
?>
