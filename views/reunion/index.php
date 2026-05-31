<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Reuniones</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Gestión de Reuniones</h1>
            <p class="text-muted">Administra las reuniones programadas en eventos</p>
        </div>
        <?php if (hasPermission('reuniones.crear')): ?>
            <a href="/reuniones/programar" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Programar Reunión
            </a>
        <?php endif; ?>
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
            <div class="col-md-4">
                <select class="form-select" name="expositor">
                    <option value="">Todos los expositores</option>
                    <?php foreach ($expositores as $exp): ?>
                        <option value="<?= $exp['id'] ?>" <?= $expositor == $exp['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($exp['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-2"></i>Filtrar
                </button>
                <a href="/reuniones" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Meetings Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($reuniones)): ?>
            <div class="text-center p-5">
                <i class="bi bi-calendar-check text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay reuniones programadas</p>
                <?php if (hasPermission('reuniones.crear')): ?>
                    <a href="/reuniones/programar" class="btn btn-primary">Programar Primera Reunión</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Visitante</th>
                            <th>Expositor</th>
                            <th>Evento</th>
                            <th>Fecha y Hora</th>
                            <th>Duración</th>
                            <th>Ubicación</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reuniones as $reunion): ?>
                            <tr>
                                <td>
                                    <a href="/visitantes/ver/<?= $reunion['visitante_id'] ?>" class="text-decoration-none fw-bold">
                                        <?= htmlspecialchars($reunion['nombre'] . ' ' . $reunion['apellido']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($reunion['expositor_nombre'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($reunion['evento_nombre']) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($reunion['fecha_hora'])) ?></td>
                                <td><?= $reunion['duracion'] ?> min</td>
                                <td><?= htmlspecialchars($reunion['ubicacion'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $estadoClass = match($reunion['estado']) {
                                        'programada' => 'bg-primary',
                                        'completada' => 'bg-success',
                                        'cancelada' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $estadoClass ?>">
                                        <?= ucfirst($reunion['estado']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (hasPermission('reuniones.editar')): ?>
                                            <button onclick="updateStatus(<?= $reunion['id'] ?>)" class="btn btn-sm btn-warning text-white" title="Actualizar Estado">
                                                <i class="bi bi-arrow-repeat"></i>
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
                <a class="page-link" href="?page=<?= $pagination['page'] - 1 ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?><?= $expositor ? '&expositor=' . urlencode($expositor) : '' ?>">Anterior</a>
            </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?><?= $expositor ? '&expositor=' . urlencode($expositor) : '' ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($pagination['has_next']): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $pagination['page'] + 1 ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?><?= $expositor ? '&expositor=' . urlencode($expositor) : '' ?>">Siguiente</a>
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
function updateStatus(id) {
    const estados = ['programada', 'completada', 'cancelada'];
    const estado = prompt('Nuevo estado (programada, completada, cancelada):');
    
    if (estado && estados.includes(estado.toLowerCase())) {
        $.ajax({
            url: '/reuniones/actualizar-estado/' + id,
            type: 'POST',
            data: { estado: estado },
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
                showAlert('error', 'Error al actualizar estado');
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
