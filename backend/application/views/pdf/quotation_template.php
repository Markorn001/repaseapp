<?php
// Función para formatear números de teléfono
function format_phone_number($phone) {
    // Si está vacío, usar número por defecto
    if (empty($phone)) {
        return '(777) 30-40-571';
    }
    
    // Elimina todo excepto números
    $digits = preg_replace('/\D/', '', $phone);
    
    // Si tiene exactamente 10 dígitos, formatear
    if (strlen($digits) === 10) {
        $area = substr($digits, 0, 3);
        $first = substr($digits, 3, 2);
        $second = substr($digits, 5, 2);
        $third = substr($digits, 7, 3);
        return "($area) $first-$second-$third";
    }
    
    // Si no es de 10 dígitos, regresa el original o el por defecto
    return !empty($phone) ? $phone : '(777) 30-40-571';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $page_title; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <style>
    body {
      background-color: #1D1D1B;
    }
    .invoice {
      background: #FFFFFF;
      padding: 40px;
      margin: 50px auto;
      max-width: 900px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(29, 29, 27, 0.3);
    }
    .invoice-header {
      border-bottom: 2px solid #FEC422;
      margin-bottom: 20px;
      padding-bottom: 10px;
    }
    .invoice-footer {
      text-align: center;
      font-size: 0.9rem;
      color: #1D1D1B;
      margin-top: 2px;
      border-top: 2px solid #FEC422;
      padding-top: 15px;
    }
    .btn-action {
      margin-right: 10px;
    }
    .text-primary {
      color: #FEC422 !important;
    }
    .text-secondary {
      color: #1D1D1B !important;
    }
    .table-primary {
      background-color: #FEC422 !important;
      color: #1D1D1B !important;
    }
    .table-primary th {
      background-color: #FEC422 !important;
      color: #1D1D1B !important;
      border-color: #1D1D1B !important;
    }
    .table-success {
      background-color: #FEC422 !important;
      color: #1D1D1B !important;
    }
    .table-success th {
      background-color: #FEC422 !important;
      color: #1D1D1B !important;
      border-color: #1D1D1B !important;
    }
    .btn-primary {
      background-color: #FEC422 !important;
      border-color: #FEC422 !important;
      color: #1D1D1B !important;
    }
    .btn-primary:hover {
      background-color: #e6b01e !important;
      border-color: #e6b01e !important;
      color: #1D1D1B !important;
    }
    .btn-success {
      background-color: #1D1D1B !important;
      border-color: #1D1D1B !important;
      color: #FFFFFF !important;
    }
    .btn-success:hover {
      background-color: #2a2a28 !important;
      border-color: #2a2a28 !important;
      color: #FFFFFF !important;
    }
    h2, h4, h5 {
      color: #1D1D1B;
    }
    p, td, th {
      color: #1D1D1B;
    }
    .table {
      color: #1D1D1B;
    }
    .table th {
      color: #1D1D1B;
    }
    .table td {
      color: #1D1D1B;
    }
    .no-print {
      display: block;
    }
    
    /* Estilos para la página de imágenes */
    #pagina-imagenes .card {
      position: relative;
      display: block;
      margin-bottom: 20px;
    }
    
    #pagina-imagenes .col-lg-4,
    #pagina-imagenes .col-md-6 {
      position: relative;
      float: left;
      padding: 10px;
    }
    
    #pagina-imagenes .row {
      display: flex;
      flex-wrap: wrap;
      margin: 0 -10px;
    }
    
    #pagina-imagenes img {
      border: 1px solid #e0e0e0;
      display: block;
      width: 100%;
      height: auto;
    }
    
    /* Limpiar floats */
    #pagina-imagenes .row::after {
      content: "";
      display: table;
      clear: both;
    }
    @media print {
      .no-print {
        display: none !important;
      }
      body {
        background: white !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      
      /* Estilos específicos para imágenes en impresión */
      #pagina-imagenes .card {
        page-break-inside: avoid;
        break-inside: avoid;
        position: relative !important;
      }
      
      #pagina-imagenes .col-lg-4,
      #pagina-imagenes .col-md-6 {
        page-break-inside: avoid;
        break-inside: avoid;
        position: relative !important;
      }
      
      #pagina-imagenes img {
        position: relative !important;
        max-width: 100% !important;
        height: auto !important;
      }
      .invoice {
        box-shadow: none !important;
        border-radius: 0 !important;
        margin: 0 !important;
        padding: 20px !important;
      }
    }
  </style>
