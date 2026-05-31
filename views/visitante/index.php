<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Visitantes</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Gestión de Visitantes</h1>
            <p class="text-muted">Administra los visitantes registrados en el sistema</p>
        </div>
        <?php if (hasPermission('visitantes.crear')): ?>
            <a href="/visitantes/registro" class="btn btn-primary">
                <i class="bi bi-person-plus me-2"></i>Registrar Visitante
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Buscar visitantes..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="tipo">
                    <option value="">Todos los tipos</option>
                    <option value="general" <?= $tipo === 'general' ? 'selected' : '' ?>>General</option>
                    <option value="vip" <?= $tipo === 'vip' ? 'selected' : '' ?>>VIP</option>
                    <option value="prensa" <?= $tipo === 'prensa' ? 'selected' : '' ?>>Prensa</option>
                    <option value="expositor" <?= $tipo === 'expositor' ? 'selected' : '' ?>>Expositor</option>
                </select>
            </div>
            <div class="col-md-3">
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
                    <i class="bi bi-search me-2"></i>Buscar
                </button>
                <a href="/visitantes" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Visitors Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($visitantes)): ?>
            <div class="text-center p-5">
                <i class="bi bi-people text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay visitantes registrados</p>
                <?php if (hasPermission('visitantes.crear')): ?>
                    <a href="/visitantes/registro" class="btn btn-primary">Registrar Primer Visitante</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Visitante</th>
                            <th>Empresa</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Tipo</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visitantes as $visitante): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person text-primary"></i>
                                        </div>
                                        <div>
                                            <a href="/visitantes/ver/<?= $visitante['id'] ?>" class="text-decoration-none fw-bold">
                                                <?= htmlspecialchars($visitante['nombre'] . ' ' . $visitante['apellido']) ?>
                                            </a>
                                            <small class="text-muted d-block"><?= htmlspecialchars($visitante['cargo'] ?? '') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($visitante['empresa'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($visitante['email']) ?></td>
                                <td><?= htmlspecialchars($visitante['telefono'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $tipoClass = match($visitante['tipo_visitante']) {
                                        'vip' => 'bg-warning',
                                        'prensa' => 'bg-info',
                                        'expositor' => 'bg-success',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $tipoClass ?>">
                                        <?= ucfirst($visitante['tipo_visitante']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($visitante['fecha_creacion'])) ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="/visitantes/ver/<?= $visitante['id'] ?>" class="btn btn-sm btn-info text-white" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (hasPermission('visitantes.editar')): ?>
                                            <a href="/visitantes/editar/<?= $visitante['id'] ?>" class="btn btn-sm btn-warning text-white" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (hasPermission('visitantes.eliminar')): ?>
                                            <button onclick="deleteVisitor(<?= $visitante['id'] ?>, '<?= htmlspecialchars($visitante['nombre'] . ' ' . $visitante['apellido']) ?>')" class="btn btn-sm btn-danger" title="Eliminar">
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
                <a class="page-link" href="?page=<?= $pagination['page'] - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $tipo ? '&tipo=' . urlencode($tipo) : '' ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?>">Anterior</a>
            </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $tipo ? '&tipo=' . urlencode($tipo) : '' ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($pagination['has_next']): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $pagination['page'] + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $tipo ? '&tipo=' . urlencode($tipo) : '' ?><?= $evento ? '&evento=' . urlencode($evento) : '' ?>">Siguiente</a>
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
function deleteVisitor(id, nombre) {
    if (confirm(`¿Estás seguro de eliminar al visitante "${nombre}"? Esta acción no se puede deshacer.`)) {
        $.ajax({
            url: '/visitantes/eliminar/' + id,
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
                showAlert('error', 'Error al eliminar visitante');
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
