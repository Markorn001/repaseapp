<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Editar Marca';
$page_type = 'forms';
$active_menu = 'marcas';
$page_header = isset($title) ? $title : 'Editar Marca';
$page_subtitle = 'Modificar información de la marca';
$page_icon = 'fas fa-tags';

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
                    <i class="fas fa-edit me-2"></i>Editar Marca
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

                <?php echo form_open('brands/edit/' . $brand->id, ['id' => 'editBrandForm']); ?>
                    
                    <!-- Información de la Marca -->
                    <h6 class="text-primary border-bottom pb-2 mb-3">
                        <i class="fas fa-tag me-2"></i>Información de la Marca
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('name')) ? 'is-invalid' : ''; ?>" 
                                       id="name" 
                                       name="name" 
                                       value="<?php echo set_value('name', $brand->name); ?>" 
                                       placeholder="Nombre de la Marca" 
                                       required>
                                <label for="name">
                                    <i class="fas fa-tag me-2"></i>Nombre de la Marca *
                                </label>
                                <?php if(form_error('name')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    El nombre debe ser único
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control <?php echo (form_error('description')) ? 'is-invalid' : ''; ?>" 
                                          id="description" 
                                          name="description" 
                                          placeholder="Descripción" 
                                          style="height: 120px"><?php echo set_value('description', $brand->description); ?></textarea>
                                <label for="description">
                                    <i class="fas fa-align-left me-2"></i>Descripción
                                </label>
                                <?php if(form_error('description')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('description'); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Descripción opcional de la marca
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-toggle-on me-2"></i>Estado
                                </label>
                                <select class="form-select <?php echo (form_error('status')) ? 'is-invalid' : ''; ?>" 
                                        id="status" 
                                        name="status">
                                    <option value="active" <?php echo set_select('status', 'active', ($brand->status == 'active')); ?>>
                                        Activa
                                    </option>
                                    <option value="inactive" <?php echo set_select('status', 'inactive', ($brand->status == 'inactive')); ?>>
                                        Inactiva
                                    </option>
                                </select>
                                <?php if(form_error('status')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('status'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="<?php echo base_url('brands'); ?>" class="btn btn-secondary">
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



