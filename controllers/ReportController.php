<?php
/**
 * Controlador Report
 * Gestión de reportes y exportaciones
 */

class ReportController extends Controller {
    
    /**
     * Muestra lista de reportes disponibles
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('reportes.ver');
        
        $this->view('report/index', [
            'title' => 'Reportes - ' . SITE_NAME,
            'user' => $this->getCurrentUser()
        ]);
    }
    
    /**
     * Genera reporte de visitantes
     */
    public function visitors() {
        $this->requireAuth();
        $this->requirePermission('reportes.ver');
        
        $eventoId = $this->get('evento', '');
        $format = $this->get('format', 'html');
        
        $visitanteModel = $this->model('Visitante');
        
        if ($eventoId) {
            $sql = "SELECT v.*, r.fecha_registro, r.estado as estado_registro 
                    FROM visitantes v 
                    INNER JOIN registros r ON v.id = r.visitante_id 
                    WHERE r.evento_id = :evento_id 
                    ORDER BY r.fecha_registro DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['evento_id' => $eventoId]);
            $data = $stmt->fetchAll();
            
            $eventoModel = $this->model('Evento');
            $evento = $eventoModel->find($eventoId);
        } else {
            $data = $visitanteModel->all();
            $evento = null;
        }
        
        switch ($format) {
            case 'pdf':
                $this->exportPDF($data, 'visitantes', $evento);
                break;
            case 'excel':
                $this->exportExcel($data, 'visitantes', $evento);
                break;
            case 'csv':
                $this->exportCSV($data, 'visitantes', $evento);
                break;
            default:
                $this->view('report/visitors', [
                    'title' => 'Reporte de Visitantes - ' . SITE_NAME,
                    'user' => $this->getCurrentUser(),
                    'data' => $data,
                    'evento' => $evento
                ]);
        }
    }
    
    /**
     * Genera reporte de asistencia
     */
    public function attendance() {
        $this->requireAuth();
        $this->requirePermission('reportes.ver');
        
        $eventoId = $this->get('evento', '');
        $format = $this->get('format', 'html');
        
        $asistenciaModel = $this->model('Asistencia');
        
        if ($eventoId) {
            $result = $asistenciaModel->getByEvent($eventoId);
            $data = $result['data'];
            
            $eventoModel = $this->model('Evento');
            $evento = $eventoModel->find($eventoId);
        } else {
            $sql = "SELECT a.*, v.nombre, v.apellido, v.email, v.empresa, e.nombre as evento_nombre 
                    FROM asistencia a 
                    INNER JOIN visitantes v ON a.visitante_id = v.id 
                    INNER JOIN eventos e ON a.evento_id = e.id 
                    ORDER BY a.fecha_hora_entrada DESC";
            $stmt = $this->db->query($sql);
            $data = $stmt->fetchAll();
            $evento = null;
        }
        
        switch ($format) {
            case 'pdf':
                $this->exportPDF($data, 'asistencia', $evento);
                break;
            case 'excel':
                $this->exportExcel($data, 'asistencia', $evento);
                break;
            case 'csv':
                $this->exportCSV($data, 'asistencia', $evento);
                break;
            default:
                $this->view('report/attendance', [
                    'title' => 'Reporte de Asistencia - ' . SITE_NAME,
                    'user' => $this->getCurrentUser(),
                    'data' => $data,
                    'evento' => $evento
                ]);
        }
    }
    
    /**
     * Genera reporte de leads
     */
    public function leads() {
        $this->requireAuth();
        $this->requirePermission('reportes.ver');
        
        $eventoId = $this->get('evento', '');
        $format = $this->get('format', 'html');
        
        $leadModel = $this->model('Lead');
        
        if ($eventoId) {
            $result = $leadModel->getByEvent($eventoId);
            $data = $result['data'];
            
            $eventoModel = $this->model('Evento');
            $evento = $eventoModel->find($eventoId);
        } else {
            $sql = "SELECT l.*, v.nombre, v.apellido, v.email, v.empresa, ex.nombre as expositor_nombre, e.nombre as evento_nombre 
                    FROM leads l 
                    INNER JOIN visitantes v ON l.visitante_id = v.id 
                    LEFT JOIN expositores ex ON l.expositor_id = ex.id 
                    INNER JOIN eventos e ON l.evento_id = e.id 
                    ORDER BY l.fecha_captura DESC";
            $stmt = $this->db->query($sql);
            $data = $stmt->fetchAll();
            $evento = null;
        }
        
        switch ($format) {
            case 'pdf':
                $this->exportPDF($data, 'leads', $evento);
                break;
            case 'excel':
                $this->exportExcel($data, 'leads', $evento);
                break;
            case 'csv':
                $this->exportCSV($data, 'leads', $evento);
                break;
            default:
                $this->view('report/leads', [
                    'title' => 'Reporte de Leads - ' . SITE_NAME,
                    'user' => $this->getCurrentUser(),
                    'data' => $data,
                    'evento' => $evento
                ]);
        }
    }
    
    /**
     * Exporta a PDF
     */
    private function exportPDF($data, $type, $evento) {
        // Para producción, usar una librería como TCPDF o DomPDF
        // Por ahora, exportaremos como HTML para impresión
        header('Content-Type: text/html; charset=utf-8');
        
        $filename = $type . '_reporte_' . date('Y-m-d') . '.html';
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        echo '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte ' . ucfirst($type) . '</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { color: #333; }
    </style>
</head>
<body>
    <h1>Reporte de ' . ucfirst($type) . '</h1>';
        
        if ($evento) {
            echo '<p><strong>Evento:</strong> ' . htmlspecialchars($evento['nombre']) . '</p>';
        }
        
        echo '<p><strong>Fecha:</strong> ' . date('d/m/Y H:i') . '</p>';
        
        if (!empty($data)) {
            echo '<table>';
            echo '<tr>';
            foreach (array_keys($data[0]) as $key) {
                echo '<th>' . htmlspecialchars(ucfirst(str_replace('_', ' ', $key))) . '</th>';
            }
            echo '</tr>';
            
            foreach ($data as $row) {
                echo '<tr>';
                foreach ($row as $value) {
                    echo '<td>' . htmlspecialchars($value ?? '') . '</td>';
                }
                echo '</tr>';
            }
            
            echo '</table>';
            echo '<p><strong>Total:</strong> ' . count($data) . ' registros</p>';
        } else {
            echo '<p>No hay datos disponibles</p>';
        }
        
        echo '</body></html>';
        exit;
    }
    
    /**
     * Exporta a Excel (CSV con extensión .xls)
     */
    private function exportExcel($data, $type, $evento) {
        $filename = $type . '_reporte_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        
        if (!empty($data)) {
            // Encabezados
            fputcsv($output, array_keys($data[0]));
            
            // Datos
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Exporta a CSV
     */
    private function exportCSV($data, $type, $evento) {
        $filename = $type . '_reporte_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        
        if (!empty($data)) {
            // Encabezados
            fputcsv($output, array_keys($data[0]));
            
            // Datos
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Obtiene usuario actual
     */
    private function getCurrentUser() {
        return [
            'id' => $this->session->getUserId(),
            'nombre' => $this->session->get('user_nombre'),
            'apellido' => $this->session->get('user_apellido'),
            'email' => $this->session->get('user_email'),
            'rol' => $this->session->get('user_rol'),
            'foto' => $this->session->get('user_foto')
        ];
    }
}
