<?php
$pageTitle = 'Control de Asistencia';
$currentPage = 'asistencia';
require_once 'includes/header.php';
?>

<!-- Toolbar -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="input-group" style="max-width: 280px;">
            <span class="input-group-text bg-white"><i class="bi bi-funnel"></i></span>
            <select class="form-select" id="filterUser">
                <option value="">Todos los usuarios</option>
            </select>
        </div>
        <div class="input-group" style="max-width: 200px;">
            <span class="input-group-text bg-white"><i class="bi bi-calendar3"></i></span>
            <input type="date" class="form-control" id="filterDate">
        </div>
    </div>
    <button class="btn btn-primary" onclick="showAttendanceModal()">
        <i class="bi bi-plus-lg me-1"></i> Registrar Asistencia
    </button>
</div>

<!-- Attendance Table -->
<div class="card custom-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="attendanceTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre del Usuario</th>
                        <th>Fecha</th>
                        <th>Turno</th>
                        <th>Observaciones</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="attendanceTableBody">
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <div class="spinner-border text-primary mb-2" role="status"></div>
                            <p class="mb-0">Cargando asistencias...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Attendance Modal -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Asistencia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="attendanceForm">
                    <div class="mb-3">
                        <label class="form-label">Usuario <span class="text-danger">*</span></label>
                        <select class="form-select" id="attendanceUser" required>
                            <option value="">Seleccionar usuario...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="attendanceDate" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Turno <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            <div class="form-check turno-check">
                                <input class="form-check-input" type="radio" name="turno" id="turnoManana" value="manana" required>
                                <label class="form-check-label turno-label" for="turnoManana">
                                    <i class="bi bi-sunrise"></i> Mañana
                                </label>
                            </div>
                            <div class="form-check turno-check">
                                <input class="form-check-input" type="radio" name="turno" id="turnoTarde" value="tarde">
                                <label class="form-check-label turno-label" for="turnoTarde">
                                    <i class="bi bi-sun"></i> Tarde
                                </label>
                            </div>
                            <div class="form-check turno-check">
                                <input class="form-check-input" type="radio" name="turno" id="turnoNoche" value="noche">
                                <label class="form-check-label turno-label" for="turnoNoche">
                                    <i class="bi bi-moon-stars"></i> Noche
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea class="form-control" id="attendanceNotes" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="saveAttendance()">
                    <i class="bi bi-save me-1"></i> Registrar
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$extraScripts = '<script src="assets/js/asistencia.js"></script>';
require_once 'includes/footer.php';
?>
