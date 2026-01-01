<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Solicitud de Compra'; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            background: #fff;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .logo-section {
            flex: 1;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        
        .logo .orange {
            color: #FF6600;
        }
        
        .header-info {
            text-align: right;
            font-size: 11px;
        }
        
        .header-info div {
            margin-bottom: 5px;
        }
        
        .header-info strong {
            display: inline-block;
            min-width: 150px;
            text-align: left;
        }
        
        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
            padding: 10px;
            border-bottom: 2px solid #333;
        }
        
        .client-info {
            margin: 20px 0;
            padding: 15px;
            background-color: #E0F7FA;
            border-radius: 5px;
        }
        
        .client-info div {
            margin-bottom: 8px;
        }
        
        .client-info strong {
            display: inline-block;
            min-width: 300px;
            color: #000;
        }
        
        .supplier-info {
            margin: 20px 0;
            padding: 15px;
            background-color: #FFF59D;
            border-radius: 5px;
        }
        
        .supplier-info h3 {
            margin-bottom: 10px;
            font-size: 13px;
        }
        
        .supplier-info div {
            margin-bottom: 5px;
            font-size: 11px;
        }
        
        .supplier-info strong {
            display: inline-block;
            min-width: 120px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .items-table thead {
            background-color: #E0F7FA;
        }
        
        .items-table thead th {
            padding: 10px 5px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        
        .items-table thead th.yellow-header {
            background-color: #FFF59D;
        }
        
        .items-table tbody td {
            padding: 8px 5px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        
        .items-table tbody td:first-child {
            text-align: center;
        }
        
        .items-table tbody td:nth-child(4),
        .items-table tbody td:nth-child(5) {
            text-align: center;
        }
        
        .items-table tbody td:nth-child(6),
        .items-table tbody td:nth-child(7) {
            text-align: right;
        }
        
        .items-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .totals {
            margin-top: 20px;
            text-align: right;
        }
        
        .totals div {
            margin-bottom: 5px;
            font-size: 12px;
        }
        
        .totals .iva-row,
        .totals .tax-row {
            color: #C2185B;
            font-weight: bold;
        }
        
        .totals .total-row {
            font-size: 16px;
            font-weight: bold;
            color: #C2185B;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #C2185B;
        }
        
        .delivery-date {
            margin-top: 30px;
            padding: 15px;
            background-color: #FFF59D;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .delivery-date strong {
            display: inline-block;
            min-width: 200px;
            color: #000;
            font-weight: bold;
        }
        
        .delivery-date .date-value {
            color: #C2185B;
            font-weight: bold;
            font-size: 14px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body>
    <div class="container" id="pdf-content">
        <div class="header">
            <div class="logo-section">
                <img src="<?php echo base_url('assets/images/logos/logorepase.png'); ?>" alt="Logo de la Empresa" style="max-height: 72px;">
            </div>
            <div class="header-info">
                <div><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($order->quotation_date)); ?></div>
                <div><strong>Pais de Compra:</strong> <?php echo $supplier && $supplier->country ? strtoupper($supplier->country) : ''; ?></div>
                <div><strong>Forma de pago del cliente:</strong> <?php echo strtoupper($order->payment_terms ?: ''); ?></div>
            </div>
        </div>
        
        <div class="title">
            SOLICITUD DE ORDEN DE COMPRA
        </div>
        
        <div class="client-info">
            <div><strong>El cliente depositó o depositará en REFACCIONES PARTES Y SERVICIOS PARA GRUAS</strong></div>
            <div style="margin-top: 10px;"></div>
            <div><strong>Cliente, empresa y contacto email:</strong> <?php echo ($order->client_company ? $order->client_company . ' / ' : '') . $order->client_name; ?></div>
            <div><strong>Total de tu oferta al cliente:</strong> $ <?php echo number_format($order->total, 2); ?> <?php echo $order->currency ?: 'MXN'; ?></div>
            <div><strong>Informacion en donde seran colocadas estas piezas / Marca Modelo y Serie:</strong> <?php echo $order->brand ?: ''; ?></div>
            <div><strong>Asesor de compra:</strong> <?php echo strtoupper($asesor_name); ?></div>
        </div>
        
        <div class="supplier-info">
            <h3>Proveedor (Compañía, E-mail y Telefono)</h3>
            <?php if ($supplier): ?>
                <div><strong>Company/Contact:</strong> <?php 
                    $supplier_info = [];
                    if ($supplier->company_name) $supplier_info[] = $supplier->company_name;
                    if ($supplier->contact_name) $supplier_info[] = $supplier->contact_name;
                    echo implode(' ', $supplier_info);
                ?></div>
                <?php if ($supplier->email_1): ?>
                    <div><strong>Email:</strong> <?php echo $supplier->email_1; ?></div>
                <?php endif; ?>
                <?php 
                $address_parts = [];
                if ($supplier->address) $address_parts[] = $supplier->address;
                if ($supplier->city) $address_parts[] = $supplier->city;
                if ($supplier->state) $address_parts[] = $supplier->state;
                if ($supplier->zip_code) $address_parts[] = $supplier->zip_code;
                if (!empty($address_parts)): ?>
                    <div><strong>Address:</strong> <?php echo implode(', ', $address_parts); ?></div>
                <?php endif; ?>
                <?php if ($supplier->toll_free): ?>
                    <div><strong>Toll-Free:</strong> <?php echo $supplier->toll_free; ?></div>
                <?php endif; ?>
                <?php if ($supplier->phone): ?>
                    <div><strong>Phone:</strong> <?php echo $supplier->phone; ?></div>
                <?php endif; ?>
                <?php if ($supplier->fax): ?>
                    <div><strong>Fax:</strong> <?php echo $supplier->fax; ?></div>
                <?php endif; ?>
            <?php else: ?>
                <div><strong>Company/Contact:</strong> No asignado</div>
            <?php endif; ?>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Descripción</th>
                    <th>No. Parte</th>
                    <th>T.E.</th>
                    <th>Qty</th>
                    <th class="yellow-header">Precio unitario del proveeedor</th>
                    <th>Precio total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): 
                    $supplier_cost = isset($cost_map[$item->id]) ? $cost_map[$item->id] : 0;
                    $unit_price_supplier = $supplier_cost > 0 && $item->quantity > 0 ? $supplier_cost / $item->quantity : 0;
                ?>
                    <tr>
                        <td><?php echo $item->item_number; ?></td>
                        <td><?php echo htmlspecialchars($item->description); ?></td>
                        <td><?php echo htmlspecialchars($item->part_number ?: ''); ?></td>
                        <td><?php echo htmlspecialchars($item->delivery_time ?: 'STOCK'); ?></td>
                        <td><?php echo $item->quantity; ?></td>
                        <td>$ <?php echo number_format($unit_price_supplier, 2); ?></td>
                        <td>$ <?php echo number_format($supplier_cost, 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="totals">
            <div>$ <?php echo number_format($subtotal_supplier, 2); ?></div>
            <div class="iva-row">IVA (si es internacional favor de poner un 0): <?php echo $iva_rate; ?>.00%</div>
            <div class="tax-row">Impuestos: $ <?php echo number_format($iva_amount, 2); ?></div>
            <div class="total-row">$ <?php echo number_format($total_supplier, 2); ?> <?php echo $order->order_currency ?: 'MXN'; ?></div>
        </div>
        
        <div class="delivery-date">
            <strong>Fecha de entrega:</strong>
            <span class="date-value">
                <?php 
                $delivery_date = '';
                if (isset($order->order_delivery_date) && $order->order_delivery_date) {
                    $delivery_date = strtoupper(date('d/m/Y', strtotime($order->order_delivery_date)));
                } else {
                    // Fallback: usar delivery_time del primer item si no hay fecha de entrega guardada
                    if (!empty($items)) {
                        $first_item = $items[0];
                        if (isset($first_item->delivery_time) && $first_item->delivery_time) {
                            $delivery_date = strtoupper($first_item->delivery_time);
                        }
                    }
                }
                echo $delivery_date ?: '';
                ?>
            </span>
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px; padding: 20px;">
        <button onclick="generarPDF()" style="padding: 15px 30px; font-size: 16px; background-color: #C2185B; color: white; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px;">
            <i class="fas fa-file-pdf" style="margin-right: 10px;"></i>Descargar PDF
        </button>
        <a href="<?php echo base_url('orders/excel/' . $order->id); ?>" style="padding: 15px 30px; font-size: 16px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block;">
            <i class="fas fa-file-excel" style="margin-right: 10px;"></i>Descargar Excel
        </a>
    </div>
    
    <script>
        async function generarPDF() {
            try {
                const button = event.target;
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando PDF...';
                button.disabled = true;
                
                const content = document.getElementById('pdf-content');
                
                const canvas = await html2canvas(content, {
                    scale: 1.5,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: '#ffffff',
                    width: content.offsetWidth,
                    height: content.offsetHeight,
                    scrollX: 0,
                    scrollY: 0,
                    logging: false
                });
                
                const imgData = canvas.toDataURL('image/jpeg', 0.9);
                
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF({
                    orientation: 'portrait',
                    unit: 'mm',
                    format: 'a4',
                    compress: true
                });
                
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = pdf.internal.pageSize.getHeight();
                
                const imgWidth = canvas.width;
                const imgHeight = canvas.height;
                
                const ratio = Math.min(pdfWidth / imgWidth, pdfHeight / imgHeight);
                const imgWidthFinal = imgWidth * ratio;
                const imgHeightFinal = imgHeight * ratio;
                
                const x = (pdfWidth - imgWidthFinal) / 2;
                const y = 0;
                
                pdf.addImage(imgData, 'JPEG', x, y, imgWidthFinal, imgHeightFinal);
                
                pdf.save('solicitud_<?php echo $order->order_number; ?>_<?php echo date('Y-m-d'); ?>.pdf');
                
                button.innerHTML = originalText;
                button.disabled = false;
            } catch (error) {
                console.error('Error al generar PDF:', error);
                alert('Error al generar el PDF. Por favor, inténtelo de nuevo.');
                button.innerHTML = originalText;
                button.disabled = false;
            }
        }
    </script>
</body>
</html>

