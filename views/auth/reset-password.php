<div class="login-container">
    <div class="card login-card">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">Restablecer Contraseña</h2>
                <p class="text-muted">Ingresa tu nueva contraseña</p>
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
            
            <form id="resetPasswordForm" action="/auth/process-reset-password" method="POST">
                <input type="hidden" name="_token" value="<?= $csrf_token ?>">
                <input type="hidden" name="token" value="<?= $token ?>">
                
                <div class="mb-3">
                    <label for="password" class="form-label">Nueva Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required 
                               placeholder="••••••••" minlength="8" autocomplete="new-password">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="form-text">
                        Mínimo 8 caracteres, una mayúscula, una minúscula y un número
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required 
                               placeholder="••••••••" autocomplete="new-password">
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar" id="passwordStrength" role="progressbar" style="width: 0%"></div>
                    </div>
                    <small class="text-muted" id="strengthText">Fortaleza de la contraseña</small>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Restablecer Contraseña
                    </button>
                </div>
                
                <div class="text-center mt-3">
                    <a href="/login" class="text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>Volver al Login
                    </a>
                </div>
            </form>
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
    
    // Password strength checker
    $('#password').on('input', function() {
        const password = $(this).val();
        let strength = 0;
        
        if (password.length >= 8) strength += 25;
        if (password.match(/[a-z]/)) strength += 25;
        if (password.match(/[A-Z]/)) strength += 25;
        if (password.match(/[0-9]/)) strength += 25;
        
        const progressBar = $('#passwordStrength');
        const strengthText = $('#strengthText');
        
        progressBar.css('width', strength + '%');
        
        if (strength <= 25) {
            progressBar.removeClass('bg-warning bg-success').addClass('bg-danger');
            strengthText.text('Débil');
        } else if (strength <= 50) {
            progressBar.removeClass('bg-danger bg-success').addClass('bg-warning');
            strengthText.text('Media');
        } else if (strength <= 75) {
            progressBar.removeClass('bg-danger bg-warning').addClass('bg-info');
            strengthText.text('Buena');
        } else {
            progressBar.removeClass('bg-danger bg-warning bg-info').addClass('bg-success');
            strengthText.text('Fuerte');
        }
    });
    
    // Handle form submission
    $('#resetPasswordForm').on('submit', function(e) {
        e.preventDefault();
        
        const password = $('#password').val();
        const confirmPassword = $('#confirm_password').val();
        
        if (password !== confirmPassword) {
            showAlert('error', 'Las contraseñas no coinciden');
            return;
        }
        
        const formData = $(this).serialize();
        const submitBtn = $(this).find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="bi bi-spinner spinner-border spinner-border-sm me-2"></i>Procesando...');
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                showAlert('success', response.message);
                setTimeout(function() {
                    window.location.href = '/login';
                }, 2000);
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                showAlert('error', response ? response.message : 'Error al procesar la solicitud');
                submitBtn.prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i>Restablecer Contraseña');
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