</head>
<body>
  <!-- Botones -->
  <div class="d-flex justify-content-center mb-4 no-print" style="margin-top: 0px;">
    <div class="btn-group" role="group" aria-label="Acciones PDF/Impresión">
      <button class="btn btn-primary btn-action" style="font-size:1.1em; padding: 0.75em 2em; border-radius: 0 8px 8px 0;" onclick="generarPDF()">
        <i class="bi bi-download me-2"></i>Descargar PDF
      </button>
    </div>
  </div>

<div class="invoice" id="invoice">
  <!-- Encabezado -->
  <div class="row invoice-header align-items-center" style="font-size: 0.9em;">
    <div class="col-md-6">
      <img src="<?php echo base_url('assets/images/logos/logorepase.png'); ?>" alt="Logo de la Empresa" style="max-height: 72px;">
    </div>
    <div class="col-md-6 text-md-end" style="display: flex; flex-direction: column; align-items: flex-end; justify-content: center; height: 72%;">
      <div style="display: flex; align-items: flex-start; gap: 9px; margin-bottom: 7px;">
        <i class="bi bi-telephone-fill" style="font-size: 1.8em; color: #1D1D1B;"></i>
        <div style="text-align: left;">
          <div style="font-size: 0.99em; color: #1D1D1B;">(777) 365-33-36</div>
          <div style="font-size: 0.99em; color: #1D1D1B;">(777) 244-81-30</div>
        </div>
      </div>
      <div style="display: flex; align-items: center; gap: 9px;">
        <a href="https://www.repase.mx" target="_blank" title="Ir al sitio web">
          <i class="bi bi-globe2" style="font-size: 1.8em; color: #1D1D1B;"></i>
        </a>
        <span style="font-size: 0.99em; color: #1D1D1B; font-weight: 500;">WWW.REPASE.MX</span>
      </div>
    </div>
  </div>

  <!-- Cliente y Vendedor -->
  <div class="row mb-4">
    <div class="col-md-6">
      <h5 style="font-size: 10px;">Cliente:</h5>
      <p style="font-family: 'Century Gothic', Arial, sans-serif; font-size: 10px;">
        <strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($quotation->quotation_date)); ?><br>
        <strong>Empresa:</strong> <?php echo $client->empresa; ?><br>
        <strong>Contacto:</strong> <?php echo $client->nombre; ?><br>
        <strong>Telefono:</strong> <?php echo $client->contacto; ?><br>
        <strong>Correo:</strong> <?php echo $client->email; ?>
      </p>
    </div>
    <div class="col-md-6 text-md-end">   
      <p style="font-family: 'Century Gothic', Arial, sans-serif; font-size: 10px;">
        <strong>Cotización:</strong> <?php echo $quotation->quotation_number; ?><br>
        <strong>Asesor:</strong> <?php echo $quotation->created_by_name; ?><br>
        <strong>Tel Asesor:</strong> <i class="bi bi-whatsapp" style="color: #25D366; font-size: 1.3em; vertical-align: middle;"></i>
        <span style="vertical-align: middle;"><?php echo format_phone_number($advisor->phone ?? ''); ?></span><br>
      </p>      
    </div>
  </div>
    
  <!-- Tabla de productos/servicios -->
  <div class="table-responsive">
    <table class="table table-hover align-middle" style="font-size: 10px;">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Descripcion</th>
          <th>Np</th>
          <th class="text-end">Qty</th>
          <th class="text-end">P unitario</th>
          <th class="text-end">Subtotal</th>
          <th class="text-end">T. entrega</th>
        </tr>
      </thead>
      <tbody>
        <?php if(isset($items) && !empty($items)): ?>
          <?php foreach($items as $item): ?>
            <tr>
              <td><?php echo $item->item_number; ?></td>
              <td><?php echo $item->description; ?></td>
              <td><?php echo $item->part_number; ?></td>
              <td class="text-end"><?php echo $item->quantity; ?></td>
              <td class="text-end">$<?php echo number_format($item->unit_price, 2); ?></td>
              <td class="text-end">$<?php echo number_format($item->subtotal, 2); ?></td>
              <td class="text-end"><?php echo $item->delivery_time; ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center">No hay items en esta cotización</td>
          </tr>
        <?php endif; ?>
      </tbody>
      <tfoot>
        <tr>
          <th class="text-end"></th>
          <th class="text-end"></th>
          <th colspan="4" class="text-end">Subtotal</th>
          <th class="text-end">$<?php echo number_format($quotation->subtotal, 2); ?></th>
        </tr>
        <?php if(isset($quotation->discount_rate) && $quotation->discount_rate > 0): ?>
        <tr>
          <th class="text-end"></th>
          <th class="text-end"></th>
          <th colspan="4" class="text-end text-success">Descuento (<?php echo $quotation->discount_rate; ?>%)</th>
          <th class="text-end text-success">-$<?php echo number_format($quotation->discount_amount, 2); ?></th>
        </tr>
        <?php endif; ?>
        <tr>
          <th class="text-end"></th>
          <th class="text-end"></th>
          <th colspan="4" class="text-end">Iva (<?php echo $quotation->tax_rate; ?>%)</th>
          <th class="text-end">$<?php echo number_format($quotation->tax_amount, 2); ?></th>
        </tr>
        <tr class="table-success">
          <th class="text-end"></th>
          <th class="text-end"></th>
          <th colspan="4" class="text-end">Total</th>
          <th class="text-end"><span style="font-weight: bold; margin-right: 5px;"><?php echo $quotation->currency; ?></span> $<?php echo number_format($quotation->total, 2); ?></th>
        </tr>
      </tfoot>
    </table>
  </div>


  <!-- Notas -->
  <div class="row mt-4">
    <div class="col-12">
      <div class="row">
        <!-- Datos de la cotización -->
        <div class="col-md-7">
          <div class="table-responsive">
            <table class="table table-hover align-middle" style="font-size: 10px;">
              <tbody>
                <tr></tr>
                <?php if(isset($quotation->brand) && $quotation->brand && (!isset($quotation->show_brand) || $quotation->show_brand)): ?>
                <tr>
                  <td style="font-weight:bold; letter-spacing:2px; color:#1D1D1B; font-size:0.95em;">Marca</td>
                  <td style="color:#1D1D1B; font-size:0.95em;"><?php echo $quotation->brand; ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                  <td style="font-weight:bold; letter-spacing:2px; color:#1D1D1B; font-size:0.95em;">Moneda</td>
                  <td style="color:#1D1D1B; font-size:0.95em;"><?php echo $quotation->currency; ?></td>
                </tr>
                <tr>
                  <td style="font-weight:bold; letter-spacing:2px; color:#1D1D1B; font-size:0.95em;">LAB</td>
                  <td style="color:#1D1D1B; font-size:0.95em;"><?php echo $quotation->delivery_location; ?></td>
                </tr>
               
                <tr>
                  <td style="font-weight:bold; letter-spacing:2px; color:#1D1D1B; font-size:0.95em;">Forma de pago</td>
                  <td style="color:#1D1D1B; font-size:0.95em;"><?php echo $quotation->payment_terms; ?></td>
                </tr>
                <?php if(isset($quotation->equipment_data) && trim($quotation->equipment_data) !== ''): ?>
                <tr>
                  <td style="font-weight:bold; letter-spacing:2px; color:#1D1D1B; font-size:0.95em;">Datos del equipo proporcionado por el cliente</td>
                  <td style="color:#1D1D1B; font-size:0.95em;"><?php echo nl2br(htmlspecialchars($quotation->equipment_data)); ?></td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <!-- Cuadro de comentarios a la derecha -->
        <div class="col-md-5">
          <div style="border: 2px solid #FEC422; border-radius: 10px; padding: 18px 20px; background: #fffbe6; min-height: 90px;">
            <h6 style="font-weight:bold; color:#1D1D1B; letter-spacing:1px; margin-bottom:10px; font-size: 10px;">Comentarios</h6>
            <p style="color:#1D1D1B; font-size: 10px; margin-bottom:0;">
              <?php echo $quotation->notes ? $quotation->notes : 'Sin comentarios adicionales'; ?>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Aviso: las condiciones están en la segunda hoja -->
  <div class="row mt-3">
    <div class="col-12">
      <p style="text-align: center; font-weight: bold; color: #1D1D1B; font-size: 11px; margin: 0; padding: 6px; border-top: 2px solid #FEC422; border-bottom: 2px solid #FEC422;">
        Favor de leer las condiciones de la oferta en la siguiente hoja
      </p>
    </div>
  </div>

  <!-- Pie de página de la primera página -->
  <div class="invoice-footer">
    <p style="font-size: 0.8em; color: #666;">Página 1 de 2</p>
  </div>
