<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item"><a href="/eventos">Eventos</a></li>
            <li class="breadcrumb-item active">Editar Evento</li>
        </ol>
    </nav>
    <h1>Editar Evento</h1>
    <p class="text-muted">Actualiza la información del evento</p>
</div>

<div class="card">
    <div class="card-body">
        <form id="eventoForm" action="/eventos/actualizar/<?= $evento['id'] ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="<?= $csrf_token ?>">
            
            <!-- Información Básica -->
            <h5 class="mb-3">Información Básica</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre del Evento <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($evento['nombre']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select class="form-select" id="categoria" name="categoria">
                        <option value="">Seleccionar categoría</option>
                        <option value="feria_comercial" <?= $evento['categoria'] === 'feria_comercial' ? 'selected' : '' ?>>Feria Comercial</option>
                        <option value="conferencia" <?= $evento['categoria'] === 'conferencia' ? 'selected' : '' ?>>Conferencia</option>
                        <option value="exposicion" <?= $evento['categoria'] === 'exposicion' ? 'selected' : '' ?>>Exposición</option>
                        <option value="seminario" <?= $evento['categoria'] === 'seminario' ? 'selected' : '' ?>>Seminario</option>
                        <option value="taller" <?= $evento['categoria'] === 'taller' ? 'selected' : '' ?>>Taller</option>
                        <option value="congreso" <?= $evento['categoria'] === 'congreso' ? 'selected' : '' ?>>Congreso</option>
                        <option value="otro" <?= $evento['categoria'] === 'otro' ? 'selected' : '' ?>>Otro</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4"><?= htmlspecialchars($evento['descripcion'] ?? '') ?></textarea>
                </div>
            </div>
            
            <!-- Fechas y Horarios -->
            <h5 class="mb-3">Fechas y Horarios</h5>
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <label for="fecha_inicio" class="form-label">Fecha Inicio <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?= $evento['fecha_inicio'] ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="fecha_fin" class="form-label">Fecha Fin <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="<?= $evento['fecha_fin'] ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="hora_apertura" class="form-label">Hora Apertura</label>
                    <input type="time" class="form-control" id="hora_apertura" name="hora_apertura" value="<?= $evento['hora_apertura'] ?? '' ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="hora_cierre" class="form-label">Hora Cierre</label>
                    <input type="time" class="form-control" id="hora_cierre" name="hora_cierre" value="<?= $evento['hora_cierre'] ?? '' ?>">
                </div>
            </div>
            
            <!-- Ubicación -->
            <h5 class="mb-3">Ubicación</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="ubicacion" class="form-label">Nombre del Lugar</label>
                    <input type="text" class="form-control" id="ubicacion" name="ubicacion" value="<?= htmlspecialchars($evento['ubicacion'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?= htmlspecialchars($evento['direccion'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?= htmlspecialchars($evento['ciudad'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="estado" class="form-label">Estado/Provincia</label>
                    <input type="text" class="form-control" id="estado" name="estado" value="<?= htmlspecialchars($evento['estado'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="pais" class="form-label">País</label>
                    <input type="text" class="form-control" id="pais" name="pais" value="<?= htmlspecialchars($evento['pais'] ?? 'México') ?>">
                </div>
            </div>
            
            <!-- Configuración -->
            <h5 class="mb-3">Configuración</h5>
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <label for="tipo" class="form-label">Tipo de Evento</label>
                    <select class="form-select" id="tipo" name="tipo">
                        <option value="presencial" <?= $evento['tipo'] === 'presencial' ? 'selected' : '' ?>>Presencial</option>
                        <option value="virtual" <?= $evento['tipo'] === 'virtual' ? 'selected' : '' ?>>Virtual</option>
                        <option value="hibrido" <?= $evento['tipo'] === 'hibrido' ? 'selected' : '' ?>>Híbrido</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="capacidad_maxima" class="form-label">Capacidad Máxima</label>
                    <input type="number" class="form-control" id="capacidad_maxima" name="capacidad_maxima" value="<?= $evento['capacidad_maxima'] ?? '' ?>" min="1">
                    <small class="text-muted">Dejar vacío para sin límite</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="estado_evento" class="form-label">Estado</label>
                    <select class="form-select" id="estado_evento" name="estado">
                        <option value="programado" <?= $evento['estado'] === 'programado' ? 'selected' : '' ?>>Programado</option>
                        <option value="activo" <?= $evento['estado'] === 'activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="finalizado" <?= $evento['estado'] === 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                        <option value="cancelado" <?= $evento['estado'] === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="url_virtual" class="form-label">URL Virtual (para eventos virtuales/híbridos)</label>
                    <input type="url" class="form-control" id="url_virtual" name="url_virtual" value="<?= htmlspecialchars($evento['url_virtual'] ?? '') ?>">
                </div>
            </div>
            
            <!-- Organizador -->
            <h5 class="mb-3">Información del Organizador</h5>
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <label for="organizador" class="form-label">Nombre del Organizador</label>
                    <input type="text" class="form-control" id="organizador" name="organizador" value="<?= htmlspecialchars($evento['organizador'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="contacto_organizador" class="form-label">Email de Contacto</label>
                    <input type="email" class="form-control" id="contacto_organizador" name="contacto_organizador" value="<?= htmlspecialchars($evento['contacto_organizador'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="telefono_organizador" class="form-label">Teléfono</label>
                    <input type="tel" class="form-control" id="telefono_organizador" name="telefono_organizador" value="<?= htmlspecialchars($evento['telefono_organizador'] ?? '') ?>">
                </div>
            </div>
            
            <!-- Imágenes -->
            <h5 class="mb-3">Imágenes</h5>
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="imagen" class="form-label">Imagen del Evento</label>
                    <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                    <?php if ($evento['imagen']): ?>
                        <div class="mt-2">
                            <img src="<?= htmlspecialchars($evento['imagen']) ?>" class="img-thumbnail" style="max-height: 100px;">
                            <small class="text-muted d-block">Imagen actual</small>
                        </div>
                    <?php endif; ?>
                    <small class="text-muted">Formatos: JPG, PNG, GIF. Máximo 5MB</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="logo" class="form-label">Logo del Evento</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    <?php if ($evento['logo']): ?>
                        <div class="mt-2">
                            <img src="<?= htmlspecialchars($evento['logo']) ?>" class="img-thumbnail" style="max-height: 100px;">
                            <small class="text-muted d-block">Logo actual</small>
                        </div>
                    <?php endif; ?>
                    <small class="text-muted">Formatos: JPG, PNG, GIF. Máximo 5MB</small>
                </div>
            </div>
            
            <!-- Información Adicional -->
            <h5 class="mb-3">Información Adicional</h5>
            <div class="row mb-4">
                <div class="col-md-12 mb-3">
                    <label for="requisitos" class="form-label">Requisitos de Registro</label>
                    <textarea class="form-control" id="requisitos" name="requisitos" rows="3" placeholder="Especifica los requisitos para registrarse en este evento"><?= htmlspecialchars($evento['requisitos'] ?? '') ?></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="notas" class="form-label">Notas Internas</label>
                    <textarea class="form-control" id="notas" name="notas" rows="2" placeholder="Notas solo visibles para administradores"><?= htmlspecialchars($evento['notas'] ?? '') ?></textarea>
                </div>
            </div>
            
            <!-- Botones -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Actualizar Evento
                </button>
                <a href="/eventos" class="btn btn-secondary">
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
    $('#eventoForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="bi bi-spinner spinner-border spinner-border-sm me-2"></i>Actualizando...');
        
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
                        window.location.href = '/eventos';
                    }, 1500);
                } else {
                    showAlert('error', response.message);
                    submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Actualizar Evento');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showAlert('error', response ? response.message : 'Error al procesar la solicitud');
                submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Actualizar Evento');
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
