<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotation_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->table = 'quotations';
    }

    /**
     * Obtener todas las cotizaciones
     */
    public function get_all_quotations($user_id = null, $user_role = null) {
        $this->db->select('q.*, u.username as created_by_name');
        $this->db->from($this->table . ' q');
        $this->db->join('users u', 'u.id = q.created_by', 'left');
        
        // Filter by user role if it's a "vendedor"
        if ($user_role === 'vendedor' && $user_id) {
            $this->db->where('q.created_by', $user_id);
        }
        
        $this->db->order_by('q.created_at', 'DESC');
        
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Obtener cotizaciones con filtros y paginación
     */
    public function get_quotations_with_filters(
        $search = '', $part_number = '', $status = '', $date_from = '', $date_to = '', $page = 1, $per_page = 20, 
        $user_id = null, $user_role = null, $vendedor_id = '',
        $filter_numero = '', $filter_cliente = '', $filter_empresa = '', $filter_marca = '', 
        $filter_fecha = '', $filter_total = '', $filter_estado = '', $filter_creado = ''
    ) {
        $this->db->select('q.*, u.username as created_by_name, u.phone as created_by_phone');
        $this->db->from($this->table . ' q');
        $this->db->join('users u', 'u.id = q.created_by', 'left');
        
        // Aplicar filtro por rol de usuario
        if ($user_role === 'vendedor' && $user_id) {
            // Los vendedores solo ven sus propias cotizaciones
            $this->db->where('q.created_by', $user_id);
        } else {
            // Para supervisores y administradores, aplicar filtro por vendedor si se especifica
            if (!empty($vendedor_id)) {
                $this->db->where('q.created_by', $vendedor_id);
            }
        }
        
        // Aplicar filtros generales
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('q.quotation_number', $search);
            $this->db->or_like('q.client_name', $search);
            $this->db->or_like('q.client_company', $search);
            $this->db->or_like('q.client_contact', $search);
            $this->db->group_end();
        }
        
        // Filtro por número de parte
        if (!empty($part_number)) {
            $this->db->where('q.id IN (SELECT quotation_id FROM quotation_items WHERE part_number LIKE "%' . $this->db->escape_like_str($part_number) . '%")');
        }
        
        if (!empty($status)) {
            $this->db->where('q.status', $status);
        }
        
        if (!empty($date_from)) {
            $this->db->where('q.quotation_date >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $this->db->where('q.quotation_date <=', $date_to);
        }
        
        // Aplicar filtros por columna (los nuevos filtros)
        if (!empty($filter_numero)) {
            $this->db->like('q.quotation_number', $filter_numero);
        }
        
        if (!empty($filter_cliente)) {
            $this->db->like('q.client_name', $filter_cliente);
        }
        
        if (!empty($filter_empresa)) {
            $this->db->like('q.client_company', $filter_empresa);
        }
        
        if (!empty($filter_marca)) {
            $this->db->like('q.brand', $filter_marca);
        }
        
        if (!empty($filter_fecha)) {
            // El input date devuelve YYYY-MM-DD, pero mantener compatibilidad con DD/MM/YYYY
            $date_parts = explode('/', $filter_fecha);
            if (count($date_parts) == 3) {
                // Formato DD/MM/YYYY -> convertir a YYYY-MM-DD
                $db_date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
                $this->db->where('q.quotation_date', $db_date);
            } else {
                // Formato YYYY-MM-DD del input date - usar directamente
                $this->db->where('q.quotation_date', $filter_fecha);
            }
        }
        
        if (!empty($filter_total)) {
            // Buscar en el total (numérico)
            $this->db->like('q.total', $filter_total);
        }
        
        if (!empty($filter_estado)) {
            $this->db->where('q.status', $filter_estado);
        }
        
        if (!empty($filter_creado)) {
            $this->db->like('u.username', $filter_creado);
        }
        
        // Ordenar por fecha de creación descendente
        $this->db->order_by('q.created_at', 'DESC');
        
        // Aplicar paginación
        $offset = ($page - 1) * $per_page;
        $this->db->limit($per_page, $offset);
        
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Contar cotizaciones con filtros
     */
    public function count_quotations_with_filters(
        $search = '', $part_number = '', $status = '', $date_from = '', $date_to = '', 
        $user_id = null, $user_role = null, $vendedor_id = '',
        $filter_numero = '', $filter_cliente = '', $filter_empresa = '', $filter_marca = '', 
        $filter_fecha = '', $filter_total = '', $filter_estado = '', $filter_creado = ''
    ) {
        $this->db->from($this->table . ' q');
        $this->db->join('users u', 'u.id = q.created_by', 'left');
        
        // Aplicar filtro por rol de usuario
        if ($user_role === 'vendedor' && $user_id) {
            // Los vendedores solo ven sus propias cotizaciones
            $this->db->where('q.created_by', $user_id);
        } else {
            // Para supervisores y administradores, aplicar filtro por vendedor si se especifica
            if (!empty($vendedor_id)) {
                $this->db->where('q.created_by', $vendedor_id);
            }
        }
        
        // Aplicar filtros generales
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('q.quotation_number', $search);
            $this->db->or_like('q.client_name', $search);
            $this->db->or_like('q.client_company', $search);
            $this->db->or_like('q.client_contact', $search);
            $this->db->group_end();
        }
        
        // Filtro por número de parte
        if (!empty($part_number)) {
            $this->db->where('q.id IN (SELECT quotation_id FROM quotation_items WHERE part_number LIKE "%' . $this->db->escape_like_str($part_number) . '%")');
        }
        
        if (!empty($status)) {
            $this->db->where('q.status', $status);
        }
        
        if (!empty($date_from)) {
            $this->db->where('q.quotation_date >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $this->db->where('q.quotation_date <=', $date_to);
        }
        
        // Aplicar filtros por columna (los nuevos filtros)
        if (!empty($filter_numero)) {
            $this->db->like('q.quotation_number', $filter_numero);
        }
        
        if (!empty($filter_cliente)) {
            $this->db->like('q.client_name', $filter_cliente);
        }
        
        if (!empty($filter_empresa)) {
            $this->db->like('q.client_company', $filter_empresa);
        }
        
        if (!empty($filter_marca)) {
            $this->db->like('q.brand', $filter_marca);
        }
        
        if (!empty($filter_fecha)) {
            // El input date devuelve YYYY-MM-DD, pero mantener compatibilidad con DD/MM/YYYY
            $date_parts = explode('/', $filter_fecha);
            if (count($date_parts) == 3) {
                // Formato DD/MM/YYYY -> convertir a YYYY-MM-DD
                $db_date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
                $this->db->where('q.quotation_date', $db_date);
            } else {
                // Formato YYYY-MM-DD del input date - usar directamente
                $this->db->where('q.quotation_date', $filter_fecha);
            }
        }
        
        if (!empty($filter_total)) {
            // Buscar en el total (numérico)
            $this->db->like('q.total', $filter_total);
        }
        
        if (!empty($filter_estado)) {
            $this->db->where('q.status', $filter_estado);
        }
        
        if (!empty($filter_creado)) {
            $this->db->like('u.username', $filter_creado);
        }
        
        return $this->db->count_all_results();
    }

    /**
     * Obtener cotización por ID
     */
    public function get_quotation_by_id($id) {
        $this->db->select('q.*, u.username as created_by_username, IFNULL(u.full_name, u.username) as created_by_name, u.phone as created_by_phone');
        $this->db->from($this->table . ' q');
        $this->db->join('users u', 'u.id = q.created_by', 'left');
        $this->db->where('q.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    /**
     * Obtener notas internas por ID de cotización
     */
    public function get_internal_notes($id) {
        $this->db->select('internal_notes');
        $this->db->from($this->table);
        $this->db->where('id', $id);
        $query = $this->db->get();
        $row = $query->row();
        return $row ? $row->internal_notes : '';
    }

    /**
     * Actualizar notas internas de una cotización
     */
    public function update_internal_notes($id, $notes) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, [
            'internal_notes' => $notes,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Obtener items de una cotización
     */
    public function get_quotation_items($quotation_id) {
        $this->db->where('quotation_id', $quotation_id);
        $this->db->order_by('item_number', 'ASC');
        $query = $this->db->get('quotation_items');
        return $query->result();
    }

    /**
     * Crear nueva cotización
     */
    public function create_quotation($data) {
        $this->db->trans_start();
        
        try {
            // Obtener información del usuario desde la sesión
            $CI =& get_instance();
            $CI->load->library('session');
            $CI->load->model('User_model');
            
            $user_id = $CI->session->userdata('user_id');
            if (!$user_id && isset($data['created_by'])) {
                $user_id = $data['created_by'];
            }
            
            // Generar número de cotización automático
            $data['quotation_number'] = $this->generate_quotation_number($user_id);
            
            // Calcular totales
            $subtotal = 0;
            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $subtotal += $item['subtotal'];
                }
            }
            
            // Calcular descuento
            $discount_rate = isset($data['discount_rate']) ? floatval($data['discount_rate']) : 0;
            $discount_amount = ($subtotal * $discount_rate) / 100;
            $subtotal_after_discount = $subtotal - $discount_amount;
            
            $data['subtotal'] = $subtotal;
            $data['discount_rate'] = $discount_rate;
            $data['discount_amount'] = $discount_amount;
            $data['tax_amount'] = ($subtotal_after_discount * $data['tax_rate']) / 100;
            $data['total'] = $subtotal_after_discount + $data['tax_amount'];
            
            // Remover items del array principal
            $items = $data['items'];
            unset($data['items']);
            
            // Insertar cotización
            $this->db->insert($this->table, $data);
            $quotation_id = $this->db->insert_id();
            
            // Insertar items
            if (!empty($items)) {
                foreach ($items as $item) {
                    $item['quotation_id'] = $quotation_id;
                    $this->db->insert('quotation_items', $item);
                }
            }
            
            // Incrementar el contador de cotizaciones del usuario
            if ($user_id) {
                $CI->User_model->increment_quotation_counter($user_id);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status()) {
                log_message('debug', 'Quotation created successfully with ID: ' . $quotation_id);
                return $quotation_id; // Retornar el ID de la cotización creada
            } else {
                log_message('error', 'Transaction failed when creating quotation');
                return false;
            }
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error creating quotation: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generar número de cotización automático usando el contador del usuario
     */
    private function generate_quotation_number($user_id = null) {
        // Obtener información del usuario desde la sesión
        $CI =& get_instance();
        $CI->load->library('session');
        $CI->load->model('User_model');
        
        if (!$user_id) {
            $user_id = $CI->session->userdata('user_id');
        }
        
        // Obtener el nombre completo del usuario
        $this->db->select('full_name');
        $this->db->where('id', $user_id);
        $query = $this->db->get('users');
        $user = $query->row();
        
        if (!$user) {
            // Fallback si no se encuentra el usuario
            $prefix = 'U-';
        } else {
            // Obtener la primera inicial del nombre completo
            $full_name = trim($user->full_name);
            $first_initial = strtoupper(substr($full_name, 0, 1));
            $prefix = $first_initial . '-';
        }
        
        // Obtener el siguiente número de cotización del contador del usuario
        $next_number = $CI->User_model->get_next_quotation_number($user_id);
        $suffix = str_pad($next_number, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $suffix;
    }

    /**
     * Actualizar cotización existente
     */
    public function update_quotation($id, $data) {
        $this->db->trans_start();
        
        try {
            // Calcular totales
            $subtotal = 0;
            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $subtotal += $item['subtotal'];
                }
            }
            
            // Calcular descuento
            $discount_rate = isset($data['discount_rate']) ? floatval($data['discount_rate']) : 0;
            $discount_amount = ($subtotal * $discount_rate) / 100;
            $subtotal_after_discount = $subtotal - $discount_amount;
            
            $data['subtotal'] = $subtotal;
            $data['discount_rate'] = $discount_rate;
            $data['discount_amount'] = $discount_amount;
            $data['tax_amount'] = ($subtotal_after_discount * $data['tax_rate']) / 100;
            $data['total'] = $subtotal_after_discount + $data['tax_amount'];
            $data['updated_at'] = date('Y-m-d H:i:s');
            
            // Remover items del array principal
            $items = $data['items'];
            unset($data['items']);
            
            // Actualizar cotización
            $this->db->where('id', $id);
            $this->db->update($this->table, $data);
            
            // Eliminar items existentes
            $this->db->where('quotation_id', $id);
            $this->db->delete('quotation_items');
            
            // Insertar nuevos items
            if (!empty($items)) {
                foreach ($items as $item) {
                    $item['quotation_id'] = $id;
                    $this->db->insert('quotation_items', $item);
                }
            }
            
            $this->db->trans_complete();
            return $this->db->trans_status();
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error updating quotation: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Actualizar campos específicos de una cotización (sin modificar items)
     */
    public function update_quotation_fields($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    
    // Contar cotizaciones por estado
    public function count_quotations_by_status($status, $user_id = null, $user_role = null) {
        $this->db->where('status', $status);
        
        // Aplicar filtro por rol de usuario
        if ($user_role === 'vendedor' && $user_id) {
            $this->db->where('created_by', $user_id);
        }
        // Los supervisores y administradores ven todas las cotizaciones (no se aplica filtro adicional)
        
        return $this->db->count_all_results($this->table);
    }
    
    // Contar cotizaciones aprobadas por mes
    public function count_approved_quotations_by_month($year, $month, $user_id = null, $user_role = null) {
        $this->db->where('status', 'approved');
        $this->db->where('YEAR(quotation_date)', $year);
        $this->db->where('MONTH(quotation_date)', $month);
        
        // Aplicar filtro por rol de usuario
        if ($user_role === 'vendedor' && $user_id) {
            $this->db->where('created_by', $user_id);
        }
        // Los supervisores y administradores ven todas las cotizaciones (no se aplica filtro adicional)
        
        return $this->db->count_all_results($this->table);
    }
    
    // Sumar montos de cotizaciones aprobadas por mes
    public function sum_approved_quotations_by_month($year, $month, $user_id = null, $user_role = null) {
        $this->db->select('SUM(total) as total_amount');
        $this->db->where('status', 'approved');
        $this->db->where('YEAR(quotation_date)', $year);
        $this->db->where('MONTH(quotation_date)', $month);
        
        // Aplicar filtro por rol de usuario
        if ($user_role === 'vendedor' && $user_id) {
            $this->db->where('created_by', $user_id);
        }
        // Los supervisores y administradores ven todas las cotizaciones (no se aplica filtro adicional)
        
        $query = $this->db->get($this->table);
        $result = $query->row();
        return $result ? $result->total_amount : 0;
    }
    
    // Cambiar estado de una cotización
    public function change_quotation_status($id, $status, $order_type = null, $order_prefix = null) {
        $this->db->trans_start();
        
        try {
            $update_data = [
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $inventory_created = 0;
            $order_number = null;
            
            // Si se está aprobando y viene el tipo de orden, generar número de orden
            if ($status === 'approved' && $order_type && $order_prefix) {
                $order_number = $this->generate_order_number($order_prefix);
                $update_data['order_number'] = $order_number;
                $update_data['order_type'] = $order_type;
                
                // Actualizar la cotización
                $this->db->where('id', $id);
                $this->db->update($this->table, $update_data);
                
                // Agregar items al inventario
                try {
                    // Verificar si el archivo del modelo existe
                    $model_path = APPPATH . 'models/Inventory_model.php';
                    if (file_exists($model_path)) {
                        $this->load->model('Inventory_model');
                        $inventory_created = $this->Inventory_model->create_from_quotation($id, $order_number);
                        log_message('debug', "Inventory items created: $inventory_created for order: $order_number");
                    } else {
                        log_message('error', 'Inventory_model.php not found at: ' . $model_path);
                    }
                } catch (Exception $inv_error) {
                    // Si falla la creación del inventario, solo registrar el error pero no fallar la transacción
                    log_message('error', 'Error creating inventory items: ' . $inv_error->getMessage());
                }
            } else {
                // Solo actualizar el estado
                $this->db->where('id', $id);
                $this->db->update($this->table, $update_data);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status()) {
                return [
                    'success' => true,
                    'order_number' => $order_number,
                    'inventory_created' => $inventory_created
                ];
            } else {
                return ['success' => false];
            }
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error changing quotation status: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Generar número de orden (OP-xxx o OC-xxx)
     */
    private function generate_order_number($prefix) {
        // Obtener el último número de orden con este prefijo
        $this->db->select('order_number');
        $this->db->where('order_number IS NOT NULL');
        $this->db->like('order_number', $prefix . '-', 'after');
        $this->db->order_by('order_number', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get($this->table);
        
        if ($query->num_rows() > 0 && !empty($query->row()->order_number)) {
            $last_order = $query->row()->order_number;
            // Extraer el número del último orden (formato: OP-0001 o OC-0001)
            $parts = explode('-', $last_order);
            if (count($parts) == 2 && $parts[0] == $prefix) {
                $last_number = intval($parts[1]);
                $next_number = $last_number + 1;
            } else {
                $next_number = 1;
            }
        } else {
            $next_number = 1;
        }
        
        // Formatear con 4 dígitos
        $suffix = str_pad($next_number, 4, '0', STR_PAD_LEFT);
        return $prefix . '-' . $suffix;
    }
    
    /**
     * Eliminar cotización y sus items relacionados
     */
    public function delete_quotation($id) {
        $this->db->trans_start();
        
        try {
            // Eliminar items de la cotización
            $this->db->where('quotation_id', $id);
            $this->db->delete('quotation_items');
            
            // Eliminar la cotización
            $this->db->where('id', $id);
            $this->db->delete($this->table);
            
            $this->db->trans_complete();
            return $this->db->trans_status();
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error deleting quotation: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtener solicitudes de compra con filtros y paginación
     * (Cotizaciones aprobadas con order_number)
     */
    public function get_orders_with_filters(
        $search = '', $order_type = '', $date_from = '', $date_to = '', $page = 1, $per_page = 20, 
        $user_id = null, $user_role = null, $vendedor_id = '',
        $filter_numero = '', $filter_cliente = '', $filter_empresa = '', $filter_marca = '', 
        $filter_fecha = '', $filter_total = '', $filter_creado = '', $delivery_status = ''
    ) {
        $this->db->select('q.*, q.order_currency, u.username as created_by_name, u.phone as created_by_phone, s.company_name as supplier_name, 
        (
            SELECT SUM(osi.supplier_cost * qi.quantity) * 
            (CASE WHEN q.order_apply_iva = 1 THEN 1.16 ELSE 1 END)
            FROM order_supplier_items osi 
            JOIN quotation_items qi ON qi.id = osi.quotation_item_id 
            WHERE osi.quotation_id = q.id
        ) as total_supplier');
        $this->db->from($this->table . ' q');
        $this->db->join('users u', 'u.id = q.created_by', 'left');
        $this->db->join('suppliers s', 's.id = q.order_supplier_id', 'left');
        
        // Solo solicitudes de compra (cotizaciones aprobadas con order_number)
        $this->db->where('q.status', 'approved');
        $this->db->where('q.order_number IS NOT NULL');
        $this->db->where('q.order_number !=', '');
        
        // Aplicar filtro por rol de usuario
        if ($user_role === 'vendedor' && $user_id) {
            $this->db->where('q.created_by', $user_id);
        } else {
            if (!empty($vendedor_id)) {
                $this->db->where('q.created_by', $vendedor_id);
            }
        }
        
        // Filtro por tipo de orden
        if (!empty($order_type)) {
            $this->db->where('q.order_type', $order_type);
        }

        // Estatus de entrega: 'active' = pendientes y en proceso (las entregadas ya no se listan)
        if ($delivery_status === 'active') {
            $this->db->where('q.delivery_status !=', 'delivered');
        } elseif (in_array($delivery_status, ['pending', 'in_process', 'delivered'], true)) {
            $this->db->where('q.delivery_status', $delivery_status);
        }
        
        // Aplicar filtros generales
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('q.order_number', $search);
            $this->db->or_like('q.quotation_number', $search);
            $this->db->or_like('q.client_name', $search);
            $this->db->or_like('q.client_company', $search);
            $this->db->or_like('q.client_contact', $search);
            $this->db->group_end();
        }
        
        if (!empty($date_from)) {
            $this->db->where('q.quotation_date >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $this->db->where('q.quotation_date <=', $date_to);
        }
        
        // Aplicar filtros por columna
        if (!empty($filter_numero)) {
            $this->db->group_start();
            $this->db->like('q.order_number', $filter_numero);
            $this->db->or_like('q.quotation_number', $filter_numero);
            $this->db->group_end();
        }
        
        if (!empty($filter_cliente)) {
            $this->db->like('q.client_name', $filter_cliente);
        }
        
        if (!empty($filter_empresa)) {
            $this->db->like('q.client_company', $filter_empresa);
        }
        
        if (!empty($filter_marca)) {
            $this->db->like('q.brand', $filter_marca);
        }
        
        if (!empty($filter_fecha)) {
            $date_parts = explode('/', $filter_fecha);
            if (count($date_parts) == 3) {
                $db_date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
                $this->db->where('q.quotation_date', $db_date);
            } else {
                $this->db->where('q.quotation_date', $filter_fecha);
            }
        }
        
        if (!empty($filter_total)) {
            $this->db->like('q.total', $filter_total);
        }
        
        if (!empty($filter_creado)) {
            $this->db->like('u.username', $filter_creado);
        }
        
        // Entregadas al final; luego por fecha de creación descendente
        $this->db->order_by("FIELD(q.delivery_status, 'in_process', 'pending', 'delivered')", '', false);
        // Ordenar por fecha de creación descendente
        $this->db->order_by('q.created_at', 'DESC');
        
        // Aplicar paginación
        $offset = ($page - 1) * $per_page;
        $this->db->limit($per_page, $offset);
        
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Contar solicitudes de compra con filtros
     */
    public function count_orders_with_filters(
        $search = '', $order_type = '', $date_from = '', $date_to = '', 
        $user_id = null, $user_role = null, $vendedor_id = '',
        $filter_numero = '', $filter_cliente = '', $filter_empresa = '', $filter_marca = '', 
        $filter_fecha = '', $filter_total = '', $filter_creado = ''
    ) {
        $this->db->from($this->table . ' q');
        $this->db->join('users u', 'u.id = q.created_by', 'left');
        
        // Solo solicitudes de compra (cotizaciones aprobadas con order_number)
        $this->db->where('q.status', 'approved');
        $this->db->where('q.order_number IS NOT NULL');
        $this->db->where('q.order_number !=', '');
        
        // Aplicar filtro por rol de usuario
        if ($user_role === 'vendedor' && $user_id) {
            $this->db->where('q.created_by', $user_id);
        } else {
            if (!empty($vendedor_id)) {
                $this->db->where('q.created_by', $vendedor_id);
            }
        }
        
        // Filtro por tipo de orden
        if (!empty($order_type)) {
            $this->db->where('q.order_type', $order_type);
        }
        
        // Aplicar filtros generales
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('q.order_number', $search);
            $this->db->or_like('q.quotation_number', $search);
            $this->db->or_like('q.client_name', $search);
            $this->db->or_like('q.client_company', $search);
            $this->db->or_like('q.client_contact', $search);
            $this->db->group_end();
        }
        
        if (!empty($date_from)) {
            $this->db->where('q.quotation_date >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $this->db->where('q.quotation_date <=', $date_to);
        }
        
        // Aplicar filtros por columna
        if (!empty($filter_numero)) {
            $this->db->group_start();
            $this->db->like('q.order_number', $filter_numero);
            $this->db->or_like('q.quotation_number', $filter_numero);
            $this->db->group_end();
        }
        
        if (!empty($filter_cliente)) {
            $this->db->like('q.client_name', $filter_cliente);
        }
        
        if (!empty($filter_empresa)) {
            $this->db->like('q.client_company', $filter_empresa);
        }
        
        if (!empty($filter_marca)) {
            $this->db->like('q.brand', $filter_marca);
        }
        
        if (!empty($filter_fecha)) {
            $date_parts = explode('/', $filter_fecha);
            if (count($date_parts) == 3) {
                $db_date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
                $this->db->where('q.quotation_date', $db_date);
            } else {
                $this->db->where('q.quotation_date', $filter_fecha);
            }
        }
        
        if (!empty($filter_total)) {
            $this->db->like('q.total', $filter_total);
        }
        
        if (!empty($filter_creado)) {
            $this->db->like('u.username', $filter_creado);
        }
        
        return $this->db->count_all_results();
    }

    // --- IMAGE METHODS ---

    public function add_image($data) {
        $this->db->insert('quotation_images', $data);
        return $this->db->insert_id();
    }

    public function get_quotation_images($quotation_id) {
        $this->db->where('quotation_id', $quotation_id);
        $query = $this->db->get('quotation_images');
        return $query->result();
    }

    public function delete_image($id) {
        $this->db->where('id', $id);
        return $this->db->delete('quotation_images');
    }

    public function get_image($id) {
        $this->db->where('id', $id);
        return $this->db->get('quotation_images')->row();
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, ['status' => $status]);
    }
}