</div>

<!-- Segunda página - Condiciones de la cotización -->
<div class="invoice" id="pagina-condiciones" style="page-break-before: always; margin-top: 0; font-size: 0.8em;">
  <!-- Encabezado de la segunda página -->
  <div class="row invoice-header align-items-center">
    <div class="col-md-12 text-center">
      <h5 style="color: #1D1D1B;">CONDICIONES DE LA COTIZACIÓN PRESENTADA</h4>
    </div>
  </div>

  <!-- Información de la empresa -->
  <div class="row mb-2">
    <div class="col-12">
      <div class="text-center">
        <h6 style="color: #1D1D1B; margin-bottom: 10px;">Refacciones partes y servicios para grúas industriales S.A de C.V</h6>
        <h6 style="color: #1D1D1B; margin-bottom: 10px;">Comercializadora RGI S.A de C.V</h6>
        <h6 style="color: #1D1D1B; margin-bottom: 10px;">Grupo de Soluciones Repase S.A de C.V</h6>
        <h6 style="color: #1D1D1B; margin-bottom: 5px;">REPASE NO tiene más Razones sociales de las mencionadas</h6>
      </div>
    </div>
  </div>

  <!-- Condiciones principales -->
  <div class="row mb-4">
    <div class="col-12">
      <h6 style="color: #1D1D1B; font-weight: bold; margin-bottom: 15px; border-bottom: 2px solid #FEC422; padding-bottom: 5px;">CONDICIONES GENERALES:</h6>
      
      <div class="row">
        <div class="col-12">
          <div class="table-responsive">
            <table class="table table-borderless" style="margin: 0; border-spacing: 0;">
              <tbody>
                <tr style="margin: 0; padding: 0;">
                  <td style="width: 30px; vertical-align: top; font-weight: bold; color: #1D1D1B; margin: 0; padding: 0;"><span style="background-color: #FEC422; font-weight: bold; padding: 1px 4px; border-radius: 3px; -webkit-box-decoration-break: clone; box-decoration-break: clone; -webkit-print-color-adjust: exact; print-color-adjust: exact;">A.</span></td>
                  <td style="color: #1D1D1B; font-size: 0.9em; margin: 0; padding: 0;">
                    <span style="background-color: #FEC422; font-weight: bold; padding: 1px 4px; border-radius: 3px; -webkit-box-decoration-break: clone; box-decoration-break: clone; -webkit-print-color-adjust: exact; print-color-adjust: exact;">Los precios están basados en las cantidades solicitadas. Cualquier cambio en las cantidades requerirá revisión de la oferta.
                    Para embarques consolidados se requiere pago por adelantado.</span>
                  </td>
                </tr>
                <tr style="margin: 0; padding: 0;">
                  <td style="width: 30px; vertical-align: top; font-weight: bold; color: #1D1D1B; margin: 0; padding: 0;">B.</td>
                  <td style="color: #1D1D1B; font-size: 0.9em; margin: 0; padding: 0;">
                  No hay Cancelaciones ni devoluciones en artículos de importacion, excepto cuando exista una autorizacion por la empresa Grupo Repase
                  </td>
                </tr>
                <tr style="margin: 0; padding: 0;">
                  <td style="width: 30px; vertical-align: top; font-weight: bold; color: #1D1D1B; margin: 0; padding: 0;">C.</td>
                  <td style="color: #1D1D1B; font-size: 0.9em; margin: 0; padding: 0;">
                    "LAB" significa que los gastos de transporte corren por cuenta del comprador desde el punto de embarque o destino.
                  </td>
                </tr>
                <tr style="margin: 0; padding: 0;">
                  <td style="width: 30px; vertical-align: top; font-weight: bold; color: #1D1D1B; margin: 0; padding: 0;">D.</td>
                  <td style="color: #1D1D1B; font-size: 0.9em; margin: 0; padding: 0;">
                    No se aceptan pedidos menores a $100.00 USD o su equivalente en moneda nacional.
                  </td>
                </tr>
                <tr style="margin: 0; padding: 0;">
                  <td style="width: 30px; vertical-align: top; font-weight: bold; color: #1D1D1B; margin: 0; padding: 0;">E.</td>
                  <td style="color: #1D1D1B; font-size: 0.9em; margin: 0; padding: 0;">
                    Verificar medidas y características del producto para evitar problemas de instalación.
                  </td>
                </tr>
                <tr style="margin: 0; padding: 0;">
                  <td style="width: 30px; vertical-align: top; font-weight: bold; color: #1D1D1B; margin: 0; padding: 0;">F.</td>
                  <td style="color: #1D1D1B; font-size: 0.9em; margin: 0; padding: 0;">
                    Los tiempos de entrega son aproximados y la disponibilidad del producto puede variar según cantidades y ventas previas.
                  </td>
                </tr>
                <tr style="margin: 0; padding: 0;">
                  <td style="width: 30px; vertical-align: top; font-weight: bold; color: #1D1D1B; margin: 0; padding: 0;">G.</td>
                  <td style="color: #1D1D1B; font-size: 0.9em; margin: 0; padding: 0;">
                    Si el pago es en Moneda Nacional y la cotización está en Dólares americanos, utilizar el tipo de cambio Banamex-Venta ó el tipo de cambio interbancario.
                    <a href="https://www.banamex.com/economia-finanzas/es/mercado-de-divisas/index.html" target="_blank" style="color: #0082fb;">https://www.banamex.com/economia-finanzas/es/mercado-de-divisas/index.html</a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Marcas disponibles -->
  <div class="row mb-2">
    <div class="col-12">
      <h6 style="color: #1D1D1B; font-weight: bold; margin-bottom: 10px; border-bottom: 2px solid #FEC422; padding-bottom: 5px;">MARCAS Y PRODUCTOS:</h6>
      
      <div class="row">
        <div class="col-md-6">
          <ul style="color: #1D1D1B; font-size: 0.9em; columns: 2; column-gap: 20px;">
            <li>LINK BELT</li>
            <li>TEREX</li>
            <li>CLARK</li>
            <li>NATIONAL</li>
            <li>ZF</li>
            <li>CARRARO</li>
            <li>TADANO</li>
            <li>P&H</li>
            <li>KALMAR</li>
            <li>BRODERSON</li>
          </ul>
        </div>
        <div class="col-md-6">
          <ul style="color: #1D1D1B; font-size: 0.9em; columns: 2; column-gap: 20px;">
            <li>DEMAG</li>
            <li>SISTEMAS DE SEGURIDAD</li>
            <li>TRANSMISIONES</li>
            <li>MANITOWOC</li>
            <li>KONECRANES</li>
            <li>PETTIBONE</li>
            <li>YALE</li>
            <li>TWIN DISC</li>
            <li>WABCO</li>
            <li>AMERICAN</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Información adicional -->
  <div class="row mb-2">
    <div class="col-12">
      <div style="background-color: #fffbe6; border: 2px solid #FEC422; border-radius: 10px; padding: 20px;">
        <h6 style="color: #1D1D1B; font-weight: bold; margin-bottom: 10px; text-align: center;">INFORMACIÓN IMPORTANTE</h6>
        <div class="row">
          <div class="col-md-6">
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 8px;">
              <strong>•</strong> Todos los precios están sujetos a cambio sin previo aviso.
            </p>
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 8px;">
              <strong>•</strong> <span style="background-color: #FEC422; font-weight: bold; padding: 1px 4px; border-radius: 3px; -webkit-box-decoration-break: clone; box-decoration-break: clone; -webkit-print-color-adjust: exact; print-color-adjust: exact;">La cotización es válida por <?php echo $quotation->validity_days; ?> días hábiles.</span>
            </p>
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 8px;">
              <strong>•</strong> Los términos de pago se establecen al momento de la orden.
            </p>
          </div>
          <div class="col-md-6">
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 8px;">
              <strong>•</strong> Garantía según especificaciones del fabricante.
            </p>
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 8px;">
              <strong>•</strong> <span style="background-color: #FEC422; font-weight: bold; padding: 1px 4px; border-radius: 3px; -webkit-box-decoration-break: clone; box-decoration-break: clone; -webkit-print-color-adjust: exact; print-color-adjust: exact;">Certificados de calidad disponibles bajo solicitud previa únicamente.</span>
            </p>
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 8px;">
              <strong>•</strong> Sin número de parte no hay cambios ni garantías.
            </p>
          </div>
          <div class="col-12">
            <p style="color: #1D1D1B; font-size: 0.9em; margin: 8px 0 0; font-weight: bold;">
              <strong>•</strong> Una vez recibida su orden de compra y procesada por Grupo Repase, no hay cancelaciones ni devoluciones.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Información bancaria -->
  <div class="row mb-2">
    <div class="col-12">
      <div style="background-color: #fffbe6; border: 2px solid #FEC422; border-radius: 10px; padding: 20px;">
        <h6 style="color: #1D1D1B; font-weight: bold; margin-bottom: 10px; text-align: center;">INFORMACIÓN BANCARIA</h6>
        
        <!-- Primera empresa -->
        <div style="margin-bottom: 20px;">
          <h6 style="color: #1D1D1B; font-weight: bold; margin-bottom: 10px;">Refacciones, Partes y Servicios para Grúas Industriales S.A. de C.V. / RFC: RPS120125LT7</h6>
          <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 8px;">
            <strong>Si tu pago es con cheque favor de abreviarlo de la siguiente manera:</strong><br>
            REFACCIONES PARTES Y SERVICIOS PARA GRUAS IND SA DE CV
          </p>
          <div style="margin-left: 15px;">
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 5px;">
              <strong>BANAMEX DÓLARES:</strong> Clave interbancaria 002540077394103418 Plaza 773 Cuenta 9410341 ABA | SWIFT BNMXMXMM
            </p>
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 5px;">
              <strong>BANAMEX MONEDA NACIONAL:</strong> Clave interbancaria 002540077381192953 Sucursal 773 Cuenta 8119295
            </p>
          </div>
        </div>

        <!-- Segunda empresa -->
        <div style="margin-bottom: 20px;">
          <h6 style="color: #1D1D1B; font-weight: bold; margin-bottom: 10px;">Comercializadora RGI S.A DE C.V / RFC CRG210423TG0</h6>
          <div style="margin-left: 15px;">
             <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 5px;">
              <strong>BANAMEX MONEDA NACIONAL:</strong>Sucursal – 7017 No. Cuenta - 7482364 CLABE 002540701774823642 
            </p>
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 5px;">
              <strong>BANAMEX DÓLARES:</strong>Sucursal – 4225 No. Cuenta - 9000550 CLABE - 002540422590005509  ABA | SWIFT BNMXMXMM 
            </p>
           
          </div>
        </div>

        <!-- Notas importantes -->
        <div style="margin-top: 10px; padding-top: 15px; border-top: 1px solid #FEC422;">
          <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 8px;">
            <strong>---</strong> Si eres cliente nuevo por favor pregunta a tu asesor a que razón social de las mencionadas enviar tu depósito.
          </p>
          <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 0;">
            <strong>---</strong> Le recordamos que una vez realizado su depósito, debe enviar vía correo electrónico su comprobante de pago/depósito, anexando como referencia el número de la orden de compra y/o no. de cotización.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Pie de página de la segunda página -->
  <div class="invoice-footer">
    <p style="font-size: 0.8em; color: #666;">Para más información, contacte a nuestro departamento de ventas</p>
    <p style="font-size: 0.8em; color: #666; margin-top: 10px;">
      Página 2 de <?php echo (isset($images) && !empty($images)) ? '3' : '2'; ?>
    </p>
  </div>
