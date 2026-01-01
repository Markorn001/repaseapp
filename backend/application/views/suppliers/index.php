<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Gestión de Proveedores';
$page_type = 'tables';
$active_menu = 'proveedores';
$page_header = isset($title) ? $title : 'Gestión de Proveedores';
$page_subtitle = 'Administra el catálogo de proveedores';
$page_icon = 'fas fa-truck-loading';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// JavaScript adicional
$additional_js = ['dataTables.bootstrap5.min.js', 'dataTables.responsive.min.js'];

// Iniciar el buffer de salida
ob_start();
?>

<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-truck-loading me-2"></i><?php echo $page_header; ?>
            </h1>
            <p class="text-muted mb-0"><?php echo $page_subtitle; ?></p>
        </div>
        <div>
            <a href="<?php echo base_url('suppliers/create'); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nuevo Proveedor
            </a>
        </div>
    </div>

    <!-- Alertas -->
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

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-primary">
                    <i class="fas fa-truck-loading"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number"><?php echo $stats['total']; ?></h3>
                    <p class="stats-label">Total Proveedores</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number"><?php echo $stats['active']; ?></h3>
                    <p class="stats-label">Activos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-info">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number"><?php echo $stats['with_email']; ?></h3>
                    <p class="stats-label">Con Email</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-warning">
                    <i class="fas fa-globe"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number"><?php echo $stats['with_website']; ?></h3>
                    <p class="stats-label">Con Sitio Web</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Barra de búsqueda -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?php echo base_url('suppliers/search'); ?>" method="GET" class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control" name="q" placeholder="Buscar por nombre, contacto, RFC o notas..." value="">
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-2"></i>Buscar
                    </button>
                    <a href="<?php echo base_url('suppliers'); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-undo me-2"></i>Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de proveedores -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>Lista de Proveedores
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="suppliersTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Empresa</th>
                            <th>Contacto</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Ciudad</th>
                            <th>Estado</th>
                            <th>País</th>
                            <th>Marcas</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($suppliers as $supplier): ?>
                        <tr>
                            <td><?php echo $supplier->id; ?></td>
                            <td>
                                <strong><?php echo $supplier->company_name; ?></strong>
                                <?php if($supplier->rfc): ?>
                                    <br><small class="text-muted">RFC: <?php echo $supplier->rfc; ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo $supplier->contact_name ?: '<span class="text-muted">-</span>'; ?>
                            </td>
                            <td>
                                <?php if($supplier->email_1): ?>
                                    <div><a href="mailto:<?php echo $supplier->email_1; ?>" class="text-decoration-none">
                                        <i class="fas fa-envelope me-1"></i><?php echo $supplier->email_1; ?>
                                    </a></div>
                                <?php endif; ?>
                                <?php if($supplier->email_2): ?>
                                    <div><a href="mailto:<?php echo $supplier->email_2; ?>" class="text-decoration-none">
                                        <i class="fas fa-envelope me-1"></i><?php echo $supplier->email_2; ?>
                                    </a></div>
                                <?php endif; ?>
                                <?php if($supplier->email_3): ?>
                                    <div><a href="mailto:<?php echo $supplier->email_3; ?>" class="text-decoration-none">
                                        <i class="fas fa-envelope me-1"></i><?php echo $supplier->email_3; ?>
                                    </a></div>
                                <?php endif; ?>
                                <?php if(!$supplier->email_1 && !$supplier->email_2 && !$supplier->email_3): ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($supplier->phone): ?>
                                    <a href="tel:<?php echo $supplier->phone; ?>" class="text-decoration-none">
                                        <i class="fas fa-phone me-1"></i><?php echo $supplier->phone; ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $supplier->city ?: '<span class="text-muted">-</span>'; ?></td>
                            <td><?php echo $supplier->state ?: '<span class="text-muted">-</span>'; ?></td>
                            <td>
                                <span class="badge bg-primary"><?php echo $supplier->country; ?></span>
                            </td>
                            <td>
                                <?php if($supplier->brands): ?>
                                    <?php 
                                    $brands_array = explode(',', $supplier->brands);
                                    foreach($brands_array as $brand):
                                        $brand = trim($brand);
                                        if($brand):
                                    ?>
                                        <span class="badge bg-info me-1 mb-1"><?php echo htmlspecialchars($brand); ?></span>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($supplier->status == 'active'): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo base_url('suppliers/view/' . $supplier->id); ?>" 
                                       class="btn btn-sm btn-outline-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo base_url('suppliers/edit/' . $supplier->id); ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if($supplier->status == 'active'): ?>
                                        <a href="<?php echo base_url('suppliers/change_status/' . $supplier->id . '/inactive'); ?>" 
                                           class="btn btn-sm btn-outline-secondary" title="Desactivar"
                                           onclick="return confirm('¿Estás seguro de desactivar este proveedor?')">
                                            <i class="fas fa-pause"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo base_url('suppliers/change_status/' . $supplier->id . '/active'); ?>" 
                                           class="btn btn-sm btn-outline-success" title="Activar">
                                            <i class="fas fa-play"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?php echo base_url('suppliers/delete/' . $supplier->id); ?>" 
                                       class="btn btn-sm btn-outline-danger" title="Eliminar"
                                       onclick="return confirm('¿Estás seguro de eliminar este proveedor? Esta acción no se puede deshacer.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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
        $('#suppliersTable').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 25,
            order: [[0, 'desc']],
            responsive: {
                details: {
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function(row) {
                            var data = row.data();
                            return 'Detalles de: ' + data[1];
                        }
                    }),
                    renderer: $.fn.dataTable.Responsive.renderer.tableAll()
                }
            },
            columnDefs: [
                { targets: [0], width: '50px' },
                { targets: [1], width: '200px' },
                { targets: [2], width: '150px' },
                { targets: [3], width: '200px' },
                { targets: [4], width: '120px' },
                { targets: [5], width: '100px' },
                { targets: [6], width: '100px' },
                { targets: [7], width: '100px' },
                { targets: [8], width: '150px' },
                { targets: [9], width: '80px' },
                { targets: [10], width: '250px', orderable: false }
            ]
        });
    });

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
    'additional_js' => $additional_js,
    'page_scripts' => $page_scripts,
    'content' => $content
));
?>





