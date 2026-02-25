<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pase de Salida #<?php echo $pass->pass_number; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .company-info h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }
        .document-info {
            text-align: right;
        }
        .info-section {
            display: flex;
            margin-bottom: 30px;
            gap: 40px;
        }
        .info-box {
            flex: 1;
        }
        .info-title {
            font-weight: bold;
            text-transform: uppercase;
            color: #7f8c8d;
            font-size: 10px;
            margin-bottom: 5px;
            border-bottom: 1px solid #eee;
            padding-bottom: 2px;
        }
        .info-content {
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th {
            background-color: #f8f9fa;
            color: #2c3e50;
            font-weight: bold;
            text-align: left;
            padding: 10px;
            border-bottom: 2px solid #ddd;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 40%;
            border-top: 1px solid #333;
            padding-top: 10px;
            text-align: center;
            font-size: 11px;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            color: white;
            background-color: #6c757d;
        }
        .status-delivered { background-color: #28a745; }
        .status-pending { background-color: #ffc107; color: #000; }
        
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            @page { margin: 1.5cm; }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="company-info">
            <h1>PASE DE SALIDA</h1>
            <div>Comprobante de Entrega de Mercancía</div>
        </div>
        <div class="document-info">
            <h2 style="margin:0; color: #e74c3c;"><?php echo $pass->pass_number; ?></h2>
            <div>Fecha: <?php echo date('d/m/Y', strtotime($pass->created_at)); ?></div>
            <div style="margin-top:5px">
                Estado: 
                <span class="badge <?php echo $pass->status == 'delivered' ? 'status-delivered' : 'status-pending'; ?>">
                    <?php echo strtoupper($pass->status == 'pending' ? 'Pendiente' : ($pass->status == 'delivered' ? 'Entregado' : $pass->status)); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Información del Remitente -->
    <div style="margin-bottom: 20px; background-color: #f8f9fa; padding: 15px; border-left: 4px solid #007bff;">
        <div class="info-title" style="color: #007bff;">REMITENTE</div>
        <div class="info-content">
            <strong>Refacciones Partes y Servicios para Grúas Industriales</strong><br>
            <strong>RFC:</strong> RPS120125LT7<br>
            Calle San Jerónimo 207 interior 4, Colonia Tlaltenango<br>
            Cuernavaca, Morelos, México CP: 62170<br>
            <strong>Tel:</strong> 777 365 3336
        </div>
    </div>

    <div class="info-section">
        <div class="info-box">
            <div class="info-title">DESTINATARIO</div>
            <div class="info-content">
                <strong><?php echo $pass->client_name; ?></strong><br>
                <?php if($pass->client_company): ?>
                    <?php echo $pass->client_company; ?><br>
                <?php endif; ?>
                <?php if(!empty($client_rfc)): ?>
                    <strong>RFC:</strong> <?php echo $client_rfc; ?><br>
                <?php endif; ?>
            </div>
        </div>
        <div class="info-box">
            <div class="info-title">DIRECCIÓN DE ENTREGA</div>
            <div class="info-content">
                <?php echo nl2br($pass->delivery_address ?: 'No especificada'); ?>
                
                <?php if (!empty($pass->shipping_method) || !empty($pass->shipping_type) || !empty($pass->internal_reference)): ?>
                    <div style="margin-top: 10px; border-top: 1px dashed #ccc; padding-top: 5px;">
                        <?php if (!empty($pass->shipping_method)): ?>
                            <div style="margin-bottom: 2px;"><strong>PAQUETERÍA:</strong> <?php echo $pass->shipping_method; ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($pass->shipping_type)): ?>
                            <div style="margin-bottom: 5px;"><strong>FORMA DE ENVÍO:</strong> <?php echo $pass->shipping_type; ?></div>
                        <?php endif; ?>

                        <?php if (!empty($pass->internal_reference)): ?>
                            <div style="margin-bottom: 5px;">
                                <strong >REF. INTERNA:</strong> <?php echo htmlspecialchars($pass->internal_reference); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if($pass->notes): ?>
    <div style="margin-bottom: 20px;">
        <div class="info-title">NOTAS DE ENTREGA</div>
        <div class="info-content" style="background: #f9f9f9; padding: 10px; font-style: italic;">
            <?php echo nl2br($pass->notes); ?>
        </div>
    </div>
    <?php endif; ?>



    <table>
        <thead>
            <tr>
                <th style="width: 65%;">Descripción</th>
                <th style="width: 10%; text-align: center;">Cantidad</th>
                <th style="width: 25%;">Notas</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_pieces = 0;
            foreach($items as $item): 
                $total_pieces += $item->quantity_sent;
            ?>
            <tr>
                <td>
                    <strong><?php echo $item->item_description; ?></strong><br>
                    <small style="color: #666;">NP: <?php echo $item->part_number; ?> | Marca: <?php echo $item->brand; ?></small>
                </td>
                <td style="text-align: center; font-weight: bold; font-size: 14px;">
                    <?php echo $item->quantity_sent; ?>
                </td>
                <td>
                    <small><?php echo $item->notes; ?></small>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background-color: #f8f9fa;">
                <td colspan="1" style="text-align: right; font-weight: bold; padding: 10px; border-top: 2px solid #ddd;">TOTAL PARTIDAS: <?php echo count($items); ?></td>
                <td style="text-align: center; font-weight: bold; padding: 10px; border-top: 2px solid #ddd; font-size: 14px;"><?php echo $total_pieces; ?></td>
                <td style="border-top: 2px solid #ddd;"></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <div class="signature-box">
            ENTREGADO POR<br>
            <br><br>
            __________________________<br>
            <small><?php echo isset($pass->created_by_name) ? $pass->created_by_name : 'Firma de Almacén'; ?></small>
        </div>
        <div class="signature-box">
            RECIBIDO POR<br>
            <br><br>
            __________________________<br>
            <small>Nombre y Firma del Cliente</small>
        </div>
    </div>
    
    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
            Imprimir / Guardar PDF
        </button>
    </div>

    <script>
        // Auto-print al cargar
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
