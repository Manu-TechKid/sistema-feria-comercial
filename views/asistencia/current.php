<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/asistencia">Asistencia</a></li>
            <li class="breadcrumb-item active">Asistentes Actuales</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Asistentes Actuales</h1>
            <p class="text-muted">Visitantes actualmente dentro del evento: <?= htmlspecialchars($evento['nombre']) ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="/qr/escanear?evento=<?= $evento['id'] ?>" class="btn btn-primary">
                <i class="bi bi-qr-code-scan me-2"></i>Escanear QR
            </a>
            <a href="/asistencia" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver
            </a>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stats-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Dentro del Evento</h6>
                        <h3 class="mb-0"><?= count($asistencias) ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="bi bi-person-check text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Current Attendees Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($asistencias)): ?>
            <div class="text-center p-5">
                <i class="bi bi-people text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay visitantes dentro del evento en este momento</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Visitante</th>
                            <th>Empresa</th>
                            <th>Email</th>
                            <th>Hora de Entrada</th>
                            <th>Tiempo en Evento</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($asistencias as $asistencia): ?>
                            <tr>
                                <td>
                                    <a href="/visitantes/ver/<?= $asistencia['visitante_id'] ?>" class="text-decoration-none fw-bold">
                                        <?= htmlspecialchars($asistencia['nombre'] . ' ' . $asistencia['apellido']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($asistencia['empresa'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($asistencia['email']) ?></td>
                                <td><?= date('H:i', strtotime($asistencia['fecha_hora_entrada'])) ?></td>
                                <td>
                                    <?php
                                    $entrada = strtotime($asistencia['fecha_hora_entrada']);
                                    $ahora = time();
                                    $diferencia = $ahora - $entrada;
                                    $horas = floor($diferencia / 3600);
                                    $minutos = floor(($diferencia % 3600) / 60);
                                    echo "{$horas}h {$minutos}m";
                                    ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (hasPermission('asistencia.editar')): ?>
                                            <button onclick="checkout(<?= $asistencia['id'] ?>, '<?= htmlspecialchars($asistencia['nombre'] . ' ' . $asistencia['apellido']) ?>')" class="btn btn-sm btn-warning text-white" title="Registrar Check-out">
                                                <i class="bi bi-box-arrow-right"></i> Check-out
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php
ob_start();
include SITE_PATH . '/views/layouts/main.php';
$layout = ob_get_clean();
echo str_replace('<?= $content ?>', $content, $layout);
?>

<script>
function checkout(id, nombre) {
    if (confirm(`¿Registrar check-out para "${nombre}"?`)) {
        $.ajax({
            url: '/asistencia/checkout/' + id,
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Error al registrar check-out');
            }
        });
    }
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('.page-header').after(alertHtml);
}

// Auto-refresh cada 30 segundos
setInterval(() => {
    location.reload();
}, 30000);
</script>
