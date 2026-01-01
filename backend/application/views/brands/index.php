<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Gestión de Marcas';
$page_type = 'tables';
$active_menu = 'marcas';
$page_header = isset($title) ? $title : 'Gestión de Marcas';
$page_subtitle = 'Administra el catálogo de marcas';
$page_icon = 'fas fa-tags';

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
                <i class="fas fa-tags me-2"></i><?php echo $page_header; ?>
            </h1>
            <p class="text-muted mb-0"><?php echo $page_subtitle; ?></p>
        </div>
        <div>
            <a href="<?php echo base_url('brands/create'); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nueva Marca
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
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-primary">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number"><?php echo $stats['total']; ?></h3>
                    <p class="stats-label">Total Marcas</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number"><?php echo $stats['active']; ?></h3>
                    <p class="stats-label">Activas</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-secondary">
                    <i class="fas fa-pause-circle"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number"><?php echo $stats['inactive']; ?></h3>
                    <p class="stats-label">Inactivas</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Barra de búsqueda -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?php echo base_url('brands/search'); ?>" method="GET" class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control" name="q" placeholder="Buscar por nombre o descripción..." value="">
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-2"></i>Buscar
                    </button>
                    <a href="<?php echo base_url('brands'); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-undo me-2"></i>Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de marcas -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>Lista de Marcas
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="brandsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Fecha Creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($brands as $brand): ?>
                        <tr>
                            <td><?php echo $brand->id; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($brand->name); ?></strong>
                            </td>
                            <td>
                                <?php echo $brand->description ? htmlspecialchars($brand->description) : '<span class="text-muted">-</span>'; ?>
                            </td>
                            <td>
                                <?php if($brand->status == 'active'): ?>
                                    <span class="badge bg-success">Activa</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactiva</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo date('d/m/Y', strtotime($brand->created_at)); ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo base_url('brands/view/' . $brand->id); ?>" 
                                       class="btn btn-sm btn-outline-info" title="Ver">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo base_url('brands/edit/' . $brand->id); ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if($brand->status == 'active'): ?>
                                        <a href="<?php echo base_url('brands/change_status/' . $brand->id . '/inactive'); ?>" 
                                           class="btn btn-sm btn-outline-secondary" title="Desactivar"
                                           onclick="return confirm('¿Estás seguro de desactivar esta marca?')">
                                            <i class="fas fa-pause"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo base_url('brands/change_status/' . $brand->id . '/active'); ?>" 
                                           class="btn btn-sm btn-outline-success" title="Activar">
                                            <i class="fas fa-play"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?php echo base_url('brands/delete/' . $brand->id); ?>" 
                                       class="btn btn-sm btn-outline-danger" title="Eliminar"
                                       onclick="return confirm('¿Estás seguro de eliminar esta marca? Esta acción no se puede deshacer.')">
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
        $('#brandsTable').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 25,
            order: [[1, 'asc']],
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
                { targets: [2], width: '300px' },
                { targets: [3], width: '100px' },
                { targets: [4], width: '120px' },
                { targets: [5], width: '250px', orderable: false }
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



