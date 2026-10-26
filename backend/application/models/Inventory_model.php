<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Obtener todo el inventario
    public function get_all_inventory($filters = [], $user_id = null, $user_role = null) {
        $this->db->select('inventory.*, 
                          clients.nombre as client_name, 
                          suppliers.company_name as supplier_name,
                          users.username as created_by_name,
                          (SELECT COALESCE(SUM(epi.quantity_sent), 0) 
                           FROM exit_pass_items epi
                           INNER JOIN exit_passes ep ON ep.id = epi.exit_pass_id
                           WHERE epi.inventory_id = inventory.id 
                           AND ep.status NOT IN (\'cancelled\', \'returned\')) as quantity_delivered');
        $this->db->from('inventory');
        $this->db->join('clients', 'clients.id = inventory.client_id', 'left');
        $this->db->join('suppliers', 'suppliers.id = inventory.supplier_id', 'left');
        $this->db->join('users', 'users.id = inventory.created_by', 'left');
        
        // Si el usuario es vendedor, solo ver items creados por él
        if ($user_role === 'vendedor' && $user_id) {
            $this->db->where('inventory.created_by', $user_id);
        }
        
        // Aplicar filtros
        if (!empty($filters['status'])) {
            $this->db->where('inventory.status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('inventory.item_description', $filters['search']);
            $this->db->or_like('inventory.part_number', $filters['search']);
            $this->db->or_like('inventory.order_number', $filters['search']);
            $this->db->or_like('inventory.brand', $filters['search']);
            $this->db->group_end();
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(inventory.created_at) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(inventory.created_at) <=', $filters['date_to']);
        }
        
        $this->db->order_by('inventory.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    // Obtener item de inventario por ID
    public function get_inventory_by_id($id) {
        $this->db->select('inventory.*, 
                          clients.nombre as client_name, 
                          suppliers.company_name as supplier_name');
        $this->db->from('inventory');
        $this->db->join('clients', 'clients.id = inventory.client_id', 'left');
        $this->db->join('suppliers', 'suppliers.id = inventory.supplier_id', 'left');
        $this->db->where('inventory.id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    // Obtener inventario por número de orden
    public function get_inventory_by_order($order_number) {
        $this->db->select('inventory.*, 
                          clients.nombre as client_name, 
                          suppliers.company_name as supplier_name');
        $this->db->from('inventory');
        $this->db->join('clients', 'clients.id = inventory.client_id', 'left');
        $this->db->join('suppliers', 'suppliers.id = inventory.supplier_id', 'left');
        $this->db->where('inventory.order_number', $order_number);
        $this->db->order_by('inventory.id', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Crear items de inventario desde una cotización aprobada
    public function create_from_quotation($quotation_id, $order_number) {
        // Obtener la cotización
        $this->db->where('id', $quotation_id);
        $quotation = $this->db->get('quotations')->row();
        
        if (!$quotation) {
            log_message('error', "Quotation not found: $quotation_id");
            return 0;
        }

        // Obtener los items de la cotización
        $this->db->where('quotation_id', $quotation_id);
        $items = $this->db->get('quotation_items')->result();

        if (empty($items)) {
            log_message('error', "No items found for quotation: $quotation_id");
            return 0;
        }

        $inserted_count = 0;
        
        // Preparar tasas globales
        $discount_rate = isset($quotation->discount_rate) ? floatval($quotation->discount_rate) : 0;
        $tax_rate = isset($quotation->tax_rate) ? floatval($quotation->tax_rate) : 0;
        
        foreach ($items as $item) {
            // Calcular total real del item (subtotal - descuento + iva)
            $subtotal = isset($item->subtotal) ? floatval($item->subtotal) : 0;
            
            // Aplicar descuento proporcional
            $discount_amount = ($subtotal * $discount_rate) / 100;
            $subtotal_after_discount = $subtotal - $discount_amount;
            
            // Aplicar IVA sobre el monto con descuento
            $tax_amount = ($subtotal_after_discount * $tax_rate) / 100;
            $final_total = $subtotal_after_discount + $tax_amount;
            
            $inventory_data = [
                'quotation_id' => $quotation_id,
                'order_number' => $order_number,
                'item_description' => isset($item->description) ? $item->description : '',
                'part_number' => isset($item->part_number) ? $item->part_number : null,
                'brand' => isset($quotation->brand) ? $quotation->brand : null,
                'quantity' => isset($item->quantity) ? $item->quantity : 1,
                'unit_price' => isset($item->unit_price) ? $item->unit_price : 0,
                'total_price' => $final_total,
                'supplier_cost' => 0,
                'delivery_time' => isset($item->delivery_time) ? $item->delivery_time : null,
                'status' => 'in_stock',
                'client_id' => isset($quotation->client_id) ? $quotation->client_id : null,
                'created_by' => isset($quotation->created_by) ? $quotation->created_by : null,
                'created_at' => date('Y-m-d H:i:s')
            ];

            try {
                if ($this->db->insert('inventory', $inventory_data)) {
                    $inserted_count++;
                } else {
                    log_message('error', 'Failed to insert inventory item: ' . print_r($this->db->error(), true));
                }
            } catch (Exception $e) {
                log_message('error', 'Exception inserting inventory item: ' . $e->getMessage());
            }
        }

        log_message('debug', "Inserted $inserted_count items into inventory for order $order_number");
        return $inserted_count;
    }

    // Actualizar item de inventario
    public function update_inventory($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('inventory', $data);
    }

    // Actualizar estado de items por orden
    public function update_status_by_order($order_number, $status) {
        $data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->db->where('order_number', $order_number);
        return $this->db->update('inventory', $data);
    }

    // Eliminar item de inventario
    public function delete_inventory($id) {
        $this->db->where('id', $id);
        return $this->db->delete('inventory');
    }

    // Obtener estadísticas de inventario
    public function get_inventory_stats() {
        $stats = [];
        
        $stats['total'] = $this->db->count_all('inventory');
        
        $statuses = ['pending', 'in_stock', 'reserved', 'sold', 'cancelled'];
        foreach ($statuses as $status) {
            $this->db->where('status', $status);
            $stats[$status] = $this->db->count_all_results('inventory');
        }
        
        $this->db->select_sum('total_price');
        $this->db->where('status !=', 'sold');
        $this->db->where('status !=', 'cancelled');
        $query = $this->db->get('inventory');
        $stats['total_value'] = $query->row()->total_price ?? 0;
        
        return $stats;
    }
}
