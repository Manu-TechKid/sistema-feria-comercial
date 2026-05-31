<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Badges</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Gestión de Badges</h1>
            <p class="text-muted">Administra las credenciales de los visitantes</p>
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
                <a href="/badges" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Badges Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($badges)): ?>
            <div class="text-center p-5">
                <i class="bi bi-credit-card text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay badges generados</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Visitante</th>
                            <th>Empresa</th>
                            <th>Evento</th>
                            <th>Tipo</th>
                            <th>Código</th>
                            <th>Estado</th>
                            <th>Fecha Impresión</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($badges as $badge): ?>
                            <tr>
                                <td>
                                    <a href="/visitantes/ver/<?= $badge['visitante_id'] ?>" class="text-decoration-none fw-bold">
                                        <?= htmlspecialchars($badge['nombre'] . ' ' . $badge['apellido']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($badge['empresa'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($badge['evento_nombre']) ?></td>
                                <td>
                                    <?php
                                    $tipoClass = match($badge['tipo_badge']) {
                                        'vip' => 'bg-warning',
                                        'prensa' => 'bg-info',
                                        'expositor' => 'bg-success',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $tipoClass ?>">
                                        <?= ucfirst($badge['tipo_badge']) ?>
                                    </span>
                                </td>
                                <td><code><?= htmlspecialchars($badge['codigo_acceso']) ?></code></td>
                                <td>
                                    <?php
                                    $estadoClass = match($badge['estado']) {
                                        'impreso' => 'bg-success',
                                        'pendiente' => 'bg-warning',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $estadoClass ?>">
                                        <?= ucfirst($badge['estado']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($badge['fecha_impresion']): ?>
                                        <?= date('d/m/Y H:i', strtotime($badge['fecha_impresion'])) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (hasPermission('badges.imprimir')): ?>
                                            <a href="/badges/imprimir/<?= $badge['id'] ?>" target="_blank" class="btn btn-sm btn-primary" title="Imprimir">
                                                <i class="bi bi-printer"></i>
                                            </a>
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