</div>

<!-- Tercera página - Imágenes de Referencia -->
<?php if(isset($images) && !empty($images)): ?>
<div class="invoice" id="pagina-imagenes" style="page-break-before: always; margin-top: 0;">
  <!-- Encabezado de la página de imágenes -->
  <div class="row invoice-header align-items-center">
    <div class="col-md-12 text-center">
      <h5 style="color: #1D1D1B;">IMÁGENES DE REFERENCIA - COTIZACIÓN #<?php echo $quotation->quotation_number; ?></h5>
      <p style="color: #666; font-size: 0.9em; margin-bottom: 0;">
        <i class="fas fa-images me-2"></i>
        Documentación visual de los productos y servicios cotizados
      </p>
    </div>
  </div>

  <!-- Contenido de imágenes -->
  <div class="row mt-4">
    <div class="col-12">
      <div class="row g-4">
        <?php foreach($images as $index => $image): ?>
        <div class="col-lg-4 col-md-6">
          <div class="card" style="border: 2px solid #FEC422; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div class="text-center p-3">
              <img src="<?php 
                  $img_path = $image->image_path;
                  // Si es una URL completa, usarla tal cual
                  if (preg_match('/^http/', $img_path)) {
                      echo $img_path; 
                  } else {
                      // Usar base_url() para que funcione en local y en producción (repase.mx/opera360)
                      echo base_url() . ltrim($img_path, '/');
                  }
                  ?>" 
                   crossorigin="anonymous" 
                   class="img-fluid" 
                   style="max-height: 200px; width: 100%; object-fit: contain; border-radius: 5px;" 
                   alt="<?php echo htmlspecialchars($image->image_name); ?>">
            </div>
            <div class="card-footer" style="background-color: #FEC422; border-top: none; padding: 10px;">
             
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      
      <!-- Nota informativa al final -->
      <div class="row mt-4">
        <div class="col-12">
          <div style="background-color: #f8f9fa; border-left: 4px solid #FEC422; padding: 15px; border-radius: 5px;">
            <p style="color: #1D1D1B; font-size: 0.9em; margin-bottom: 0;">
              <i class="fas fa-info-circle me-2" style="color: #FEC422;"></i>
              <strong>Nota:</strong> Las imágenes mostradas corresponden a la documentación visual de los productos y servicios incluidos en esta cotización. 
              Estas imágenes son de referencia y pueden variar según disponibilidad del fabricante.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pie de página de la tercera página -->
  <div class="invoice-footer">
    <p style="font-size: 0.8em; color: #666;">Documentación visual - Cotización #<?php echo $quotation->quotation_number; ?></p>
    <p style="font-size: 0.8em; color: #666; margin-top: 10px;">Página 3 de 3</p>
  </div>
