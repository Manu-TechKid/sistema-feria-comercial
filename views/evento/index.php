<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Eventos</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Gestión de Eventos</h1>
            <p class="text-muted">Administra los eventos del sistema</p>
        </div>
        <?php if (hasPermission('eventos.crear')): ?>
            <a href="/eventos/crear" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Crear Evento
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Buscar eventos..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="programado" <?= $estado === 'programado' ? 'selected' : '' ?>>Programado</option>
                    <option value="activo" <?= $estado === 'activo' ? 'selected' : '' ?>>Activo</option>
                    <option value="finalizado" <?= $estado === 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                    <option value="cancelado" <?= $estado === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>Buscar
                </button>
                <a href="/eventos" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Events Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($eventos)): ?>
            <div class="text-center p-5">
                <i class="bi bi-calendar-x text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay eventos registrados</p>
                <?php if (hasPermission('eventos.crear')): ?>
                    <a href="/eventos/crear" class="btn btn-primary">Crear Primer Evento</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Evento</th>
                            <th>Código</th>
                            <th>Categoría</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Ubicación</th>
                            <th>Estado</th>
                            <th>Capacidad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($eventos as $evento): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($evento['imagen']): ?>
                                            <img src="<?= htmlspecialchars($evento['imagen']) ?>" class="rounded me-2" width="40" height="40" style="object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-primary bg-opacity-10 rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="bi bi-calendar-event text-primary"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <a href="/eventos/ver/<?= $evento['id'] ?>" class="text-decoration-none fw-bold">
                                                <?= htmlspecialchars($evento['nombre']) ?>
                                            </a>
                                            <small class="text-muted d-block"><?= htmlspecialchars($evento['organizador'] ?? '') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><code><?= htmlspecialchars($evento['codigo']) ?></code></td>
                                <td><?= htmlspecialchars($evento['categoria'] ?? '-') ?></td>
                                <td><?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($evento['fecha_fin'])) ?></td>
                                <td><?= htmlspecialchars($evento['ciudad'] ?? $evento['ubicacion'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $estadoClass = match($evento['estado']) {
                                        'programado' => 'bg-secondary',
                                        'activo' => 'bg-success',
                                        'finalizado' => 'bg-primary',
                                        'cancelado' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $estadoClass ?>">
                                        <?= ucfirst($evento['estado']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($evento['capacidad_maxima']): ?>
                                        <?= number_format($evento['capacidad_actual']) ?> / <?= number_format($evento['capacidad_maxima']) ?>
                                    <?php else: ?>
                                        Sin límite
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="/eventos/ver/<?= $evento['id'] ?>" class="btn btn-sm btn-info text-white" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (hasPermission('eventos.editar')): ?>
                                            <a href="/eventos/editar/<?= $evento['id'] ?>" class="btn btn-sm btn-warning text-white" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (hasPermission('eventos.crear')): ?>
                                            <button onclick="cloneEvent(<?= $evento['id'] ?>)" class="btn btn-sm btn-secondary" title="Clonar">
                                                <i class="bi bi-copy"></i>
                                            </button>
                                        <?php endif; ?>
                                        <?php if (hasPermission('eventos.eliminar')): ?>
                                            <button onclick="deleteEvent(<?= $evento['id'] ?>, '<?= htmlspecialchars($evento['nombre']) ?>')" class="btn btn-sm btn-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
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
                <a class="page-link" href="?page=<?= $pagination['page'] - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $estado ? '&estado=' . urlencode($estado) : '' ?>">Anterior</a>
            </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $estado ? '&estado=' . urlencode($estado) : '' ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($pagination['has_next']): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $pagination['page'] + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $estado ? '&estado=' . urlencode($estado) : '' ?>">Siguiente</a>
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
function deleteEvent(id, nombre) {
    if (confirm(`¿Estás seguro de eliminar el evento "${nombre}"? Esta acción no se puede deshacer.`)) {
        $.ajax({
            url: '/eventos/eliminar/' + id,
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
                showAlert('error', 'Error al eliminar evento');
            }
        });
    }
}

function cloneEvent(id) {
    if (confirm('¿Deseas clonar este evento?')) {
        $.ajax({
            url: '/eventos/clonar/' + id,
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
                showAlert('error', 'Error al clonar evento');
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
