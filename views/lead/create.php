<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/leads">Leads</a></li>
            <li class="breadcrumb-item active">Capturar Lead</li>
        </ol>
    </nav>
    <h1>Capturar Lead</h1>
    <p class="text-muted">Registra un nuevo lead capturado en el evento</p>
</div>

<div class="card">
    <div class="card-body">
        <form id="leadForm" action="/leads/guardar" method="POST">
            <input type="hidden" name="_token" value="<?= $csrf_token ?>">
            
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="evento_id" class="form-label">Evento <span class="text-danger">*</span></label>
                    <select class="form-select" id="evento_id" name="evento_id" required>
                        <option value="">Seleccionar evento</option>
                        <?php foreach ($eventos as $evento): ?>
                            <option value="<?= $evento['id'] ?>">
                                <?= htmlspecialchars($evento['nombre']) ?> - <?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="expositor_id" class="form-label">Expositor</label>
                    <select class="form-select" id="expositor_id" name="expositor_id">
                        <option value="">Seleccionar expositor</option>
                        <?php foreach ($expositores as $expositor): ?>
                            <option value="<?= $expositor['id'] ?>">
                                <?= htmlspecialchars($expositor['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="visitante_id" class="form-label">Visitante <span class="text-danger">*</span></label>
                    <select class="form-select" id="visitante_id" name="visitante_id" required>
                        <option value="">Seleccionar visitante</option>
                    </select>
                    <small class="text-muted">Escribe para buscar visitante</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tipo_interes" class="form-label">Tipo de Interés</label>
                    <select class="form-select" id="tipo_interes" name="tipo_interes">
                        <option value="">Seleccionar tipo</option>
                        <option value="producto">Producto</option>
                        <option value="servicio">Servicio</option>
                        <option value="informacion">Información</option>
                        <option value="colaboracion">Colaboración</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prioridad" class="form-label">Prioridad</label>
                    <select class="form-select" id="prioridad" name="prioridad">
                        <option value="baja">Baja</option>
                        <option value="media" selected>Media</option>
                        <option value="alta">Alta</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="notas" class="form-label">Notas</label>
                    <textarea class="form-control" id="notas" name="notas" rows="3" placeholder="Notas adicionales sobre el lead"></textarea>
                </div>
            </div>
            
            <!-- Botones -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Guardar Lead
                </button>
                <a href="/leads" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Cancelar
                </a>
            </div>
        </form>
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
$(document).ready(function() {
    // Buscador de visitantes
    $('#visitante_id').select2({
        ajax: {
            url: '/api/visitantes/buscar',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
                return {
                    results: data
                };
            }
        },
        minimumInputLength: 2,
        placeholder: 'Buscar visitante...',
        width: '100%'
    });
    
    $('#leadForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="bi bi-spinner spinner-border spinner-border-sm me-2"></i>Guardando...');
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    setTimeout(() => {
                        window.location.href = '/leads';
                    }, 1500);
                } else {
                    showAlert('error', response.message);
                    submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Guardar Lead');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showAlert('error', response ? response.message : 'Error al procesar la solicitud');
                submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Guardar Lead');
            }
        });
    });
    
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
});
</script>
