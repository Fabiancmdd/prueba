/**
 * Control de Asistencia
 */

let allAttendance = [];
let attendanceUsers = [];
const attendanceModal = new bootstrap.Modal(document.getElementById('attendanceModal'));

document.addEventListener('DOMContentLoaded', () => {
    loadAttendanceData();

    // Filter by user
    document.getElementById('filterUser').addEventListener('change', filterAttendance);
    document.getElementById('filterDate').addEventListener('change', filterAttendance);

    // Set today as default date
    document.getElementById('attendanceDate').value = new Date().toISOString().split('T')[0];
});

async function loadAttendanceData() {
    try {
        const [attendanceRes, usersRes] = await Promise.all([
            apiRequest('attendance.php'),
            apiRequest('users.php'),
        ]);

        allAttendance = attendanceRes.data;
        attendanceUsers = usersRes.data;

        populateUserSelects();
        renderAttendanceTable(allAttendance);
    } catch (error) {
        showToast('Error al cargar datos', 'error');
    }
}

function populateUserSelects() {
    const filterSelect = document.getElementById('filterUser');
    const formSelect = document.getElementById('attendanceUser');

    // Clear existing options except first
    filterSelect.innerHTML = '<option value="">Todos los usuarios</option>';
    formSelect.innerHTML = '<option value="">Seleccionar usuario...</option>';

    attendanceUsers.forEach(user => {
        filterSelect.innerHTML += `<option value="${user.id}">${escapeHtml(user.nombre_completo)}</option>`;
        formSelect.innerHTML += `<option value="${user.id}">${escapeHtml(user.nombre_completo)}</option>`;
    });
}

function renderAttendanceTable(records) {
    const tbody = document.getElementById('attendanceTableBody');

    if (records.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted py-5">
                    <i class="bi bi-calendar-x d-block mb-2" style="font-size: 2rem;"></i>
                    <p class="mb-0">No se encontraron registros de asistencia</p>
                </td>
            </tr>`;
        return;
    }

    tbody.innerHTML = records.map((record, index) => `
        <tr class="fade-in">
            <td class="fw-medium text-muted">${index + 1}</td>
            <td><strong>${escapeHtml(record.nombre_completo)}</strong></td>
            <td>${formatDate(record.fecha)}</td>
            <td>${getTurnoLabel(record.turno)}</td>
            <td>${record.observaciones || '<span class="text-muted">-</span>'}</td>
            <td class="text-center">
                <button class="btn-action delete" onclick="deleteAttendance(${record.id})" title="Eliminar">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

function filterAttendance() {
    const userId = document.getElementById('filterUser').value;
    const date = document.getElementById('filterDate').value;

    let filtered = [...allAttendance];

    if (userId) {
        filtered = filtered.filter(a => a.usuario_id == userId);
    }
    if (date) {
        filtered = filtered.filter(a => a.fecha === date);
    }

    renderAttendanceTable(filtered);
}

function showAttendanceModal() {
    document.getElementById('attendanceForm').reset();
    document.getElementById('attendanceDate').value = new Date().toISOString().split('T')[0];
    attendanceModal.show();
}

async function saveAttendance() {
    const userId = document.getElementById('attendanceUser').value;
    const fecha = document.getElementById('attendanceDate').value;
    const turno = document.querySelector('input[name="turno"]:checked');
    const observaciones = document.getElementById('attendanceNotes').value;

    if (!userId || !fecha || !turno) {
        showToast('Complete todos los campos obligatorios', 'warning');
        return;
    }

    try {
        await apiRequest('attendance.php', 'POST', {
            usuario_id: parseInt(userId),
            fecha,
            turno: turno.value,
            observaciones: observaciones || null,
        });

        attendanceModal.hide();
        showToast('Asistencia registrada');
        loadAttendanceData();
    } catch (error) {
        showToast(error.message, 'error');
    }
}

async function deleteAttendance(id) {
    const confirmed = await confirmAction(
        '¿Eliminar asistencia?',
        'Se eliminará este registro de asistencia.'
    );

    if (!confirmed) return;

    try {
        await apiRequest('attendance.php', 'DELETE', { id });
        showToast('Asistencia eliminada');
        loadAttendanceData();
    } catch (error) {
        showToast('Error al eliminar asistencia', 'error');
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
