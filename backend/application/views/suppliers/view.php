<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Ver Proveedor';
$page_type = 'tables';
$active_menu = 'proveedores';
$page_header = isset($title) ? $title : 'Ver Proveedor';
$page_subtitle = 'Detalles del proveedor';
$page_icon = 'fas fa-truck-loading';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// Iniciar el buffer de salida
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-truck-loading me-2"></i>Detalles del Proveedor
                </h5>
                <div>
                    <a href="<?php echo base_url('suppliers/edit/' . $supplier->id); ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                    <a href="<?php echo base_url('suppliers'); ?>" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Información de Empresa -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="fas fa-building me-2"></i>Información de la Empresa
                        </h6>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-building text-primary me-2"></i>
                            <strong>Nombre de la Empresa:</strong>
                            <p><?php echo $supplier->company_name; ?></p>
                        </div>
                    </div>
                    
                    <?php if($supplier->rfc): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-id-card text-primary me-2"></i>
                            <strong>RFC:</strong>
                            <p><?php echo $supplier->rfc; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-toggle-on text-primary me-2"></i>
                            <strong>Estado:</strong>
                            <?php if($supplier->status == 'active'): ?>
                                <p><span class="badge bg-success">Activo</span></p>
                            <?php else: ?>
                                <p><span class="badge bg-secondary">Inactivo</span></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Información de Contacto -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="fas fa-user me-2"></i>Información de Contacto
                        </h6>
                    </div>
                    
                    <?php if($supplier->contact_name): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-user text-primary me-2"></i>
                            <strong>Nombre del Contacto:</strong>
                            <p><?php echo $supplier->contact_name; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($supplier->phone): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <strong>Teléfono:</strong>
                            <p><a href="tel:<?php echo $supplier->phone; ?>" class="text-decoration-none"><?php echo $supplier->phone; ?></a></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Dirección -->
                <?php if($supplier->city || $supplier->state || $supplier->country): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>Dirección
                        </h6>
                    </div>
                    
                    <?php if($supplier->city): ?>
                    <div class="col-md-4 mb-3">
                        <div class="info-item">
                            <i class="fas fa-city text-primary me-2"></i>
                            <strong>Ciudad:</strong>
                            <p><?php echo $supplier->city; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($supplier->state): ?>
                    <div class="col-md-4 mb-3">
                        <div class="info-item">
                            <i class="fas fa-map text-primary me-2"></i>
                            <strong>Estado:</strong>
                            <p><?php echo $supplier->state; ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($supplier->country): ?>
                    <div class="col-md-4 mb-3">
                        <div class="info-item">
                            <i class="fas fa-globe text-primary me-2"></i>
                            <strong>País:</strong>
                            <p><span class="badge bg-primary"><?php echo $supplier->country; ?></span></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Información de Contacto Digital -->
                <?php if($supplier->email_1 || $supplier->email_2 || $supplier->email_3 || $supplier->website): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="fas fa-envelope me-2"></i>Contacto Digital
                        </h6>
                    </div>
                    
                    <?php if($supplier->email_1): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <strong>Email Principal:</strong>
                            <p><a href="mailto:<?php echo $supplier->email_1; ?>" class="text-decoration-none"><?php echo $supplier->email_1; ?></a></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($supplier->email_2): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <strong>Email Secundario:</strong>
                            <p><a href="mailto:<?php echo $supplier->email_2; ?>" class="text-decoration-none"><?php echo $supplier->email_2; ?></a></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($supplier->email_3): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            <strong>Email Adicional:</strong>
                            <p><a href="mailto:<?php echo $supplier->email_3; ?>" class="text-decoration-none"><?php echo $supplier->email_3; ?></a></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($supplier->website): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-globe text-primary me-2"></i>
                            <strong>Página Web:</strong>
                            <p><a href="<?php echo $supplier->website; ?>" target="_blank" class="text-decoration-none"><?php echo $supplier->website; ?></a></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Marcas -->
                <?php if($supplier->brands): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="fas fa-tags me-2"></i>Marcas que Maneja
                        </h6>
                    </div>
                    
                    <div class="col-12">
                        <?php 
                        $brands_array = explode(',', $supplier->brands);
                        foreach($brands_array as $brand):
                            $brand = trim($brand);
                            if($brand):
                        ?>
                            <span class="badge bg-info me-2 mb-2" style="font-size: 14px;">
                                <?php echo htmlspecialchars($brand); ?>
                            </span>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Notas -->
                <?php if($supplier->notes): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">
                            <i class="fas fa-sticky-note me-2"></i>Notas
                        </h6>
                    </div>
                    
                    <div class="col-12">
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($supplier->notes)); ?></p>
                    </div>
                </div>
                <?php endif; ?>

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
                            <p><?php echo date('d/m/Y H:i', strtotime($supplier->created_at)); ?></p>
                        </div>
                    </div>
                    
                    <?php if($supplier->updated_at): ?>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <i class="fas fa-sync text-muted me-2"></i>
                            <strong>Última Actualización:</strong>
                            <p><?php echo date('d/m/Y H:i', strtotime($supplier->updated_at)); ?></p>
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





