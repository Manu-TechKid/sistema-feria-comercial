<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/leads">Leads</a></li>
            <li class="breadcrumb-item active">Detalle de Lead</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Detalle de Lead</h1>
            <p class="text-muted">Lead ID: <?= $lead['id'] ?></p>
        </div>
        <a href="/leads" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>
</div>

<!-- Lead Details -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Información del Lead</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Visitante:</strong>
                        <span class="ms-2">
                            <a href="/visitantes/ver/<?= $lead['visitante_id'] ?>" class="text-decoration-none fw-bold">
                                <?= htmlspecialchars($lead['nombre'] . ' ' . $lead['apellido']) ?>
                            </a>
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Empresa:</strong>
                        <span class="ms-2"><?= htmlspecialchars($lead['empresa'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Email:</strong>
                        <span class="ms-2"><?= htmlspecialchars($lead['email']) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Teléfono:</strong>
                        <span class="ms-2"><?= htmlspecialchars($lead['telefono'] ?? '-') ?></span>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <h5 class="mb-3">Información del Lead</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Expositor:</strong>
                        <span class="ms-2"><?= htmlspecialchars($lead['expositor_nombre'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Evento:</strong>
                        <span class="ms-2"><?= htmlspecialchars($lead['evento_nombre']) ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Tipo de Interés:</strong>
                        <span class="ms-2"><?= ucfirst($lead['tipo_interes'] ?? '-') ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Prioridad:</strong>
                        <span class="ms-2">
                            <?php
                            $prioridadClass = match($lead['prioridad']) {
                                'alta' => 'bg-danger',
                                'media' => 'bg-warning',
                                'baja' => 'bg-success',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?= $prioridadClass ?>">
                                <?= ucfirst($lead['prioridad']) ?>
                            </span>
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Estado:</strong>
                        <span class="ms-2">
                            <?php
                            $estadoClass = match($lead['estado']) {
                                'nuevo' => 'bg-primary',
                                'contactado' => 'bg-info',
                                'convertido' => 'bg-success',
                                'perdido' => 'bg-secondary',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?= $estadoClass ?>">
                                <?= ucfirst($lead['estado']) ?>
                            </span>
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Fecha de Captura:</strong>
                        <span class="ms-2"><?= date('d/m/Y H:i', strtotime($lead['fecha_captura'])) ?></span>
                    </div>
                </div>
                
                <?php if ($lead['notas']): ?>
                    <hr class="my-4">
                    <h5 class="mb-3">Notas</h5>
                    <p class="text-muted"><?= nl2br(htmlspecialchars($lead['notas'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Actions Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Acciones</h5>
            </div>
            <div class="card-body">
                <?php if (hasPermission('leads.editar')): ?>
                    <button onclick="updateStatus(<?= $lead['id'] ?>)" class="btn btn-warning w-100 mb-2">
                        <i class="bi bi-arrow-repeat me-2"></i>Actualizar Estado
                    </button>
                <?php endif; ?>
                <a href="mailto:<?= $lead['email'] ?>" class="btn btn-primary w-100">
                    <i class="bi bi-envelope me-2"></i>Enviar Email
                </a>
            </div>
        </div>
        
        <!-- Info Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Información</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Capturado por:</strong>
                    <p class="text-muted mb-0">Usuario ID: <?= $lead['capturado_por'] ?></p>
                </div>
                <?php if ($lead['fecha_seguimiento']): ?>
                    <div class="mb-2">
                        <strong>Fecha de Seguimiento:</strong>
                        <p class="text-muted mb-0"><?= date('d/m/Y H:i', strtotime($lead['fecha_seguimiento'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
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
function updateStatus(id) {
    const estados = ['nuevo', 'contactado', 'convertido', 'perdido'];
    const estado = prompt('Nuevo estado (nuevo, contactado, convertido, perdido):');
    
    if (estado && estados.includes(estado.toLowerCase())) {
        $.ajax({
            url: '/leads/actualizar-estado/' + id,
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