</div>
<?php endif; ?>

<script>
// Función para generar PDF usando jsPDF
async function generarPDF() {
  try {
    // Mostrar indicador de carga en el botón
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Generando PDF...';
    button.disabled = true;

    // Helper function to resolve image loading issues by converting to Base64
    const prepareImagesForCanvas = async (element) => {
        const images = element.querySelectorAll('img');
        const promises = Array.from(images).map(async (img) => {
            const originalSrc = img.src;
            
            // Skip if already base64 or svg
            if (originalSrc.startsWith('data:') || originalSrc.includes('.svg')) return;

            try {
                // Fetch image buffer
                const response = await fetch(originalSrc, {
                    mode: 'cors',
                    cache: 'no-cache'
                });
                
                if (!response.ok) throw new Error('Network response was not ok');
                
                const blob = await response.blob();
                
                // Convert to Base64
                return new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onloadend = () => {
                        img.onload = () => resolve(); // Wait for render
                        img.src = reader.result; // Replace src with Base64
                    };
                    reader.onerror = () => {
                        console.error('FileReader error');
                        resolve();
                    }
                    reader.readAsDataURL(blob);
                });
            } catch (e) {
                console.warn('Could not convert image to base64:', originalSrc, e);
                // Fallback: Direct assign if fetch fails (might fail in canvas but better than nothing)
                 return new Promise(resolve => {
                    if (img.complete) return resolve();
                    img.onload = resolve;
                    img.onerror = resolve;
                });
            }
        });
        return Promise.all(promises);
    };

    // Obtener todos los elementos de página
    const cotizacion = document.getElementById('invoice');
    const paginaCondiciones = document.getElementById('pagina-condiciones');
    const paginaImagenes = document.getElementById('pagina-imagenes');
    
    // Validate images and force CORS
    await prepareImagesForCanvas(document.body);
    
    // Wait slightly more to ensure rendering
    await new Promise(r => setTimeout(r, 1000));

    
    // Debug: verificar que los elementos existen
    console.log('Elementos encontrados:');
    console.log('- Cotización:', !!cotizacion);
    console.log('- Página condiciones:', !!paginaCondiciones);
    console.log('- Página imágenes:', !!paginaImagenes);
    
    // Array para almacenar todas las páginas
    const paginas = [];
    
    // Configuración para html2canvas
    const canvas1 = await html2canvas(cotizacion, {
      scale: 2.5, // Aumentado para mejor calidad
      useCORS: true,
      allowTaint: true,
      backgroundColor: '#ffffff',
      width: cotizacion.offsetWidth,
      height: cotizacion.offsetHeight,
      scrollX: 0,
      scrollY: 0,
      logging: true,
      removeContainer: true
    });

    const canvas2 = await html2canvas(paginaCondiciones, {
      scale: 2.5,
      useCORS: true,
      allowTaint: true,
      backgroundColor: '#ffffff',
      width: paginaCondiciones.offsetWidth,
      height: paginaCondiciones.offsetHeight,
      scrollX: 0,
      scrollY: 0,
      logging: false,
      removeContainer: true
    });

    // Convertir canvas a imagen con alta calidad
    const imgData1 = canvas1.toDataURL('image/jpeg', 0.95);
    const imgData2 = canvas2.toDataURL('image/jpeg', 0.95);
    
    // Agregar las primeras dos páginas
    paginas.push(imgData1);
    paginas.push(imgData2);
    
    // Variables para la tercera página (si existe)
    let canvas3 = null;
    let imgData3 = null;
    
    // Si existe la página de imágenes, agregarla también
    if (paginaImagenes) {
      canvas3 = await html2canvas(paginaImagenes, {
        scale: 2.5,
        useCORS: true,
        allowTaint: true,
        backgroundColor: '#ffffff',
        width: paginaImagenes.offsetWidth,
        height: paginaImagenes.offsetHeight,
        scrollX: 0,
        scrollY: 0,
        logging: true,
        removeContainer: true
      });
      
      imgData3 = canvas3.toDataURL('image/jpeg', 0.95);
      paginas.push(imgData3);
    }

    // Crear nuevo documento PDF con compresión
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF({
      orientation: 'portrait',
      unit: 'mm',
      format: 'a4',
      compress: true
    });
    
    // Obtener dimensiones del PDF
    const pdfWidth = pdf.internal.pageSize.getWidth();
    const pdfHeight = pdf.internal.pageSize.getHeight();
    
    // Función para agregar una página al PDF
    function addPageToPDF(imgData, canvas) {
      const imgWidth = pdfWidth;
      const imgHeight = (canvas.height * imgWidth) / canvas.width;
      
      if (imgHeight <= pdfHeight) {
        pdf.addImage(imgData, 'JPEG', 0, 0, imgWidth, imgHeight);
      } else {
        let heightLeft = imgHeight;
        let position = 0;

        pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
        heightLeft -= pdfHeight;

        while (heightLeft >= pdfHeight) {
          position -= pdfHeight;
          pdf.addPage();
          pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
          heightLeft -= pdfHeight;
        }

        if (heightLeft > 0) {
          position -= pdfHeight;
          pdf.addPage();
          pdf.addImage(imgData, 'JPEG', 0, position, imgWidth, imgHeight);
        }
      }
    }

    // Agregar primera página (información general)
    addPageToPDF(imgData1, canvas1);
    
    // Agregar segunda página (condiciones)
    pdf.addPage();
    addPageToPDF(imgData2, canvas2);
    
    // Agregar tercera página (imágenes) si existe
    if (paginaImagenes && canvas3 && imgData3) {
      console.log('Agregando tercera página con imágenes...');
      pdf.addPage();
      addPageToPDF(imgData3, canvas3);
      console.log('Tercera página agregada exitosamente');
    } else {
      console.log('No se agregó tercera página - sin imágenes o error en canvas');
    }

    // Generar nombre del archivo con fecha
    const fecha = new Date();
    const dia = fecha.getDate().toString().padStart(2, '0');
    const mes = fecha.getMonth() + 1;
    const año = fecha.getFullYear();
    const nombreArchivo = `cotizacion_<?php echo $quotation->quotation_number; ?>_${dia}-${mes}-${año}.pdf`;

    // Descargar el PDF
    pdf.save(nombreArchivo);

    // Restaurar el botón
    button.innerHTML = originalText;
    button.disabled = false;

    // Mostrar mensaje de éxito
    mostrarNotificacion('PDF generado exitosamente', 'success');

  } catch (error) {
    console.error('Error al generar PDF:', error);
    
    // Restaurar el botón en caso de error
    const button = event.target;
    button.innerHTML = originalText;
    button.disabled = false;
    
    // Mostrar mensaje de error
    mostrarNotificacion('Error al generar PDF: ' + error.message, 'error');
  }
}

