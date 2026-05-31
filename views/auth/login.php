<div class="login-container">
    <div class="card login-card">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary"><?= SITE_NAME ?></h2>
                <p class="text-muted">Sistema de Registro de Visitantes</p>
            </div>
            
            <?php if ($session->hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $session->getFlash('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($session->hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $session->getFlash('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form id="loginForm" action="/auth/authenticate" method="POST">
                <input type="hidden" name="_token" value="<?= $csrf_token ?>">
                
                <div class="mb-3">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" required 
                               placeholder="ejemplo@correo.com" autocomplete="email">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required 
                               placeholder="••••••••" autocomplete="current-password">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="mb-3" id="twoFactorSection" style="display: none;">
                    <label for="two_factor_code" class="form-label">Código de Autenticación</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                        <input type="text" class="form-control" id="two_factor_code" name="two_factor_code" 
                               placeholder="123456" maxlength="6" pattern="[0-9]{6}">
                    </div>
                    <small class="text-muted">Ingresa el código de 6 dígitos de tu aplicación autenticadora</small>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Recordarme</label>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                    </button>
                </div>
                
                <div class="text-center mt-3">
                    <a href="/recuperar-password" class="text-decoration-none">¿Olvidaste tu contraseña?</a>
                </div>
            </form>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p class="mb-0">¿No tienes una cuenta? <a href="/registro" class="text-decoration-none fw-bold">Regístrate</a></p>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Toggle password visibility
    $('#togglePassword').click(function() {
        const passwordField = $('#password');
        const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
        passwordField.attr('type', type);
        $(this).find('i').toggleClass('bi-eye bi-eye-slash');
    });
    
    // Handle login form submission
    $('#loginForm').on('submit', function(e) {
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
                    if (response.require_two_factor) {
                        $('#twoFactorSection').slideDown();
                        submitBtn.prop('disabled', false).html('<i class="bi bi-box-arrow-in-right me-2"></i>Verificar');
                    } else {
                        window.location.href = response.data.redirect;
                    }
                } else {
                    showAlert('error', response.message);
                    submitBtn.prop('disabled', false).html('<i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showAlert('error', response ? response.message : 'Error al procesar la solicitud');
                submitBtn.prop('disabled', false).html('<i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión');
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
        $('.login-card .card-body').prepend(alertHtml);
    }
});
</script>
