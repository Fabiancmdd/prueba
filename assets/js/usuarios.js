/**
 * Gestión de Usuarios
 */

let allUsers = [];
const userModal = new bootstrap.Modal(document.getElementById('userModal'));
const viewUserModal = new bootstrap.Modal(document.getElementById('viewUserModal'));

document.addEventListener('DOMContentLoaded', () => {
    loadUsers();

    // Quick search
    document.getElementById('quickSearch').addEventListener('input', function () {
        const term = this.value.toLowerCase();
        const filtered = allUsers.filter(u =>
            u.nombre_completo.toLowerCase().includes(term) ||
            u.carnet_identidad.toLowerCase().includes(term)
        );
        renderUsersTable(filtered);
    });
});

async function loadUsers() {
    try {
        const response = await apiRequest('users.php');
        allUsers = response.data;
        renderUsersTable(allUsers);
    } catch (error) {
        showToast('Error al cargar usuarios', 'error');
    }
}

function renderUsersTable(users) {
    const tbody = document.getElementById('usersTableBody');

    if (users.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-muted py-5">
                    <i class="bi bi-people d-block mb-2" style="font-size: 2rem;"></i>
                    <p class="mb-0">No se encontraron usuarios</p>
                </td>
            </tr>`;
        return;
    }

    tbody.innerHTML = users.map((user, index) => `
        <tr class="fade-in">
            <td class="fw-medium text-muted">${index + 1}</td>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <div class="user-avatar">${getInitials(user.nombre_completo)}</div>
                    <div>
                        <div class="fw-semibold">${escapeHtml(user.nombre_completo)}</div>
                        <small class="text-muted">${user.email || ''}</small>
                    </div>
                </div>
            </td>
            <td>${escapeHtml(user.carnet_identidad)}</td>
            <td>${user.telefono || '-'}</td>
            <td class="text-center">
                <div class="form-check form-switch participation-switch d-inline-block">
                    <input class="form-check-input" type="checkbox" 
                        ${parseInt(user.participacion_presencial) ? 'checked' : ''} 
                        onchange="toggleParticipation(${user.id}, 'participacion_presencial', this.checked)">
                </div>
            </td>
            <td class="text-center">
                <div class="form-check form-switch participation-switch d-inline-block">
                    <input class="form-check-input" type="checkbox" 
                        ${parseInt(user.participacion_monetario) ? 'checked' : ''} 
                        onchange="toggleParticipation(${user.id}, 'participacion_monetario', this.checked)">
                </div>
            </td>
            <td class="text-center">
                <div class="form-check form-switch participation-switch d-inline-block">
                    <input class="form-check-input" type="checkbox" 
                        ${parseInt(user.participacion_especie) ? 'checked' : ''} 
                        onchange="toggleParticipation(${user.id}, 'participacion_especie', this.checked)">
                </div>
            </td>
            <td class="text-center">${getParticipationBadge(user.porcentaje_participacion)}</td>
            <td class="text-center">
                <div class="d-flex gap-1 justify-content-center">
                    <button class="btn-action view" onclick="viewUser(${user.id})" title="Ver detalle">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn-action edit" onclick="editUser(${user.id})" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-action delete" onclick="deleteUser(${user.id})" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function showUserModal(userId = null) {
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('userModalTitle').textContent = 'Nuevo Usuario';
    userModal.show();
}

async function editUser(id) {
    try {
        const response = await apiRequest(`users.php?id=${id}`);
        const user = response.data;

        document.getElementById('userId').value = user.id;
        document.getElementById('nombreCompleto').value = user.nombre_completo;
        document.getElementById('carnetIdentidad').value = user.carnet_identidad;
        document.getElementById('fechaNacimiento').value = user.fecha_nacimiento || '';
        document.getElementById('telefono').value = user.telefono || '';
        document.getElementById('email').value = user.email || '';
        document.getElementById('recintoVotacion').value = user.recinto_votacion || '';
        document.getElementById('mesaVotacion').value = user.mesa_votacion || '';
        document.getElementById('pPresencial').checked = parseInt(user.participacion_presencial);
        document.getElementById('pMonetario').checked = parseInt(user.participacion_monetario);
        document.getElementById('pEspecie').checked = parseInt(user.participacion_especie);

        document.getElementById('userModalTitle').textContent = 'Editar Usuario';
        userModal.show();
    } catch (error) {
        showToast('Error al cargar usuario', 'error');
    }
}

async function saveUser() {
    const form = document.getElementById('userForm');
    const nombre = document.getElementById('nombreCompleto').value.trim();
    const carnet = document.getElementById('carnetIdentidad').value.trim();

    if (!nombre || !carnet) {
        showToast('Nombre y carnet de identidad son obligatorios', 'warning');
        return;
    }

    const data = {
        nombre_completo: nombre,
        carnet_identidad: carnet,
        fecha_nacimiento: document.getElementById('fechaNacimiento').value || null,
        telefono: document.getElementById('telefono').value || null,
        email: document.getElementById('email').value || null,
        recinto_votacion: document.getElementById('recintoVotacion').value || null,
        mesa_votacion: document.getElementById('mesaVotacion').value || null,
        participacion_presencial: document.getElementById('pPresencial').checked ? 1 : 0,
        participacion_monetario: document.getElementById('pMonetario').checked ? 1 : 0,
        participacion_especie: document.getElementById('pEspecie').checked ? 1 : 0,
    };

    const userId = document.getElementById('userId').value;
    const isEdit = !!userId;

    if (isEdit) {
        data.id = parseInt(userId);
    }

    try {
        await apiRequest('users.php', isEdit ? 'PUT' : 'POST', data);
        userModal.hide();
        showToast(isEdit ? 'Usuario actualizado' : 'Usuario registrado');
        loadUsers();
    } catch (error) {
        showToast(error.message, 'error');
    }
}

async function deleteUser(id) {
    const confirmed = await confirmAction(
        '¿Eliminar usuario?',
        'Esta acción no se puede deshacer. Se eliminarán también sus registros de asistencia.'
    );

    if (!confirmed) return;

    try {
        await apiRequest('users.php', 'DELETE', { id });
        showToast('Usuario eliminado');
        loadUsers();
    } catch (error) {
        showToast('Error al eliminar usuario', 'error');
    }
}

async function viewUser(id) {
    try {
        const response = await apiRequest(`users.php?id=${id}`);
        const user = response.data;

        const content = document.getElementById('viewUserContent');
        content.innerHTML = `
            <div class="user-detail-grid mb-4">
                <div class="user-detail-item">
                    <label>Nombre Completo</label>
                    <span>${escapeHtml(user.nombre_completo)}</span>
                </div>
                <div class="user-detail-item">
                    <label>Carnet de Identidad</label>
                    <span>${escapeHtml(user.carnet_identidad)}</span>
                </div>
                <div class="user-detail-item">
                    <label>Fecha de Nacimiento</label>
                    <span>${user.fecha_nacimiento ? formatDate(user.fecha_nacimiento) : '-'}</span>
                </div>
                <div class="user-detail-item">
                    <label>Teléfono</label>
                    <span>${user.telefono || '-'}</span>
                </div>
                <div class="user-detail-item">
                    <label>Correo Electrónico</label>
                    <span>${user.email || '-'}</span>
                </div>
                <div class="user-detail-item">
                    <label>Recinto de Votación</label>
                    <span>${user.recinto_votacion || '-'}</span>
                </div>
                <div class="user-detail-item">
                    <label>Mesa de Votación</label>
                    <span>${user.mesa_votacion || '-'}</span>
                </div>
                <div class="user-detail-item">
                    <label>Participación Total</label>
                    <span>${getParticipationBadge(user.porcentaje_participacion)}</span>
                </div>
            </div>

            <h6 class="fw-bold mb-3"><i class="bi bi-check2-circle me-2"></i>Tipos de Participación</h6>
            <div class="d-flex gap-3 mb-4">
                <span class="badge ${parseInt(user.participacion_presencial) ? 'bg-success' : 'bg-secondary'}">
                    <i class="bi bi-${parseInt(user.participacion_presencial) ? 'check' : 'x'}"></i> Presencial
                </span>
                <span class="badge ${parseInt(user.participacion_monetario) ? 'bg-success' : 'bg-secondary'}">
                    <i class="bi bi-${parseInt(user.participacion_monetario) ? 'check' : 'x'}"></i> Monetario
                </span>
                <span class="badge ${parseInt(user.participacion_especie) ? 'bg-success' : 'bg-secondary'}">
                    <i class="bi bi-${parseInt(user.participacion_especie) ? 'check' : 'x'}"></i> En Especie
                </span>
            </div>

            <h6 class="fw-bold mb-3"><i class="bi bi-calendar-check me-2"></i>Historial de Asistencia (${user.asistencias ? user.asistencias.length : 0})</h6>
            ${renderUserAttendanceTable(user.asistencias)}
        `;

        viewUserModal.show();
    } catch (error) {
        showToast('Error al cargar detalle del usuario', 'error');
    }
}

function renderUserAttendanceTable(asistencias) {
    if (!asistencias || asistencias.length === 0) {
        return '<p class="text-muted text-center py-3">No hay registros de asistencia</p>';
    }

    return `
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Turno</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    ${asistencias.map(a => `
                        <tr>
                            <td>${formatDate(a.fecha)}</td>
                            <td>${getTurnoLabel(a.turno)}</td>
                            <td>${a.observaciones || '-'}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;
}

async function toggleParticipation(userId, tipo, valor) {
    try {
        const response = await apiRequest('participation.php', 'PUT', {
            id: userId,
            tipo,
            valor: valor ? 1 : 0,
        });

        // Update local data
        const user = allUsers.find(u => u.id == userId);
        if (user) {
            user[tipo] = valor ? 1 : 0;
            user.porcentaje_participacion = response.porcentaje;
        }

        // Re-render to update percentage badge
        const searchTerm = document.getElementById('quickSearch').value.toLowerCase();
        if (searchTerm) {
            const filtered = allUsers.filter(u =>
                u.nombre_completo.toLowerCase().includes(searchTerm) ||
                u.carnet_identidad.toLowerCase().includes(searchTerm)
            );
            renderUsersTable(filtered);
        } else {
            renderUsersTable(allUsers);
        }

        showToast('Participación actualizada');
    } catch (error) {
        showToast('Error al actualizar participación', 'error');
        loadUsers(); // Reload to reset state
    }
}

function getInitials(name) {
    const parts = name.split(' ').filter(Boolean);
    const initials = parts.slice(0, 2).map(p => p[0].toUpperCase()).join('');
    const colors = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#8b5cf6', '#ec4899'];
    const colorIndex = name.charCodeAt(0) % colors.length;
    return `<div style="width:36px;height:36px;border-radius:50%;background:${colors[colorIndex]};color:white;display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:700;">${initials}</div>`;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
