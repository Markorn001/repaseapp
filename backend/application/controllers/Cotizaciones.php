<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cotizaciones extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
        $this->load->model(['Quotation_model', 'Client_model', 'Quotation_image_model', 'Brand_model']);
        
        // Verificar si está logueado
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

    public function index() {
        // Parámetros de búsqueda y paginación
        $search = $this->input->get('search');
        $part_number = $this->input->get('part_number');
        $status_filter = $this->input->get('status');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $vendedor_filter = $this->input->get('vendedor');
        
        // Filtros por columna
        $filter_numero = $this->input->get('filter_numero');
        $filter_cliente = $this->input->get('filter_cliente');
        $filter_empresa = $this->input->get('filter_empresa');
        $filter_marca = $this->input->get('filter_marca');
        $filter_fecha = $this->input->get('filter_fecha');
        $filter_total = $this->input->get('filter_total');
        $filter_estado = $this->input->get('filter_estado');
        $filter_creado = $this->input->get('filter_creado');
        
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $per_page = 20; // Elementos por página
        
        // Obtener información del usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // Obtener lista de vendedores para el filtro (solo para supervisores y administradores)
        $data['vendedores'] = [];
        if ($user_role === 'supervisor' || $user_role === 'admin') {
            $this->load->model('User_model');
            $data['vendedores'] = $this->User_model->get_users_by_role('vendedor');
        }
        
        // Obtener cotizaciones con filtros y paginación (incluyendo filtro por rol y vendedor)
        $data['quotations'] = $this->Quotation_model->get_quotations_with_filters(
            $search, $part_number, $status_filter, $date_from, $date_to, $page, $per_page, 
            $user_id, $user_role, $vendedor_filter,
            $filter_numero, $filter_cliente, $filter_empresa, $filter_marca, 
            $filter_fecha, $filter_total, $filter_estado, $filter_creado
        );
        
        $data['total_quotations'] = $this->Quotation_model->count_quotations_with_filters(
            $search, $part_number, $status_filter, $date_from, $date_to, 
            $user_id, $user_role, $vendedor_filter,
            $filter_numero, $filter_cliente, $filter_empresa, $filter_marca, 
            $filter_fecha, $filter_total, $filter_estado, $filter_creado
        );
        $data['total_pages'] = ceil($data['total_quotations'] / $per_page);
        $data['current_page'] = $page;
        $data['per_page'] = $per_page;
        
        // Parámetros de búsqueda para mantener en la paginación
        $data['search_params'] = [
            'search' => $search,
            'part_number' => $part_number,
            'status' => $status_filter,
            'date_from' => $date_from,
            'date_to' => $date_to,
            'vendedor' => $vendedor_filter,
            'filter_numero' => $filter_numero,
            'filter_cliente' => $filter_cliente,
            'filter_empresa' => $filter_empresa,
            'filter_marca' => $filter_marca,
            'filter_fecha' => $filter_fecha,
            'filter_total' => $filter_total,
            'filter_estado' => $filter_estado,
            'filter_creado' => $filter_creado
        ];
        
        $data['title'] = 'Gestión de Cotizaciones';
        
        $this->load->view('cotizaciones/index', $data);
    }

    public function create() {
        if ($this->input->method() === 'post') {
            // Validar formulario
            $this->form_validation->set_rules('client_id', 'Cliente', 'required|numeric');
            $this->form_validation->set_rules('quotation_date', 'Fecha de Cotización', 'required');
            $this->form_validation->set_rules('validity_days', 'Días de Vigencia', 'required|numeric');
            $this->form_validation->set_rules('currency', 'Moneda', 'required');
            $this->form_validation->set_rules('payment_terms', 'Condiciones de Pago', 'required');
            $this->form_validation->set_rules('delivery_location', 'Lugar de Entrega', 'required');
            $this->form_validation->set_rules('brand', 'Marca', 'trim|max_length[100]');
            $this->form_validation->set_rules('tax_rate', 'Tasa de Impuesto', 'required|numeric');
            $this->form_validation->set_rules('discount_rate', 'Descuento', 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            
            if ($this->form_validation->run() == FALSE) {
                $user_role = $this->session->userdata('role');
                $user_id = $this->session->userdata('user_id');
                
                // Los administradores pueden ver todos los clientes, los vendedores solo los suyos
                if ($user_role === 'admin') {
                    $data['clients'] = $this->Client_model->get_active_clients();
                } else {
                    $data['clients'] = $this->Client_model->get_active_clients($user_id);
                }
                
                $data['brands'] = $this->Brand_model->get_active_brands();
                $data['title'] = 'Crear Cotización';
                $this->load->view('cotizaciones/create', $data);
            } else {
                $user_role = $this->session->userdata('role');
                $user_id = $this->session->userdata('user_id');
                
                // Obtener datos del cliente con validación de permisos
                if ($user_role === 'admin') {
                    $client = $this->Client_model->get_client_by_id($this->input->post('client_id'));
                } else {
                    $client = $this->Client_model->get_client_by_id($this->input->post('client_id'), $user_id);
                }
                
                // Verificar que el cliente existe y pertenece al vendedor
                if (!$client) {
                    $this->session->set_flashdata('error', 'Cliente no encontrado o no tienes permisos para crear cotizaciones para este cliente');
                    redirect('cotizaciones/create');
                    return;
                }
                
                // Preparar datos de la cotización
                $quotation_data = [
                    'client_id' => $this->input->post('client_id'),
                    'client_name' => $client->nombre,
                    'client_company' => $client->empresa,
                    'client_contact' => $client->contacto,
                    'client_email' => $client->email,
                    'quotation_date' => $this->input->post('quotation_date'),
                    'validity_days' => $this->input->post('validity_days'),
                    'currency' => $this->input->post('currency'),
                    'payment_terms' => $this->input->post('payment_terms'),
                    'delivery_location' => $this->input->post('delivery_location'),
                    'brand' => $this->input->post('brand'),
                    'tax_rate' => $this->input->post('tax_rate'),
                    'discount_rate' => $this->input->post('discount_rate') ?: 0,
                    'notes' => $this->input->post('notes'),
                    'status' => 'draft',
                    'created_by' => $this->session->userdata('user_id')
                ];
                
                // Procesar items
                $items = [];
                $item_descriptions = $this->input->post('item_description');
                $item_part_numbers = $this->input->post('item_part_number');
                $item_quantities = $this->input->post('item_quantity');
                $item_unit_prices = $this->input->post('item_unit_price');
                $item_delivery_times = $this->input->post('item_delivery_time');
                
                if (is_array($item_descriptions)) {
                    for ($i = 0; $i < count($item_descriptions); $i++) {
                        if (!empty($item_descriptions[$i])) {
                            $quantity = floatval($item_quantities[$i]);
                            $unit_price = floatval($item_unit_prices[$i]);
                            $subtotal = $quantity * $unit_price;
                            
                            $items[] = [
                                'item_number' => $i + 1,
                                'description' => $item_descriptions[$i],
                                'part_number' => $item_part_numbers[$i],
                                'quantity' => $quantity,
                                'unit_price' => $unit_price,
                                'subtotal' => $subtotal,
                                'delivery_time' => $item_delivery_times[$i]
                            ];
                        }
                    }
                }
                
                $quotation_data['items'] = $items;
                
                // Crear la cotización
                $quotation_id = $this->Quotation_model->create_quotation($quotation_data);
                
                if ($quotation_id) {
                    // Procesar imágenes si se subieron
                    $uploaded_count = $this->process_uploaded_images($quotation_id);
                    
                    // Construir mensaje de éxito
                    $success_message = 'Cotización creada exitosamente';
                    
                    // Agregar información sobre imágenes subidas
                    if ($uploaded_count > 0) {
                        $image_msg = $uploaded_count === 1 
                            ? '. 1 imagen agregada correctamente' 
                            : ". $uploaded_count imágenes agregadas correctamente";
                        $success_message .= $image_msg;
                    }
                    
                    $this->session->set_flashdata('success', $success_message);
                    redirect('cotizaciones');
                } else {
                    $this->session->set_flashdata('error', 'Error al crear la cotización');
                    redirect('cotizaciones/create');
                }
            }
        } else {
            $user_role = $this->session->userdata('role');
            $user_id = $this->session->userdata('user_id');
            
            // Los administradores pueden ver todos los clientes, los vendedores solo los suyos
            if ($user_role === 'admin') {
                $data['clients'] = $this->Client_model->get_active_clients();
            } else {
                $data['clients'] = $this->Client_model->get_active_clients($user_id);
            }
            
            $data['brands'] = $this->Brand_model->get_active_brands();
            $data['title'] = 'Crear Cotización';
            $this->load->view('cotizaciones/create', $data);
        }
    }

    public function view($id) {
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        if (!$quotation) {
            $this->session->set_flashdata('error', 'Cotización no encontrada');
            redirect('cotizaciones');
        }
        
        // Verificar permisos: los vendedores solo pueden ver sus propias cotizaciones
        if ($user_role === 'vendedor' && $quotation->created_by != $user_id) {
            $this->session->set_flashdata('error', 'No tienes permisos para ver esta cotización');
            redirect('cotizaciones');
        }
        
        $data['quotation'] = $quotation;
        $data['quotation_items'] = $this->Quotation_model->get_quotation_items($id);
        
        // Obtener cliente con validación de permisos
        if ($user_role === 'admin') {
            $data['client'] = $this->Client_model->get_client_by_id($quotation->client_id);
        } else {
            $data['client'] = $this->Client_model->get_client_by_id($quotation->client_id, $user_id);
        }
        
        $data['title'] = 'Ver Cotización';
        
        $this->load->view('cotizaciones/view', $data);
    }

    public function edit($id) {
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        if (!$quotation) {
            $this->session->set_flashdata('error', 'Cotización no encontrada');
            redirect('cotizaciones');
        }
        
        // Verificar permisos: los vendedores solo pueden editar sus propias cotizaciones
        if ($user_role === 'vendedor' && $quotation->created_by != $user_id) {
            $this->session->set_flashdata('error', 'No tienes permisos para editar esta cotización');
            redirect('cotizaciones');
        }
        
        if ($this->input->method() === 'post') {
            // Validar formulario
            $this->form_validation->set_rules('client_id', 'Cliente', 'required|numeric');
            $this->form_validation->set_rules('quotation_date', 'Fecha de Cotización', 'required');
            $this->form_validation->set_rules('validity_days', 'Días de Vigencia', 'required|numeric');
            $this->form_validation->set_rules('currency', 'Moneda', 'required');
            $this->form_validation->set_rules('payment_terms', 'Condiciones de Pago', 'required');
            $this->form_validation->set_rules('delivery_location', 'Lugar de Entrega', 'required');
            $this->form_validation->set_rules('brand', 'Marca', 'trim|max_length[100]');
            $this->form_validation->set_rules('tax_rate', 'Tasa de Impuesto', 'required|numeric');
            $this->form_validation->set_rules('discount_rate', 'Descuento', 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]');
            
            if ($this->form_validation->run() == FALSE) {
                $user_role = $this->session->userdata('role');
                $user_id = $this->session->userdata('user_id');
                
                // Los administradores pueden ver todos los clientes, los vendedores solo los suyos
                if ($user_role === 'admin') {
                    $data['clients'] = $this->Client_model->get_active_clients();
                } else {
                    $data['clients'] = $this->Client_model->get_active_clients($user_id);
                }
                
                $data['brands'] = $this->Brand_model->get_active_brands();
                $data['quotation'] = $quotation;
                $data['quotation_items'] = $this->Quotation_model->get_quotation_items($id);
                $data['existing_images'] = $this->Quotation_image_model->get_images_by_quotation($id);
                $data['title'] = 'Editar Cotización';
                $this->load->view('cotizaciones/edit', $data);
            } else {
                $user_role = $this->session->userdata('role');
                $user_id = $this->session->userdata('user_id');
                
                // Obtener datos del cliente con validación de permisos
                if ($user_role === 'admin') {
                    $client = $this->Client_model->get_client_by_id($this->input->post('client_id'));
                } else {
                    $client = $this->Client_model->get_client_by_id($this->input->post('client_id'), $user_id);
                }
                
                // Verificar que el cliente existe y pertenece al vendedor
                if (!$client) {
                    $this->session->set_flashdata('error', 'Cliente no encontrado o no tienes permisos para editar cotizaciones para este cliente');
                    redirect('cotizaciones/edit/'.$id);
                    return;
                }
                
                // Preparar datos de la cotización
                $quotation_data = [
                    'client_id' => $this->input->post('client_id'),
                    'client_name' => $client->nombre,
                    'client_company' => $client->empresa,
                    'client_contact' => $client->contacto,
                    'client_email' => $client->email,
                    'quotation_date' => $this->input->post('quotation_date'),
                    'validity_days' => $this->input->post('validity_days'),
                    'currency' => $this->input->post('currency'),
                    'payment_terms' => $this->input->post('payment_terms'),
                    'delivery_location' => $this->input->post('delivery_location'),
                    'brand' => $this->input->post('brand'),
                    'tax_rate' => $this->input->post('tax_rate'),
                    'discount_rate' => $this->input->post('discount_rate') ?: 0,
                    'notes' => $this->input->post('notes')
                ];
                
                // Procesar items
                $items = [];
                $item_descriptions = $this->input->post('item_description');
                $item_part_numbers = $this->input->post('item_part_number');
                $item_quantities = $this->input->post('item_quantity');
                $item_unit_prices = $this->input->post('item_unit_price');
                $item_delivery_times = $this->input->post('item_delivery_time');
                
                if (is_array($item_descriptions)) {
                    for ($i = 0; $i < count($item_descriptions); $i++) {
                        if (!empty($item_descriptions[$i])) {
                            $quantity = floatval($item_quantities[$i]);
                            $unit_price = floatval($item_unit_prices[$i]);
                            $subtotal = $quantity * $unit_price;
                            
                            $items[] = [
                                'item_number' => $i + 1,
                                'description' => $item_descriptions[$i],
                                'part_number' => $item_part_numbers[$i],
                                'quantity' => $quantity,
                                'unit_price' => $unit_price,
                                'subtotal' => $subtotal,
                                'delivery_time' => $item_delivery_times[$i]
                            ];
                        }
                    }
                }
                
                $quotation_data['items'] = $items;
                
                if ($this->Quotation_model->update_quotation($id, $quotation_data)) {
                    // Procesar eliminación de imágenes existentes
                    $this->process_deleted_images($id);
                    
                    // Procesar nuevas imágenes subidas
                    $uploaded_count = $this->process_uploaded_images($id);
                    
                    // Construir mensaje de éxito
                    $success_message = 'Cotización actualizada exitosamente';
                    
                    // Agregar información sobre imágenes subidas
                    if ($uploaded_count > 0) {
                        $image_msg = $uploaded_count === 1 
                            ? '. 1 imagen agregada correctamente' 
                            : ". $uploaded_count imágenes agregadas correctamente";
                        $success_message .= $image_msg;
                    }
                    
                    $this->session->set_flashdata('success', $success_message);
                    redirect('cotizaciones');
                } else {
                    $this->session->set_flashdata('error', 'Error al actualizar la cotización');
                    redirect('cotizaciones/edit/'.$id);
                }
            }
        } else {
            $user_role = $this->session->userdata('role');
            $user_id = $this->session->userdata('user_id');
            
            // Los administradores pueden ver todos los clientes, los vendedores solo los suyos
            if ($user_role === 'admin') {
                $data['clients'] = $this->Client_model->get_active_clients();
            } else {
                $data['clients'] = $this->Client_model->get_active_clients($user_id);
            }
            
            $data['brands'] = $this->Brand_model->get_active_brands();
            $data['quotation'] = $quotation;
            $data['quotation_items'] = $this->Quotation_model->get_quotation_items($id);
            $data['existing_images'] = $this->Quotation_image_model->get_images_by_quotation($id);
            $data['title'] = 'Editar Cotización';
            $this->load->view('cotizaciones/edit', $data);
        }
    }

    public function print($id) {
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        if (!$quotation) {
            $this->session->set_flashdata('error', 'Cotización no encontrada');
            redirect('cotizaciones');
        }
        
        // Verificar permisos: los vendedores solo pueden imprimir sus propias cotizaciones
        if ($user_role === 'vendedor' && $quotation->created_by != $user_id) {
            $this->session->set_flashdata('error', 'No tienes permisos para imprimir esta cotización');
            redirect('cotizaciones');
        }
        
        $data['quotation'] = $quotation;
        $data['quotation_items'] = $this->Quotation_model->get_quotation_items($id);
        
        // Obtener cliente con validación de permisos
        if ($user_role === 'admin') {
            $data['client'] = $this->Client_model->get_client_by_id($quotation->client_id);
        } else {
            $data['client'] = $this->Client_model->get_client_by_id($quotation->client_id, $user_id);
        }
        
        $this->load->view('cotizaciones/print', $data);
    }
    
    public function change_status($id, $status) {
        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');
        
        if (!$id || !$status) {
            $this->session->set_flashdata('error', 'Parámetros inválidos');
            redirect('cotizaciones');
        }
        
        // Validar que el estado sea válido
        $valid_statuses = ['draft', 'sent', 'approved', 'rejected', 'expired'];
        if (!in_array($status, $valid_statuses)) {
            $this->session->set_flashdata('error', 'Estado inválido');
            redirect('cotizaciones');
        }
        
        // Verificar que la cotización existe
        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        if (!$quotation) {
            $this->session->set_flashdata('error', 'Cotización no encontrada');
            redirect('cotizaciones');
        }
        
        // Verificar permisos: los vendedores solo pueden cambiar el estado de sus propias cotizaciones
        if ($user_role === 'vendedor' && $quotation->created_by != $user_id) {
            $this->session->set_flashdata('error', 'No tienes permisos para cambiar el estado de esta cotización');
            redirect('cotizaciones');
        }
        
        // Si se está aprobando, verificar si viene el tipo de orden
        $order_type = null;
        $order_prefix = null;
        if ($status === 'approved' && $this->input->method() === 'post') {
            $order_type = $this->input->post('order_type'); // 'international' o 'national'
            $order_prefix = $this->input->post('order_prefix'); // 'OP' o 'OC'
            
            if (!$order_type || !$order_prefix) {
                $this->session->set_flashdata('error', 'Debe seleccionar el tipo de orden');
                redirect('cotizaciones');
            }
        }
        
        // Cambiar el estado y generar número de orden si es aprobada
        if ($this->Quotation_model->change_quotation_status($id, $status, $order_type, $order_prefix)) {
            $status_texts = [
                'draft' => 'Borrador',
                'sent' => 'Enviada',
                'approved' => 'Aprobada',
                'rejected' => 'Rechazada',
                'expired' => 'Expirada'
            ];
            
            $status_text = $status_texts[$status] ?? $status;
            $message = "Cotización #{$quotation->quotation_number} actualizada a estado: {$status_text}";
            
            // Si se aprobó y se generó número de orden, agregarlo al mensaje
            if ($status === 'approved' && $order_type && $order_prefix) {
                $updated_quotation = $this->Quotation_model->get_quotation_by_id($id);
                if ($updated_quotation && !empty($updated_quotation->order_number)) {
                    $message .= " - Número de Orden: {$updated_quotation->order_number}";
                }
            }
            
            $this->session->set_flashdata('success', $message);
        } else {
            $this->session->set_flashdata('error', 'Error al cambiar el estado de la cotización');
        }
        
        redirect('cotizaciones');
    }

    /**
     * Obtener notas internas (JSON)
     */
    public function get_notes($id) {
        if (!$id || !is_numeric($id)) {
            return $this->json_response(['error' => 'ID inválido'], 400);
        }

        // Verificar que la cotización existe y permisos de visualización
        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        if (!$quotation) {
            return $this->json_response(['error' => 'Cotización no encontrada'], 404);
        }

        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        if ($user_role === 'vendedor' && $quotation->created_by != $user_id) {
            return $this->json_response(['error' => 'No autorizado'], 403);
        }

        $notes = $this->Quotation_model->get_internal_notes($id);
        return $this->json_response(['notes' => $notes]);
    }

    /**
     * Guardar notas internas (JSON)
     */
    public function save_notes($id) {
        if ($this->input->method() !== 'post') {
            return $this->json_response(['error' => 'Método no permitido'], 405);
        }

        if (!$id || !is_numeric($id)) {
            return $this->json_response(['error' => 'ID inválido'], 400);
        }

        // Verificar existencia y permisos
        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        if (!$quotation) {
            return $this->json_response(['error' => 'Cotización no encontrada'], 404);
        }

        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        if ($user_role === 'vendedor' && $quotation->created_by != $user_id) {
            return $this->json_response(['error' => 'No autorizado'], 403);
        }

        $notes = $this->input->post('notes');
        if ($notes === null) {
            // aceptar JSON crudo también
            $raw = json_decode($this->input->raw_input_stream, true);
            $notes = isset($raw['notes']) ? $raw['notes'] : '';
        }

        if ($this->Quotation_model->update_internal_notes($id, $notes)) {
            return $this->json_response(['success' => true]);
        }

        return $this->json_response(['error' => 'No se pudieron guardar las notas'], 500);
    }

    /**
     * Respuesta JSON ayudante
     */
    private function json_response($data, $status = 200) {
        $this->output
            ->set_content_type('application/json')
            ->set_status_header($status)
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE));
    }
    
    /**
     * Exportar cotizaciones a Excel
     */
    public function export_excel() {
        // Obtener parámetros de filtro (los mismos que en index)
        $search = $this->input->get('search');
        $part_number = $this->input->get('part_number');
        $status_filter = $this->input->get('status');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $vendedor_filter = $this->input->get('vendedor');
        
        // Filtros por columna
        $filter_numero = $this->input->get('filter_numero');
        $filter_cliente = $this->input->get('filter_cliente');
        $filter_empresa = $this->input->get('filter_empresa');
        $filter_marca = $this->input->get('filter_marca');
        $filter_fecha = $this->input->get('filter_fecha');
        $filter_total = $this->input->get('filter_total');
        $filter_estado = $this->input->get('filter_estado');
        $filter_creado = $this->input->get('filter_creado');
        
        // Obtener información del usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // Obtener todas las cotizaciones (sin paginación para la exportación)
        $quotations = $this->Quotation_model->get_quotations_with_filters(
            $search, $part_number, $status_filter, $date_from, $date_to, 1, 999999, 
            $user_id, $user_role, $vendedor_filter,
            $filter_numero, $filter_cliente, $filter_empresa, $filter_marca, 
            $filter_fecha, $filter_total, $filter_estado, $filter_creado
        );
        
        // Configurar headers para descarga de Excel
        $filename = 'cotizaciones_' . date('Y-m-d_H-i-s') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // Crear archivo CSV
        $output = fopen('php://output', 'w');
        
        // Agregar BOM para UTF-8 (para que Excel abra correctamente los caracteres especiales)
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados del CSV
        $headers = [
            'Número de Cotización',
            'Cliente',
            'Empresa',
            'Contacto',
            'Email',
            'Fecha de Cotización',
            'Días de Vigencia',
            'Moneda',
            'Subtotal',
            'Impuesto (%)',
            'Monto de Impuesto',
            'Total',
            'Estado',
            'Creado por',
            'Fecha de Creación',
            'Condiciones de Pago',
            'Lugar de Entrega',
            'Notas'
        ];
        
        fputcsv($output, $headers);
        
        // Datos de las cotizaciones
        foreach ($quotations as $quotation) {
            $row = [
                $quotation->quotation_number,
                $quotation->client_name,
                $quotation->client_company ?: '',
                $quotation->client_contact ?: '',
                $quotation->client_email ?: '',
                date('d/m/Y', strtotime($quotation->quotation_date)),
                $quotation->validity_days,
                $quotation->currency,
                number_format($quotation->subtotal, 2),
                $quotation->tax_rate,
                number_format($quotation->tax_amount, 2),
                number_format($quotation->total, 2),
                $this->get_status_text($quotation->status),
                $quotation->created_by_name,
                date('d/m/Y H:i', strtotime($quotation->created_at)),
                $quotation->payment_terms ?: '',
                $quotation->delivery_location ?: '',
                $quotation->notes ?: ''
            ];
            
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Obtener texto del estado
     */
    private function get_status_text($status) {
        $status_texts = [
            'draft' => 'Borrador',
            'sent' => 'Enviada',
            'approved' => 'Aprobada',
            'rejected' => 'Rechazada',
            'expired' => 'Expirada'
        ];
        
        return $status_texts[$status] ?? $status;
    }
    
    /**
     * Eliminar cotización
     */
    public function delete($id) {
        // Validar que el ID sea numérico
        if (!is_numeric($id) || $id <= 0) {
            $this->session->set_flashdata('error', 'ID de cotización inválido');
            redirect('cotizaciones');
        }
        
        // Verificar que la cotización existe
        $quotation = $this->Quotation_model->get_quotation_by_id($id);
        if (!$quotation) {
            $this->session->set_flashdata('error', 'Cotización no encontrada');
            redirect('cotizaciones');
        }
        
        // Obtener información del usuario actual
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // Verificar permisos de eliminación
        if ($user_role === 'vendedor' && $quotation->created_by != $user_id) {
            $this->session->set_flashdata('error', 'No tienes permisos para eliminar esta cotización');
            redirect('cotizaciones');
        }
        
        // Verificar que el usuario esté logueado
        if (!$user_id) {
            $this->session->set_flashdata('error', 'Debes estar logueado para realizar esta acción');
            redirect('login');
        }
        
        // Eliminar la cotización
        if ($this->Quotation_model->delete_quotation($id)) {
            $this->session->set_flashdata('success', "Cotización #{$quotation->quotation_number} eliminada exitosamente");
        } else {
            $this->session->set_flashdata('error', 'Error al eliminar la cotización. Inténtalo de nuevo.');
        }
        
        redirect('cotizaciones');
    }

    /**
     * Procesar imágenes subidas para una cotización
     */
    private function process_uploaded_images($quotation_id) {
        // Debug: verificar que se recibe el quotation_id correcto
        log_message('debug', 'Processing images for quotation_id: ' . $quotation_id);
        
        // Configurar la librería de upload
        $config['upload_path'] = './uploads/quotation_images/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 5120; // 5MB
        $config['max_width'] = 4000;
        $config['max_height'] = 4000;
        $config['encrypt_name'] = TRUE;
        
        // Crear directorio si no existe
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, true);
        }
        
        $this->load->library('upload', $config);
        
        $uploaded_files = $_FILES['quotation_images'];
        $upload_count = 0;
        
        // Procesar cada archivo subido
        for ($i = 0; $i < count($uploaded_files['name']); $i++) {
            if (!empty($uploaded_files['name'][$i])) {
                $_FILES['file']['name'] = $uploaded_files['name'][$i];
                $_FILES['file']['type'] = $uploaded_files['type'][$i];
                $_FILES['file']['tmp_name'] = $uploaded_files['tmp_name'][$i];
                $_FILES['file']['error'] = $uploaded_files['error'][$i];
                $_FILES['file']['size'] = $uploaded_files['size'][$i];
                
                if ($this->upload->do_upload('file')) {
                    $upload_data = $this->upload->data();
                    
                    // Guardar información de la imagen en la base de datos
                    $image_data = [
                        'quotation_id' => $quotation_id,
                        'image_name' => $upload_data['orig_name'],
                        'image_path' => $config['upload_path'] . $upload_data['file_name'],
                        'image_size' => $upload_data['file_size'],
                        'image_type' => $upload_data['file_type'],
                        'created_by' => $this->session->userdata('user_id')
                    ];
                    
                    if ($this->Quotation_image_model->save_image($image_data)) {
                        $upload_count++;
                    }
                }
            }
        }
        
        return $upload_count;
    }

    /**
     * Eliminar imagen de una cotización
     */
    public function delete_image($image_id) {
        $user_id = $this->session->userdata('user_id');
        $user_role = $this->session->userdata('role');
        
        // Verificar permisos (solo admin o el creador de la cotización)
        if ($user_role !== 'admin') {
            $image = $this->Quotation_image_model->get_image_by_id($image_id);
            if ($image) {
                $quotation = $this->Quotation_model->get_quotation_by_id($image->quotation_id);
                if (!$quotation || $quotation->created_by != $user_id) {
                    $this->session->set_flashdata('error', 'No tienes permisos para eliminar esta imagen');
                    redirect('cotizaciones');
                    return;
                }
            }
        }
        
        if ($this->Quotation_image_model->delete_image($image_id, $user_id)) {
            $this->session->set_flashdata('success', 'Imagen eliminada exitosamente');
        } else {
            $this->session->set_flashdata('error', 'Error al eliminar la imagen');
        }
        
        redirect('cotizaciones');
    }

    /**
     * Procesar eliminación de imágenes marcadas para eliminar
     */
    private function process_deleted_images($quotation_id) {
        $delete_images = $this->input->post('delete_images');
        
        if (!empty($delete_images) && is_array($delete_images)) {
            log_message('debug', 'Processing deletion of images: ' . json_encode($delete_images));
            
            $deleted_count = 0;
            $failed_count = 0;
            $error_details = [];
            
            foreach ($delete_images as $image_id) {
                $error_message = null;
                
                // Los administradores pueden eliminar cualquier imagen
                $user_role = $this->session->userdata('role');
                $user_id_for_check = ($user_role === 'admin' || $user_role === 'supervisor') ? null : $this->session->userdata('user_id');
                
                if ($this->Quotation_image_model->delete_image($image_id, $user_id_for_check, $error_message)) {
                    log_message('debug', 'Image deleted successfully: ' . $image_id);
                    $deleted_count++;
                } else {
                    log_message('error', 'Failed to delete image: ' . $image_id);
                    $failed_count++;
                    
                    // Guardar el mensaje de error específico
                    if ($error_message) {
                        $error_details[] = "Imagen ID $image_id: $error_message";
                    } else {
                        $error_details[] = "Imagen ID $image_id: Error desconocido";
                    }
                }
            }
            
            // Agregar mensajes de confirmación
            if ($deleted_count > 0) {
                $message = $deleted_count === 1 
                    ? '1 imagen eliminada correctamente de la base de datos' 
                    : $deleted_count . ' imágenes eliminadas correctamente de la base de datos';
                $this->session->set_flashdata('image_delete_success', $message);
            }
            
            if ($failed_count > 0) {
                $message = $failed_count === 1 
                    ? 'Error al eliminar 1 imagen' 
                    : 'Error al eliminar ' . $failed_count . ' imágenes';
                
                // Agregar detalles de los errores
                if (!empty($error_details)) {
                    $message .= ':<br><ul style="margin-top: 10px; margin-bottom: 0;">';
                    foreach ($error_details as $detail) {
                        $message .= '<li>' . htmlspecialchars($detail) . '</li>';
                    }
                    $message .= '</ul>';
                }
                
                $this->session->set_flashdata('image_delete_error', $message);
            }
        }
    }
}
