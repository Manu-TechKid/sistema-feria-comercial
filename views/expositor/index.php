<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Expositores</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Gestión de Expositores</h1>
            <p class="text-muted">Administra los expositores del sistema</p>
        </div>
        <?php if (hasPermission('expositores.crear')): ?>
            <a href="/expositores/crear" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Crear Expositor
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Buscar expositores..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>Buscar
                </button>
                <a href="/expositores" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Exhibitors Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($expositores)): ?>
            <div class="text-center p-5">
                <i class="bi bi-shop text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay expositores registrados</p>
                <?php if (hasPermission('expositores.crear')): ?>
                    <a href="/expositores/crear" class="btn btn-primary">Crear Primer Expositor</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Expositor</th>
                            <th>Industria</th>
                            <th>Contacto</th>
                            <th>Tamaño Empresa</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($expositores as $expositor): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($expositor['logo']): ?>
                                            <img src="<?= htmlspecialchars($expositor['logo']) ?>" class="rounded me-2" width="40" height="40" style="object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-primary bg-opacity-10 rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="bi bi-shop text-primary"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <a href="/expositores/ver/<?= $expositor['id'] ?>" class="text-decoration-none fw-bold">
                                                <?= htmlspecialchars($expositor['nombre']) ?>
                                            </a>
                                            <small class="text-muted d-block"><?= htmlspecialchars($expositor['ciudad'] ?? '') ?>, <?= htmlspecialchars($expositor['pais'] ?? '') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($expositor['industria'] ?? '-') ?></td>
                                <td>
                                    <small class="text-muted d-block"><?= htmlspecialchars($expositor['email_contacto']) ?></small>
                                    <small class="text-muted"><?= htmlspecialchars($expositor['telefono_contacto'] ?? '-') ?></small>
                                </td>
                                <td><?= htmlspecialchars($expositor['tamano_empresa'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $estadoClass = $expositor['estado'] === 'activo' ? 'bg-success' : 'bg-secondary';
                                    ?>
                                    <span class="badge <?= $estadoClass ?>">
                                        <?= ucfirst($expositor['estado']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="/expositores/ver/<?= $expositor['id'] ?>" class="btn btn-sm btn-info text-white" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (hasPermission('expositores.editar')): ?>
                                            <a href="/expositores/editar/<?= $expositor['id'] ?>" class="btn btn-sm btn-warning text-white" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (hasPermission('expositores.eliminar')): ?>
                                            <button onclick="deleteExpositor(<?= $expositor['id'] ?>, '<?= htmlspecialchars($expositor['nombre']) ?>')" class="btn btn-sm btn-danger" title="Eliminar">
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
                <a class="page-link" href="?page=<?= $pagination['page'] - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">Anterior</a>
            </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($pagination['has_next']): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $pagination['page'] + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>">Siguiente</a>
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
function deleteExpositor(id, nombre) {
    if (confirm(`¿Estás seguro de eliminar al expositor "${nombre}"? Esta acción no se puede deshacer.`)) {
        $.ajax({
            url: '/expositores/eliminar/' + id,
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
                showAlert('error', 'Error al eliminar expositor');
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
