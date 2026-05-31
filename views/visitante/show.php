<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/visitantes">Visitantes</a></li>
            <li class="breadcrumb-item active">Detalle de Visitante</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><?= htmlspecialchars($visitante['nombre'] . ' ' . $visitante['apellido']) ?></h1>
            <p class="text-muted">Visitante ID: <?= $visitante['id'] ?></p>
        </div>
        <div class="d-flex gap-2">
            <?php if (hasPermission('visitantes.editar')): ?>
                <a href="/visitantes/editar/<?= $visitante['id'] ?>" class="btn btn-warning">
                    <i class="bi bi-pencil me-2"></i>Editar
                </a>
            <?php endif; ?>
            <a href="/visitantes" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver
            </a>
        </div>
    </div>
</div>

<!-- Visitor Details -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Información Personal</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Nombre:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['nombre']) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Apellido:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['apellido']) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Email:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['email']) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Teléfono:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['telefono'] ?? '-') ?></span>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <h5 class="mb-3">Información Profesional</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Empresa:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['empresa'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Cargo:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['cargo'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Industria:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['industria'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Sitio Web:</strong>
                        <span class="ms-2">
                            <?php if ($visitante['sitio_web']): ?>
                                <a href="<?= htmlspecialchars($visitante['sitio_web']) ?>" target="_blank"><?= htmlspecialchars($visitante['sitio_web']) ?></a>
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
                        <span class="ms-2"><?= htmlspecialchars($visitante['pais'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Estado:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['estado'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Ciudad:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['ciudad'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-12 mb-3">
                        <strong>Dirección:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['direccion'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-4 mb-3">
                        <strong>Código Postal:</strong>
                        <span class="ms-2"><?= htmlspecialchars($visitante['codigo_postal'] ?? '-') ?></span>
                    </div>
                </div>
                
                <?php if ($visitante['intereses'] || $visitante['notas']): ?>
                    <hr class="my-4">
                    <h5 class="mb-3">Información Adicional</h5>
                    <?php if ($visitante['intereses']): ?>
                        <div class="mb-3">
                            <strong>Intereses:</strong>
                            <p class="text-muted"><?= htmlspecialchars($visitante['intereses']) ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if ($visitante['notas']): ?>
                        <div class="mb-3">
                            <strong>Notas:</strong>
                            <p class="text-muted"><?= htmlspecialchars($visitante['notas']) ?></p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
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
                    <span>Eventos Registrados</span>
                    <strong><?= number_format($attendance_stats['total_eventos'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Asistencias</span>
                    <strong><?= number_format($attendance_stats['asistencias'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Tasa de Asistencia</span>
                    <strong>
                        <?php 
                        $rate = $attendance_stats['total_eventos'] > 0 
                            ? round(($attendance_stats['asistencias'] / $attendance_stats['total_eventos']) * 100, 1) 
                            : 0;
                        ?>
                        <?= $rate ?>%
                    </strong>
                </div>
            </div>
        </div>
        
        <!-- Type Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Tipo de Visitante</h5>
            </div>
            <div class="card-body">
                <?php
                $tipoClass = match($visitante['tipo_visitante']) {
                    'vip' => 'bg-warning',
                    'prensa' => 'bg-info',
                    'expositor' => 'bg-success',
                    default => 'bg-secondary'
                };
                ?>
                <span class="badge <?= $tipoClass ?> fs-5">
                    <?= ucfirst($visitante['tipo_visitante']) ?>
                </span>
            </div>
        </div>
        
        <!-- Registration Info -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información de Registro</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Fecha de Registro:</strong>
                    <p class="text-muted mb-0"><?= date('d/m/Y H:i', strtotime($visitante['fecha_creacion'])) ?></p>
                </div>
                <div class="mb-2">
                    <strong>Fuente de Registro:</strong>
                    <p class="text-muted mb-0"><?= ucfirst($visitante['fuente_registro'] ?? '-') ?></p>
                </div>
                <div>
                    <strong>Estado:</strong>
                    <p class="text-muted mb-0">
                        <?= $visitante['aprobado'] ? '<span class="badge bg-success">Aprobado</span>' : '<span class="badge bg-warning">Pendiente</span>' ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event History -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Historial de Eventos</h5>
    </div>
    <div class="card-body p-0">
        <?php if (empty($event_history)): ?>
            <div class="text-center p-4">
                <i class="bi bi-calendar-x text-muted fs-1"></i>
                <p class="text-muted mt-2">Este visitante no tiene registros de eventos</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Evento</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Estado Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($event_history as $history): ?>
                            <tr>
                                <td>
                                    <a href="/eventos/ver/<?= $history['evento_id'] ?>" class="text-decoration-none fw-bold">
                                        <?= htmlspecialchars($history['evento_nombre']) ?>
                                    </a>
                                </td>
                                <td><?= date('d/m/Y', strtotime($history['fecha_inicio'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($history['fecha_fin'])) ?></td>
                                <td>
                                    <?php
                                    $estadoClass = match($history['estado_registro']) {
                                        'confirmado' => 'bg-success',
                                        'pendiente' => 'bg-warning',
                                        'cancelado' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $estadoClass ?>">
                                        <?= ucfirst($history['estado_registro']) ?>
                                    </span>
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
