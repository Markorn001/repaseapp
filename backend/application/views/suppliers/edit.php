<?php
// Configuración del layout
$page_title = isset($title) ? $title : 'Editar Proveedor';
$page_type = 'forms';
$active_menu = 'proveedores';
$page_header = isset($title) ? $title : 'Editar Proveedor';
$page_subtitle = 'Modifica la información del proveedor';
$page_icon = 'fas fa-truck-loading';

// CSS adicional específico para esta página
$additional_css = ['utilities.css'];

// Iniciar el buffer de salida
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>Editar Proveedor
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

                <?php echo form_open('suppliers/edit/' . $supplier->id, ['id' => 'editSupplierForm']); ?>
                    
                    <!-- Información de Empresa -->
                    <h6 class="text-primary border-bottom pb-2 mb-3">
                        <i class="fas fa-building me-2"></i>Información de la Empresa
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('company_name')) ? 'is-invalid' : ''; ?>" 
                                       id="company_name" 
                                       name="company_name" 
                                       value="<?php echo set_value('company_name', $supplier->company_name); ?>" 
                                       placeholder="Nombre de la Empresa" 
                                       required>
                                <label for="company_name">
                                    <i class="fas fa-building me-2"></i>Nombre de la Empresa *
                                </label>
                                <?php if(form_error('company_name')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('company_name'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('rfc')) ? 'is-invalid' : ''; ?>" 
                                       id="rfc" 
                                       name="rfc" 
                                       value="<?php echo set_value('rfc', $supplier->rfc); ?>" 
                                       placeholder="RFC/TAXID">
                                <label for="rfc">
                                    <i class="fas fa-id-card me-2"></i>RFC/TAXID
                                </label>
                                <?php if(form_error('rfc')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('rfc'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Contacto -->
                    <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">
                        <i class="fas fa-user me-2"></i>Información de Contacto
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('contact_name')) ? 'is-invalid' : ''; ?>" 
                                       id="contact_name" 
                                       name="contact_name" 
                                       value="<?php echo set_value('contact_name', $supplier->contact_name); ?>" 
                                       placeholder="Nombre del Contacto">
                                <label for="contact_name">
                                    <i class="fas fa-user me-2"></i>Nombre del Contacto
                                </label>
                                <?php if(form_error('contact_name')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('contact_name'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="tel" 
                                       class="form-control <?php echo (form_error('phone')) ? 'is-invalid' : ''; ?>" 
                                       id="phone" 
                                       name="phone" 
                                       value="<?php echo set_value('phone', $supplier->phone); ?>" 
                                       placeholder="Teléfono">
                                <label for="phone">
                                    <i class="fas fa-phone me-2"></i>Teléfono
                                </label>
                                <?php if(form_error('phone')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('phone'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Dirección -->
                    <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">
                        <i class="fas fa-map-marker-alt me-2"></i>Dirección
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('city')) ? 'is-invalid' : ''; ?>" 
                                       id="city" 
                                       name="city" 
                                       value="<?php echo set_value('city', $supplier->city); ?>" 
                                       placeholder="Ciudad">
                                <label for="city">
                                    <i class="fas fa-city me-2"></i>Ciudad
                                </label>
                                <?php if(form_error('city')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('city'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('state')) ? 'is-invalid' : ''; ?>" 
                                       id="state" 
                                       name="state" 
                                       value="<?php echo set_value('state', $supplier->state); ?>" 
                                       placeholder="Estado">
                                <label for="state">
                                    <i class="fas fa-map me-2"></i>Estado
                                </label>
                                <?php if(form_error('state')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('state'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-floating mb-3">
                                <input type="text" 
                                       class="form-control <?php echo (form_error('country')) ? 'is-invalid' : ''; ?>" 
                                       id="country" 
                                       name="country" 
                                       value="<?php echo set_value('country', $supplier->country); ?>" 
                                       placeholder="País" 
                                       required>
                                <label for="country">
                                    <i class="fas fa-globe me-2"></i>País
                                </label>
                                <?php if(form_error('country')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('country'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Contacto Digital -->
                    <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">
                        <i class="fas fa-envelope me-2"></i>Información de Contacto Digital
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="email" 
                                       class="form-control <?php echo (form_error('email_1')) ? 'is-invalid' : ''; ?>" 
                                       id="email_1" 
                                       name="email_1" 
                                       value="<?php echo set_value('email_1', $supplier->email_1); ?>" 
                                       placeholder="Email Principal">
                                <label for="email_1">
                                    <i class="fas fa-envelope me-2"></i>Email Principal
                                </label>
                                <?php if(form_error('email_1')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('email_1'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="email" 
                                       class="form-control <?php echo (form_error('email_2')) ? 'is-invalid' : ''; ?>" 
                                       id="email_2" 
                                       name="email_2" 
                                       value="<?php echo set_value('email_2', $supplier->email_2); ?>" 
                                       placeholder="Email Secundario">
                                <label for="email_2">
                                    <i class="fas fa-envelope me-2"></i>Email Secundario
                                </label>
                                <?php if(form_error('email_2')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('email_2'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="email" 
                                       class="form-control <?php echo (form_error('email_3')) ? 'is-invalid' : ''; ?>" 
                                       id="email_3" 
                                       name="email_3" 
                                       value="<?php echo set_value('email_3', $supplier->email_3); ?>" 
                                       placeholder="Email Adicional">
                                <label for="email_3">
                                    <i class="fas fa-envelope me-2"></i>Email Adicional
                                </label>
                                <?php if(form_error('email_3')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('email_3'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="url" 
                                       class="form-control <?php echo (form_error('website')) ? 'is-invalid' : ''; ?>" 
                                       id="website" 
                                       name="website" 
                                       value="<?php echo set_value('website', $supplier->website); ?>" 
                                       placeholder="Página Web">
                                <label for="website">
                                    <i class="fas fa-globe me-2"></i>Página Web
                                </label>
                                <?php if(form_error('website')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('website'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Marcas -->
                    <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">
                        <i class="fas fa-tags me-2"></i>Marcas que Maneja
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="brandInput" class="form-label mb-0">
                                    <i class="fas fa-tags me-2"></i>Marcas
                                </label>
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                                    <i class="fas fa-plus me-1"></i>Agregar Marca
                                </button>
                            </div>
                            <div class="tags-container <?php echo (form_error('brands')) ? 'is-invalid' : ''; ?>" style="position: relative;">
                                <div class="tags-wrapper" id="tagsWrapper"></div>
                                <input type="text" 
                                       class="form-control tags-input" 
                                       id="brandInput" 
                                       placeholder="Escribe una marca o selecciona del catálogo"
                                       autocomplete="off">
                                <div id="autocompleteDropdown" class="autocomplete-dropdown" style="display: none;"></div>
                                <input type="hidden" id="brands" name="brands" value="<?php echo set_value('brands', isset($supplier->brands) ? $supplier->brands : ''); ?>">
                                <script>
                                    var availableBrands = [
                                        <?php if(isset($brands) && !empty($brands)): ?>
                                            <?php foreach($brands as $brand): ?>
                                                {name: "<?php echo addslashes($brand->name); ?>", description: "<?php echo addslashes($brand->description ?? ''); ?>"},
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    ];
                                </script>
                            </div>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Escribe una marca y selecciona del catálogo.
                            </div>
                            <?php if(form_error('brands')): ?>
                                <div class="invalid-feedback d-block">
                                    <?php echo form_error('brands'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Modal para agregar marca -->
                    <div class="modal fade" id="addBrandModal" tabindex="-1" aria-labelledby="addBrandModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addBrandModalLabel">
                                        <i class="fas fa-plus me-2"></i>Agregar Nueva Marca
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div id="addBrandForm">
                                    <div class="modal-body">
                                        <div id="brandModalAlert"></div>
                                        <div class="mb-3">
                                            <label for="brandName" class="form-label">
                                                <i class="fas fa-tag me-2"></i>Nombre de la Marca *
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="brandName" 
                                                   name="name" 
                                                   maxlength="100"
                                                   placeholder="Ej: Caterpillar">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="brandDescription" class="form-label">
                                                <i class="fas fa-align-left me-2"></i>Descripción
                                            </label>
                                            <textarea class="form-control" 
                                                      id="brandDescription" 
                                                      name="description" 
                                                      rows="3" 
                                                      maxlength="500"
                                                      placeholder="Descripción opcional de la marca"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="fas fa-times me-2"></i>Cancelar
                                        </button>
                                        <button type="button" class="btn btn-primary" id="saveBrandBtn">
                                            <i class="fas fa-save me-2"></i>Guardar Marca
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notas -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" 
                                          id="notes" 
                                          name="notes" 
                                          placeholder="Notas adicionales" 
                                          style="height: 120px"><?php echo set_value('notes', $supplier->notes); ?></textarea>
                                <label for="notes">
                                    <i class="fas fa-sticky-note me-2"></i>Notas Adicionales
                                </label>
                                <?php if(form_error('notes')): ?>
                                    <div class="invalid-feedback">
                                        <?php echo form_error('notes'); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Estado -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="status" name="status">
                                    <option value="active" <?php echo set_select('status', 'active', $supplier->status == 'active'); ?>>Activo</option>
                                    <option value="inactive" <?php echo set_select('status', 'inactive', $supplier->status == 'inactive'); ?>>Inactivo</option>
                                </select>
                                <label for="status">
                                    <i class="fas fa-toggle-on me-2"></i>Estado
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="<?php echo base_url('suppliers'); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                        
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Actualizar Proveedor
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

// CSS adicional para tags
$page_styles = "
    .tags-container {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 10px;
        background: #fff;
        min-height: 58px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }
    .tags-container.is-invalid {
        border-color: #dc3545;
    }
    .tags-container:focus-within {
        border-color: #86b7fe;
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    .tags-wrapper {
        display: contents;
    }
    .tag {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        background-color: #0d6efd;
        color: white;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        gap: 5px;
    }
    .tag .tag-text {
        display: inline-block;
    }
    .tag .tag-remove {
        cursor: pointer;
        font-weight: bold;
        font-size: 16px;
        opacity: 0.8;
        transition: opacity 0.2s;
    }
    .tag .tag-remove:hover {
        opacity: 1;
    }
    .tags-input {
        border: none;
        outline: none;
        flex: 1;
        min-width: 150px;
        padding: 0.375rem 0;
    }
    .tags-input::placeholder {
        color: #6c757d;
    }
    .autocomplete-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #ced4da;
        border-top: none;
        border-radius: 0 0 0.375rem 0.375rem;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .autocomplete-item {
        padding: 10px 15px;
        cursor: pointer;
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s;
    }
    .autocomplete-item:hover,
    .autocomplete-item.highlighted {
        background-color: #f8f9fa;
    }
    .autocomplete-item:last-child {
        border-bottom: none;
    }
    .autocomplete-item strong {
        color: #0d6efd;
        font-weight: 600;
    }
    .autocomplete-item small {
        color: #6c757d;
        display: block;
        margin-top: 3px;
        font-size: 0.85rem;
    }
";

// Scripts específicos de la página
$page_scripts = "
    // Sistema de Tags personalizado
    (function() {
        const brandInput = document.getElementById('brandInput');
        const brandsHiddenInput = document.getElementById('brands');
        const tagsWrapper = document.getElementById('tagsWrapper');
        const tags = [];
        
        // Inicializar tags desde el valor existente
        const existingBrands = brandsHiddenInput.value.trim();
        if (existingBrands) {
            const brandsArray = existingBrands.split(',').map(b => b.trim()).filter(b => b);
            brandsArray.forEach(brand => {
                if (!tags.includes(brand)) {
                    tags.push(brand);
                    addTagElement(brand);
                }
            });
        }
        
        // Función para agregar un tag visual
        function addTagElement(text) {
            const tag = document.createElement('div');
            tag.className = 'tag';
            const tagText = document.createElement('span');
            tagText.className = 'tag-text';
            tagText.textContent = text;
            const tagRemove = document.createElement('span');
            tagRemove.className = 'tag-remove';
            tagRemove.textContent = '×';
            tagRemove.onclick = function() { removeTag(text); };
            tag.appendChild(tagText);
            tag.appendChild(tagRemove);
            tagsWrapper.appendChild(tag);
            updateHiddenInput();
        }
        
        // Función para eliminar un tag
        window.removeTag = function(text) {
            const index = tags.indexOf(text);
            if (index > -1) {
                tags.splice(index, 1);
                const tagElements = document.querySelectorAll('.tag');
                tagElements.forEach(el => {
                    if (el.querySelector('.tag-text').textContent === text) {
                        el.remove();
                    }
                });
                updateHiddenInput();
            }
        };
        
        // Función para actualizar el input oculto
        function updateHiddenInput() {
            brandsHiddenInput.value = tags.join(', ');
        }
        
        // Función para agregar un tag
        function addTag(text) {
            const trimmedText = text.trim();
            if (trimmedText && !tags.includes(trimmedText)) {
                tags.push(trimmedText);
                addTagElement(trimmedText);
            }
        }
        
        // Variables para autocompletado
        let currentFocus = -1;
        const autocompleteDropdown = document.getElementById('autocompleteDropdown');
        
        // Función para mostrar sugerencias de autocompletado
        function showAutocomplete(value) {
            const input = value.toLowerCase().trim();
            autocompleteDropdown.innerHTML = '';
            currentFocus = -1;
            
            if (!input || input.length < 1) {
                autocompleteDropdown.style.display = 'none';
                return;
            }
            
            // Filtrar marcas que coincidan
            const matches = availableBrands.filter(brand => 
                brand.name.toLowerCase().includes(input) && !tags.includes(brand.name)
            );
            
            if (matches.length === 0) {
                autocompleteDropdown.style.display = 'none';
                return;
            }
            
            // Crear elementos de la lista
            matches.slice(0, 10).forEach(brand => {
                const item = document.createElement('div');
                item.className = 'autocomplete-item';
                const strong = document.createElement('strong');
                strong.innerHTML = highlightMatch(brand.name, input);
                item.appendChild(strong);
                if (brand.description) {
                    const small = document.createElement('small');
                    small.textContent = brand.description;
                    item.appendChild(small);
                }
                item.addEventListener('click', function() {
                    addTag(brand.name);
                    brandInput.value = '';
                    autocompleteDropdown.style.display = 'none';
                    brandInput.focus();
                });
                autocompleteDropdown.appendChild(item);
            });
            
            autocompleteDropdown.style.display = 'block';
        }
        
        // Función para resaltar coincidencias
        function highlightMatch(text, match) {
            const escapedMatch = match.replace(/[.*+?^\\$\\{\\}()|[\\]\\\\]/g, '\\\\\\$&');
            const regex = new RegExp('(' + escapedMatch + ')', 'gi');
            return text.replace(regex, '<mark>\\$1</mark>');
        }
        
        // Eventos del input
        brandInput.addEventListener('input', function(e) {
            showAutocomplete(this.value);
        });
        
        brandInput.addEventListener('keydown', function(e) {
            const items = autocompleteDropdown.getElementsByClassName('autocomplete-item');
            
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                currentFocus++;
                if (currentFocus >= items.length) currentFocus = 0;
                setActive(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                currentFocus--;
                if (currentFocus < 0) currentFocus = items.length - 1;
                setActive(items);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (currentFocus >= 0 && items[currentFocus]) {
                    items[currentFocus].click();
                } else {
                    const value = this.value.trim();
                    if (value && !tags.includes(value)) {
                        addTag(value);
                        this.value = '';
                        autocompleteDropdown.style.display = 'none';
                    }
                }
            } else if (e.key === 'Escape') {
                autocompleteDropdown.style.display = 'none';
                currentFocus = -1;
            } else if (e.key === 'Backspace' && this.value === '') {
                // Si presiona backspace sin texto, eliminar el último tag
                if (tags.length > 0) {
                    const lastTag = tags[tags.length - 1];
                    removeTag(lastTag);
                }
            }
        });
        
        // Función para establecer item activo
        function setActive(items) {
            if (!items || items.length === 0) return;
            removeActive(items);
            if (currentFocus >= items.length) currentFocus = 0;
            if (currentFocus < 0) currentFocus = items.length - 1;
            items[currentFocus].classList.add('highlighted');
        }
        
        // Función para remover clase activa
        function removeActive(items) {
            for (let i = 0; i < items.length; i++) {
                items[i].classList.remove('highlighted');
            }
        }
        
        // Cerrar autocompletado al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.tags-container')) {
                autocompleteDropdown.style.display = 'none';
                currentFocus = -1;
            }
        });
        
        // Parser para valores separados por coma al pegar
        brandInput.addEventListener('paste', function(e) {
            setTimeout(() => {
                const pastedText = this.value.trim();
                if (pastedText) {
                    const brandsArray = pastedText.split(',').map(b => b.trim()).filter(b => b);
                    brandsArray.forEach(brand => {
                        if (!tags.includes(brand)) {
                            addTag(brand);
                        }
                    });
                    this.value = '';
                    autocompleteDropdown.style.display = 'none';
                }
            }, 10);
        });
    })();

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Funcionalidad del modal para agregar marca
    const addBrandModalElement = document.getElementById('addBrandModal');
    const addBrandForm = document.getElementById('addBrandForm');
    const brandModalAlert = document.getElementById('brandModalAlert');
    const saveBrandBtn = document.getElementById('saveBrandBtn');
    
    if (addBrandModalElement && addBrandForm && saveBrandBtn) {
        const addBrandModal = new bootstrap.Modal(addBrandModalElement);
        
        // Función para guardar marca
        function saveBrand() {
            // Limpiar alertas previas
            if (brandModalAlert) {
                brandModalAlert.innerHTML = '';
            }
            
            // Validar formulario
            const brandName = document.getElementById('brandName');
            const brandNameValue = brandName.value.trim();
            
            if (!brandNameValue || brandNameValue.length < 2) {
                if (brandModalAlert) {
                    brandModalAlert.innerHTML = '<div class=\"alert alert-danger alert-dismissible fade show\"><i class=\"fas fa-exclamation-triangle me-2\"></i>El nombre de la marca debe tener al menos 2 caracteres<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>';
                }
                return false;
            }
            
            // Preparar datos
            const formData = new FormData();
            formData.append('name', brandNameValue);
            const brandDescription = document.getElementById('brandDescription');
            if (brandDescription && brandDescription.value.trim()) {
                formData.append('description', brandDescription.value.trim());
            }
            
            // Mostrar loading
            const originalBtnHtml = saveBrandBtn.innerHTML;
            saveBrandBtn.disabled = true;
            saveBrandBtn.innerHTML = '<i class=\"fas fa-spinner fa-spin me-2\"></i>Guardando...';
            
            // Enviar petición AJAX
            fetch('" . base_url('brands/create_ajax') . "', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Agregar la nueva marca al array disponible
                    availableBrands.push({
                        name: data.brand.name,
                        description: data.brand.description || ''
                    });
                    
                    // Agregar la marca como tag automáticamente
                    if (typeof addTag === 'function') {
                        addTag(data.brand.name);
                    }
                    
                    // Mostrar mensaje de éxito
                    if (brandModalAlert) {
                        brandModalAlert.innerHTML = '<div class=\"alert alert-success alert-dismissible fade show\"><i class=\"fas fa-check-circle me-2\"></i>Marca guardada correctamente<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>';
                    }
                    
                    // Cerrar modal después de mostrar mensaje
                    setTimeout(function() {
                        addBrandModal.hide();
                        
                        // Limpiar formulario después de cerrar
                        setTimeout(function() {
                            if (brandName) brandName.value = '';
                            const brandDescription = document.getElementById('brandDescription');
                            if (brandDescription) brandDescription.value = '';
                            if (brandModalAlert) {
                                brandModalAlert.innerHTML = '';
                            }
                        }, 300);
                    }, 1500);
                } else {
                    // Mostrar errores
                    let errorHtml = '<div class=\"alert alert-danger alert-dismissible fade show\"><i class=\"fas fa-exclamation-triangle me-2\"></i>' + data.message;
                    if (data.errors) {
                        errorHtml += '<ul class=\"mb-0 mt-2\">';
                        for (let field in data.errors) {
                            errorHtml += '<li>' + data.errors[field] + '</li>';
                        }
                        errorHtml += '</ul>';
                    }
                    errorHtml += '<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>';
                    if (brandModalAlert) {
                        brandModalAlert.innerHTML = errorHtml;
                    }
                }
            })
            .catch(error => {
                if (brandModalAlert) {
                    brandModalAlert.innerHTML = '<div class=\"alert alert-danger alert-dismissible fade show\"><i class=\"fas fa-exclamation-triangle me-2\"></i>Error al conectar con el servidor<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>';
                }
                console.error('Error:', error);
            })
            .finally(() => {
                saveBrandBtn.disabled = false;
                saveBrandBtn.innerHTML = originalBtnHtml;
            });
        }
        
        // Evento del botón Guardar Marca
        saveBrandBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            saveBrand();
        });
        
        // Permitir Enter en el campo nombre
        const brandNameInput = document.getElementById('brandName');
        if (brandNameInput) {
            brandNameInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    saveBrand();
                }
            });
        }
        
        // Limpiar formulario al cerrar el modal
        addBrandModalElement.addEventListener('hidden.bs.modal', function () {
            if (brandNameInput) {
                brandNameInput.value = '';
                brandNameInput.classList.remove('is-invalid', 'is-valid');
            }
            const brandDescription = document.getElementById('brandDescription');
            if (brandDescription) {
                brandDescription.value = '';
                brandDescription.classList.remove('is-invalid', 'is-valid');
            }
            if (brandModalAlert) {
                brandModalAlert.innerHTML = '';
            }
        });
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
    'page_styles' => $page_styles,
    'page_scripts' => $page_scripts,
    'content' => $content
));
?>

