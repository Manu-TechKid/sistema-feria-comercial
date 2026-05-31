<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/reportes">Reportes</a></li>
            <li class="breadcrumb-item active">Leads</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Reporte de Leads</h1>
            <?php if ($evento): ?>
                <p class="text-muted">Evento: <?= htmlspecialchars($evento['nombre']) ?></p>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <a href="?format=pdf<?= $evento ? '&evento=' . $evento['id'] : '' ?>" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-2"></i>PDF
            </a>
            <a href="?format=excel<?= $evento ? '&evento=' . $evento['id'] : '' ?>" class="btn btn-success">
                <i class="bi bi-file-earmark-excel me-2"></i>Excel
            </a>
            <a href="?format=csv<?= $evento ? '&evento=' . $evento['id'] : '' ?>" class="btn btn-info">
                <i class="bi bi-file-earmark-csv me-2"></i>CSV
            </a>
            <a href="/reportes" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver
            </a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Leads</h6>
                <h3 class="mb-0"><?= count($data) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card danger">
            <div class="card-body">
                <h6 class="text-muted mb-1">Prioridad Alta</h6>
                <h3 class="mb-0"><?= count(array_filter($data, fn($r) => $r['prioridad'] === 'alta')) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card success">
            <div class="card-body">
                <h6 class="text-muted mb-1">Convertidos</h6>
                <h3 class="mb-0"><?= count(array_filter($data, fn($r) => $r['estado'] === 'convertido')) ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($data)): ?>
            <div class="text-center p-5">
                <i class="bi bi-graph-up text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay datos disponibles</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Visitante</th>
                            <th>Empresa</th>
                            <th>Expositor</th>
                            <th>Evento</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Fecha Captura</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td>
                                <td><?= htmlspecialchars($row['empresa'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['expositor_nombre'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['evento_nombre']) ?></td>
                                <td>
                                    <?php
                                    $prioridadClass = match($row['prioridad']) {
                                        'alta' => 'bg-danger',
                                        'media' => 'bg-warning',
                                        'baja' => 'bg-success',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $prioridadClass ?>">
                                        <?= ucfirst($row['prioridad']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $estadoClass = match($row['estado']) {
                                        'nuevo' => 'bg-primary',
                                        'contactado' => 'bg-info',
                                        'convertido' => 'bg-success',
                                        'perdido' => 'bg-secondary',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $estadoClass ?>">
                                        <?= ucfirst($row['estado']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($row['fecha_captura'])) ?></td>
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
