<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/eventos">Eventos</a></li>
            <li class="breadcrumb-item active">Detalle de Evento</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><?= htmlspecialchars($evento['nombre']) ?></h1>
            <p class="text-muted">Código: <code><?= htmlspecialchars($evento['codigo']) ?></code></p>
        </div>
        <div class="d-flex gap-2">
            <?php if (hasPermission('eventos.editar')): ?>
                <a href="/eventos/editar/<?= $evento['id'] ?>" class="btn btn-warning">
                    <i class="bi bi-pencil me-2"></i>Editar
                </a>
            <?php endif; ?>
            <?php if (hasPermission('eventos.crear')): ?>
                <button onclick="cloneEvent(<?= $evento['id'] ?>)" class="btn btn-secondary">
                    <i class="bi bi-copy me-2"></i>Clonar
                </button>
            <?php endif; ?>
            <a href="/eventos" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Volver
            </a>
        </div>
    </div>
</div>

<!-- Event Details -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <?php if ($evento['imagen']): ?>
                    <img src="<?= htmlspecialchars($evento['imagen']) ?>" class="img-fluid rounded mb-4" alt="<?= htmlspecialchars($evento['nombre']) ?>">
                <?php endif; ?>
                
                <h5 class="mb-3">Descripción</h5>
                <p class="text-muted"><?= nl2br(htmlspecialchars($evento['descripcion'] ?? 'Sin descripción')) ?></p>
                
                <hr class="my-4">
                
                <h5 class="mb-3">Información del Evento</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Categoría:</strong>
                        <span class="ms-2"><?= htmlspecialchars($evento['categoria'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Tipo:</strong>
                        <span class="ms-2"><?= ucfirst($evento['tipo']) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Fecha Inicio:</strong>
                        <span class="ms-2"><?= date('d/m/Y H:i', strtotime($evento['fecha_inicio'])) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Fecha Fin:</strong>
                        <span class="ms-2"><?= date('d/m/Y H:i', strtotime($evento['fecha_fin'])) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Horario:</strong>
                        <span class="ms-2">
                            <?= $evento['hora_apertura'] ? date('H:i', strtotime($evento['hora_apertura'])) : '-' ?> - 
                            <?= $evento['hora_cierre'] ? date('H:i', strtotime($evento['hora_cierre'])) : '-' ?>
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Estado:</strong>
                        <span class="ms-2">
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
                        </span>
                    </div>
                </div>
                
                <?php if ($evento['requisitos']): ?>
                    <hr class="my-4">
                    <h5 class="mb-3">Requisitos de Registro</h5>
                    <p class="text-muted"><?= nl2br(htmlspecialchars($evento['requisitos'])) ?></p>
                <?php endif; ?>
                
                <?php if ($evento['url_virtual']): ?>
                    <hr class="my-4">
                    <h5 class="mb-3">Acceso Virtual</h5>
                    <a href="<?= htmlspecialchars($evento['url_virtual']) ?>" target="_blank" class="btn btn-primary">
                        <i class="bi bi-link-45deg me-2"></i>Acceder al Evento Virtual
                    </a>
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
                    <span>Registros</span>
                    <strong><?= number_format($evento['total_registros'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Asistencia</span>
                    <strong><?= number_format($evento['total_asistencia'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Expositores</span>
                    <strong><?= number_format($evento['total_expositores'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Capacidad</span>
                    <strong>
                        <?= number_format($evento['capacidad_actual'] ?? 0) ?> / 
                        <?= $evento['capacidad_maxima'] ? number_format($evento['capacidad_maxima']) : '∞' ?>
                    </strong>
                </div>
                <?php if ($evento['capacidad_maxima']): ?>
                    <div class="progress mt-2" style="height: 8px;">
                        <?php $percentage = ($evento['capacidad_actual'] / $evento['capacidad_maxima']) * 100; ?>
                        <div class="progress-bar <?= $percentage >= 90 ? 'bg-danger' : ($percentage >= 70 ? 'bg-warning' : 'bg-success') ?>" 
                             role="progressbar" style="width: <?= $percentage ?>%"></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Location Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Ubicación</h5>
            </div>
            <div class="card-body">
                <?php if ($evento['ubicacion']): ?>
                    <p class="mb-1"><strong>Lugar:</strong> <?= htmlspecialchars($evento['ubicacion']) ?></p>
                <?php endif; ?>
                <?php if ($evento['direccion']): ?>
                    <p class="mb-1"><strong>Dirección:</strong> <?= htmlspecialchars($evento['direccion']) ?></p>
                <?php endif; ?>
                <?php if ($evento['ciudad'] || $evento['estado'] || $evento['pais']): ?>
                    <p class="mb-0">
                        <strong>Ubicación:</strong> 
                        <?= htmlspecialchars($evento['ciudad'] ?? '') ?>,
                        <?= htmlspecialchars($evento['estado'] ?? '') ?>,
                        <?= htmlspecialchars($evento['pais'] ?? '') ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Organizer Card -->
        <?php if ($evento['organizador'] || $evento['contacto_organizador']): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Organizador</h5>
            </div>
            <div class="card-body">
                <?php if ($evento['organizador']): ?>
                    <p class="mb-1"><strong>Nombre:</strong> <?= htmlspecialchars($evento['organizador']) ?></p>
                <?php endif; ?>
                <?php if ($evento['contacto_organizador']): ?>
                    <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($evento['contacto_organizador']) ?></p>
                <?php endif; ?>
                <?php if ($evento['telefono_organizador']): ?>
                    <p class="mb-0"><strong>Teléfono:</strong> <?= htmlspecialchars($evento['telefono_organizador']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Recent Registrations -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Registros Recientes</h5>
        <a href="/visitantes?evento=<?= $evento['id'] ?>" class="btn btn-sm btn-outline-primary">Ver Todos</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($registros)): ?>
            <div class="text-center p-4">
                <i class="bi bi-person-plus text-muted fs-1"></i>
                <p class="text-muted mt-2">No hay registros aún</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Visitante</th>
                            <th>Empresa</th>
                            <th>Fecha Registro</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registros as $registro): ?>
                            <tr>
                                <td>
                                    <a href="/visitantes/ver/<?= $registro['visitante_id'] ?>" class="text-decoration-none">
                                        <?= htmlspecialchars($registro['nombre'] . ' ' . $registro['apellido']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($registro['empresa'] ?? '-') ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($registro['fecha_registro'])) ?></td>
                                <td>
                                    <?php
                                    $estadoClass = match($registro['estado_registro']) {
                                        'confirmado' => 'bg-success',
                                        'pendiente' => 'bg-warning',
                                        'cancelado' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $estadoClass ?>">
                                        <?= ucfirst($registro['estado_registro']) ?>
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

<script>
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
