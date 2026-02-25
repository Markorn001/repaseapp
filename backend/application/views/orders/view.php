<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Ver Solicitud de Compra';
$page_type = 'forms';
$active_menu = 'ordenes';
$page_header = isset($title) ? $title : 'Ver Solicitud de Compra';
$page_subtitle = 'Detalles de la solicitud de compra y proveedores asignados';
$page_icon = 'fas fa-eye';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// Iniciar el buffer de salida
ob_start();
?>

<div class="row">
    <div class="col-12">
        <!-- Información de la Solicitud -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>Solicitud de Compra: <?php echo $order->order_number; ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Número de Cotización:</strong><br>
                        <span class="text-muted"><?php echo $order->quotation_number; ?></span>
                    </div>
                    <div class="col-md-3">
                        <strong>Cliente:</strong><br>
                        <span class="text-muted"><?php echo $order->client_name; ?></span>
                    </div>
                    <div class="col-md-3">
                        <strong>Empresa:</strong><br>
                        <span class="text-muted"><?php echo $order->client_company ?: '-'; ?></span>
                    </div>
                    <div class="col-md-3">
                        <strong>Tipo de Solicitud:</strong><br>
                        <?php if($order->order_type == 'international'): ?>
                            <span class="badge bg-primary">Internacional (OP)</span>
                        <?php else: ?>
                            <span class="badge bg-success">Nacional (OC)</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Fecha:</strong><br>
                        <span class="text-muted"><?php echo date('d/m/Y', strtotime($order->quotation_date)); ?></span>
                    </div>
                    <div class="col-md-3">
                        <strong>Total:</strong><br>
                        <span class="text-muted"><strong>$<?php echo number_format($order->total, 2); ?></strong> <?php echo $order->currency; ?></span>
                    </div>
                    <div class="col-md-3">
                        <strong>Marca:</strong><br>
                        <?php if($order->brand): ?>
                            <span class="badge bg-info text-dark"><?php echo $order->brand; ?></span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Creado por:</strong><br>
                        <span class="text-muted"><?php echo $order->created_by_name; ?></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Proveedor:</strong><br>
                        <?php if(isset($order->supplier_name) && $order->supplier_name): ?>
                            <strong><?php echo htmlspecialchars($order->supplier_name); ?></strong>
                            <?php if(isset($order->supplier_contact) && $order->supplier_contact): ?>
                                <br><small class="text-muted"><?php echo htmlspecialchars($order->supplier_contact); ?></small>
                            <?php endif; ?>
                            <?php if(isset($order->supplier_country) && $order->supplier_country): ?>
                                <br><small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($order->supplier_country); ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">No asignado</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Condiciones de Pago:</strong><br>
                        <?php if(isset($order->payment_terms) && $order->payment_terms): ?>
                            <strong><?php echo htmlspecialchars($order->payment_terms); ?></strong>
                        <?php else: ?>
                            <span class="text-muted">No especificado</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Moneda:</strong><br>
                        <?php if(isset($order->order_currency) && $order->order_currency): ?>
                            <span class="badge bg-info text-dark"><?php echo $order->order_currency; ?></span>
                        <?php else: ?>
                            <span class="text-muted">MXN</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Aplicar IVA:</strong><br>
                        <?php if(isset($order->order_apply_iva) && $order->order_apply_iva == 1): ?>
                            <span class="badge bg-success">Sí</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">No</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Fecha de Entrega:</strong><br>
                        <?php if(isset($order->order_delivery_date) && $order->order_delivery_date): ?>
                            <span class="badge bg-primary"><?php echo date('d/m/Y', strtotime($order->order_delivery_date)); ?></span>
                        <?php else: ?>
                            <span class="text-muted">No especificada</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items de la Solicitud con Proveedores -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Items de la Solicitud
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="table-dark">
                                <th colspan="4" class="text-center border-end">Información General</th>
                                <th colspan="2" class="text-center border-end bg-dark">Precios Cliente (<?php echo $order->currency; ?>)</th>
                                <th colspan="2" class="text-center bg-primary">Costos Proveedor (<?php echo isset($order->order_currency) ? $order->order_currency : 'MXN'; ?>)</th>
                            </tr>
                            <tr class="table-secondary">
                                <th width="5%" class="text-center">#</th>
                                <th width="25%">Descripción</th>
                                <th width="12%">Núm. Parte</th>
                                <th width="8%" class="text-center border-end">Cant.</th>
                                <th width="12%" class="text-end">Unitario</th>
                                <th width="13%" class="text-end border-end">Subtotal</th>
                                <th width="12%" class="text-end">Unitario</th>
                                <th width="13%" class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $subtotal_supplier = 0;
                            foreach($items as $item): 
                                $unit_cost_supplier = isset($item->supplier_cost) ? floatval($item->supplier_cost) : 0;
                                $line_total_supplier = $unit_cost_supplier * $item->quantity;
                                $subtotal_supplier += $line_total_supplier;
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $item->item_number; ?></td>
                                    <td><?php echo htmlspecialchars($item->description); ?></td>
                                    <td><small class="text-muted"><?php echo htmlspecialchars($item->part_number ?: '-'); ?></small></td>
                                    <td class="text-center border-end"><?php echo $item->quantity; ?></td>
                                    <td class="text-end">$<?php echo number_format($item->unit_price, 2); ?></td>
                                    <td class="text-end border-end"><strong>$<?php echo number_format($item->subtotal, 2); ?></strong></td>
                                    <td class="text-end text-primary">$<?php echo number_format($unit_cost_supplier, 2); ?></td>
                                    <td class="text-end text-primary"><strong>$<?php echo number_format($line_total_supplier, 2); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <!-- Subtotales -->
                            <tr>
                                <th colspan="4" class="text-end border-end">Subtotales:</th>
                                <td class="text-end"></td>
                                <th class="text-end border-end">$<?php echo number_format($order->subtotal, 2); ?></th>
                                <td class="text-end"></td>
                                <th class="text-end text-primary">$<?php echo number_format($subtotal_supplier, 2); ?></th>
                            </tr>

                            <!-- Descuento -->
                            <?php if(isset($order->discount_amount) && $order->discount_amount > 0): ?>
                            <tr>
                                <th colspan="4" class="text-end border-end text-danger">Descuento (<?php echo $order->discount_rate; ?>%):</th>
                                <td class="text-end"></td>
                                <th class="text-end border-end text-danger">-$<?php echo number_format($order->discount_amount, 2); ?></th>
                                <td colspan="2"></td>
                            </tr>
                            <?php endif; ?>

                            <!-- IVA -->
                            <?php 
                                $iva_rate = isset($order->tax_rate) ? $order->tax_rate : 16;
                                $iva_supplier = 0;
                                if(isset($order->order_apply_iva) && $order->order_apply_iva == 1) {
                                    $iva_supplier = ($subtotal_supplier * $iva_rate) / 100;
                                }
                                $total_supplier = $subtotal_supplier + $iva_supplier;
                            ?>
                            <?php if((isset($order->order_apply_iva) && $order->order_apply_iva == 1) || (isset($order->tax_amount) && $order->tax_amount > 0)): ?>
                            <tr>
                                <th colspan="4" class="text-end border-end">IVA (<?php echo $iva_rate; ?>%):</th>
                                <td class="text-end"></td>
                                <th class="text-end border-end">$<?php echo number_format($order->tax_amount, 2); ?></th>
                                <td class="text-end"></td>
                                <th class="text-end text-primary">$<?php echo number_format($iva_supplier, 2); ?></th>
                            </tr>
                            <?php endif; ?>

                            <!-- Totales -->
                            <tr class="table-secondary">
                                <th colspan="4" class="text-end border-end h5">TOTAL:</th>
                                <td class="text-end"></td>
                                <th class="text-end border-end h5">$<?php echo number_format($order->total, 2); ?></th>
                                <td class="text-end"></td>
                                <th class="text-end h5 text-primary">$<?php echo number_format($total_supplier, 2); ?></th>
                            </tr>

                            <!-- Utilidad -->
                            <tr class="table-success">
                                <th colspan="4" class="text-end border-end">Utilidad Estimada:</th>
                                <th colspan="2" class="text-center border-end">
                                    <?php 
                                        $profit = $order->total - $total_supplier;
                                        echo "$ " . number_format($profit, 2);
                                    ?>
                                </th>
                                <th colspan="2" class="text-center">
                                    <?php 
                                        $margin = $order->total > 0 ? ($profit / $order->total) * 100 : 0;
                                        echo number_format($margin, 2) . "% Margen";
                                    ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="card mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="<?php echo base_url('orders'); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                    <div>
                        <a href="<?php echo base_url('orders/edit/' . $order->id); ?>" class="btn btn-warning me-2">
                            <i class="fas fa-edit me-2"></i>Editar - Asignar Proveedor
                        </a>
                        <a href="<?php echo base_url('orders/excel/' . $order->id); ?>" class="btn btn-success me-2">
                            <i class="fas fa-file-excel me-2"></i>Descargar Excel
                        </a>
                        <a href="<?php echo base_url('orders/pdf/' . $order->id); ?>" class="btn btn-danger" target="_blank">
                            <i class="fas fa-file-pdf me-2"></i>Ver PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Obtener el contenido del buffer
$content = ob_get_clean();

// Cargar el layout principal
$this->load->view('layouts/main_layout', array(
    'page_title' => $page_title,
    'page_type' => $page_type,
    'active_menu' => $active_menu,
    'page_header' => $page_header,
    'page_subtitle' => $page_subtitle,
    'page_icon' => $page_icon,
    'additional_css' => $additional_css,
    'content' => $content
));
?>

