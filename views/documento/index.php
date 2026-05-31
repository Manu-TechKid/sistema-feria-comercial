<?php $content = ob_get_clean(); ob_start(); ?>

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Inicio</a></li>
            <li class="breadcrumb-item active">Documentos</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Gestión de Documentos</h1>
            <p class="text-muted">Administra los documentos del sistema</p>
        </div>
        <?php if (hasPermission('documentos.subir')): ?>
            <button onclick="showUploadModal()" class="btn btn-primary">
                <i class="bi bi-upload me-2"></i>Subir Documento
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-4">
                <select class="form-select" name="categoria">
                    <option value="">Todas las categorías</option>
                    <option value="contratos" <?= $categoria === 'contratos' ? 'selected' : '' ?>>Contratos</option>
                    <option value="facturas" <?= $categoria === 'facturas' ? 'selected' : '' ?>>Facturas</option>
                    <option value="reportes" <?= $categoria === 'reportes' ? 'selected' : '' ?>>Reportes</option>
                    <option value="certificados" <?= $categoria === 'certificados' ? 'selected' : '' ?>>Certificados</option>
                    <option value="otros" <?= $categoria === 'otros' ? 'selected' : '' ?>>Otros</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-2"></i>Filtrar
                </button>
                <a href="/documentos" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Documents Table -->
<div class="card">
    <div class="card-body p-0">
        <?php if (empty($documentos)): ?>
            <div class="text-center p-5">
                <i class="bi bi-file-earmark text-muted fs-1"></i>
                <p class="text-muted mt-3">No hay documentos</p>
                <?php if (hasPermission('documentos.subir')): ?>
                    <button onclick="showUploadModal()" class="btn btn-primary">Subir Primer Documento</button>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Tipo</th>
                            <th>Tamaño</th>
                            <th>Fecha Subida</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documentos as $doc): ?>
                            <tr>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($doc['nombre']) ?></strong>
                                        <?php if ($doc['descripcion']): ?>
                                            <small class="text-muted d-block"><?= htmlspecialchars($doc['descripcion']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= ucfirst($doc['categoria']) ?></span>
                                </td>
                                <td>
                                    <i class="bi bi-file-earmark me-1"></i>
                                    <?= strtoupper($doc['tipo']) ?>
                                </td>
                                <td><?= formatFileSize($doc['tamano']) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($doc['fecha_subida'])) ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (hasPermission('documentos.descargar')): ?>
                                            <a href="/documentos/descargar/<?= $doc['id'] ?>" class="btn btn-sm btn-primary" title="Descargar">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (hasPermission('documentos.eliminar')): ?>
                                            <button onclick="deleteDocument(<?= $doc['id'] ?>, '<?= htmlspecialchars($doc['nombre']) ?>')" class="btn btn-sm btn-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Subir Documento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="uploadForm">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select class="form-select" id="categoria" name="categoria" required>
                            <option value="">Seleccionar categoría</option>
                            <option value="contratos">Contratos</option>
                            <option value="facturas">Facturas</option>
                            <option value="reportes">Reportes</option>
                            <option value="certificados">Certificados</option>
                            <option value="otros">Otros</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="archivo" class="form-label">Archivo <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="archivo" name="archivo" required>
                        <small class="text-muted">Formatos: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, GIF. Máximo 10MB</small>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="entidad_tipo" class="form-label">Entidad (Opcional)</label>
                        <select class="form-select" id="entidad_tipo" name="entidad_tipo">
                            <option value="">Sin entidad</option>
                            <option value="evento">Evento</option>
                            <option value="visitante">Visitante</option>
                            <option value="expositor">Expositor</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="entidad_id" class="form-label">ID de Entidad</label>
                        <input type="number" class="form-control" id="entidad_id" name="entidad_id">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" onclick="uploadDocument()" class="btn btn-primary">Subir</button>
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
function showUploadModal() {
    new bootstrap.Modal(document.getElementById('uploadModal')).show();
}

function uploadDocument() {
    const formData = new FormData(document.getElementById('uploadForm'));
    
    $.ajax({
        url: '/documentos/subir',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert('success', response.message);
                bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
                setTimeout(() => location.reload(), 1500);
            } else {
                showAlert('error', response.message);
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            showAlert('error', response ? response.message : 'Error al subir documento');
        }
    });
}

function deleteDocument(id, nombre) {
    if (confirm(`¿Estás seguro de eliminar el documento "${nombre}"?`)) {
        $.ajax({
            url: '/documentos/eliminar/' + id,
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Error al eliminar documento');
            }
        });
    }
}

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

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}
</script>
