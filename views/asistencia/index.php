<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Asistencia</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Gestión de Asistencia</h1>
            <p class="text-muted">Control de check-in/check-out de visitantes</p>
        </div>
        <div class="d-flex gap-2">
            <a href="/qr/escanear" class="btn btn-primary">
                <i class="bi bi-qr-code-scan me-2"></i>Escanear QR
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-4">
                <select class="form-select" name="evento">
                    <option value="">Todos los eventos</option>
                    <?php foreach ($eventos as $evt): ?>
                        <option value="<?= $evt['id'] ?>" <?= $evento == $evt['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($evt['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-2"></i>Filtrar
                </button>
                <a href="/asistencia" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Attendance Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($asistencias)): ?>
            <div class="text-center p-5">
                <i class="bi bi-clipboard-check text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay registros de asistencia</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Visitante</th>
                            <th>Empresa</th>
                            <th>Evento</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Estado</th>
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
                                <td><?= htmlspecialchars($asistencia['evento_nombre']) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($asistencia['fecha_hora_entrada'])) ?></td>
                                <td>
                                    <?php if ($asistencia['fecha_hora_salida']): ?>
                                        <?= date('d/m/Y H:i', strtotime($asistencia['fecha_hora_salida'])) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($asistencia['fecha_hora_salida']): ?>
                                        <span class="badge bg-secondary">Salió</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">En evento</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (hasPermission('asistencia.editar') && !$asistencia['fecha_hora_salida']): ?>
                                            <button onclick="checkout(<?= $asistencia['id'] ?>, '<?= htmlspecialchars($asistencia['nombre'] . ' ' . $asistencia['apellido']) ?>')" class="btn btn-sm btn-warning text-white" title="Registrar Check-out">
                                                <i class="bi bi-box-arrow-right"></i>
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

<!-- Pagination -->
<?php if ($pagination['total_pages'] > 1): ?>
<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if ($pagination['has_prev']): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $pagination['page'] - 1 ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?>">Anterior</a>
            </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($pagination['has_next']): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $pagination['page'] + 1 ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?>">Siguiente</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>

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
</script>
