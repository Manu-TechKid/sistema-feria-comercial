<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badges - Impresión en Lote</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }
        
        .badges-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .badge {
            width: 350px;
            height: 550px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 20px;
            color: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            page-break-inside: avoid;
        }
        
        .badge-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.3);
            padding-bottom: 15px;
        }
        
        .badge-header h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .badge-header p {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .badge-photo {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }
        
        .badge-info {
            text-align: center;
        }
        
        .badge-info h3 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        .badge-info p {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        
        .badge-company {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 14px;
        }
        
        .badge-code {
            background: white;
            color: #333;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            margin-top: 20px;
        }
        
        .badge-code code {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        
        .badge-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            opacity: 0.8;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .badge {
                box-shadow: none;
            }
            
            .badges-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="badges-container">
        <?php foreach ($badges as $item): ?>
            <?php 
                $badge = $item['badge'];
                $visitante = $item['visitante'];
                $evento = $item['evento'];
            ?>
            <div class="badge">
                <div class="badge-header">
                    <h2><?= htmlspecialchars($evento['nombre']) ?></h2>
                    <p><?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?></p>
                </div>
                
                <div class="badge-photo">
                    <i class="bi bi-person"></i>
                </div>
                
                <div class="badge-info">
                    <h3><?= htmlspecialchars($visitante['nombre'] . ' ' . $visitante['apellido']) ?></h3>
                    <p><?= htmlspecialchars($visitante['cargo'] ?? 'Visitante') ?></p>
                </div>
                
                <?php if ($visitante['empresa']): ?>
                <div class="badge-company">
                    <?= htmlspecialchars($visitante['empresa']) ?>
                </div>
                <?php endif; ?>
                
                <div class="badge-code">
                    <code><?= htmlspecialchars($badge['codigo_acceso']) ?></code>
                </div>
                
                <div class="badge-footer">
                    <p><?= htmlspecialchars($visitante['email']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
