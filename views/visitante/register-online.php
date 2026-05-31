<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }
        
        .register-card {
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            border: none;
        }
        
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 30px;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card register-card">
                    <div class="register-header">
                        <h2 class="mb-2">Registro de Visitante</h2>
                        <?php if ($evento): ?>
                            <p class="mb-0">Evento: <?= htmlspecialchars($evento['nombre']) ?></p>
                            <p class="mb-0 small"><?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?> - <?= date('d/m/Y', strtotime($evento['fecha_fin'])) ?></p>
                        <?php else: ?>
                            <p class="mb-0">Completa el formulario para registrarte</p>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-4">
                        <form id="registroForm" action="/visitantes/procesar-online" method="POST">
                            <input type="hidden" name="_token" value="<?= $csrf_token ?>">
                            <?php if ($evento): ?>
                                <input type="hidden" name="evento_id" value="<?= $evento['id'] ?>">
                            <?php endif; ?>
                            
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
                            </div>
                            
                            <!-- Botones -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-2"></i>Completar Registro
                                </button>
                                <a href="/" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-2"></i>Cancelar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
    $(document).ready(function() {
        $('#registroForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            const submitBtn = $(this).find('button[type="submit"]');
            
            submitBtn.prop('disabled', true).html('<i class="bi bi-spinner spinner-border spinner-border-sm me-2"></i>Procesando...');
            
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message);
                        setTimeout(() => {
                            window.location.href = '/';
                        }, 3000);
                    } else {
                        showAlert('error', response.message);
                        submitBtn.prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i>Completar Registro');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    showAlert('error', response ? response.message : 'Error al procesar la solicitud');
                    submitBtn.prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i>Completar Registro');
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
            $('.card-body').prepend(alertHtml);
        }
    });
    </script>
</body>
</html>
