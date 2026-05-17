/**
 * Sistema de Participación - JavaScript Principal
 */

// API base URL
const API_BASE = 'api';

// Sidebar toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');

    sidebar.classList.toggle('show');

    if (sidebar.classList.contains('show')) {
        if (!overlay) {
            const newOverlay = document.createElement('div');
            newOverlay.className = 'sidebar-overlay show';
            newOverlay.onclick = toggleSidebar;
            document.body.appendChild(newOverlay);
        } else {
            overlay.classList.add('show');
        }
    } else {
        if (overlay) overlay.classList.remove('show');
    }
}

// Set current date
document.addEventListener('DOMContentLoaded', () => {
    const dateEl = document.getElementById('currentDate');
    if (dateEl) {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateEl.textContent = now.toLocaleDateString('es-ES', options);
    }
});

// API Helper
async function apiRequest(endpoint, method = 'GET', data = null) {
    const options = {
        method,
        headers: { 'Content-Type': 'application/json' },
    };

    if (data && (method === 'POST' || method === 'PUT' || method === 'DELETE')) {
        options.body = JSON.stringify(data);
    }

    const response = await fetch(`${API_BASE}/${endpoint}`, options);
    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.error || 'Error en la solicitud');
    }

    return result;
}

// Turno label helper
function getTurnoLabel(turno) {
    const labels = {
        manana: '<span class="turno-badge manana"><i class="bi bi-sunrise"></i> Mañana</span>',
        tarde: '<span class="turno-badge tarde"><i class="bi bi-sun"></i> Tarde</span>',
        noche: '<span class="turno-badge noche"><i class="bi bi-moon-stars"></i> Noche</span>',
    };
    return labels[turno] || turno;
}

// Participation percentage badge
function getParticipationBadge(percentage) {
    let cls = 'none';
    if (percentage >= 99) cls = 'high';
    else if (percentage >= 33) cls = 'medium';
    else if (percentage > 0) cls = 'low';

    return `<span class="participation-badge ${cls}">${percentage}%</span>`;
}

// Format date
function formatDate(dateStr) {
    if (!dateStr) return '-';
    const date = new Date(dateStr + 'T00:00:00');
    return date.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

// Toast notification
function showToast(message, icon = 'success') {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title: message,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
}

// Confirm dialog
async function confirmAction(title, text) {
    const result = await Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar',
    });
    return result.isConfirmed;
}
