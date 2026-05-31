<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Reportes</li>
        </ol>
    </nav>
    <h1>Centro de Reportes</h1>
    <p class="text-muted">Genera y exporta reportes del sistema</p>
</div>

<!-- Report Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card report-card">
            <div class="card-body text-center">
                <i class="bi bi-people text-primary fs-1 mb-3"></i>
                <h4>Visitantes</h4>
                <p class="text-muted">Reporte de visitantes registrados</p>
                <a href="/reportes/visitantes" class="btn btn-primary mt-3">Generar Reporte</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card report-card">
            <div class="card-body text-center">
                <i class="bi bi-clipboard-check text-success fs-1 mb-3"></i>
                <h4>Asistencia</h4>
                <p class="text-muted">Reporte de check-in/check-out</p>
                <a href="/reportes/asistencia" class="btn btn-success mt-3">Generar Reporte</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card report-card">
            <div class="card-body text-center">
                <i class="bi bi-graph-up text-warning fs-1 mb-3"></i>
                <h4>Leads</h4>
                <p class="text-muted">Reporte de leads capturados</p>
                <a href="/reportes/leads" class="btn btn-warning mt-3">Generar Reporte</a>
            </div>
        </div>
    </div>
</div>

<!-- Event Filter -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Filtrar por Evento</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <select class="form-select" id="eventoFilter">
                    <option value="">Todos los eventos</option>
                    <?php 
                    $eventoModel = $this->model('Evento');
                    $eventos = $eventoModel->all();
                    foreach ($eventos as $evt): ?>
                        <option value="<?= $evt['id'] ?>">
                            <?= htmlspecialchars($evt['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button onclick="applyFilter()" class="btn btn-primary">Aplicar Filtro</button>
            </div>
        </div>
    </div>
</div>

<!-- Export Options -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Opciones de Exportación</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-file-earmark-pdf text-danger fs-3 me-3"></i>
                    <div>
                        <h6 class="mb-1">PDF</h6>
                        <p class="text-muted small mb-0">Formato de documento portátil</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-file-earmark-excel text-success fs-3 me-3"></i>
                    <div>
                        <h6 class="mb-1">Excel</h6>
                        <p class="text-muted small mb-0">Hoja de cálculo</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-file-earmark-csv text-info fs-3 me-3"></i>
                    <div>
                        <h6 class="mb-1">CSV</h6>
                        <p class="text-muted small mb-0">Valores separados por comas</p>
                    </div>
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

<style>
.report-card {
    transition: transform 0.3s ease;
    cursor: pointer;
}

.report-card:hover {
    transform: translateY(-5px);
}
</style>

<script>
function applyFilter() {
    const eventoId = $('#eventoFilter').val();
    const currentUrl = window.location.pathname;
    
    if (eventoId) {
        window.location.href = currentUrl + '?evento=' + eventoId;
    } else {
        window.location.href = currentUrl;
    }
}
</script>
