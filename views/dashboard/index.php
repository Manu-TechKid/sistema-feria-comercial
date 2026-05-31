<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
    <h1>Panel de Control</h1>
    <p class="text-muted">Bienvenido, <?= $user['nombre'] ?> <?= $user['apellido'] ?></p>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Visitantes</h6>
                        <h3 class="mb-0"><?= number_format($stats['total_visitantes']) ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="bi bi-people text-primary fs-4"></i>
                    </div>
                </div>
                <small class="text-muted">
                    <i class="bi bi-arrow-up text-success"></i> 
                    <?= $stats['visitantes_hoy'] ?> registrados hoy
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stats-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Check-In Hoy</h6>
                        <h3 class="mb-0"><?= number_format($stats['checkin_hoy']) ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="bi bi-qr-code-scan text-success fs-4"></i>
                    </div>
                </div>
                <small class="text-muted">
                    <i class="bi bi-clock"></i> Visitantes en el evento
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stats-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Eventos Activos</h6>
                        <h3 class="mb-0"><?= number_format($stats['eventos_activos']) ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="bi bi-calendar-event text-warning fs-4"></i>
                    </div>
                </div>
                <small class="text-muted">
                    <i class="bi bi-calendar"></i> Eventos en curso
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stats-card info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Leads Este Mes</h6>
                        <h3 class="mb-0"><?= number_format($stats['leads_mes']) ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="bi bi-graph-up text-info fs-4"></i>
                    </div>
                </div>
                <small class="text-muted">
                    <i class="bi bi-trending-up"></i> Leads generados
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Visitantes Registrados (Últimos 30 días)</h5>
                <select class="form-select form-select-sm" style="width: auto;" id="chartType">
                    <option value="visitors">Visitantes</option>
                    <option value="checkins">Check-In</option>
                    <option value="leads">Leads</option>
                </select>
            </div>
            <div class="card-body">
                <canvas id="visitorsChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Resumen Rápido</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span>Expositores Activos</span>
                    <strong><?= number_format($stats['total_expositores']) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Usuarios del Sistema</span>
                    <strong><?= number_format($stats['usuarios_activos']) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Capacidad Total</span>
                    <strong>100%</strong>
                </div>
                <div class="progress mt-2" style="height: 8px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Active Events and Recent Registrations -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Eventos Activos</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($eventos_activos)): ?>
                    <div class="text-center p-4">
                        <i class="bi bi-calendar-x text-muted fs-1"></i>
                        <p class="text-muted mt-2">No hay eventos activos</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Evento</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($eventos_activos as $evento): ?>
                                    <tr>
                                        <td>
                                            <a href="/eventos/ver/<?= $evento['id'] ?>" class="text-decoration-none fw-bold">
                                                <?= htmlspecialchars($evento['nombre']) ?>
                                            </a>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?></td>
                                        <td>
                                            <span class="badge bg-success">Activo</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Registros Recientes</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($registros_recientes)): ?>
                    <div class="text-center p-4">
                        <i class="bi bi-person-plus text-muted fs-1"></i>
                        <p class="text-muted mt-2">No hay registros recientes</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Visitante</th>
                                    <th>Empresa</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($registros_recientes as $registro): ?>
                                    <tr>
                                        <td>
                                            <a href="/visitantes/ver/<?= $registro['id'] ?>" class="text-decoration-none">
                                                <?= htmlspecialchars($registro['nombre'] . ' ' . $registro['apellido']) ?>
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($registro['empresa'] ?? '-') ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($registro['fecha_registro'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Actividad Reciente</h5>
            </div>
            <div class="card-body">
                <?php if (empty($actividad_reciente)): ?>
                    <div class="text-center p-4">
                        <i class="bi bi-activity text-muted fs-1"></i>
                        <p class="text-muted mt-2">No hay actividad reciente</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Acción</th>
                                    <th>Módulo</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($actividad_reciente as $actividad): ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($actividad['nombre'] ?? 'Sistema') ?> 
                                            <?= htmlspecialchars($actividad['apellido'] ?? '') ?>
                                        </td>
                                        <td><?= htmlspecialchars($actividad['accion']) ?></td>
                                        <td><?= htmlspecialchars($actividad['modulo'] ?? '-') ?></td>
                                        <td><?= date('d/m/Y H:i:s', strtotime($actividad['fecha_creacion'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php
// Include the layout with the content
ob_start();
include SITE_PATH . '/views/layouts/main.php';
$layout = ob_get_clean();

// Replace the content placeholder
echo str_replace('<?= $content ?>', $content, $layout);
?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    // Load chart data
    loadChartData('visitors');
    
    // Handle chart type change
    $('#chartType').on('change', function() {
        loadChartData($(this).val());
    });
    
    function loadChartData(type) {
        $.ajax({
            url: '/dashboard/chart-data',
            type: 'GET',
            data: { type: type },
            dataType: 'json',
            success: function(response) {
                updateChart(response.labels, response.values, type);
            },
            error: function() {
                console.error('Error loading chart data');
            }
        });
    }
    
    let visitorsChart;
    
    function updateChart(labels, values, type) {
        const ctx = document.getElementById('visitorsChart').getContext('2d');
        
        if (visitorsChart) {
            visitorsChart.destroy();
        }
        
        const colors = {
            visitors: 'rgb(13, 110, 253)',
            checkins: 'rgb(25, 135, 84)',
            leads: 'rgb(13, 202, 240)'
        };
        
        visitorsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: type.charAt(0).toUpperCase() + type.slice(1),
                    data: values,
                    borderColor: colors[type],
                    backgroundColor: colors[type] + '20',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});
</script>
