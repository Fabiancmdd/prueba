<?php
$pageTitle = 'Búsqueda Avanzada';
$currentPage = 'busqueda';
require_once 'includes/header.php';
?>

<!-- Search Filters -->
<div class="card custom-card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="bi bi-funnel me-2"></i>Filtros de Búsqueda</h6>
    </div>
    <div class="card-body">
        <form id="searchForm" onsubmit="return false;">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nombre Completo</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="searchNombre" placeholder="Ingrese nombre...">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Carnet de Identidad</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-credit-card"></i></span>
                        <input type="text" class="form-control" id="searchCarnet" placeholder="Ingrese carnet...">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fecha de Nacimiento</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                        <input type="date" class="form-control" id="searchFechaNacimiento">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Teléfono</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="text" class="form-control" id="searchTelefono" placeholder="Ingrese teléfono...">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Correo Electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="searchEmail" placeholder="Ingrese correo...">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Recinto de Votación</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                        <input type="text" class="form-control" id="searchRecinto" placeholder="Ingrese recinto...">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Mesa de Votación</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-hash"></i></span>
                        <input type="text" class="form-control" id="searchMesa" placeholder="Ingrese mesa...">
                    </div>
                </div>
                <div class="col-md-8 d-flex align-items-end gap-2">
                    <button type="button" class="btn btn-primary" onclick="performSearch()">
                        <i class="bi bi-search me-1"></i> Buscar
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="clearSearch()">
                        <i class="bi bi-x-circle me-1"></i> Limpiar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Search Results -->
<div class="card custom-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-list-ul me-2"></i>Resultados</h6>
        <span class="badge bg-primary" id="resultCount">0 resultados</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre Completo</th>
                        <th>Carnet</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Recinto</th>
                        <th>Mesa</th>
                        <th class="text-center">Participación</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="searchResultsBody">
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-search display-4 d-block mb-2"></i>
                            <p class="mb-0">Use los filtros para buscar usuarios</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$extraScripts = '<script src="assets/js/busqueda.js"></script>';
require_once 'includes/footer.php';
?>
