/**
 * Dashboard - Estadísticas y gráficos
 */

let participationChart = null;
let attendanceChart = null;

document.addEventListener('DOMContentLoaded', loadDashboard);

async function loadDashboard() {
    try {
        const response = await apiRequest('stats.php');
        const data = response.data;

        // Update stat cards
        animateCounter('statTotalUsers', data.total_usuarios);
        animateCounter('statTotalAttendance', data.total_asistencias);
        document.getElementById('statAvgParticipation').textContent = data.promedio_participacion + '%';
        animateCounter('statPresencial', data.participacion_presencial);

        // Render charts
        renderParticipationChart(data);
        renderAttendanceChart(data);

        // Render recent attendance
        renderRecentAttendance(data.asistencias_recientes);
    } catch (error) {
        console.error('Error loading dashboard:', error);
    }
}

function animateCounter(elementId, target) {
    const el = document.getElementById(elementId);
    if (!el) return;

    let current = 0;
    const step = Math.max(1, Math.ceil(target / 30));
    const interval = setInterval(() => {
        current += step;
        if (current >= target) {
            current = target;
            clearInterval(interval);
        }
        el.textContent = current;
    }, 30);
}

function renderParticipationChart(data) {
    const ctx = document.getElementById('participationChart');
    if (!ctx) return;

    if (participationChart) participationChart.destroy();

    participationChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Presencial', 'Monetario', 'En Especie'],
            datasets: [{
                data: [
                    data.participacion_presencial,
                    data.participacion_monetario,
                    data.participacion_especie,
                ],
                backgroundColor: ['#4f46e5', '#10b981', '#f59e0b'],
                borderWidth: 0,
                hoverOffset: 8,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyleWidth: 10,
                        font: { family: 'Inter', size: 12, weight: '500' },
                    },
                },
            },
        },
    });
}

function renderAttendanceChart(data) {
    const ctx = document.getElementById('attendanceChart');
    if (!ctx) return;

    if (attendanceChart) attendanceChart.destroy();

    const byTurno = { manana: 0, tarde: 0, noche: 0 };
    (data.asistencias_por_turno || []).forEach(item => {
        byTurno[item.turno] = parseInt(item.total);
    });

    attendanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mañana', 'Tarde', 'Noche'],
            datasets: [{
                label: 'Asistencias',
                data: [byTurno.manana, byTurno.tarde, byTurno.noche],
                backgroundColor: ['#fbbf24', '#fb923c', '#818cf8'],
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 50,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { family: 'Inter', size: 12 },
                    },
                    grid: { color: '#f3f4f6' },
                },
                x: {
                    ticks: { font: { family: 'Inter', size: 12, weight: '600' } },
                    grid: { display: false },
                },
            },
        },
    });
}

function renderRecentAttendance(records) {
    const tbody = document.getElementById('recentAttendanceTable');
    if (!tbody) return;

    if (!records || records.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="3" class="text-center text-muted py-4">
                    <i class="bi bi-calendar-x d-block mb-2" style="font-size: 1.5rem;"></i>
                    No hay asistencias registradas
                </td>
            </tr>`;
        return;
    }

    tbody.innerHTML = records.map(record => `
        <tr class="fade-in">
            <td><strong>${escapeHtml(record.nombre_completo)}</strong></td>
            <td>${formatDate(record.fecha)}</td>
            <td>${getTurnoLabel(record.turno)}</td>
        </tr>
    `).join('');
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
