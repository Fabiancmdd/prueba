<?php
$pageTitle = 'Gestión de Usuarios';
$currentPage = 'usuarios';
require_once 'includes/header.php';
?>

<!-- Toolbar -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div class="d-flex align-items-center gap-2">
        <div class="input-group" style="max-width: 320px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" id="quickSearch" placeholder="Buscar usuario...">
        </div>
    </div>
    <button class="btn btn-primary" onclick="showUserModal()">
        <i class="bi bi-plus-lg me-1"></i> Nuevo Usuario
    </button>
</div>

<!-- Users Table -->
<div class="card custom-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="usersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre Completo</th>
                        <th>Carnet</th>
                        <th>Teléfono</th>
                        <th class="text-center">Presencial</th>
                        <th class="text-center">Monetario</th>
                        <th class="text-center">En Especie</th>
                        <th class="text-center">Participación</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <div class="spinner-border text-primary mb-2" role="status"></div>
                            <p class="mb-0">Cargando usuarios...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalTitle">Nuevo Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    <input type="hidden" id="userId" name="id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombreCompleto" name="nombre_completo" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Carnet de Identidad <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="carnetIdentidad" name="carnet_identidad" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="fechaNacimiento" name="fecha_nacimiento">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Recinto de Votación</label>
                            <input type="text" class="form-control" id="recintoVotacion" name="recinto_votacion">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mesa de Votación</label>
                            <input type="text" class="form-control" id="mesaVotacion" name="mesa_votacion">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label d-block">Tipo de Participación</label>
                            <div class="d-flex gap-3 mt-2">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="pPresencial" name="participacion_presencial">
                                    <label class="form-check-label" for="pPresencial">Presencial</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="pMonetario" name="participacion_monetario">
                                    <label class="form-check-label" for="pMonetario">Monetario</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="pEspecie" name="participacion_especie">
                                    <label class="form-check-label" for="pEspecie">En Especie</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="saveUser()">
                    <i class="bi bi-save me-1"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View User Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewUserContent">
            </div>
        </div>
    </div>
</div>

<?php
$extraScripts = '<script src="assets/js/usuarios.js"></script>';
require_once 'includes/footer.php';
?>
