<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Editar Cotización';
$page_type = 'forms';
$active_menu = 'cotizaciones';
$page_header = isset($title) ? $title : 'Editar Cotización';
$page_subtitle = 'Modificar cotización existente';
$page_icon = 'fas fa-edit';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// Iniciar el buffer de salida
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-lg-16">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>Editar Cotización #<?php echo $quotation->quotation_number; ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo form_open_multipart('cotizaciones/edit/'.$quotation->id, ['id' => 'editQuotationForm']); ?>
                    
                    <!-- Información del Cliente -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2">
                                <i class="fas fa-user me-2"></i>Información del Cliente
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select <?php echo (form_error('client_id')) ? 'is-invalid' : ''; ?>" 
                                        id="client_id" 
                                        name="client_id" 
                                        required>
                                    <option value="">Seleccionar Cliente</option>
                                    <?php foreach($clients as $client): ?>
                                        <option value="<?php echo $client->id; ?>" 
                                                <?php echo set_select('client_id', $client->id, $quotation->client_id == $client->id); ?>>
                                            <?php echo $client->nombre; ?>
                                            <?php if($client->empresa): ?>
                                                - <?php echo $client->empresa; ?>
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="client_id">
                                    <i class="fas fa-user me-2"></i>Cliente *
                                </label>
                                <?php if(form_error('client_id')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('client_id'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="date" 
                                       class="form-control <?php echo (form_error('quotation_date')) ? 'is-invalid' : ''; ?>" 
                                       id="quotation_date" 
                                       name="quotation_date" 
                                       value="<?php echo set_value('quotation_date', $quotation->quotation_date); ?>" 
                                       required>
                                <label for="quotation_date">
                                    <i class="fas fa-calendar me-2"></i>Fecha de Cotización *
                                </label>
                                <?php if(form_error('quotation_date')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('quotation_date'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Configuración de la Cotización -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2">
                                <i class="fas fa-cog me-2"></i>Configuración de la Cotización
                            </h6>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="number" 
                                       class="form-control <?php echo (form_error('validity_days')) ? 'is-invalid' : ''; ?>" 
                                       id="validity_days" 
                                       name="validity_days" 
                                       value="<?php echo set_value('validity_days', $quotation->validity_days); ?>" 
                                       min="1" 
                                       max="365" 
                                       required>
                                <label for="validity_days">
                                    <i class="fas fa-clock me-2"></i>Días de Vigencia *
                                </label>
                                <?php if(form_error('validity_days')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('validity_days'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <select class="form-select <?php echo (form_error('currency')) ? 'is-invalid' : ''; ?>" 
                                        id="currency" 
                                        name="currency" 
                                        required>
                                    <option value="MXN" <?php echo set_select('currency', 'MXN', $quotation->currency == 'MXN'); ?>>MXN - Peso Mexicano</option>
                                    <option value="USD" <?php echo set_select('currency', 'USD', $quotation->currency == 'USD'); ?>>USD - Dólar Estadounidense</option>
                                    <option value="EUR" <?php echo set_select('currency', 'EUR', $quotation->currency == 'EUR'); ?>>EUR - Euro</option>
                                </select>
                                <label for="currency">
                                    <i class="fas fa-money-bill me-2"></i>Moneda *
                                </label>
                                <?php if(form_error('currency')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('currency'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <select class="form-select <?php echo (form_error('payment_terms')) ? 'is-invalid' : ''; ?>" 
                                        id="payment_terms" 
                                        name="payment_terms" 
                                        required>
                                    <option value="credito" <?php echo set_select('payment_terms', 'credito'); ?>>credito</option>
                                    <option value="contado" <?php echo set_select('payment_terms', 'CONTADO'); ?>>contado</option>
                                    <option value="30 dias" <?php echo set_select('payment_terms', '30 DIAS'); ?>>30 días</option>
                                    <option value="60 dias" <?php echo set_select('payment_terms', '60 DIAS'); ?>>60 días</option>
                                    <option value="50% anticipo 50% aviso contra entrega" <?php echo set_select('payment_terms', '50% anticipo 50% aviso contra entrega'); ?>>50% anticipo 50%aviso contra entrega</option>
                                    <option value="por cordinar" <?php echo set_select('payment_terms', 'por cordinar'); ?>>por cordinar</option>
                                </select>
                                <label for="payment_terms">
                                    <i class="fas fa-credit-card me-2"></i>Condiciones de Pago *
                                </label>
                                <?php if(form_error('payment_terms')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('payment_terms'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('delivery_location')) ? 'is-invalid' : ''; ?>" 
                                       id="delivery_location" 
                                       name="delivery_location" 
                                       value="<?php echo set_value('delivery_location', $quotation->delivery_location); ?>" 
                                       required>
                                <label for="delivery_location">
                                    <i class="fas fa-map-marker-alt me-2"></i>Lugar de Entrega *
                                </label>
                                <?php if(form_error('delivery_location')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('delivery_location'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <select class="form-select <?php echo (form_error('brand')) ? 'is-invalid' : ''; ?>" 
                                        id="brand" 
                                        name="brand">
                                    <option value="">Seleccionar Marca</option>
                                    <?php if(isset($brands) && !empty($brands)): ?>
                                        <?php foreach($brands as $brand_item): ?>
                                            <option value="<?php echo htmlspecialchars($brand_item->name); ?>" 
                                                    <?php echo set_select('brand', $brand_item->name, (isset($quotation->brand) && $quotation->brand == $brand_item->name)); ?>>
                                                <?php echo htmlspecialchars($brand_item->name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <label for="brand">
                                    <i class="fas fa-tag me-2"></i>Marca
                                </label>
                                <?php if(form_error('brand')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('brand'); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    <?php if(isset($brands) && empty($brands)): ?>
                                        No hay marcas disponibles. <a href="<?php echo base_url('brands/create'); ?>">Crear marca</a>
                                    <?php else: ?>
                                        Selecciona una marca del catálogo
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="number" 
                                       class="form-control <?php echo (form_error('tax_rate')) ? 'is-invalid' : ''; ?>" 
                                       id="tax_rate" 
                                       name="tax_rate" 
                                       value="<?php echo set_value('tax_rate', $quotation->tax_rate); ?>" 
                                       step="0.01" 
                                       min="0" 
                                       max="100" 
                                       required>
                                <label for="tax_rate">
                                    <i class="fas fa-percentage me-2"></i>Tasa de Impuesto (%) *
                                </label>
                                <?php if(form_error('tax_rate')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('tax_rate'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <input type="number" 
                                       class="form-control <?php echo (form_error('discount_rate')) ? 'is-invalid' : ''; ?>" 
                                       id="discount_rate" 
                                       name="discount_rate" 
                                       value="<?php echo set_value('discount_rate', isset($quotation->discount_rate) ? $quotation->discount_rate : 0); ?>" 
                                       step="0.01" 
                                       min="0" 
                                       max="100">
                                <label for="discount_rate">
                                    <i class="fas fa-tag me-2"></i>Descuento (%)
                                </label>
                                <?php if(form_error('discount_rate')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('discount_rate'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    


                    <!-- Items de la Cotización -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2">
                                <i class="fas fa-list me-2"></i>Items de la Cotización
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="itemsTable">
                                    <thead class="table-primary">
                                        <tr>
                                            <th width="5%" class="text-center">#</th>
                                            <th width="30%">Descripción *</th>
                                            <th width="12%">Número de Parte</th>
                                            <th width="8%" class="text-center">Cantidad *</th>
                                            <th width="12%" class="text-end">Precio Unitario *</th>
                                            <th width="10%" class="text-end">Subtotal</th>
                                            <th width="13%">Tiempo de Entrega</th>
                                            <th width="10%" class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsTableBody">
                                        <!-- Los items se agregarán dinámicamente aquí -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-3">
                                <button type="button" class="btn btn-success" id="addItemBtn">
                                    <i class="fas fa-plus me-2"></i>Agregar Item
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Totales -->
                    <div class="row mb-4">
                        <div class="col-md-6 offset-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-8 text-end">
                                            <strong>Subtotal:</strong>
                                        </div>
                                        <div class="col-4 text-end">
                                            <span id="subtotalDisplay">$0.00</span>
                                        </div>
                                    </div>
                                    <div class="row mb-2" id="discountRow" style="display: none;">
                                        <div class="col-8 text-end">
                                            <strong class="text-success">Descuento (<span id="discountRateDisplay">0</span>%):</strong>
                                        </div>
                                        <div class="col-4 text-end">
                                            <span id="discountDisplay" class="text-success">$0.00</span>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-8 text-end">
                                            <strong>IVA (<span id="taxRateDisplay">16</span>%):</strong>
                                        </div>
                                        <div class="col-4 text-end">
                                            <span id="taxAmountDisplay">$0.00</span>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-8 text-end">
                                            <strong>Total:</strong>
                                        </div>
                                        <div class="col-4 text-end">
                                            <span id="totalDisplay" class="h5 text-primary">$0.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notas -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" 
                                          id="notes" 
                                          name="notes" 
                                          placeholder="Notas adicionales" 
                                          style="height: 100px"><?php echo set_value('notes', $quotation->notes); ?></textarea>
                                <label for="notes">
                                    <i class="fas fa-sticky-note me-2"></i>Notas Adicionales
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Imágenes de la Cotización -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2">
                                <i class="fas fa-images me-2"></i>Imágenes de la Cotización
                            </h6>
                            
                            <!-- Imágenes Existentes -->
                            <?php if(isset($existing_images) && !empty($existing_images)): ?>
                            <div class="mb-4">
                                <h6 class="text-secondary mb-3">
                                    <i class="fas fa-images me-2"></i>Imágenes Actuales
                                </h6>
                                <div class="row g-3" id="existingImages">
                                    <?php foreach($existing_images as $image): ?>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="card position-relative">
                                            <div class="text-center p-2">
                                                <img src="<?php echo base_url($image->image_path); ?>" 
                                                     class="card-img-top" 
                                                     style="height: 120px; object-fit: cover;" 
                                                     alt="<?php echo htmlspecialchars($image->image_name); ?>">
                                            </div>
                                            <div class="card-body p-2">
                                                <small class="text-muted d-block text-truncate" title="<?php echo htmlspecialchars($image->image_name); ?>">
                                                    <?php echo htmlspecialchars($image->image_name); ?>
                                                </small>
                                                <small class="text-muted">
                                                    <?php echo round($image->image_size / 1024, 1); ?> KB
                                                </small>
                                            </div>
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1" 
                                                    onclick="removeExistingImage(<?php echo $image->id; ?>, this)"
                                                    title="Eliminar imagen">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Subir Nuevas Imágenes -->
                            <div class="mb-3">
                                <label for="quotation_images" class="form-label">
                                    <i class="fas fa-upload me-2"></i>Agregar Nuevas Imágenes
                                </label>
                                <input type="file" 
                                       class="form-control" 
                                       id="quotation_images" 
                                       name="quotation_images[]" 
                                       multiple 
                                       accept="image/*"
                                       data-max-files="10"
                                       data-max-size="5242880">
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Puedes agregar hasta 10 imágenes adicionales (JPG, PNG, GIF). Tamaño máximo: 5MB por imagen.
                                </div>
                            </div>
                            
                            <!-- Vista previa de nuevas imágenes -->
                            <div id="imagePreview" class="row g-3" style="display: none;">
                                <!-- Las nuevas imágenes se mostrarán aquí -->
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="<?php echo base_url('cotizaciones'); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                        
                        <div>
                            <button type="reset" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-undo me-2"></i>Restablecer
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Actualizar Cotización
                            </button>
                        </div>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<!-- Estilos personalizados para la tabla de items -->
<style>
.item-row:hover {
    background-color: #f8f9fa !important;
}

.item-description,
.item-part-number {
    resize: vertical;
    min-height: 60px;
}

.item-quantity {
    font-weight: bold;
}

.item-unit-price {
    font-weight: bold;
}

.item-subtotal {
    font-size: 1.1em;
}

#itemsTable th {
    font-weight: 600;
    font-size: 0.9em;
}

#itemsTable td {
    vertical-align: middle;
    padding: 8px;
}

.form-control-sm {
    font-size: 0.875rem;
}

.input-group-sm .input-group-text {
    font-size: 0.875rem;
    padding: 0.25rem 0.5rem;
}
</style>

<!-- JavaScript para la funcionalidad de items -->
<script>
let itemCounter = 0;
let items = [];

// Función para inicializar el formulario
function initializeQuotationForm() {
    console.log('Inicializando formulario de edición...');
    
    // Verificar que jQuery esté funcionando
    if (typeof jQuery === 'undefined') {
        console.error('jQuery no está disponible en initializeQuotationForm');
        return;
    }
    
    // Verificar que jQuery esté completamente cargado
    if (typeof jQuery.fn === 'undefined' || typeof jQuery.fn.jquery === 'undefined') {
        console.error('jQuery no está completamente cargado');
        return;
    }
    
    console.log('jQuery está funcionando correctamente, versión:', jQuery.fn.jquery);
    
    // Cargar items existentes
    loadExistingItems();
    
    // Event listeners
    const addItemBtn = jQuery('#addItemBtn');
    console.log('Botón Agregar Item encontrado:', addItemBtn.length > 0);
    
    if (addItemBtn.length > 0) {
        addItemBtn.on('click', function() {
            console.log('Botón Agregar Item clickeado');
            addItem();
        });
    } else {
        console.error('Botón Agregar Item NO encontrado!');
    }
    
    jQuery('#tax_rate').on('input', calculateTotals);
    jQuery('#discount_rate').on('input', calculateTotals);
    
    // Prevenir envío del formulario con Enter
    jQuery('#editQuotationForm').on('keypress', function(e) {
        if (e.which === 13) { // 13 es el código de Enter
            e.preventDefault();
            return false;
        }
    });
    
    // Prevenir envío del formulario con Enter en todos los inputs
    jQuery('#editQuotationForm input, #editQuotationForm textarea, #editQuotationForm select').on('keypress', function(e) {
        if (e.which === 13) { // 13 es el código de Enter
            e.preventDefault();
            return false;
        }
    });
    
    // Validación del formulario
    jQuery('#editQuotationForm').submit(function(e) {
        if (items.length === 0) {
            e.preventDefault();
            alert('Debes agregar al menos un item a la cotización');
            return false;
        }
        
        // Validar que todos los campos requeridos estén llenos
        let valid = true;
        items.forEach(function(item, index) {
            if (!item.description || item.quantity === undefined || item.quantity === null || item.unit_price === undefined || item.unit_price === null) {
                valid = false;
                alert('Por favor completa todos los campos requeridos del item ' + (index + 1));
                return false;
            }
        });
        
        if (!valid) {
            e.preventDefault();
            return false;
        }
        
        // Crear campos ocultos para enviar los items
        createHiddenFields();
    });
    
    console.log('Formulario de edición inicializado correctamente');
}

// Función para cargar items existentes
function loadExistingItems() {
    console.log('Cargando items existentes...');
    <?php if(isset($quotation_items) && !empty($quotation_items)): ?>
        console.log('Items encontrados: <?php echo count($quotation_items); ?>');
        <?php 
        $items_data = [];
        foreach($quotation_items as $item) {
            $items_data[] = [
                'description' => $item->description,
                'part_number' => $item->part_number,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'delivery_time' => $item->delivery_time,
                'subtotal' => $item->quantity * $item->unit_price
            ];
        }
        ?>
        const existingItems = <?php echo json_encode($items_data); ?>;
        existingItems.forEach(function(itemData) {
            itemCounter++;
            const newItem = {
                id: itemCounter,
                description: itemData.description,
                part_number: itemData.part_number,
                quantity: itemData.quantity,
                unit_price: itemData.unit_price,
                delivery_time: itemData.delivery_time,
                subtotal: itemData.subtotal
            };
            console.log('Item cargado:', newItem);
            items.push(newItem);
        });
    <?php else: ?>
        console.log('No hay items existentes, agregando uno por defecto');
        // Si no hay items, agregar uno por defecto
        addItem();
    <?php endif; ?>
    
    console.log('Total de items cargados:', items.length);
    renderItems();
    updateItemNumbers();
    calculateTotals();
}

// Función para verificar y cargar jQuery si es necesario
function ensureJQuery() {
    if (typeof jQuery === 'undefined') {
        console.log('jQuery no está disponible, intentando cargar desde CDN...');
        
        // Crear script tag para jQuery
        const script = document.createElement('script');
        script.src = 'https://code.jquery.com/jquery-3.7.1.min.js';
        script.integrity = 'sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=';
        script.crossOrigin = 'anonymous';
        
        script.onload = function() {
            console.log('jQuery cargado exitosamente desde CDN');
            initializeAfterJQuery();
        };
        
        script.onerror = function() {
            console.error('Error cargando jQuery desde CDN');
            alert('Error: No se pudo cargar jQuery. Por favor verifica tu conexión a internet y recarga la página.');
        };
        
        document.head.appendChild(script);
    } else {
        console.log('jQuery ya está disponible, versión:', jQuery.fn.jquery);
        initializeAfterJQuery();
    }
}

// Función para inicializar después de que jQuery esté disponible
function initializeAfterJQuery() {
    // Esperar a que jQuery esté disponible y el DOM esté listo
    jQuery(document).ready(function() {
        console.log('jQuery está listo, inicializando formulario de edición...');
        console.log('jQuery version:', jQuery.fn.jquery);
        initializeQuotationForm();
    });
}

// Iniciar el proceso
ensureJQuery();

function addItem() {
    console.log('Función addItem ejecutada');
    itemCounter++;
    const item = {
        id: itemCounter,
        description: '',
        part_number: '',
        quantity: 1,
        unit_price: 0,
        delivery_time: '',
        subtotal: 0
    };
    
    console.log('Item creado:', item);
    items.push(item);
    console.log('Items totales:', items.length);
    
    renderItems();
    updateItemNumbers();
}

function removeItem(itemId) {
    if (items.length <= 1) {
        alert('Debe haber al menos un item en la cotización');
        return;
    }
    
    items = items.filter(item => item.id !== itemId);
    renderItems();
    updateItemNumbers();
    calculateTotals();
}

function renderItems() {
    console.log('Función renderItems ejecutada');
    const tbody = jQuery('#itemsTableBody');
    console.log('Tbody encontrado:', tbody.length > 0);
    
    tbody.empty();
    
    items.forEach(function(item) {
        const row = `
            <tr data-item-id="${item.id}" class="item-row">
                <td class="text-center align-middle">
                    <span class="badge bg-primary">${item.item_number}</span>
                </td>
                <td>
                    <textarea class="form-control form-control-sm item-description" 
                              rows="2" 
                              placeholder="Descripción detallada del producto/servicio"
                              onchange="updateItem(${item.id}, 'description', this.value)"
                              required>${item.description}</textarea>
                </td>
                <td>
                    <textarea class="form-control form-control-sm item-part-number" 
                              rows="2" 
                              placeholder="Código/SKU o número de parte"
                              onchange="updateItem(${item.id}, 'part_number', this.value)">${item.part_number}</textarea>
                </td>
                <td class="text-center">
                    <input type="number" 
                           class="form-control form-control-sm text-center item-quantity" 
                           value="${item.quantity}" 
                           min="0" 
                           step="0.01"
                           onchange="updateItem(${item.id}, 'quantity', parseInt(this.value))"
                           required>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">$</span>
                        <input type="number" 
                               class="form-control text-end item-unit-price" 
                               value="${item.unit_price}" 
                               min="0" 
                               step="0.01"
                               onchange="updateItem(${item.id}, 'unit_price', parseFloat(this.value))"
                               required>
                    </div>
                </td>
                <td class="text-end align-middle">
                    <span class="item-subtotal fw-bold text-success">$${item.subtotal.toFixed(2)}</span>
                </td>
                <td>
                    <input type="text" 
                           class="form-control form-control-sm item-delivery-time" 
                           value="${item.delivery_time}" 
                           placeholder="Ej: 15 días"
                           onchange="updateItem(${item.id}, 'delivery_time', this.value)">
                </td>
                <td class="text-center align-middle">
                    <button type="button" 
                            class="btn btn-sm btn-outline-danger" 
                            onclick="removeItem(${item.id})"
                            title="Eliminar item">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
    
    console.log('Items renderizados:', items.length);
    calculateTotals();
}

function updateItem(itemId, field, value) {
    const item = items.find(item => item.id === itemId);
    if (item) {
        item[field] = value;
        if (field === 'quantity' || field === 'unit_price') {
            item.subtotal = item.quantity * item.unit_price;
            updateItemSubtotal(itemId);
            calculateTotals();
        }
    }
}

function updateItemSubtotal(itemId) {
    const item = items.find(item => item.id === itemId);
    if (item) {
        const row = jQuery(`[data-item-id="${itemId}"]`);
        row.find('.item-subtotal').text('$' + item.subtotal.toFixed(2));
    }
}

function updateItemNumbers() {
    items.forEach(function(item, index) {
        item.item_number = index + 1;
    });
    renderItems();
}

function calculateTotals() {
    let subtotal = 0;
    items.forEach(function(item) {
        subtotal += item.quantity * item.unit_price;
    });
    
    const discountRate = parseFloat(jQuery('#discount_rate').val()) || 0;
    const discountAmount = (subtotal * discountRate) / 100;
    const subtotalAfterDiscount = subtotal - discountAmount;
    
    const taxRate = parseFloat(jQuery('#tax_rate').val()) || 0;
    const taxAmount = (subtotalAfterDiscount * taxRate) / 100;
    const total = subtotalAfterDiscount + taxAmount;
    
    jQuery('#subtotalDisplay').text('$' + subtotal.toFixed(2));
    jQuery('#discountDisplay').text('$' + discountAmount.toFixed(2));
    jQuery('#discountRateDisplay').text(discountRate);
    jQuery('#taxRateDisplay').text(taxRate);
    
    // Mostrar/ocultar fila de descuento
    if (discountRate > 0) {
        jQuery('#discountRow').show();
    } else {
        jQuery('#discountRow').hide();
    }
    jQuery('#taxAmountDisplay').text('$' + taxAmount.toFixed(2));
    jQuery('#totalDisplay').text('$' + total.toFixed(2));
}

function createHiddenFields() {
    // Remover campos ocultos existentes
    jQuery('.item-hidden-field').remove();
    
    // Crear campos ocultos para cada item
    items.forEach(function(item, index) {
        const form = jQuery('#editQuotationForm');
        
        // Descripción
        form.append('<input type="hidden" class="item-hidden-field" name="item_description[]" value="' + item.description + '">');
        
        // Número de parte
        form.append('<input type="hidden" class="item-hidden-field" name="item_part_number[]" value="' + item.part_number + '">');
        
        // Cantidad
        form.append('<input type="hidden" class="item-hidden-field" name="item_quantity[]" value="' + item.quantity + '">');
        
        // Precio unitario
        form.append('<input type="hidden" class="item-hidden-field" name="item_unit_price[]" value="' + item.unit_price + '">');
        
        // Tiempo de entrega
        form.append('<input type="hidden" class="item-hidden-field" name="item_delivery_time[]" value="' + item.delivery_time + '">');
    });
}

// Función para manejar vista previa de nuevas imágenes
function initializeImagePreview() {
    const fileInput = document.getElementById('quotation_images');
    const previewContainer = document.getElementById('imagePreview');
    
    if (!fileInput || !previewContainer) return;
    
    fileInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        const maxFiles = parseInt(fileInput.dataset.maxFiles) || 10;
        const maxSize = parseInt(fileInput.dataset.maxSize) || 5242880; // 5MB
        
        // Limpiar vista previa anterior
        previewContainer.innerHTML = '';
        previewContainer.style.display = 'none';
        
        if (files.length === 0) return;
        
        // Validar número de archivos
        if (files.length > maxFiles) {
            alert(`Máximo ${maxFiles} imágenes permitidas`);
            fileInput.value = '';
            return;
        }
        
        // Validar tamaño y tipo de archivos
        const validFiles = [];
        const errors = [];
        
        files.forEach((file, index) => {
            if (!file.type.startsWith('image/')) {
                errors.push(`El archivo ${file.name} no es una imagen válida`);
                return;
            }
            
            if (file.size > maxSize) {
                errors.push(`El archivo ${file.name} es demasiado grande (máximo 5MB)`);
                return;
            }
            
            validFiles.push(file);
        });
        
        if (errors.length > 0) {
            alert('Errores encontrados:\n' + errors.join('\n'));
            fileInput.value = '';
            return;
        }
        
        // Mostrar vista previa
        validFiles.forEach((file, index) => {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-md-3 col-sm-6 mb-3';
                
                col.innerHTML = `
                    <div class="card">
                        <div class="position-relative">
                            <img src="${e.target.result}" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Vista previa">
                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1" onclick="removeNewImagePreview(this, ${index})">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <small class="text-muted d-block">${file.name}</small>
                            <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                        </div>
                    </div>
                `;
                
                previewContainer.appendChild(col);
            };
            
            reader.readAsDataURL(file);
        });
        
        if (validFiles.length > 0) {
            previewContainer.style.display = 'block';
        }
    });
}

// Función para remover imagen nueva de vista previa
function removeNewImagePreview(button, index) {
    const fileInput = document.getElementById('quotation_images');
    const dt = new DataTransfer();
    const files = Array.from(fileInput.files);
    
    // Remover el archivo del índice especificado
    files.splice(index, 1);
    
    // Actualizar el input con los archivos restantes
    files.forEach(file => dt.items.add(file));
    fileInput.files = dt.files;
    
    // Disparar evento change para actualizar vista previa
    fileInput.dispatchEvent(new Event('change'));
}

// Función para eliminar imagen existente
function removeExistingImage(imageId, button) {
    if (confirm('¿Estás seguro de que quieres eliminar esta imagen?')) {
        // Crear un input hidden para indicar que esta imagen debe ser eliminada
        const deleteInput = document.createElement('input');
        deleteInput.type = 'hidden';
        deleteInput.name = 'delete_images[]';
        deleteInput.value = imageId;
        document.getElementById('editQuotationForm').appendChild(deleteInput);
        
        // Ocultar la tarjeta de imagen
        const card = button.closest('.col-md-3');
        card.style.display = 'none';
        
        // Mostrar mensaje de éxito
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-info alert-dismissible fade show';
        alertDiv.innerHTML = `
            <i class="fas fa-info-circle me-2"></i>
            La imagen será eliminada al guardar los cambios.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const container = document.querySelector('.card-body');
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto-ocultar después de 3 segundos
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }
}

// Auto-hide alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);

// Inicializar vista previa de imágenes cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    initializeImagePreview();
});
</script>

<?php
// Obtener el contenido del buffer
$content = ob_get_clean();

// Scripts específicos de la página
$page_scripts = "";

// Cargar el layout principal
$this->load->view('layouts/main_layout', array(
    'page_title' => $page_title,
    'page_type' => $page_type,
    'active_menu' => $active_menu,
    'page_header' => $page_header,
    'page_subtitle' => $page_subtitle,
    'page_icon' => $page_icon,
    'additional_css' => $additional_css,
    'page_scripts' => $page_scripts,
    'content' => $content
));
?>