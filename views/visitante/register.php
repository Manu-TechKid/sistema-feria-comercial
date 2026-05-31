<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/visitantes">Visitantes</a></li>
            <li class="breadcrumb-item active">Registrar Visitante</li>
        </ol>
    </nav>
    <h1>Registrar Nuevo Visitante</h1>
    <p class="text-muted">Completa el formulario para registrar un nuevo visitante en el sistema</p>
</div>

<div class="card">
    <div class="card-body">
        <form id="visitanteForm" action="/visitantes/guardar" method="POST">
            <input type="hidden" name="_token" value="<?= $csrf_token ?>">
            
            <!-- Información Personal -->
            <h5 class="mb-3">Información Personal</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="apellido" name="apellido" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="tel" class="form-control" id="telefono" name="telefono">
                </div>
            </div>
            
            <!-- Información Profesional -->
            <h5 class="mb-3">Información Profesional</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="empresa" class="form-label">Empresa</label>
                    <input type="text" class="form-control" id="empresa" name="empresa">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="cargo" class="form-label">Cargo/Puesto</label>
                    <input type="text" class="form-control" id="cargo" name="cargo">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="industria" class="form-label">Industria</label>
                    <select class="form-select" id="industria" name="industria">
                        <option value="">Seleccionar industria</option>
                        <option value="tecnologia">Tecnología</option>
                        <option value="manufactura">Manufactura</option>
                        <option value="servicios">Servicios</option>
                        <option value="salud">Salud</option>
                        <option value="educacion">Educación</option>
                        <option value="finanzas">Finanzas</option>
                        <option value="retail">Retail</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="sitio_web" class="form-label">Sitio Web</label>
                    <input type="url" class="form-control" id="sitio_web" name="sitio_web">
                </div>
            </div>
            
            <!-- Ubicación -->
            <h5 class="mb-3">Ubicación</h5>
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <label for="pais" class="form-label">País</label>
                    <input type="text" class="form-control" id="pais" name="pais" value="México">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="estado" class="form-label">Estado/Provincia</label>
                    <input type="text" class="form-control" id="estado" name="estado">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad">
                </div>
                <div class="col-md-12 mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="codigo_postal" class="form-label">Código Postal</label>
                    <input type="text" class="form-control" id="codigo_postal" name="codigo_postal">
                </div>
            </div>
            
            <!-- Configuración -->
            <h5 class="mb-3">Configuración</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="tipo_visitante" class="form-label">Tipo de Visitante</label>
                    <select class="form-select" id="tipo_visitante" name="tipo_visitante">
                        <option value="general">General</option>
                        <option value="vip">VIP</option>
                        <option value="prensa">Prensa</option>
                        <option value="expositor">Expositor</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="evento_id" class="form-label">Evento (Opcional)</label>
                    <select class="form-select" id="evento_id" name="evento_id">
                        <option value="">Sin evento específico</option>
                        <?php foreach ($eventos as $evento): ?>
                            <option value="<?= $evento['id'] ?>">
                                <?= htmlspecialchars($evento['nombre']) ?> - <?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="intereses" class="form-label">Intereses</label>
                    <textarea class="form-control" id="intereses" name="intereses" rows="2" placeholder="Áreas de interés del visitante"></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="notas" class="form-label">Notas</label>
                    <textarea class="form-control" id="notas" name="notas" rows="2" placeholder="Notas adicionales sobre el visitante"></textarea>
                </div>
            </div>
            
            <!-- Botones -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Guardar Visitante
                </button>
                <a href="/visitantes" class="btn btn-secondary">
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
    $('#visitanteForm').on('submit', function(e) {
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
                        window.location.href = '/visitantes';
                    }, 1500);
                } else {
                    showAlert('error', response.message);
                    submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Guardar Visitante');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showAlert('error', response ? response.message : 'Error al procesar la solicitud');
                submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Guardar Visitante');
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
