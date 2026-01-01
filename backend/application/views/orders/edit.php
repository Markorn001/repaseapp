<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Editar Solicitud de Compra';
$page_type = 'forms';
$active_menu = 'ordenes';
$page_header = isset($title) ? $title : 'Editar Solicitud de Compra';
$page_subtitle = 'Asignar proveedores a los items de la solicitud';
$page_icon = 'fas fa-edit';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// CSS personalizado
$custom_css = "
<style>
.supplier-info-card {
    border-left: 4px solid #0d6efd;
    background-color: #f8f9fa;
}
.item-row {
    transition: all 0.3s ease;
}
.item-row:hover {
    background-color: #f8f9fa;
}
</style>
";

// Iniciar el buffer de salida
ob_start();
?>

<div class="row">
    <div class="col-12">
        <!-- Mensajes de éxito/error -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Información de la Solicitud -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>Solicitud de Compra: <?php echo $order->order_number; ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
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
                        <strong>Condiciones de Pago:</strong><br>
                        <?php if(isset($order->payment_terms) && $order->payment_terms): ?>
                            <strong><?php echo htmlspecialchars($order->payment_terms); ?></strong>
                        <?php else: ?>
                            <span class="text-muted">No especificado</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulario de Items con Proveedores -->
        <?php echo form_open('orders/update/' . $order->id, ['id' => 'editOrderForm']); ?>
        
        <!-- Información General de la Solicitud -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cog me-2"></i>Información General de la Solicitud
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="supplier_id" class="form-label">
                                <i class="fas fa-truck-loading me-2"></i>Proveedor *
                            </label>
                            <select class="form-select" id="supplier_id" name="supplier_id" required>
                                <option value="">Seleccionar...</option>
                                <?php foreach($suppliers as $supplier): ?>
                                    <option value="<?php echo $supplier->id; ?>" 
                                            <?php echo (isset($order->order_supplier_id) && $order->order_supplier_id == $supplier->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($supplier->company_name); ?>
                                        <?php if($supplier->country): ?>
                                            - <?php echo htmlspecialchars($supplier->country); ?>
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="currency" class="form-label">
                                <i class="fas fa-dollar-sign me-2"></i>Moneda *
                            </label>
                            <select class="form-select" id="currency" name="currency" required>
                                <option value="MXN" <?php echo (isset($order->order_currency) && $order->order_currency == 'MXN') ? 'selected' : (!isset($order->order_currency) ? 'selected' : ''); ?>>MXN - Peso Mexicano</option>
                                <option value="USD" <?php echo (isset($order->order_currency) && $order->order_currency == 'USD') ? 'selected' : ''; ?>>USD - Dólar Americano</option>
                                <option value="EUR" <?php echo (isset($order->order_currency) && $order->order_currency == 'EUR') ? 'selected' : ''; ?>>EUR - Euro</option>
                                <option value="CAD" <?php echo (isset($order->order_currency) && $order->order_currency == 'CAD') ? 'selected' : ''; ?>>CAD - Dólar Canadiense</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-percentage me-2"></i>Aplicar IVA
                            </label>
                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="apply_iva" 
                                       value="1" 
                                       id="apply_iva"
                                       <?php echo (isset($order->order_apply_iva) && $order->order_apply_iva == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="apply_iva">
                                    <strong>La solicitud aplica IVA</strong>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="delivery_date" class="form-label">
                                <i class="fas fa-calendar-alt me-2"></i>Fecha de Entrega
                            </label>
                            <input type="date" 
                                   class="form-control" 
                                   id="delivery_date" 
                                   name="delivery_date" 
                                   value="<?php echo isset($order->order_delivery_date) && $order->order_delivery_date ? date('Y-m-d', strtotime($order->order_delivery_date)) : ''; ?>">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Fecha de entrega que se le dará al cliente
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Items de la Orden - Asignar Costos por Item -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Items de la Solicitud - Asignar Costos por Item
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    El proveedor se selecciona de forma general para toda la solicitud. Ingresa el costo del proveedor para cada item.
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%">#</th>
                                <th width="35%">Descripción</th>
                                <th width="12%">Número de Parte</th>
                                <th width="8%" class="text-center">Cantidad</th>
                                <th width="12%" class="text-end">Precio Unitario</th>
                                <th width="12%" class="text-end">Subtotal</th>
                                <th width="16%" class="text-end">Costo Proveedor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $index => $item): ?>
                                <tr class="item-row">
                                    <td class="text-center">
                                        <strong><?php echo $item->item_number; ?></strong>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($item->description); ?>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?php echo htmlspecialchars($item->part_number ?: '-'); ?></small>
                                    </td>
                                    <td class="text-center">
                                        <?php echo $item->quantity; ?>
                                    </td>
                                    <td class="text-end">
                                        $<?php echo number_format($item->unit_price, 2); ?>
                                    </td>
                                    <td class="text-end">
                                        <strong>$<?php echo number_format($item->subtotal, 2); ?></strong>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               class="form-control form-control-sm text-end" 
                                               name="items[<?php echo $item->id; ?>][supplier_cost]" 
                                               step="0.01" 
                                               min="0" 
                                               value="<?php echo isset($item->supplier_cost) ? number_format($item->supplier_cost, 2, '.', '') : ''; ?>" 
                                               placeholder="0.00">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-secondary" id="orderTotals">
                            <tr>
                                <td colspan="6" class="text-end">
                                    <strong>Subtotal:</strong>
                                </td>
                                <td class="text-end">
                                    <strong id="subtotalDisplay">$0.00</strong>
                                </td>
                            </tr>
                            <tr id="ivaRow" style="display: none;">
                                <td colspan="6" class="text-end">
                                    <strong>IVA (16%):</strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success" id="ivaDisplay">$0.00</strong>
                                </td>
                            </tr>
                            <tr class="table-primary">
                                <td colspan="6" class="text-end">
                                    <strong class="h5">Total:</strong>
                                </td>
                                <td class="text-end">
                                    <strong class="h5 text-primary" id="totalDisplay">$0.00</strong>
                                    <?php if(isset($order->order_currency) && $order->order_currency): ?>
                                        <br><small class="text-muted"><?php echo $order->order_currency; ?></small>
                                    <?php endif; ?>
                                </td>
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
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Guardar Cambios
                    </button>
                </div>
            </div>
        </div>

        <?php echo form_close(); ?>
    </div>
</div>

<?php
// Obtener el contenido del buffer
$content = ob_get_clean();

// Scripts específicos de la página
$page_scripts = "
    $(document).ready(function() {
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Función para calcular totales
        function calculateOrderTotals() {
            let subtotal = 0;
            
            // Sumar todos los costos de proveedor
            jQuery('input[name*=\"[supplier_cost]\"]').each(function() {
                const cost = parseFloat(jQuery(this).val()) || 0;
                subtotal += cost;
            });
            
            // Calcular IVA si aplica
            const applyIva = jQuery('#apply_iva').is(':checked');
            let ivaAmount = 0;
            let total = subtotal;
            
            if (applyIva) {
                const ivaRate = 16; // Tasa de IVA estándar en México
                ivaAmount = (subtotal * ivaRate) / 100;
                total = subtotal + ivaAmount;
                
                // Mostrar fila de IVA
                jQuery('#ivaRow').show();
                jQuery('#ivaDisplay').text('$' + ivaAmount.toFixed(2));
            } else {
                // Ocultar fila de IVA
                jQuery('#ivaRow').hide();
            }
            
            // Actualizar displays
            jQuery('#subtotalDisplay').text('$' + subtotal.toFixed(2));
            jQuery('#totalDisplay').text('$' + total.toFixed(2));
        }
        
        // Calcular totales inicialmente
        calculateOrderTotals();
        
        // Recalcular cuando cambien los costos o el checkbox de IVA
        jQuery('input[name*=\"[supplier_cost]\"]').on('input', calculateOrderTotals);
        jQuery('#apply_iva').on('change', calculateOrderTotals);
        
        // Validación del formulario
        $('#editOrderForm').on('submit', function(e) {
            // Validar proveedor
            if (!$('#supplier_id').val()) {
                e.preventDefault();
                alert('Debe seleccionar un proveedor');
                $('#supplier_id').focus();
                return false;
            }
            
            // Validar moneda
            if (!$('#currency').val()) {
                e.preventDefault();
                alert('Debe seleccionar una moneda');
                $('#currency').focus();
                return false;
            }
        });
    });
";

// Cargar el layout principal
$this->load->view('layouts/main_layout', array(
    'page_title' => $page_title,
    'page_type' => $page_type,
    'active_menu' => $active_menu,
    'page_header' => $page_header,
    'page_subtitle' => $page_subtitle,
    'page_icon' => $page_icon,
    'additional_css' => $additional_css,
    'page_styles' => $custom_css,
    'page_scripts' => $page_scripts,
    'content' => $content
));
?>

