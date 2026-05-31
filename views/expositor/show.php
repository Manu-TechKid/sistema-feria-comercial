<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/expositores">Expositores</a></li>
            <li class="breadcrumb-item active">Detalle de Expositor</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><?= htmlspecialchars($expositor['nombre']) ?></h1>
            <p class="text-muted">Expositor ID: <?= $expositor['id'] ?></p>
        </div>
        <div class="d-flex gap-2">
            <?php if (hasPermission('expositores.editar')): ?>
                <a href="/expositores/editar/<?= $expositor['id'] ?>" class="btn btn-warning">
                    <i class="bi bi-pencil me-2"></i>Editar
                </a>
            <?php endif; ?>
            <a href="/expositores" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver
            </a>
        </div>
    </div>
</div>

<!-- Exhibitor Details -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <?php if ($expositor['logo']): ?>
                        <img src="<?= htmlspecialchars($expositor['logo']) ?>" class="rounded me-3" width="80" height="80" style="object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-primary bg-opacity-10 rounded me-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-shop text-primary fs-3"></i>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h3 class="mb-1"><?= htmlspecialchars($expositor['nombre']) ?></h3>
                        <p class="text-muted mb-0"><?= htmlspecialchars($expositor['industria'] ?? '-') ?></p>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <h5 class="mb-3">Descripción</h5>
                <p class="text-muted"><?= nl2br(htmlspecialchars($expositor['descripcion'] ?? 'Sin descripción')) ?></p>
                
                <hr class="my-4">
                
                <h5 class="mb-3">Información de Contacto</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Email:</strong>
                        <span class="ms-2"><?= htmlspecialchars($expositor['email_contacto']) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Teléfono:</strong>
                        <span class="ms-2"><?= htmlspecialchars($expositor['telefono_contacto'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-12 mb-3">
                        <strong>Sitio Web:</strong>
                        <span class="ms-2">
                            <?php if ($expositor['sitio_web']): ?>
                                <a href="<?= htmlspecialchars($expositor['sitio_web']) ?>" target="_blank"><?= htmlspecialchars($expositor['sitio_web']) ?></a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <h5 class="mb-3">Ubicación</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <strong>País:</strong>
                        <span class="ms-2"><?= htmlspecialchars($expositor['pais'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Estado:</strong>
                        <span class="ms-2"><?= htmlspecialchars($expositor['estado'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Ciudad:</strong>
                        <span class="ms-2"><?= htmlspecialchars($expositor['ciudad'] ?? '-') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Stats Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Estadísticas</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span>Stands</span>
                    <strong><?= number_format($stats['total_stands'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Leads</span>
                    <strong><?= number_format($stats['total_leads'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Reuniones</span>
                    <strong><?= number_format($stats['total_reuniones'] ?? 0) ?></strong>
                </div>
            </div>
        </div>
        
        <!-- Info Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Información</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Tamaño Empresa:</strong>
                    <p class="text-muted mb-0"><?= ucfirst($expositor['tamano_empresa'] ?? '-') ?></p>
                </div>
                <div class="mb-2">
                    <strong>Estado:</strong>
                    <p class="text-muted mb-0">
                        <?php
                        $estadoClass = $expositor['estado'] === 'activo' ? 'bg-success' : 'bg-secondary';
                        ?>
                        <span class="badge <?= $estadoClass ?>">
                            <?= ucfirst($expositor['estado']) ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stands -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Stands Asignados</h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($stands)): ?>
            <div class="text-center p-4">
                <i class="bi bi-grid text-muted fs-1"></i>
                <p class="text-muted mt-2">Este expositor no tiene stands asignados</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Número Stand</th>
                            <th>Evento</th>
                            <th>Ubicación</th>
                            <th>Tamaño</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stands as $stand): ?>
                            <tr>
                                <td><?= htmlspecialchars($stand['numero_stand']) ?></td>
                                <td>
                                    <a href="/eventos/ver/<?= $stand['evento_id'] ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($stand['evento_nombre']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($stand['ubicacion'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($stand['tamano'] ?? '-') ?></td>
                                <td><?= ucfirst($stand['tipo'] ?? '-') ?></td>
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
