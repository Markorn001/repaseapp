<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Gestión de Solicitudes de Compra';
$page_type = 'tables';
$active_menu = 'ordenes';
$page_header = isset($title) ? $title : 'Gestión de Solicitudes de Compra';
$page_subtitle = 'Lista de todas las solicitudes de compra';
$page_icon = 'fas fa-shopping-cart';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// CSS personalizado
$custom_css = "
<style>
.order-type-badge {
    font-size: 0.875rem;
    padding: 0.375rem 0.75rem;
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

        <!-- Formulario de Búsqueda -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-search me-2"></i>Filtros de Búsqueda
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="<?php echo base_url('orders'); ?>" class="row g-3">
                    <div class="col-md-2">
                        <label for="search" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Número de solicitud, cotización..." 
                               value="<?php echo isset($search_params['search']) ? htmlspecialchars($search_params['search']) : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="order_type" class="form-label">Tipo de Solicitud</label>
                        <select class="form-select" id="order_type" name="order_type">
                            <option value="">Todos</option>
                            <option value="international" <?php echo (isset($search_params['order_type']) && $search_params['order_type'] == 'international') ? 'selected' : ''; ?>>Internacional (OP)</option>
                            <option value="national" <?php echo (isset($search_params['order_type']) && $search_params['order_type'] == 'national') ? 'selected' : ''; ?>>Nacional (OC)</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label for="date_from" class="form-label">Desde</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" 
                               value="<?php echo isset($search_params['date_from']) ? $search_params['date_from'] : ''; ?>">
                    </div>
                    <div class="col-md-1">
                        <label for="date_to" class="form-label">Hasta</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" 
                               value="<?php echo isset($search_params['date_to']) ? $search_params['date_to'] : ''; ?>">
                    </div>
                    <?php 
                    $user_role = $this->session->userdata('role');
                    if($user_role === 'supervisor' || $user_role === 'admin'): ?>
                    <div class="col-md-2">
                        <label for="vendedor" class="form-label">Vendedor</label>
                        <select class="form-select" id="vendedor" name="vendedor">
                            <option value="">Todos los vendedores</option>
                            <?php if(isset($vendedores) && !empty($vendedores)): ?>
                                <?php foreach($vendedores as $vendedor): ?>
                                    <option value="<?php echo $vendedor->id; ?>" 
                                            <?php echo (isset($search_params['vendedor']) && $search_params['vendedor'] == $vendedor->id) ? 'selected' : ''; ?>>
                                        <?php echo $vendedor->full_name; ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-<?php echo ($user_role === 'supervisor' || $user_role === 'admin') ? '2' : '3'; ?> d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>Buscar
                        </button>
                        <a href="<?php echo base_url('orders'); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Limpiar
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información de resultados -->
        <?php if(isset($search_params['search']) || isset($search_params['order_type']) || isset($search_params['date_from']) || isset($search_params['date_to']) || isset($search_params['vendedor'])): ?>
            <div class="alert alert-info mb-3">
                <i class="fas fa-info-circle me-2"></i>
                Mostrando <?php echo count($orders); ?> de <?php echo $total_orders; ?> solicitudes de compra
            </div>
        <?php endif; ?>

        <!-- Tabla de solicitudes -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Lista de Solicitudes de Compra
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Número de Solicitud</th>
                                <th>Número de Cotización</th>
                                <th>Tipo</th>
                                <th>Cliente</th>
                                <th>Empresa</th>
                                <th>Marca</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Creado por</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($orders && count($orders) > 0): ?>
                                <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-primary"><?php echo $order->order_number; ?></strong>
                                        </td>
                                        <td>
                                            <span class="text-muted"><?php echo $order->quotation_number; ?></span>
                                        </td>
                                        <td>
                                            <?php if($order->order_type == 'international'): ?>
                                                <span class="badge bg-primary order-type-badge">
                                                    <i class="fas fa-globe-americas me-1"></i>Internacional (OP)
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-success order-type-badge">
                                                    <i class="fas fa-map-marker-alt me-1"></i>Nacional (OC)
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo $order->client_name; ?></strong>
                                            <?php if($order->client_contact): ?>
                                                <br><small class="text-muted">
                                                    <i class="fas fa-phone me-1"></i><?php echo $order->client_contact; ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($order->client_company): ?>
                                                <?php echo $order->client_company; ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(isset($order->brand) && $order->brand): ?>
                                                <span class="badge bg-info text-dark">
                                                    <i class="fas fa-tag me-1"></i><?php echo $order->brand; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($order->quotation_date)); ?>
                                        </td>
                                        <td>
                                            <strong>$<?php echo number_format($order->total, 2); ?></strong>
                                            <br><small class="text-muted"><?php echo $order->currency; ?></small>
                                        </td>
                                        <td>
                                            <small class="text-muted"><?php echo $order->created_by_name; ?></small>
                                            <br><small class="text-muted">
                                                <?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo base_url('orders/edit/' . $order->id); ?>" 
                                                   class="btn btn-sm btn-outline-warning" title="Editar - Asignar Proveedor">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="<?php echo base_url('orders/view/' . $order->id); ?>" 
                                                   class="btn btn-sm btn-outline-primary" title="Ver Solicitud">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo base_url('orders/excel/' . $order->id); ?>" 
                                                   class="btn btn-sm btn-outline-success" title="Descargar Excel">
                                                    <i class="fas fa-file-excel"></i>
                                                </a>
                                                <a href="<?php echo base_url('orders/pdf/' . $order->id); ?>" 
                                                   class="btn btn-sm btn-outline-danger" title="Ver PDF" target="_blank">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted">No se encontraron solicitudes de compra</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <?php if($total_pages > 1): ?>
                    <nav aria-label="Paginación de solicitudes">
                        <ul class="pagination justify-content-center mt-3">
                            <?php
                            $query_params = http_build_query($search_params);
                            $base_url_pagination = base_url('orders') . ($query_params ? '?' . $query_params . '&' : '?');
                            
                            // Botón anterior
                            if($current_page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo $base_url_pagination . 'page=' . ($current_page - 1); ?>">
                                        <i class="fas fa-chevron-left"></i> Anterior
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <!-- Números de página -->
                            <?php for($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                                <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?php echo $base_url_pagination . 'page=' . $i; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <!-- Botón siguiente -->
                            <?php if($current_page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo $base_url_pagination . 'page=' . ($current_page + 1); ?>">
                                        Siguiente <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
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

