<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Configuración SMS</li>
        </ol>
    </nav>
    <h1>Configuración SMS</h1>
    <p class="text-muted">Configura el servicio de envío de SMS</p>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Configuración Actual</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">API Key</label>
                    <input type="text" class="form-control" value="<?= defined('SMS_API_KEY') ? SMS_API_KEY : 'No configurado' ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">API Secret</label>
                    <input type="password" class="form-control" value="<?= defined('SMS_API_SECRET') ? '••••••••' : 'No configurado' ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Número de Origen</label>
                    <input type="text" class="form-control" value="<?= defined('SMS_FROM') ? SMS_FROM : 'No configurado' ?>" readonly>
                </div>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Para configurar SMS, edita el archivo <code>config/config.php</code>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Prueba de SMS</h5>
            </div>
            <div class="card-body">
                <form id="smsTestForm">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="+52 55 1234 5678" required>
                        <small class="text-muted">Formato internacional: +52 55 1234 5678</small>
                    </div>
                    <div class="mb-3">
                        <label for="mensaje" class="form-label">Mensaje</label>
                        <textarea class="form-control" id="mensaje" name="mensaje" rows="3" required maxlength="160">Este es un mensaje de prueba del sistema.</textarea>
                        <small class="text-muted">Máximo 160 caracteres</small>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-2"></i>Enviar SMS de Prueba
                    </button>
                </form>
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
$(document).ready(function() {
    $('#smsTestForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="bi bi-spinner spinner-border spinner-border-sm me-2"></i>Enviando...');
        
        $.ajax({
            url: '/sms/prueba',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                } else {
                    showAlert('error', response.message);
                }
                submitBtn.prop('disabled', false).html('<i class="bi bi-send me-2"></i>Enviar SMS de Prueba');
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showAlert('error', response ? response.message : 'Error al enviar SMS');
                submitBtn.prop('disabled', false).html('<i class="bi bi-send me-2"></i>Enviar SMS de Prueba');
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
