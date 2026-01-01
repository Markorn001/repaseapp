<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Editar Cliente';
$page_type = 'forms';
$active_menu = 'clientes';
$page_header = isset($title) ? $title : 'Editar Cliente';
$page_subtitle = 'Modifica la información del cliente';
$page_icon = 'fas fa-user-edit';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// Iniciar el buffer de salida
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-edit me-2"></i>Editar Cliente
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

                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo form_open('clients/edit/' . $client->id, ['id' => 'editClientForm']); ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('nombre')) ? 'is-invalid' : ''; ?>" 
                                       id="nombre" 
                                       name="nombre" 
                                       value="<?php echo set_value('nombre', $client->nombre); ?>" 
                                       placeholder="Nombre Completo" 
                                       required>
                                <label for="nombre">
                                    <i class="fas fa-user me-2"></i>Nombre Completo *
                                </label>
                                <?php if(form_error('nombre')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('nombre'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('empresa')) ? 'is-invalid' : ''; ?>" 
                                       id="empresa" 
                                       name="empresa" 
                                       value="<?php echo set_value('empresa', $client->empresa); ?>" 
                                       placeholder="Nombre de la Empresa">
                                <label for="empresa">
                                    <i class="fas fa-building me-2"></i>Empresa
                                </label>
                                <?php if(form_error('empresa')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('empresa'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('contacto')) ? 'is-invalid' : ''; ?>" 
                                       id="contacto" 
                                       name="contacto" 
                                       value="<?php echo set_value('contacto', $client->contacto); ?>" 
                                       placeholder="Número de Teléfono">
                                <label for="contacto">
                                    <i class="fas fa-phone me-2"></i>Contacto
                                </label>
                                <?php if(form_error('contacto')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('contacto'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="email" 
                                       class="form-control <?php echo (form_error('email')) ? 'is-invalid' : ''; ?>" 
                                       id="email" 
                                       name="email" 
                                       value="<?php echo set_value('email', $client->email); ?>" 
                                       placeholder="Correo Electrónico">
                                <label for="email">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <?php if(form_error('email')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('email'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select <?php echo (form_error('origen')) ? 'is-invalid' : ''; ?>" 
                                        id="origen" 
                                        name="origen">
                                    <option value="">Seleccionar Origen</option>
                                    <option value="WhatsApp" <?php echo set_select('origen', 'WhatsApp', ($client->origen == 'WhatsApp')); ?>>
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </option>
                                    <option value="Facebook" <?php echo set_select('origen', 'Facebook', ($client->origen == 'Facebook')); ?>>
                                        <i class="fab fa-facebook"></i> Facebook
                                    </option>
                                    <option value="Instagram" <?php echo set_select('origen', 'Instagram', ($client->origen == 'Instagram')); ?>>
                                        <i class="fab fa-instagram"></i> Instagram
                                    </option>
                                    <option value="Referido" <?php echo set_select('origen', 'Referido', ($client->origen == 'Referido')); ?>>
                                        <i class="fas fa-user-friends"></i> Referido
                                    </option>
                                    <option value="Sitio Web" <?php echo set_select('origen', 'Sitio Web', ($client->origen == 'Sitio Web')); ?>>
                                        <i class="fas fa-globe"></i> Sitio Web
                                    </option>
                                    <option value="Otro" <?php echo set_select('origen', 'Otro', ($client->origen == 'Otro')); ?>>
                                        <i class="fas fa-ellipsis-h"></i> Otro
                                    </option>
                                </select>
                                <label for="origen">
                                    <i class="fas fa-tag me-2"></i>Origen
                                </label>
                                <?php if(form_error('origen')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('origen'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="status" name="status">
                                    <option value="active" <?php echo ($client->status == 'active') ? 'selected' : ''; ?>>
                                        Activo
                                    </option>
                                    <option value="inactive" <?php echo ($client->status == 'inactive') ? 'selected' : ''; ?>>
                                        Inactivo
                                    </option>
                                </select>
                                <label for="status">
                                    <i class="fas fa-toggle-on me-2"></i>Estado
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Direcciones de Envío -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2">
                                <i class="fas fa-truck me-2"></i>Direcciones de Envío
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" 
                                          id="shipping_address_1" 
                                          name="shipping_address_1" 
                                          placeholder="Dirección de envío 1" 
                                          style="height: 120px"><?php echo set_value('shipping_address_1', isset($client->shipping_address_1) ? $client->shipping_address_1 : ''); ?></textarea>
                                <label for="shipping_address_1">
                                    <i class="fas fa-map-marker-alt me-2"></i>Dirección de Envío 1
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" 
                                          id="shipping_address_2" 
                                          name="shipping_address_2" 
                                          placeholder="Dirección de envío 2" 
                                          style="height: 120px"><?php echo set_value('shipping_address_2', isset($client->shipping_address_2) ? $client->shipping_address_2 : ''); ?></textarea>
                                <label for="shipping_address_2">
                                    <i class="fas fa-map-marker-alt me-2"></i>Dirección de Envío 2
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="preferred_shipping_address" name="preferred_shipping_address">
                                    <option value="" <?php echo set_select('preferred_shipping_address', '', (!isset($client->preferred_shipping_address) || $client->preferred_shipping_address === null)); ?>>Seleccionar preferida</option>
                                    <option value="1" <?php echo set_select('preferred_shipping_address', '1', (isset($client->preferred_shipping_address) && (string)$client->preferred_shipping_address === '1')); ?>>Dirección 1</option>
                                    <option value="2" <?php echo set_select('preferred_shipping_address', '2', (isset($client->preferred_shipping_address) && (string)$client->preferred_shipping_address === '2')); ?>>Dirección 2</option>
                                </select>
                                <label for="preferred_shipping_address">
                                    <i class="fas fa-star me-2"></i>Dirección Preferida
                                </label>
                                <div class="form-text">
                                    Si se selecciona, la mercancía será enviada a esta dirección.
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if(isset($vendedores) && !empty($vendedores)): ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="assigned_vendedor" name="assigned_vendedor">
                                    <option value="">Sin asignar</option>
                                    <?php foreach($vendedores as $vendedor): ?>
                                        <option value="<?php echo $vendedor->id; ?>" <?php echo set_select('assigned_vendedor', $vendedor->id, ($client->user_id == $vendedor->id)); ?>>
                                            <?php echo $vendedor->full_name; ?> (<?php echo $vendedor->username; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="assigned_vendedor">
                                    <i class="fas fa-user-tie me-2"></i>Asignar a Vendedor
                                </label>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Opcional: Cambia la asignación del cliente a otro vendedor
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($this->session->userdata('role') === 'admin' || $this->session->userdata('role') === 'supervisor'): ?>
                    <!-- Sección de Autorización de Crédito (Solo Admin/Supervisor) -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary border-bottom pb-2">
                                <i class="fas fa-credit-card me-2"></i>Autorización de Crédito
                                <small class="text-muted">(Solo Administradores y Supervisores)</small>
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="credit_authorized" 
                                       name="credit_authorized"
                                       value="1"
                                       <?php echo (isset($client->credit_authorized) && $client->credit_authorized) ? 'checked' : ''; ?>
                                       onchange="toggleCreditAmount()">
                                <label class="form-check-label" for="credit_authorized">
                                    <i class="fas fa-check-circle me-2"></i>Cliente tiene crédito autorizado
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="number" 
                                       class="form-control" 
                                       id="credit_amount" 
                                       name="credit_amount" 
                                       value="<?php echo set_value('credit_amount', isset($client->credit_amount) ? $client->credit_amount : ''); ?>" 
                                       placeholder="Monto del crédito"
                                       min="0"
                                       step="0.01"
                                       <?php echo (!isset($client->credit_authorized) || !$client->credit_authorized) ? 'disabled' : ''; ?>>
                                <label for="credit_amount">
                                    <i class="fas fa-dollar-sign me-2"></i>Monto del Crédito Autorizado
                                </label>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Monto máximo de crédito autorizado para este cliente
                                </div>
                            </div>
                        </div>
                        <?php if(isset($client->credit_authorized_by) && $client->credit_authorized_by): ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Crédito autorizado por:</strong> 
                                <?php echo isset($client->credit_authorized_by_name) ? $client->credit_authorized_by_name : 'Usuario ID: ' . $client->credit_authorized_by; ?>
                                <?php if(isset($client->credit_authorized_at)): ?>
                                    <br><strong>Fecha de autorización:</strong> <?php echo date('d/m/Y H:i', strtotime($client->credit_authorized_at)); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="form-floating mb-3">
                        <textarea class="form-control <?php echo (form_error('observaciones')) ? 'is-invalid' : ''; ?>" 
                                  id="observaciones" 
                                  name="observaciones" 
                                  placeholder="Observaciones adicionales" 
                                  style="height: 100px"><?php echo set_value('observaciones', $client->observaciones); ?></textarea>
                        <label for="observaciones">
                            <i class="fas fa-sticky-note me-2"></i>Observaciones
                        </label>
                        <?php if(form_error('observaciones')): ?>
                            <div class="invalid-feedback">
                                <?php echo form_error('observaciones'); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control" 
                                       id="created_at" 
                                       value="<?php echo date('d/m/Y H:i', strtotime($client->created_at)); ?>" 
                                       readonly>
                                <label for="created_at">
                                    <i class="fas fa-calendar-plus me-2"></i>Fecha de Creación
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control" 
                                       id="updated_at" 
                                       value="<?php echo ($client->updated_at) ? date('d/m/Y H:i', strtotime($client->updated_at)) : 'Nunca'; ?>" 
                                       readonly>
                                <label for="updated_at">
                                    <i class="fas fa-edit me-2"></i>Última Actualización
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="<?php echo base_url('clients'); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                        
                        <div>
                            <button type="reset" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-undo me-2"></i>Restablecer
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<?php
// Obtener el contenido del buffer
$content = ob_get_clean();

// Scripts específicos de la página
$page_scripts = "
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Validación del formulario
    document.getElementById('editClientForm').addEventListener('submit', function(e) {
        const nombre = document.getElementById('nombre').value.trim();
        const email = document.getElementById('email').value.trim();
        
        if (nombre.length < 3) {
            e.preventDefault();
            alert('El nombre debe tener al menos 3 caracteres');
            return false;
        }
        
        if (email && !isValidEmail(email)) {
            e.preventDefault();
            alert('Por favor ingresa un email válido');
            return false;
        }
    });
    
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    // Función para habilitar/deshabilitar el campo de monto de crédito
    function toggleCreditAmount() {
        const creditAuthorizedCheckbox = document.getElementById('credit_authorized');
        const creditAmountField = document.getElementById('credit_amount');
        
        if (creditAuthorizedCheckbox && creditAmountField) {
            if (creditAuthorizedCheckbox.checked) {
                creditAmountField.disabled = false;
                creditAmountField.focus();
            } else {
                creditAmountField.disabled = true;
                creditAmountField.value = '';
            }
        }
    }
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
    'page_scripts' => $page_scripts,
    'content' => $content
));
?>