// Función para mostrar notificaciones
function mostrarNotificacion(mensaje, tipo) {
  const notificacion = document.createElement('div');
  notificacion.className = `alert alert-${tipo === 'success' ? 'success' : 'danger'} position-fixed`;
  notificacion.style.cssText = `
    top: 20px; 
    right: 20px; 
    z-index: 9999; 
    min-width: 300px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border: none;
    border-radius: 8px;
  `;
  
  const icono = tipo === 'success' ? 'check-circle' : 'exclamation-circle';
  const color = tipo === 'success' ? '#28a745' : '#dc3545';
  
  notificacion.innerHTML = `
    <div style="display: flex; align-items: center; gap: 10px;">
      <i class="bi bi-${icono}" style="color: ${color}; font-size: 1.2em;"></i>
      <span>${mensaje}</span>
      <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
    </div>
  `;
  
  document.body.appendChild(notificacion);
  
  setTimeout(() => {
    if (notificacion.parentElement) {
      notificacion.remove();
    }
  }, 5000);
}

// Verificar que las librerías estén cargadas
document.addEventListener('DOMContentLoaded', function() {
  if (typeof window.jspdf === 'undefined') {
    console.error('jsPDF no está cargado');
    mostrarNotificacion('Error: jsPDF no está disponible', 'error');
  }
  
  if (typeof html2canvas === 'undefined') {
    console.error('html2canvas no está cargado');
    mostrarNotificacion('Error: html2canvas no está disponible', 'error');
  }
});
</script>

</body>
</html>
