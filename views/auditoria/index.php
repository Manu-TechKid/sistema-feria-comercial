<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Auditoría</li>
        </ol>
    </nav>
    <h1>Logs de Auditoría</h1>
    <p class="text-muted">Historial de acciones realizadas en el sistema</p>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-2">
                <select class="form-select" name="usuario">
                    <option value="">Todos los usuarios</option>
                    <?php foreach ($usuarios as $usr): ?>
                        <option value="<?= $usr['id'] ?>" <?= $usuario == $usr['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($usr['nombre'] . ' ' . $usr['apellido']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="modulo">
                    <option value="">Todos los módulos</option>
                    <option value="eventos" <?= $modulo === 'eventos' ? 'selected' : '' ?>>Eventos</option>
                    <option value="visitantes" <?= $modulo === 'visitantes' ? 'selected' : '' ?>>Visitantes</option>
                    <option value="usuarios" <?= $modulo === 'usuarios' ? 'selected' : '' ?>>Usuarios</option>
                    <option value="expositores" <?= $modulo === 'expositores' ? 'selected' : '' ?>>Expositores</option>
                    <option value="leads" <?= $modulo === 'leads' ? 'selected' : '' ?>>Leads</option>
                    <option value="reuniones" <?= $modulo === 'reuniones' ? 'selected' : '' ?>>Reuniones</option>
                    <option value="asistencia" <?= $modulo === 'asistencia' ? 'selected' : '' ?>>Asistencia</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control" name="accion" placeholder="Acción" value="<?= htmlspecialchars($accion) ?>">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="fecha_inicio" value="<?= $fecha_inicio ?>">
            </div>
            <div class="col-md-2">
                <input type="date" class="form-control" name="fecha_fin" value="<?= $fecha_fin ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-2"></i>Filtrar
                </button>
                <a href="/auditoria" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Audit Logs Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($logs)): ?>
            <div class="text-center p-5">
                <i class="bi bi-journal-text text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay registros de auditoría</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Módulo</th>
                            <th>Descripción</th>
                            <th>IP</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td>
                                    <?php if ($log['nombre']): ?>
                                        <?= htmlspecialchars($log['nombre'] . ' ' . $log['apellido']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Sistema</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= htmlspecialchars($log['accion']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($log['modulo'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($log['descripcion'] ?? '-') ?></td>
                                <td><small><?= htmlspecialchars($log['ip_address'] ?? '-') ?></small></td>
                                <td><?= date('d/m/Y H:i:s', strtotime($log['fecha_creacion'])) ?></td>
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
                <a class="page-link" href="?page=<?= $pagination['page'] - 1 ?><?= $usuario ? '&usuario=' . urlencode($usuario) : '' ?><?= $modulo ? '&modulo=' . urlencode($modulo) : '' ?><?= $accion ? '&accion=' . urlencode($accion) : '' ?><?= $fecha_inicio ? '&fecha_inicio=' . urlencode($fecha_inicio) : '' ?><?= $fecha_fin ? '&fecha_fin=' . urlencode($fecha_fin) : '' ?>">Anterior</a>
            </li>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?><?= $usuario ? '&usuario=' . urlencode($usuario) : '' ?><?= $modulo ? '&modulo=' . urlencode($modulo) : '' ?><?= $accion ? '&accion=' . urlencode($accion) : '' ?><?= $fecha_inicio ? '&fecha_inicio=' . urlencode($fecha_inicio) : '' ?><?= $fecha_fin ? '&fecha_fin=' . urlencode($fecha_fin) : '' ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        
        <?php if ($pagination['has_next']): ?>
            <li class="page-item">
                <a class="page-link" href="?page=<?= $pagination['page'] + 1 ?><?= $usuario ? '&usuario=' . urlencode($usuario) : '' ?><?= $modulo ? '&modulo=' . urlencode($modulo) : '' ?><?= $accion ? '&accion=' . urlencode($accion) : '' ?><?= $fecha_inicio ? '&fecha_inicio=' . urlencode($fecha_inicio) : '' ?><?= $fecha_fin ? '&fecha_fin=' . urlencode($fecha_fin) : '' ?>">Siguiente</a>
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
