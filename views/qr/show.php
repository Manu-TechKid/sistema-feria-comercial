<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Código QR</li>
        </ol>
    </nav>
    <h1>Código QR</h1>
    <p class="text-muted">Código QR del visitante</p>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?= htmlspecialchars($qr['nombre'] . ' ' . $qr['apellido']) ?></h5>
                <small class="text-muted"><?= htmlspecialchars($qr['evento_nombre']) ?></small>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <?php if ($qr['ruta_imagen'] && file_exists(SITE_PATH . '/public' . $qr['ruta_imagen'])): ?>
                        <img src="<?= htmlspecialchars($qr['ruta_imagen']) ?>" class="img-fluid" style="max-width: 300px;" alt="Código QR">
                    <?php else: ?>
                        <div class="bg-light p-5 rounded">
                            <i class="bi bi-qr-code text-muted" style="font-size: 8rem;"></i>
                            <p class="text-muted mt-3">Código QR no disponible</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <strong>Código:</strong>
                    <code><?= htmlspecialchars($qr['codigo_unico']) ?></code>
                </div>
                
                <div class="d-flex gap-2 justify-content-center">
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="bi bi-printer me-2"></i>Imprimir
                    </button>
                    <a href="/dashboard" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Volver
                    </a>
                </div>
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
