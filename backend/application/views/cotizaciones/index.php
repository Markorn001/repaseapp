<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Gestión de Cotizaciones';
$page_type = 'tables';
$active_menu = 'cotizaciones';
$page_header = isset($title) ? $title : 'Gestión de Cotizaciones';
$page_subtitle = 'Lista de todas las cotizaciones';
$page_icon = 'fas fa-file-invoice';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// CSS personalizado para el select de estado
$custom_css = "
<style>
.status-select {
    font-size: 0.875rem;
    padding: 0.25rem 0.5rem;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    background-color: #fff;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.status-select:focus {
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.status-select option {
    padding: 0.5rem;
}

/* Asegurar que el select se vea bien en la tabla */
.table td .status-select {
    margin: 0;
    vertical-align: middle;
    display: inline-block;
}

/* Estilo específico para la columna de estado */
.table td:nth-child(6) {
    text-align: center;
    vertical-align: middle;
}

/* Hacer que el select se centre en la celda */
.table td .status-select {
    margin: 0 auto;
}

/* Estilos para los filtros por columna en el thead */
thead .table-secondary th {
    padding: 8px;
    background-color: #f8f9fa !important;
}

thead .table-secondary th input,
thead .table-secondary th select {
    font-size: 0.875rem;
    border: 1px solid #dee2e6;
}

thead .table-secondary th input:focus,
thead .table-secondary th select:focus {
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

thead .table-secondary th button {
    white-space: nowrap;
}

/* Estilos para el modal de selección de tipo de orden */
#internationalCard, #nationalCard {
    transition: all 0.3s ease;
    border-color: #dee2e6 !important;
}

#internationalCard:hover {
    border-color: #0d6efd !important;
    box-shadow: 0 0.5rem 1rem rgba(13, 110, 253, 0.25);
    transform: translateY(-2px);
}

#nationalCard:hover {
    border-color: #198754 !important;
    box-shadow: 0 0.5rem 1rem rgba(25, 135, 84, 0.25);
    transform: translateY(-2px);
}

#internationalCard.selected {
    border-color: #0d6efd !important;
    background-color: rgba(13, 110, 253, 0.1);
    box-shadow: 0 0.5rem 1rem rgba(13, 110, 253, 0.25);
}

