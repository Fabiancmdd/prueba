/**
 * Búsqueda Avanzada
 */

document.addEventListener('DOMContentLoaded', () => {
    // Enter key triggers search
    document.querySelectorAll('#searchForm input').forEach(input => {
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') performSearch();
        });
    });
});

async function performSearch() {
    const params = new URLSearchParams();
    params.append('search', '1');

    const nombre = document.getElementById('searchNombre').value.trim();
    const carnet = document.getElementById('searchCarnet').value.trim();
    const fechaNacimiento = document.getElementById('searchFechaNacimiento').value;
    const telefono = document.getElementById('searchTelefono').value.trim();
    const email = document.getElementById('searchEmail').value.trim();
    const recinto = document.getElementById('searchRecinto').value.trim();
    const mesa = document.getElementById('searchMesa').value.trim();

    if (nombre) params.append('nombre', nombre);
    if (carnet) params.append('carnet', carnet);
    if (fechaNacimiento) params.append('fecha_nacimiento', fechaNacimiento);
    if (telefono) params.append('telefono', telefono);
    if (email) params.append('email', email);
    if (recinto) params.append('recinto', recinto);
    if (mesa) params.append('mesa', mesa);

    try {
        const response = await apiRequest(`users.php?${params.toString()}`);
        const users = response.data;

        document.getElementById('resultCount').textContent = `${users.length} resultado${users.length !== 1 ? 's' : ''}`;
        renderSearchResults(users);
    } catch (error) {
        showToast('Error en la búsqueda', 'error');
    }
}

function renderSearchResults(users) {
    const tbody = document.getElementById('searchResultsBody');

    if (users.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-muted py-5">
                    <i class="bi bi-search d-block mb-2" style="font-size: 2rem;"></i>
                    <p class="mb-0">No se encontraron resultados</p>
                </td>
            </tr>`;
        return;
    }

    tbody.innerHTML = users.map((user, index) => `
        <tr class="fade-in">
            <td class="fw-medium text-muted">${index + 1}</td>
            <td><strong>${escapeHtml(user.nombre_completo)}</strong></td>
            <td>${escapeHtml(user.carnet_identidad)}</td>
            <td>${user.telefono || '-'}</td>
            <td>${user.email || '-'}</td>
            <td>${user.recinto_votacion || '-'}</td>
            <td>${user.mesa_votacion || '-'}</td>
            <td class="text-center">${getParticipationBadge(user.porcentaje_participacion)}</td>
            <td class="text-center">
                <a href="usuarios.php" class="btn-action view" title="Ver en usuarios">
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>
            </td>
        </tr>
    `).join('');
}

function clearSearch() {
    document.getElementById('searchForm').reset();
    document.getElementById('resultCount').textContent = '0 resultados';
    document.getElementById('searchResultsBody').innerHTML = `
        <tr>
            <td colspan="9" class="text-center text-muted py-5">
                <i class="bi bi-search display-4 d-block mb-2"></i>
                <p class="mb-0">Use los filtros para buscar usuarios</p>
            </td>
        </tr>`;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
