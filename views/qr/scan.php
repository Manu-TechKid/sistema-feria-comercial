<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Escanear Código QR</li>
        </ol>
    </nav>
    <h1>Escanear Código QR</h1>
    <p class="text-muted">Escanea el código QR de un visitante para registrar su check-in</p>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Escanear QR</h5>
            </div>
            <div class="card-body">
                <form id="qrForm">
                    <div class="mb-3">
                        <label for="evento_id" class="form-label">Evento</label>
                        <select class="form-select" id="evento_id" name="evento_id" required>
                            <option value="">Seleccionar evento</option>
                            <?php foreach ($eventos as $evento): ?>
                                <option value="<?= $evento['id'] ?>">
                                    <?= htmlspecialchars($evento['nombre']) ?> - <?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="codigo" class="form-label">Código QR</label>
                        <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Escanear o ingresar código" required autofocus>
                        <small class="text-muted">Escanear con lector de QR o ingresar código manualmente</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-qr-code-scan me-2"></i>Validar Código
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Resultado</h5>
            </div>
            <div class="card-body">
                <div id="qrResult" class="text-center text-muted">
                    <i class="bi bi-qr-code fs-1"></i>
                    <p class="mt-3">Escanea un código QR para ver el resultado</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para mostrar información del visitante -->
<div class="modal fade" id="visitanteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Información del Visitante</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="modalContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
    $('#qrForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="bi bi-spinner spinner-border spinner-border-sm me-2"></i>Validando...');
        
        $.ajax({
            url: '/qr/validar',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showResult(response.data);
                    $('#codigo').val('').focus();
                } else {
                    showError(response.message);
                }
                submitBtn.prop('disabled', false).html('<i class="bi bi-qr-code-scan me-2"></i>Validar Código');
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showError(response ? response.message : 'Error al validar código');
                submitBtn.prop('disabled', false).html('<i class="bi bi-qr-code-scan me-2"></i>Validar Código');
            }
        });
    });
    
    function showResult(data) {
        const yaRegistrado = data.ya_registrado;
        const alertClass = yaRegistrado ? 'alert-warning' : 'alert-success';
        const icon = yaRegistrado ? 'bi-info-circle' : 'bi-check-circle';
        const title = yaRegistrado ? 'Visitante Ya Registrado' : 'Check-in Exitoso';
        
        let html = `
            <div class="alert ${alertClass}">
                <i class="bi ${icon} me-2"></i>
                <strong>${title}</strong>
            </div>
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold">${data.visitante.nombre} ${data.visitante.apellido}</h6>
                    <p class="text-muted mb-1">${data.visitante.email}</p>
                    <p class="mb-1"><strong>Evento:</strong> ${data.evento}</p>
                    <p class="mb-0"><strong>Check-in:</strong> ${formatDate(data.checkin.fecha)}</p>
                    ${data.checkin.checkout ? `<p class="mb-0"><strong>Check-out:</strong> ${formatDate(data.checkin.checkout)}</p>` : ''}
                </div>
            </div>
        `;
        
        $('#qrResult').html(html);
        playSound(yaRegistrado ? 'warning' : 'success');
    }
    
    function showError(message) {
        $('#qrResult').html(`
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                ${message}
            </div>
        `);
        playSound('error');
    }
    
    function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleString('es-ES');
    }
    
    function playSound(type) {
        // Simple beep sound using Web Audio API
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioCtx.createOscillator();
        const gainNode = audioCtx.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioCtx.destination);
        
        if (type === 'success') {
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
        } else if (type === 'warning') {
            oscillator.frequency.value = 600;
            oscillator.type = 'square';
        } else {
            oscillator.frequency.value = 400;
            oscillator.type = 'sawtooth';
        }
        
        oscillator.start();
        gainNode.gain.exponentialRampToValueAtTime(0.00001, audioCtx.currentTime + 0.5);
        oscillator.stop(audioCtx.currentTime + 0.5);
    }
    
    // Auto-focus on codigo field
    $('#codigo').focus();
});
</script>