#nationalCard.selected {
    border-color: #198754 !important;
    background-color: rgba(25, 135, 84, 0.1);
    box-shadow: 0 0.5rem 1rem rgba(25, 135, 84, 0.25);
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

        <?php if($this->session->flashdata('image_delete_success')): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-images me-2"></i>
                <?php echo $this->session->flashdata('image_delete_success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('image_delete_error')): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $this->session->flashdata('image_delete_error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Botones de Acción -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <a href="<?php echo base_url('cotizaciones/create'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Crear Nueva Cotización
                </a>
            </div>
            <div>
                <a href="<?php echo base_url('cotizaciones/export_excel?' . http_build_query($search_params)); ?>" 
                   class="btn btn-success" 
                   title="Descargar lista en Excel">
                    <i class="fas fa-file-excel me-2"></i>Exportar a Excel
                </a>
            </div>
        </div>

        <!-- Formulario de Búsqueda -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-search me-2"></i>Filtros de Búsqueda
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="<?php echo base_url('cotizaciones'); ?>" class="row g-3">
                    <div class="col-md-2">
                        <label for="search" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Número, cliente, empresa..." 
                               value="<?php echo isset($search_params['search']) ? htmlspecialchars($search_params['search']) : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="part_number" class="form-label">Número de Parte</label>
                        <input type="text" class="form-control" id="part_number" name="part_number" 
                               placeholder="Código/SKU..." 
                               value="<?php echo isset($search_params['part_number']) ? htmlspecialchars($search_params['part_number']) : ''; ?>">
                    </div>
                    <div class="col-md-1">
                        <label for="status" class="form-label">Estado</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Todos</option>
                            <option value="draft" <?php echo (isset($search_params['status']) && $search_params['status'] == 'draft') ? 'selected' : ''; ?>>Borrador</option>
                            <option value="sent" <?php echo (isset($search_params['status']) && $search_params['status'] == 'sent') ? 'selected' : ''; ?>>Enviada</option>
                            <option value="approved" <?php echo (isset($search_params['status']) && $search_params['status'] == 'approved') ? 'selected' : ''; ?>>Aprobada</option>
                            <option value="rejected" <?php echo (isset($search_params['status']) && $search_params['status'] == 'rejected') ? 'selected' : ''; ?>>Rechazada</option>
                            <option value="expired" <?php echo (isset($search_params['status']) && $search_params['status'] == 'expired') ? 'selected' : ''; ?>>Expirada</option>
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
                        <a href="<?php echo base_url('cotizaciones'); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Limpiar
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información de resultados -->
        <?php if(isset($search_params['search']) || isset($search_params['part_number']) || isset($search_params['status']) || isset($search_params['date_from']) || isset($search_params['date_to']) || isset($search_params['vendedor'])): ?>
            <div class="alert alert-info mb-3">
                <i class="fas fa-info-circle me-2"></i>
                Mostrando <?php echo count($quotations); ?> de <?php echo $total_quotations; ?> cotizaciones
                <?php if(isset($search_params['search']) && !empty($search_params['search'])): ?>
                    para "<strong><?php echo htmlspecialchars($search_params['search']); ?></strong>"
                <?php endif; ?>
                <?php if(isset($search_params['part_number']) && !empty($search_params['part_number'])): ?>
                    con número de parte "<strong><?php echo htmlspecialchars($search_params['part_number']); ?></strong>"
                <?php endif; ?>
                <?php if(isset($search_params['status']) && !empty($search_params['status'])): ?>
                    con estado "<strong><?php echo $search_params['status']; ?></strong>"
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Información de permisos por rol -->
        <?php 
        $user_role = $this->session->userdata('role');
        if($user_role === 'vendedor'): ?>
            <div class="alert alert-warning mb-3">
                <i class="fas fa-user me-2"></i>
                <strong>Vista de Vendedor:</strong> Solo puedes ver las cotizaciones que has creado.
            </div>
        <?php elseif($user_role === 'supervisor'): ?>
            <div class="alert alert-success mb-3">
                <i class="fas fa-eye me-2"></i>
                <strong>Vista de Supervisor:</strong> Puedes ver todas las cotizaciones del sistema.
            </div>
        <?php endif; ?>

        <!-- Tabla de cotizaciones -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>
                    <?php 
                    $user_role = $this->session->userdata('role');
                    if($user_role === 'vendedor'): 
                        echo 'Mis Cotizaciones';
                    else: 
                        echo 'Lista de Cotizaciones';
                    endif; 
                    ?>
                </h5>
            </div>
            <div class="card-body">
                <!-- Scroll horizontal superior para navegación -->
                <div class="table-scroll-top">
                    <div class="scroll-indicator">
                        <i class="fas fa-arrows-alt-h me-2"></i>
                        <span>Desliza horizontalmente para ver todas las columnas</span>
                    </div>
                    <div class="column-indicators">
                        <div class="column-indicator" data-column="0">Número</div>
                        <div class="column-indicator" data-column="1">Cliente</div>
                        <div class="column-indicator" data-column="2">Empresa</div>
                        <div class="column-indicator" data-column="3">Marca</div>
                        <div class="column-indicator" data-column="4">Fecha</div>
                        <div class="column-indicator" data-column="5">Total</div>
                        <div class="column-indicator" data-column="6">Estado</div>
                        <div class="column-indicator" data-column="7">Creado por</div>
                        <div class="column-indicator" data-column="8">Acciones</div>
                    </div>
                </div>
                
                <!-- Contenedor principal de la tabla con scroll -->
                <div class="table-container">
                    <div class="table-responsive" id="tableWrapper">
                        <table class="table table-bordered table-hover" id="cotizacionesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Número</th>
                                    <th>Cliente</th>
                                    <th>Empresa</th>
                                    <th>Marca</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Creado por</th>
                                    <th>Acciones</th>
                                </tr>
                                <!-- Fila de filtros -->
                                <tr class="table-secondary">
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="filter-numero" 
                                               placeholder="Buscar..." title="Filtrar por número de cotización"
                                               value="<?php echo isset($search_params['filter_numero']) ? htmlspecialchars($search_params['filter_numero']) : ''; ?>">
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="filter-cliente" 
                                               placeholder="Buscar..." title="Filtrar por cliente"
                                               value="<?php echo isset($search_params['filter_cliente']) ? htmlspecialchars($search_params['filter_cliente']) : ''; ?>">
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="filter-empresa" 
                                               placeholder="Buscar..." title="Filtrar por empresa"
                                               value="<?php echo isset($search_params['filter_empresa']) ? htmlspecialchars($search_params['filter_empresa']) : ''; ?>">
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="filter-marca" 
                                               placeholder="Buscar..." title="Filtrar por marca"
                                               value="<?php echo isset($search_params['filter_marca']) ? htmlspecialchars($search_params['filter_marca']) : ''; ?>">
                                    </th>
                                    <th>
                                        <?php
                                        // Convertir fecha al formato YYYY-MM-DD para el input date
                                        $fecha_value = '';
                                        if (isset($search_params['filter_fecha']) && !empty($search_params['filter_fecha'])) {
                                            // Intentar convertir de DD/MM/YYYY a YYYY-MM-DD
                                            $fecha_parts = explode('/', $search_params['filter_fecha']);
                                            if (count($fecha_parts) == 3) {
                                                $fecha_value = $fecha_parts[2] . '-' . $fecha_parts[1] . '-' . $fecha_parts[0];
                                            } else {
                                                // Si ya está en formato YYYY-MM-DD
                                                $fecha_value = $search_params['filter_fecha'];
                                            }
                                        }
                                        ?>
                                        <input type="date" class="form-control form-control-sm" id="filter-fecha" 
                                               title="Filtrar por fecha"
                                               value="<?php echo htmlspecialchars($fecha_value); ?>">
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="filter-total" 
                                               placeholder="Buscar..." title="Filtrar por total"
                                               value="<?php echo isset($search_params['filter_total']) ? htmlspecialchars($search_params['filter_total']) : ''; ?>">
                                    </th>
                                    <th>
                                        <select class="form-select form-select-sm" id="filter-estado" title="Filtrar por estado">
                                            <option value="">Todos</option>
                                            <option value="draft" <?php echo (isset($search_params['filter_estado']) && $search_params['filter_estado'] == 'draft') ? 'selected' : ''; ?>>Borrador</option>
                                            <option value="sent" <?php echo (isset($search_params['filter_estado']) && $search_params['filter_estado'] == 'sent') ? 'selected' : ''; ?>>Enviada</option>
                                            <option value="approved" <?php echo (isset($search_params['filter_estado']) && $search_params['filter_estado'] == 'approved') ? 'selected' : ''; ?>>Aprobada</option>
                                            <option value="rejected" <?php echo (isset($search_params['filter_estado']) && $search_params['filter_estado'] == 'rejected') ? 'selected' : ''; ?>>Rechazada</option>
                                            <option value="expired" <?php echo (isset($search_params['filter_estado']) && $search_params['filter_estado'] == 'expired') ? 'selected' : ''; ?>>Expirada</option>
                                        </select>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control form-control-sm" id="filter-creado" 
                                               placeholder="Buscar..." title="Filtrar por creador"
                                               value="<?php echo isset($search_params['filter_creado']) ? htmlspecialchars($search_params['filter_creado']) : ''; ?>">
                                    </th>
                                    <th>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-primary" id="applyFiltersBtn" title="Aplicar filtros">
                                                <i class="fas fa-filter"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="clearFiltersBtn" title="Limpiar filtros">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if($quotations && count($quotations) > 0): ?>
                                <?php foreach($quotations as $quotation): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo $quotation->quotation_number; ?></strong>
                                        </td>
                                        <td>
                                            <strong><?php echo $quotation->client_name; ?></strong>
                                            <?php if($quotation->client_contact): ?>
                                                <br><small class="text-muted">
                                                    <i class="fas fa-phone me-1"></i><?php echo $quotation->client_contact; ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($quotation->client_company): ?>
                                                <span class="text-decoration-none"><?php echo $quotation->client_company; ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(isset($quotation->brand) && $quotation->brand): ?>
                                                <span class="badge bg-info text-dark">
                                                    <i class="fas fa-tag me-1"></i><?php echo $quotation->brand; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($quotation->quotation_date)); ?>
                                            <br><small class="text-muted">
                                                <?php echo $quotation->validity_days; ?> días
                                            </small>
                                        </td>
                                        <td>
                                            <strong>$<?php echo number_format($quotation->total, 2); ?></strong>
                                            <br><small class="text-muted"><?php echo $quotation->currency; ?></small>
                                        </td>
                                        <td>
                                            <select class="form-select form-select-sm status-select" 
                                                    data-quotation-id="<?php echo $quotation->id; ?>" 
                                                    title="Cambiar Estado"
                                                    style="width: auto; min-width: 120px;">
                                                <option value="draft" <?php echo $quotation->status == 'draft' ? 'selected' : ''; ?>>
                                                    📝 Borrador
                                                </option>
                                                <option value="sent" <?php echo $quotation->status == 'sent' ? 'selected' : ''; ?>>
                                                    📤 Enviada
                                                </option>
                                                <option value="approved" <?php echo $quotation->status == 'approved' ? 'selected' : ''; ?>>
                                                    ✅ Aprobada
                                                </option>
                                                <option value="rejected" <?php echo $quotation->status == 'rejected' ? 'selected' : ''; ?>>
                                                    ❌ Rechazada
                                                </option>
                                                <option value="expired" <?php echo $quotation->status == 'expired' ? 'selected' : ''; ?>>
                                                    ⏰ Expirada
                                                </option>
                                            </select>
                                        </td>
                                        <td>
                                            <small class="text-muted"><?php echo $quotation->created_by_name; ?></small>
                                            <?php if(isset($quotation->created_by_phone) && !empty($quotation->created_by_phone)): ?>
                                                <br><small class="text-muted">
                                                    <i class="fas fa-phone me-1"></i><?php echo $quotation->created_by_phone; ?>
                                                </small>
                                            <?php endif; ?>
                                            <br><small class="text-muted">
                                                <?php echo date('d/m/Y H:i', strtotime($quotation->created_at)); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo base_url('cotizaciones/edit/' . $quotation->id); ?>" 
                                                   class="btn btn-sm btn-outline-primary" title="Editar Cotización">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button"
                                                   class="btn btn-sm btn-outline-secondary btn-notas"
                                                   title="Notas internas"
                                                   data-quotation-id="<?php echo $quotation->id; ?>"
                                                   data-quotation-number="<?php echo htmlspecialchars($quotation->quotation_number); ?>">
                                                    <i class="fas fa-sticky-note"></i>
                                                </button>
                                                <a href="<?php echo base_url('pdf_generator/quotation/' . $quotation->id); ?>" 
                                                   class="btn btn-sm btn-outline-success" title="Generar PDF" target="_blank">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                                <?php 
                                                $user_role = $this->session->userdata('role');
                                                $user_id = $this->session->userdata('user_id');
                                                $can_delete = ($user_role === 'supervisor' || $user_role === 'admin' || 
                                                             ($user_role === 'vendedor' && $quotation->created_by == $user_id));
                                                if ($can_delete): ?>
                                                <a href="<?php echo base_url('cotizaciones/delete/' . $quotation->id); ?>" 
                                                   class="btn btn-sm btn-outline-danger" title="Eliminar"
                                                   onclick="return confirm('¿Estás seguro de eliminar la cotización #<?php echo $quotation->quotation_number; ?>?\n\nEsta acción no se puede deshacer y eliminará permanentemente:\n- La cotización\n- Todos los items asociados\n\n¿Continuar?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        <i class="fas fa-info-circle me-2"></i>No hay cotizaciones registradas
                                    </td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Paginación -->
                <?php if($total_pages > 1): ?>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Mostrando <?php echo (($current_page - 1) * $per_page) + 1; ?> a 
                            <?php echo min($current_page * $per_page, $total_quotations); ?> de 
                            <?php echo $total_quotations; ?> resultados
                        </div>
                        
                        <nav aria-label="Paginación de cotizaciones">
                            <ul class="pagination pagination-sm mb-0">
                                <!-- Botón Anterior -->
                                <?php if($current_page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo base_url('cotizaciones?' . http_build_query(array_merge($search_params, ['page' => $current_page - 1]))); ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled">
                                        <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                                    </li>
                                <?php endif; ?>
                                
                                <!-- Números de página -->
                                <?php
                                $start_page = max(1, $current_page - 2);
                                $end_page = min($total_pages, $current_page + 2);
                                
                                // Mostrar primera página si no está en el rango
                                if($start_page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo base_url('cotizaciones?' . http_build_query(array_merge($search_params, ['page' => 1]))); ?>">1</a>
                                    </li>
                                    <?php if($start_page > 2): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php for($i = $start_page; $i <= $end_page; $i++): ?>
                                    <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="<?php echo base_url('cotizaciones?' . http_build_query(array_merge($search_params, ['page' => $i]))); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <!-- Mostrar última página si no está en el rango -->
                                <?php if($end_page < $total_pages): ?>
                                    <?php if($end_page < $total_pages - 1): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo base_url('cotizaciones?' . http_build_query(array_merge($search_params, ['page' => $total_pages]))); ?>">
                                            <?php echo $total_pages; ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <!-- Botón Siguiente -->
                                <?php if($current_page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo base_url('cotizaciones?' . http_build_query(array_merge($search_params, ['page' => $current_page + 1]))); ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li class="page-item disabled">
                                        <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Notas Internas (solo frontend) -->
<div class="modal fade" id="notesModal" tabindex="-1" aria-labelledby="notesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notesModalLabel"><i class="fas fa-sticky-note me-2"></i>Notas internas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="notesQuotationId" value="">
                <div class="mb-2 text-muted small" id="notesQuotationMeta"></div>
                <textarea id="notesTextarea" class="form-control" rows="8" placeholder="Escribe tus notas internas aquí..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="saveNotesBtn"><i class="fas fa-save me-1"></i>Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para seleccionar tipo de orden al aprobar -->
<div class="modal fade" id="approveOrderModal" tabindex="-1" aria-labelledby="approveOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="approveOrderModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Seleccionar Tipo de Orden
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-4">Selecciona el tipo de orden para esta cotización aprobada:</p>
                <input type="hidden" id="approveQuotationId" value="">
                <input type="hidden" id="approveQuotationStatusSelect" value="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card h-100 border-2" style="cursor: pointer;" id="internationalCard">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-globe-americas fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Internacional</h5>
                                <p class="card-text text-muted mb-0">Prefijo: <strong>OP</strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 border-2" style="cursor: pointer;" id="nationalCard">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-map-marker-alt fa-3x text-success mb-3"></i>
                                <h5 class="card-title">Nacional</h5>
                                <p class="card-text text-muted mb-0">Prefijo: <strong>OC</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancelar
                </button>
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
        
        // Sincronizar scroll horizontal entre indicador superior y tabla
        function syncScroll() {
            const tableWrapper = document.getElementById('tableWrapper');
            const scrollTop = document.querySelector('.table-scroll-top');
            
            if (tableWrapper && scrollTop) {
                // Sincronizar scroll del indicador superior con la tabla
                scrollTop.addEventListener('scroll', function() {
                    tableWrapper.scrollLeft = scrollTop.scrollLeft;
                });
                
                // Sincronizar scroll de la tabla con el indicador superior
                tableWrapper.addEventListener('scroll', function() {
                    scrollTop.scrollLeft = tableWrapper.scrollLeft;
                });
            }
        }
        
        // Función para navegar a una columna específica
        function scrollToColumn(columnIndex) {
            const tableWrapper = document.getElementById('tableWrapper');
            const table = document.getElementById('cotizacionesTable');
            
            if (tableWrapper && table) {
                const firstRow = table.querySelector('tbody tr:first-child');
                if (firstRow) {
                    const cells = firstRow.querySelectorAll('td');
                    if (cells[columnIndex]) {
                        const cell = cells[columnIndex];
                        const cellLeft = cell.offsetLeft;
                        const cellWidth = cell.offsetWidth;
                        const containerWidth = tableWrapper.offsetWidth;
                        
                        // Calcular la posición de scroll para centrar la columna
                        const scrollLeft = cellLeft - (containerWidth / 2) + (cellWidth / 2);
                        
                        // Hacer scroll suave
                        tableWrapper.scrollTo({
                            left: Math.max(0, scrollLeft),
                            behavior: 'smooth'
                        });
                    }
                }
            }
        }
        
        // Función para actualizar indicadores activos
        function updateActiveIndicators() {
            const tableWrapper = document.getElementById('tableWrapper');
            const indicators = document.querySelectorAll('.column-indicator');
            
            if (tableWrapper && indicators.length > 0) {
                const scrollLeft = tableWrapper.scrollLeft;
                const containerWidth = tableWrapper.offsetWidth;
                const table = document.getElementById('cotizacionesTable');
                
                if (table) {
                    const firstRow = table.querySelector('tbody tr:first-child');
                    if (firstRow) {
                        const cells = firstRow.querySelectorAll('td');
                        
                        indicators.forEach((indicator, index) => {
                            if (cells[index]) {
                                const cellLeft = cells[index].offsetLeft;
                                const cellRight = cellLeft + cells[index].offsetWidth;
                                const visibleLeft = scrollLeft;
                                const visibleRight = scrollLeft + containerWidth;
                                
                                // Verificar si la columna está visible
                                const isVisible = cellLeft < visibleRight && cellRight > visibleLeft;
                                const isPartiallyVisible = cellLeft < visibleLeft && cellRight > visibleLeft;
                                
                                indicator.classList.toggle('active', isVisible || isPartiallyVisible);
                            }
                        });
                    }
                }
            }
        }
        
        // Inicializar funcionalidades de scroll
        function initScrollFeatures() {
            syncScroll();
            
            // Agregar event listeners a los indicadores de columnas
            document.querySelectorAll('.column-indicator').forEach((indicator, index) => {
                indicator.addEventListener('click', function() {
                    scrollToColumn(index);
                });
            });
            
            // Actualizar indicadores cuando se hace scroll
            const tableWrapper = document.getElementById('tableWrapper');
            if (tableWrapper) {
                tableWrapper.addEventListener('scroll', updateActiveIndicators);
            }
            
            // Actualizar indicadores inicialmente
            updateActiveIndicators();
        }
        
        // Inicializar funcionalidades de scroll
        initScrollFeatures();
        
        // Manejo del cambio de estado con select
        $('.status-select').on('change', function() {
            const quotationId = $(this).data('quotation-id');
            const newStatus = $(this).val();
            const currentStatus = $(this).closest('tr').find('.badge').text().trim();
            const select = $(this);
            
            // Obtener el texto del estado seleccionado
            const statusTexts = {
                'draft': 'Borrador',
                'sent': 'Enviada', 
                'approved': 'Aprobada',
                'rejected': 'Rechazada',
                'expired': 'Expirada'
            };
            
            const newStatusText = statusTexts[newStatus] || newStatus;
            
            if (currentStatus === newStatusText) {
                return; // No hacer nada si es el mismo estado
            }
            
            // Si se está aprobando, mostrar modal para seleccionar tipo de orden
            if (newStatus === 'approved') {
                // Guardar información en inputs ocultos del modal
                $('#approveQuotationId').val(quotationId);
                $('#approveQuotationStatusSelect').val(select.attr('id') || '');
                
                // Mostrar modal
                const approveModal = new bootstrap.Modal(document.getElementById('approveOrderModal'));
                approveModal.show();
                
                // Limpiar selecciones previas
                $('#internationalCard, #nationalCard').removeClass('selected');
                
                // Manejar selección de Internacional
                $('#internationalCard').off('click').on('click', function() {
                    $(this).addClass('selected');
                    $('#nationalCard').removeClass('selected');
                    setTimeout(function() {
                        approveOrder('international', 'OP', quotationId, select);
                        approveModal.hide();
                    }, 200);
                });
                
                // Manejar selección de Nacional
                $('#nationalCard').off('click').on('click', function() {
                    $(this).addClass('selected');
                    $('#internationalCard').removeClass('selected');
                    setTimeout(function() {
                        approveOrder('national', 'OC', quotationId, select);
                        approveModal.hide();
                    }, 200);
                });
                
                // Restaurar valor si se cierra el modal sin seleccionar
                $('#approveOrderModal').on('hidden.bs.modal', function() {
                    select.val(select.data('original-value'));
                });
                
                return;
            }
            
            // Para otros estados, confirmar y proceder normalmente
            if (confirm('¿Estás seguro de cambiar el estado de esta cotización a \"' + newStatusText + '\"?')) {
                // Hacer la petición AJAX
                $.ajax({
                    url: '" . base_url("cotizaciones/change_status/") . "' + quotationId + '/' + newStatus,
                    type: 'GET',
                    success: function(response) {
                        // Recargar la página para mostrar el cambio
                        location.reload();
                    },
                    error: function() {
                        alert('Error al cambiar el estado. Por favor intenta de nuevo.');
                        // Restaurar el valor anterior
                        select.val(select.data('original-value'));
                    }
                });
            } else {
                // Restaurar el valor anterior si cancela
                select.val(select.data('original-value'));
            }
        });
        
        // Función para aprobar con tipo de orden
        function approveOrder(orderType, prefix, quotationId, select) {
            // Hacer la petición AJAX con el tipo de orden
            $.ajax({
                url: '" . base_url("cotizaciones/change_status/") . "' + quotationId + '/approved',
                type: 'POST',
                data: {
                    order_type: orderType,
                    order_prefix: prefix
                },
                success: function(response) {
                    // Recargar la página para mostrar el cambio
                    location.reload();
                },
                error: function() {
                    alert('Error al aprobar la cotización. Por favor intenta de nuevo.');
                    // Restaurar el valor anterior
                    select.val(select.data('original-value'));
                }
            });
        }
        
        // Guardar el valor original al cargar
        $('.status-select').each(function() {
            $(this).data('original-value', $(this).val());
        });

        // Notas internas (solo frontend con localStorage)
        const modalElement = document.getElementById('notesModal');
        const notesModal = new bootstrap.Modal(modalElement, { backdrop: true, focus: true });
        const textarea = document.getElementById('notesTextarea');
        const hiddenId = document.getElementById('notesQuotationId');
        const meta = document.getElementById('notesQuotationMeta');
        const saveBtn = document.getElementById('saveNotesBtn');

        function storageKeyFor(id) {
            return 'quotation_notes_' + id;
        }

        // Abrir modal al hacer clic en botón Notas
        $(document).on('click', '.btn-notas', function() {
            const qId = $(this).data('quotation-id');
            const qNumber = $(this).data('quotation-number');
            hiddenId.value = qId;
            meta.textContent = 'Cotización #' + qNumber + ' (ID: ' + qId + ')';
            const existing = localStorage.getItem(storageKeyFor(qId)) || '';
            textarea.value = existing;
            notesModal.show();
        });

        // Autofocus cuando el modal está visible
        modalElement.addEventListener('shown.bs.modal', function () {
            textarea.focus();
        });

        // Guardar notas en localStorage
        saveBtn.addEventListener('click', function() {
            const qId = hiddenId.value;
            localStorage.setItem(storageKeyFor(qId), textarea.value);
            const originalHtml = saveBtn.innerHTML;
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class=\'fas fa-check me-1\'></i>Guardado';
            setTimeout(function(){
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalHtml;
                notesModal.hide();
            }, 600);
        });
        
        // Funcionalidad de filtros por columna
        function applyFilters() {
            const filters = {
                filter_numero: $('#filter-numero').val(),
                filter_cliente: $('#filter-cliente').val(),
                filter_empresa: $('#filter-empresa').val(),
                filter_marca: $('#filter-marca').val(),
                filter_fecha: $('#filter-fecha').val(),
                filter_total: $('#filter-total').val(),
                filter_estado: $('#filter-estado').val(),
                filter_creado: $('#filter-creado').val()
            };
            
            // Construir URL con todos los filtros
            const currentParams = new URLSearchParams(window.location.search);
            const newParams = new URLSearchParams();
            
            // Mantener otros parámetros existentes
            currentParams.forEach((value, key) => {
                if (!key.startsWith('filter_') && key !== 'page') {
                    newParams.set(key, value);
                }
            });
            
            // Agregar nuevos filtros
            Object.keys(filters).forEach(key => {
                if (filters[key]) {
                    newParams.set(key, filters[key]);
                }
            });
            
            // Redirigir a la URL con los filtros aplicados
            window.location.href = '" . base_url("cotizaciones") . "?' + newParams.toString();
        }
        
        function clearFilters() {
            window.location.href = '" . base_url("cotizaciones") . "';
        }
        
        // Event listeners para los botones de filtro
        $('#applyFiltersBtn').on('click', applyFilters);
        $('#clearFiltersBtn').on('click', clearFilters);
        
        // Permitir aplicar filtros con Enter
        $('.filter-item input, .filter-item select').on('keypress', function(e) {
            if (e.which === 13) { // Enter
                applyFilters();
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
    'page_scripts' => $page_scripts,
    'content' => $content . $custom_css
));
?>
