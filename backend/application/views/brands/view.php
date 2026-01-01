<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Ver Marca';
$page_type = 'tables';
$active_menu = 'marcas';
$page_header = isset($title) ? $title : 'Ver Marca';
$page_subtitle = 'Detalles de la marca';
$page_icon = 'fas fa-tags';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// Iniciar el buffer de salida
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tags me-2"></i>Detalles de la Marca
                </h5>
                <div>
                    <a href="<?php echo base_url('brands/edit/' . $brand->id); ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                    <a href="<?php echo base_url('brands'); ?>" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Información de la Marca -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="fas fa-tag me-2"></i>Información de la Marca
                        </h6>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-tag text-primary me-2"></i>
                            <strong>Nombre:</strong>
                            <p><?php echo htmlspecialchars($brand->name); ?></p>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-toggle-on text-primary me-2"></i>
                            <strong>Estado:</strong>
                            <?php if($brand->status == 'active'): ?>
                                <p><span class="badge bg-success">Activa</span></p>
                            <?php else: ?>
                                <p><span class="badge bg-secondary">Inactiva</span></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if($brand->description): ?>
                    <div class="col-md-12 mb-3">
                        <div class="info-item">
                            <i class="fas fa-align-left text-primary me-2"></i>
                            <strong>Descripción:</strong>
                            <p><?php echo nl2br(htmlspecialchars($brand->description)); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Información del Sistema -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="fas fa-info-circle me-2"></i>Información del Sistema
                        </h6>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-calendar text-muted me-2"></i>
                            <strong>Fecha de Creación:</strong>
                            <p><?php echo date('d/m/Y H:i', strtotime($brand->created_at)); ?></p>
                        </div>
                    </div>
                    
                    <?php if($brand->updated_at): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-sync text-muted me-2"></i>
                            <strong>Última Actualización:</strong>
                            <p><?php echo date('d/m/Y H:i', strtotime($brand->updated_at)); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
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



