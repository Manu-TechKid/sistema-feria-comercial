<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/expositores">Expositores</a></li>
            <li class="breadcrumb-item active">Crear Expositor</li>
        </ol>
    </nav>
    <h1>Crear Nuevo Expositor</h1>
    <p class="text-muted">Completa el formulario para registrar un nuevo expositor</p>
</div>

<div class="card">
    <div class="card-body">
        <form id="expositorForm" action="/expositores/guardar" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="<?= $csrf_token ?>">
            
            <!-- Información Básica -->
            <h5 class="mb-3">Información Básica</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre del Expositor <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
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
                <div class="col-md-12 mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4"></textarea>
                </div>
            </div>
            
            <!-- Contacto -->
            <h5 class="mb-3">Información de Contacto</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="email_contacto" class="form-label">Email de Contacto <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email_contacto" name="email_contacto" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telefono_contacto" class="form-label">Teléfono</label>
                    <input type="tel" class="form-control" id="telefono_contacto" name="telefono_contacto">
                </div>
                <div class="col-md-12 mb-3">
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
            </div>
            
            <!-- Configuración -->
            <h5 class="mb-3">Configuración</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="tamano_empresa" class="form-label">Tamaño de Empresa</label>
                    <select class="form-select" id="tamano_empresa" name="tamano_empresa">
                        <option value="">Seleccionar tamaño</option>
                        <option value="micro">Micro (1-10)</option>
                        <option value="pequena">Pequeña (11-50)</option>
                        <option value="mediana">Mediana (51-250)</option>
                        <option value="grande">Grande (251+)</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select" id="estado" name="estado">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="logo" class="form-label">Logo</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    <small class="text-muted">Formatos: JPG, PNG, GIF. Máximo 5MB</small>
                </div>
            </div>
            
            <!-- Botones -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Guardar Expositor
                </button>
                <a href="/expositores" class="btn btn-secondary">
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
    $('#expositorForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="bi bi-spinner spinner-border spinner-border-sm me-2"></i>Guardando...');
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    setTimeout(() => {
                        window.location.href = '/expositores';
                    }, 1500);
                } else {
                    showAlert('error', response.message);
                    submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Guardar Expositor');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showAlert('error', response ? response.message : 'Error al procesar la solicitud');
                submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Guardar Expositor');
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
